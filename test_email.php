<?php
// ─── EMAIL TEST DIAGNOSTIC ───────────────────────────────────────────
// Visit: http://localhost/attendance/attendance-system-enhanced/test_email.php
// DELETE THIS FILE after setup is complete.
// ─────────────────────────────────────────────────────────────────────

define('SMTP_FROM_EMAIL', 'hipparagikartikhipparagi@gmail.com');
define('SMTP_APP_PASSWORD', 'qvor qryl ufqm fomu');
define('SMTP_TO', 'hipparagikartikhipparagi@gmail.com'); // send test to yourself

echo "<style>body{font-family:monospace;background:#111;color:#eee;padding:2rem;} .ok{color:#10b981;} .err{color:#ef4444;} .info{color:#60a5fa;} pre{background:#1e1e1e;padding:1rem;border-radius:8px;}</style>";
echo "<h2>📧 AttendX — Email SMTP Diagnostic</h2><hr>";

// 1. Check PHP extensions
echo "<h3>1. PHP Extension & Config Checks</h3><ul>";
$checks = [
    'openssl' => extension_loaded('openssl'),
    'fsockopen' => function_exists('fsockopen'),
    'stream_socket_client' => function_exists('stream_socket_client'),
];
foreach ($checks as $name => $ok) {
    $cls = $ok ? 'ok' : 'err';
    $ico = $ok ? '✅' : '❌';
    echo "<li class='$cls'>$ico $name</li>";
}
echo "</ul>";

// 2. Check php.ini allow_url_fopen
$auf = ini_get('allow_url_fopen');
echo "<p class='" . ($auf ? 'ok' : 'err') . "'>" . ($auf ? '✅' : '❌') . " allow_url_fopen = " . ($auf ? 'On' : 'Off') . "</p>";

// 3. Test TCP connection to Gmail SMTP (port 465 SSL)
echo "<h3>2. Connectivity to smtp.gmail.com:465 (SSL)</h3>";
$errno = 0;
$errstr = '';
$sock = @fsockopen('ssl://smtp.gmail.com', 465, $errno, $errstr, 10);
if ($sock) {
    $greeting = fgets($sock, 515);
    fclose($sock);
    echo "<p class='ok'>✅ Connected! Server said: <code>" . htmlspecialchars(trim($greeting)) . "</code></p>";
    $ssl465 = true;
}
else {
    echo "<p class='err'>❌ Cannot connect to ssl://smtp.gmail.com:465<br>Error $errno: " . htmlspecialchars($errstr) . "</p>";
    $ssl465 = false;
}

// 4. Test TCP connection port 587 TLS
echo "<h3>3. Connectivity to smtp.gmail.com:587 (STARTTLS)</h3>";
$sock2 = @fsockopen('smtp.gmail.com', 587, $errno2, $errstr2, 10);
if ($sock2) {
    $greeting2 = fgets($sock2, 515);
    fclose($sock2);
    echo "<p class='ok'>✅ Connected! Server said: <code>" . htmlspecialchars(trim($greeting2)) . "</code></p>";
    $port587 = true;
}
else {
    echo "<p class='err'>❌ Cannot connect to smtp.gmail.com:587<br>Error $errno2: " . htmlspecialchars($errstr2) . "</p>";
    $port587 = false;
}

// 5. Try actual auth + send
echo "<h3>4. Attempting to Send a Real Test Email via Gmail SMTP</h3>";

function trySend($host, $port, $from, $pass, $to)
{
    $sock = @fsockopen($host, $port, $e, $s, 10);
    if (!$sock)
        return "❌ fsockopen failed: $s";

    $log = [];
    $read = fn() => fgets($sock, 515);
    $cmd = function ($c) use ($sock) {
        fwrite($sock, $c . "\r\n");
        return fgets($sock, 515);
    };

    $log[] = "GREET: " . trim($read());
    $log[] = "EHLO:  " . trim($cmd("EHLO localhost"));
    // drain multi-line EHLO
    while (true) {
        $l = fgets($sock, 515);
        $log[] = "EHLO+: " . trim($l);
        if (substr($l, 3, 1) !== '-')
            break;
    }

    $log[] = "AUTH:  " . trim($cmd("AUTH LOGIN"));
    $log[] = "USER:  " . trim($cmd(base64_encode($from)));
    $clean_pass = str_replace(' ', '', $pass);
    $resp = $cmd(base64_encode($clean_pass));
    $log[] = "PASS:  " . trim($resp);

    if (substr($resp, 0, 3) !== '235') {
        fclose($sock);
        return ["status" => "fail", "log" => $log, "msg" => "Authentication failed — check App Password"];
    }

    $log[] = "MAIL:  " . trim($cmd("MAIL FROM:<$from>"));
    $log[] = "RCPT:  " . trim($cmd("RCPT TO:<$to>"));
    $log[] = "DATA:  " . trim($cmd("DATA"));

    $body = "From: AttendX <$from>\r\nTo: <$to>\r\nSubject: AttendX Test Email\r\n\r\nThis is a test email from your AttendX system. SMTP is working!";
    $final = $cmd($body . "\r\n.");
    $log[] = "SEND:  " . trim($final);
    $cmd("QUIT");
    fclose($sock);

    if (substr($final, 0, 3) === '250') {
        return ["status" => "ok", "log" => $log, "msg" => "✅ Email sent successfully!"];
    }
    return ["status" => "fail", "log" => $log, "msg" => "❌ Server rejected message: " . trim($final)];
}

// Try ssl:// port 465 first
$result = trySend('ssl://smtp.gmail.com', 465, SMTP_FROM_EMAIL, SMTP_APP_PASSWORD, SMTP_TO);
if (is_array($result)) {
    $cls = $result['status'] === 'ok' ? 'ok' : 'err';
    echo "<p class='$cls'>{$result['msg']}</p>";
    echo "<pre>" . implode("\n", array_map('htmlspecialchars', $result['log'])) . "</pre>";
    if ($result['status'] !== 'ok') {
        echo "<h4>⚠️ Possible Fixes:</h4><ul>";
        echo "<li>Make sure <strong>2-Step Verification is ON</strong> for your Google account</li>";
        echo "<li>Regenerate the <strong>App Password</strong> at <a href='https://myaccount.google.com/apppasswords' target='_blank' style='color:#60a5fa'>myaccount.google.com/apppasswords</a></li>";
        echo "<li>App Password must be a fresh 16-char code (no spaces matter but include them as-is)</li>";
        echo "<li>Make sure you are NOT using your regular Gmail password</li>";
        echo "</ul>";
    }
}
else {
    echo "<p class='err'>$result</p>";
}

echo "<hr><p class='err'>⚠️ Remember to DELETE <code>test_email.php</code> after testing!</p>";
