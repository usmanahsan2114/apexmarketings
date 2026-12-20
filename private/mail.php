<?php
/**
 * Apex form mail helper.
 *
 * Shared, framework-free helper used by every form handler on the site:
 *   - SMTP delivery via PHPMailer (vendored in private/lib/phpmailer/),
 *     with PHP mail() fallback when SMTP is not configured yet
 *   - server-side validation helpers
 *   - honeypot, CSRF token, and file-based IP rate limiting
 *   - header-injection-safe input cleaning
 *   - branded plain-text + HTML email rendering
 *   - lead journaling to private/storage/ so no lead is lost if delivery fails
 *
 * No secrets live in this file. Credentials belong in private/config.php
 * (see config.example.php), which is .gitignore'd and blocked by .htaccess.
 */

if (!defined('APEX_MAIL_LOADED')) {
    define('APEX_MAIL_LOADED', 1);

    /** Absolute path to the private/ directory. */
    function apex_private_dir()
    {
        return __DIR__;
    }

    /** Merged config: site defaults <- config.php <- environment variables. */
    function apex_mail_config()
    {
        static $config = null;
        if ($config !== null) {
            return $config;
        }
        $defaults = array(
            'SMTP_HOST' => '', 'SMTP_PORT' => 587, 'SMTP_USERNAME' => '',
            'SMTP_PASSWORD' => '', 'SMTP_ENCRYPTION' => 'tls',
            'MAIL_FROM' => '', 'MAIL_FROM_NAME' => '',
            'AUTORESPONDER_ENABLED' => false,
            'AUTORESPONDER_REQUIRE_TURNSTILE' => true,
            'AUTORESPONDER_SUBJECT' => '', 'AUTORESPONDER_BODY' => '',
            'TURNSTILE_SITE_KEY' => '', 'TURNSTILE_SECRET_KEY' => '',
        );
        $site = is_file(__DIR__ . '/site.php') ? include __DIR__ . '/site.php' : array();
        $local = is_file(__DIR__ . '/config.php') ? include __DIR__ . '/config.php' : array();
        if (!is_array($site)) { $site = array(); }
        if (!is_array($local)) { $local = array(); }
        $config = array_merge($defaults, $site, $local);
        // Environment variables fill any key still empty.
        foreach ($config as $key => $value) {
            if (($value === '' || $value === null) && getenv($key) !== false && getenv($key) !== '') {
                $config[$key] = getenv($key);
            }
        }
        // Resolve the lead recipient: configured key, else env, else public default.
        $rcptKey = isset($config['RECIPIENT_KEY']) ? $config['RECIPIENT_KEY'] : 'APEX_RECIPIENT';
        $rcpt = '';
        if (!empty($local[$rcptKey])) {
            $rcpt = $local[$rcptKey];
        } elseif (getenv($rcptKey)) {
            $rcpt = getenv($rcptKey);
        } elseif (!empty($config['DEFAULT_RECIPIENT'])) {
            $rcpt = $config['DEFAULT_RECIPIENT'];
        }
        $config['RECIPIENT'] = $rcpt;
        if (empty($config['MAIL_FROM']) && !empty($config['DEFAULT_FROM'])) {
            $config['MAIL_FROM'] = $config['DEFAULT_FROM'];
        }
        if (empty($config['MAIL_FROM_NAME']) && !empty($config['SITE_BRAND'])) {
            $config['MAIL_FROM_NAME'] = $config['SITE_BRAND'] . ' Website';
        }
        return $config;
    }

    /** Start a session only when needed and only if headers are not sent. */
    function apex_session_boot()
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }

    /** Per-session CSRF token (created on first use). */
    function apex_csrf_token()
    {
        apex_session_boot();
        if (empty($_SESSION['apex_csrf'])) {
            $_SESSION['apex_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['apex_csrf'];
    }

    /** Per-site deterministic HMAC secret (no session required). */
    function apex_hmac_secret()
    {
        $config = apex_mail_config();
        return hash('sha256', __DIR__ . '|' . (string) $config['SMTP_PASSWORD'] . '|' . (isset($config['SITE_DOMAIN']) ? (string) $config['SITE_DOMAIN'] : 'apex'));
    }

    /** Signed render timestamp input — blocks blind direct POSTs & instant bots without sessions. */
    function apex_time_field()
    {
        $ts = (string) time();
        $sig = hash_hmac('sha256', $ts, apex_hmac_secret());
        return '<input type="hidden" name="_apex_ts" value="' . $ts . '.' . $sig . '">';
    }

    /** Verify the signed form timestamp is present, authentic, and within [minSeconds, maxSeconds]. */
    function apex_time_ok($minSeconds = 2, $maxSeconds = 86400)
    {
        $raw = isset($_POST['_apex_ts']) ? (string) $_POST['_apex_ts'] : '';
        if ($raw === '' || strpos($raw, '.') === false) {
            return false;
        }
        list($tsStr, $sig) = explode('.', $raw, 2);
        if (!ctype_digit($tsStr)) {
            return false;
        }
        $expected = hash_hmac('sha256', $tsStr, apex_hmac_secret());
        if (!hash_equals($expected, $sig)) {
            return false;
        }
        $age = time() - (int) $tsStr;
        return $age >= (int) $minSeconds && $age <= (int) $maxSeconds;
    }

    /** Optional Cloudflare Turnstile widget — auto-activates when TURNSTILE_SITE_KEY is set in config.php. */
    function apex_turnstile_field()
    {
        $config = apex_mail_config();
        $siteKey = trim((string) $config['TURNSTILE_SITE_KEY']);
        if ($siteKey === '') {
            return '';
        }
        static $scriptEmitted = false;
        $out = '';
        if (!$scriptEmitted) {
            $scriptEmitted = true;
            $out .= '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';
        }
        $out .= '<div class="cf-turnstile" data-sitekey="' . htmlspecialchars($siteKey, ENT_QUOTES, 'UTF-8') . '" data-theme="auto" style="margin:12px 0;"></div>';
        return $out;
    }

    /** Verify Cloudflare Turnstile response when TURNSTILE_SECRET_KEY is configured in config.php. */
    function apex_turnstile_check()
    {
        $config = apex_mail_config();
        $secret = trim((string) $config['TURNSTILE_SECRET_KEY']);
        if ($secret === '') {
            return true;
        }
        $resp = isset($_POST['cf-turnstile-response']) ? trim((string) $_POST['cf-turnstile-response']) : '';
        if ($resp === '') {
            return false;
        }
        $payload = http_build_query(array(
            'secret'   => $secret,
            'response' => $resp,
            'remoteip' => isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '',
        ));
        $ctx = stream_context_create(array(
            'http' => array(
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'timeout' => 6,
            ),
        ));
        $raw = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $ctx);
        if ($raw === false) {
            return false;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) && !empty($decoded['success']);
    }

    /**
     * Precision spam-content filter to prevent bots abusing website forms & triggering
     * Hostinger/Titan abuse complaints. Returns reason string if spam, or null if clean.
     */
    function apex_spam_check(array $fields)
    {
        $blob = '';
        $msg = '';
        $email = '';
        $phone = '';
        foreach ($fields as $k => $v) {
            $sv = (string) $v;
            $blob .= ' ' . $sv;
            $kl = strtolower((string) $k);
            if ($kl === 'message' || $kl === 'project' || $kl === 'details') {
                $msg .= ' ' . $sv;
            } elseif ($kl === 'email') {
                $email = strtolower(trim($sv));
            } elseif ($kl === 'phone') {
                $phone = preg_replace('/\D/', '', $sv);
            }
        }
        $rules = array(
            'spam_shortener_url' => '/(?:telegra\.ph|t\.me\/|bit\.ly\/|tinyurl\.com\/|rb\.gy\/|cutt\.ly\/)/i',
            'spam_money_scam'    => '/(?:(?:earn|discover|yield\s+results\s+of)\s+\$\s*[0-9,]{4,}|\$\s*[0-9,]{8,}\s*(?:per\s*month|\/\s*mo|monthly|opportunity|effortlessly))/i',
            'spam_news_scam'     => '/read\s+the\s+news\s+and\s+(?:discover|yield|earn|note)/i',
            'spam_cold_pitch'    => '/(?:ai\s+voice\s+calling\s+starting\s+from|backlink\s+gives\s+no\s+warning|introducing\s+free\s+b2b\s+data|uk-only\s+database\s+covering)/i',
            'spam_bot_family'    => '/(?:new\s+york\s+savings|scituate\s+capital).*@team\.[a-z0-9-]+\.co/is',
        );
        foreach ($rules as $reason => $pattern) {
            if (preg_match($pattern, $blob)) {
                return $reason;
            }
        }
        if ($phone === '9147049869' && preg_match('/@team\.[a-z0-9-]+\.co$/i', $email)) {
            return 'spam_bot_rotating_domain';
        }
        if ($msg !== '' && preg_match_all('/https?:\/\/[^\s]+/i', $msg, $m) >= 3) {
            return 'spam_excessive_urls';
        }
        // Strip URLs before checking extreme keyboard-mash gibberish (e.g. jfeuwgduwefhw / fuhefyugewfhqwyfuewu)
        $noUrls = preg_replace('/https?:\/\/[^\s]+/i', ' ', $msg);
        if ($noUrls !== '' && (preg_match('/[bcdfghjklmnpqrstvwxz]{7,}/i', $noUrls) || preg_match('/(?:fhqw|qwyf|wgdu|efhw|uhwf)/i', $noUrls))) {
            return 'spam_gibberish';
        }
        return null;
    }

    /** Record blocked spam attempt safely in private/storage/spam-blocked.log. */
    function apex_spam_log($formType, $reason, array $fields)
    {
        $dir = apex_private_dir() . '/storage';
        if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
            return;
        }
        $entry = array(
            'time'   => date('c'),
            'form'   => $formType,
            'reason' => $reason,
            'ip'     => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
            'email'  => isset($fields['Email']) ? (string) $fields['Email'] : '',
            'name'   => isset($fields['Name']) ? (string) $fields['Name'] : '',
        );
        @file_put_contents($dir . '/spam-blocked.log', json_encode($entry) . "\n", FILE_APPEND | LOCK_EX);
    }

    /** Hidden input markup for forms (CSRF + signed time-trap + optional Turnstile widget). */
    function apex_csrf_field()
    {
        return '<input type="hidden" name="_token" value="'
            . htmlspecialchars(apex_csrf_token(), ENT_QUOTES, 'UTF-8') . '">'
            . apex_time_field()
            . apex_turnstile_field();
    }

    /** Validate posted CSRF token, minimum human fill time, and optional Turnstile token. */
    function apex_csrf_check($posted)
    {
        apex_session_boot();
        if (!is_string($posted) || empty($_SESSION['apex_csrf']) || !hash_equals($_SESSION['apex_csrf'], $posted)) {
            return false;
        }
        if (isset($_POST['_apex_ts']) && !apex_time_ok(2, 86400)) {
            return false;
        }
        if (!apex_turnstile_check()) {
            return false;
        }
        return true;
    }

    /** True when the honeypot field is untouched (i.e. probably human). */
    function apex_honeypot_ok($field = 'website')
    {
        return trim(isset($_POST[$field]) ? (string) $_POST[$field] : '') === '';
    }

    /**
     * File-based rate limit per client IP. Fails OPEN (returns true) on any
     * storage error so a broken filesystem never blocks a real lead.
     */
    function apex_rate_limit_ok($bucket, $max = 5, $windowSeconds = 600)
    {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
        $dir = apex_private_dir() . '/storage';
        if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
            return true;
        }
        $file = $dir . '/rl_' . sha1($bucket . '|' . $ip) . '.json';
        $now = time();
        $stamps = array();
        if (is_file($file)) {
            $raw = @file_get_contents($file);
            $decoded = $raw ? json_decode($raw, true) : null;
            if (is_array($decoded)) {
                foreach ($decoded as $t) {
                    if (is_int($t) && $t > $now - $windowSeconds) {
                        $stamps[] = $t;
                    }
                }
            }
        }
        if (count($stamps) >= $max) {
            return false;
        }
        $stamps[] = $now;
        @file_put_contents($file, json_encode($stamps), LOCK_EX);
        return true;
    }

    /** Single-line value: trim, drop control chars (kills header injection), cap length. */
    function apex_str($value, $max = 500)
    {
        $value = is_string($value) ? $value : '';
        $value = preg_replace('/[\r\n\t\0\x0B]+/', ' ', $value);
        $value = trim($value);
        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, $max, 'UTF-8');
        }
        return substr($value, 0, $max);
    }

    /** Multi-line value: keep newlines, drop other control chars, cap length. */
    function apex_text($value, $max = 5000)
    {
        $value = is_string($value) ? $value : '';
        $value = str_replace(array("\r\n", "\r"), "\n", $value);
        $value = preg_replace('/[^\P{C}\n]+/u', '', $value);
        $value = trim($value);
        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, $max, 'UTF-8');
        }
        return substr($value, 0, $max);
    }

    function apex_valid_email($email)
    {
        return is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /** Lenient phone check: digits, spaces, + ( ) - , 7..20 digits total. */
    function apex_valid_phone($phone)
    {
        if (!is_string($phone) || $phone === '') {
            return false;
        }
        if (!preg_match('/^[0-9+()\-\s.]{7,25}$/', $phone)) {
            return false;
        }
        $digits = preg_replace('/\D/', '', $phone);
        return strlen($digits) >= 7 && strlen($digits) <= 20;
    }

    /** Branded HTML email for a labelled field list. All values are escaped. */
    function apex_email_html($title, array $fields)
    {
        $config = apex_mail_config();
        $brand = isset($config['SITE_BRAND']) ? $config['SITE_BRAND'] : 'Apex';
        $rows = '';
        foreach ($fields as $label => $value) {
            if ($value === '' || $value === null) {
                continue;
            }
            $rows .= '<tr>'
                . '<td style="padding:8px 12px;border:1px solid #e3e3e3;background:#f7f7f7;font-weight:bold;white-space:nowrap;vertical-align:top;">'
                . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</td>'
                . '<td style="padding:8px 12px;border:1px solid #e3e3e3;vertical-align:top;">'
                . nl2br(htmlspecialchars($value, ENT_QUOTES, 'UTF-8')) . '</td>'
                . '</tr>';
        }
        return '<!DOCTYPE html><html><body style="margin:0;padding:24px;background:#f1f1f1;font-family:Arial,Helvetica,sans-serif;color:#222;">'
            . '<div style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:8px;overflow:hidden;border:1px solid #e3e3e3;">'
            . '<div style="background:#101010;color:#ffffff;padding:18px 24px;font-size:18px;font-weight:bold;">'
            . htmlspecialchars($brand, ENT_QUOTES, 'UTF-8') . '</div>'
            . '<div style="padding:24px;">'
            . '<h2 style="margin:0 0 16px;font-size:17px;">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h2>'
            . '<table cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;font-size:14px;">' . $rows . '</table>'
            . '<p style="margin:18px 0 0;font-size:12px;color:#888;">Sent automatically by the website form handler. Reply to this email to answer the sender.</p>'
            . '</div></div></body></html>';
    }

    /** Plain-text body for a labelled field list. */
    function apex_email_text($title, array $fields)
    {
        $lines = array($title, str_repeat('-', 40));
        foreach ($fields as $label => $value) {
            if ($value === '' || $value === null) {
                continue;
            }
            if (strpos((string) $value, "\n") !== false) {
                $lines[] = $label . ':';
                $lines[] = $value;
            } else {
                $lines[] = $label . ': ' . $value;
            }
        }
        return implode("\n", $lines) . "\n";
    }

    /**
     * Journal every submission to private/storage/ as a delivery safety net.
     * Never throws; returns true on success.
     */
    function apex_lead_log($formType, array $fields, $delivered)
    {
        $dir = apex_private_dir() . '/storage';
        if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
            return false;
        }
        $entry = array(
            'time'      => date('c'),
            'form'      => $formType,
            'delivered' => (bool) $delivered,
            'ip'        => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
            'fields'    => $fields,
        );
        $file = $dir . '/leads-' . date('Ym') . '.jsonl';
        return (bool) @file_put_contents($file, json_encode($entry) . "\n", FILE_APPEND | LOCK_EX);
    }

    /**
     * Send a form email.
     *
     * $opts:
     *   'subject'      string  required
     *   'fields'       array   label => value, rendered as text + HTML
     *   'formType'     string  used for logging and X-Apex-Form header
     *   'replyToEmail' string  visitor email (Reply-To only, never From)
     *   'replyToName'  string
     *   'to'           string  optional recipient override
     *   'autorespond'  bool    send autoresponder if globally enabled
     *
     * @return array('ok' => bool, 'error' => string|null, 'transport' => string)
     */
    function apex_send_mail(array $opts)
    {
        $config = apex_mail_config();
        $subject = apex_str(isset($opts['subject']) ? $opts['subject'] : 'Website form submission', 180);
        $fields = isset($opts['fields']) && is_array($opts['fields']) ? $opts['fields'] : array();
        $formType = apex_str(isset($opts['formType']) ? $opts['formType'] : 'form', 60);
        $replyToEmail = isset($opts['replyToEmail']) ? apex_str($opts['replyToEmail'], 200) : '';
        $replyToName = isset($opts['replyToName']) ? apex_str($opts['replyToName'], 120) : '';
        $to = !empty($opts['to']) ? apex_str($opts['to'], 200) : $config['RECIPIENT'];

        $spamReason = apex_spam_check($fields);
        if ($spamReason !== null) {
            apex_spam_log($formType, $spamReason, $fields);
            return array('ok' => true, 'error' => null, 'transport' => 'spam-blocked');
        }

        if (!apex_valid_email($to)) {
            apex_lead_log($formType, $fields, false);
            return array('ok' => false, 'error' => 'Recipient not configured.', 'transport' => 'none');
        }

        $text = apex_email_text($subject, $fields);
        $html = apex_email_html($subject, $fields);

        require_once __DIR__ . '/lib/phpmailer/Exception.php';
        require_once __DIR__ . '/lib/phpmailer/PHPMailer.php';
        require_once __DIR__ . '/lib/phpmailer/SMTP.php';

        $buildMailer = function ($useSmtp) use ($config, $subject, $html, $text, $formType, $to, $replyToEmail, $replyToName) {
            $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
            $transport = 'mail';
            if ($useSmtp && !empty($config['SMTP_HOST'])) {
                $mailer->isSMTP();
                $mailer->Host = $config['SMTP_HOST'];
                $mailer->Port = (int) $config['SMTP_PORT'];
                $mailer->SMTPAuth = $config['SMTP_USERNAME'] !== '';
                $mailer->Username = $config['SMTP_USERNAME'];
                $mailer->Password = $config['SMTP_PASSWORD'];
                $enc = strtolower((string) $config['SMTP_ENCRYPTION']);
                if ($enc === 'ssl' || (int) $config['SMTP_PORT'] === 465) {
                    $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
                } elseif ($enc === 'tls') {
                    $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                }
                $mailer->Timeout = 10;
                $transport = 'smtp';
            } else {
                $mailer->isMail();
            }
            $mailer->CharSet = 'UTF-8';
            $mailer->Sender = $config['MAIL_FROM'];
            $mailer->setFrom($config['MAIL_FROM'], $config['MAIL_FROM_NAME']);
            $mailer->addAddress($to);
            if (apex_valid_email($replyToEmail)) {
                $mailer->addReplyTo($replyToEmail, $replyToName !== '' ? $replyToName : $replyToEmail);
            }
            $mailer->Subject = $subject;
            $mailer->isHTML(true);
            $mailer->Body = $html;
            $mailer->AltBody = $text;
            $mailer->addCustomHeader('X-Apex-Form', $formType);
            return array($mailer, $transport);
        };

        $sent = false;
        $errorMsg = null;
        $transport = !empty($config['SMTP_HOST']) ? 'smtp' : 'mail';

        if (!empty($config['SMTP_HOST'])) {
            try {
                list($mailer, $transport) = $buildMailer(true);
                $sent = (bool) $mailer->send();
                if (!$sent) {
                    $errorMsg = $mailer->ErrorInfo;
                }
            } catch (\Exception $e) {
                $sent = false;
                $errorMsg = $e->getMessage();
            }
        }

        if (!$sent) {
            try {
                list($fallbackMailer, $fbTransport) = $buildMailer(false);
                $transport = !empty($config['SMTP_HOST']) ? 'mail-fallback' : $fbTransport;
                $sent = (bool) $fallbackMailer->send();
                if ($sent) {
                    $errorMsg = null;
                } elseif (!$errorMsg) {
                    $errorMsg = $fallbackMailer->ErrorInfo;
                }
            } catch (\Exception $e2) {
                $sent = false;
                $errorMsg = ($errorMsg ? $errorMsg . ' | mail-fallback: ' : '') . $e2->getMessage();
            }
        }

        if (!$sent && $errorMsg) {
            @file_put_contents(
                apex_private_dir() . '/storage/mail-errors.log',
                '[' . date('c') . '] [' . $formType . '] [' . $transport . '] ' . $errorMsg . "\n",
                FILE_APPEND | LOCK_EX
            );
        }

        apex_lead_log($formType, $fields, $sent);
        $canAutorespond = !empty($opts['autorespond'])
            && (empty($config['AUTORESPONDER_REQUIRE_TURNSTILE']) || trim((string) $config['TURNSTILE_SECRET_KEY']) !== '');
        if ($sent && $canAutorespond) {
            apex_send_autoresponder($replyToEmail, $replyToName);
        }
        return array('ok' => $sent, 'error' => $sent ? null : $errorMsg, 'transport' => $transport);
    }

    /** Autoresponder — only fires when AUTORESPONDER_ENABLED is true in config.php. */
    function apex_send_autoresponder($toEmail, $toName = '')
    {
        $config = apex_mail_config();
        if (empty($config['AUTORESPONDER_ENABLED']) || !apex_valid_email($toEmail)) {
            return false;
        }
        $sendOnce = function ($useSmtp) use ($config, $toEmail, $toName) {
            $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
            if ($useSmtp && !empty($config['SMTP_HOST'])) {
                $mailer->isSMTP();
                $mailer->Host = $config['SMTP_HOST'];
                $mailer->Port = (int) $config['SMTP_PORT'];
                $mailer->SMTPAuth = $config['SMTP_USERNAME'] !== '';
                $mailer->Username = $config['SMTP_USERNAME'];
                $mailer->Password = $config['SMTP_PASSWORD'];
                $enc = strtolower((string) $config['SMTP_ENCRYPTION']);
                $mailer->SMTPSecure = ($enc === 'ssl' || (int) $config['SMTP_PORT'] === 465)
                    ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
                    : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mailer->Timeout = 10;
            } else {
                $mailer->isMail();
            }
            $mailer->CharSet = 'UTF-8';
            $mailer->Sender = $config['MAIL_FROM'];
            $mailer->setFrom($config['MAIL_FROM'], $config['MAIL_FROM_NAME']);
            $mailer->addAddress($toEmail, apex_str($toName, 120));
            $mailer->Subject = apex_str($config['AUTORESPONDER_SUBJECT'], 180);
            $mailer->Body = apex_text($config['AUTORESPONDER_BODY'], 4000);
            return (bool) $mailer->send();
        };

        if (!empty($config['SMTP_HOST'])) {
            try {
                if ($sendOnce(true)) {
                    return true;
                }
            } catch (\Exception $e) {
                // Fall back cleanly to local sendmail.
            }
        }
        try {
            return $sendOnce(false);
        } catch (\Exception $e) {
            return false;
        }
    }

    /** Append a newsletter subscriber to private storage (deduplicated). */
    function apex_newsletter_store($email, $source = '')
    {
        $dir = apex_private_dir() . '/storage';
        if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
            return false;
        }
        $file = $dir . '/newsletter-subscribers.csv';
        $email = strtolower(apex_str($email, 200));
        if (!apex_valid_email($email)) {
            return false;
        }
        if (is_file($file)) {
            $existing = @file_get_contents($file);
            if ($existing !== false && stripos($existing, '"' . $email . '"') !== false) {
                return true; // already subscribed
            }
        }
        $row = '"' . $email . '","' . date('c') . '","' . str_replace('"', '', apex_str($source, 120)) . '"' . "\n";
        return (bool) @file_put_contents($file, $row, FILE_APPEND | LOCK_EX);
    }
}
