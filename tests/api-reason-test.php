<?php
// Run: php tests/api-reason-test.php
// When the API refuses the webhook or the invoice, its reason ("Webhook URL must be a valid HTTPS URL.")
// must reach the log and the admin's connection check, as escaped plain text of limited length.
// The member at checkout keeps the generic message. API keys never reach the log or the admin message.
require __DIR__ . '/lib/api-stubs.php';
$logFile = sys_get_temp_dir() . '/coinsnappmpro-reason-' . getmypid() . '.log';
ini_set('log_errors', '1');
ini_set('error_log', $logFile);

// Child mode: run the admin connection check (it ends with exit) for one answer of the create call.
if (isset($argv[1])) {
    ini_set('error_log', $argv[2]);
    $GLOBALS['t_create'] = json_decode($argv[1], true);
    $GLOBALS['pmpro_currency'] = 'EUR';
    PMProGateway_coinsnap::coinsnapConnectionHandler();
    exit;
}

$fail = 0;
$check = function ($ok, $label) use (&$fail) { echo ($ok ? 'PASS ' : 'FAIL ') . $label . "\n"; if (!$ok) { $fail++; } };
$connectionCheck = function (array $createAnswer) use ($logFile) {
    $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . escapeshellarg(json_encode($createAnswer)) . ' ' . escapeshellarg($logFile);
    return json_decode((string) shell_exec($cmd), true);
};
$log = function () use ($logFile) { $s = is_file($logFile) ? file_get_contents($logFile) : ''; @unlink($logFile); return $s; };

// --- webhook refused: not an HTTPS URL
$r = $connectionCheck([400, ['message' => 'Webhook URL must be a valid HTTPS URL.', 'field' => 'url']]);
$check(is_array($r) && $r['result'] === false && strpos($r['message'], 'Webhook URL must be a valid HTTPS URL.') !== false, 'admin connection check shows why the webhook was refused (HTTPS)');
$l = $log();
$check(strpos($l, '400') !== false && strpos($l, 'Webhook URL must be a valid HTTPS URL.') !== false, 'the log has the status and the reason');
$check(strpos($l, 'SECRETAPIKEY') === false && strpos((string) ($r['message'] ?? ''), 'SECRETAPIKEY') === false, 'no API key in the log or the message');

// --- webhook refused: limit reached
$r = $connectionCheck([403, ['message' => 'This store has reached its webhook limit']]);
$check(is_array($r) && $r['result'] === false && strpos($r['message'], 'This store has reached its webhook limit') !== false, 'admin connection check shows the webhook limit');
$log();

// --- a hostile or very long reason is shown as short plain text
$r = $connectionCheck([400, ['message' => '<script>alert(1)</script>' . str_repeat('A', 500)]]);
$check(is_array($r) && strpos($r['message'], '<script') === false && strlen($r['message']) < 320, 'the reason is plain text and capped');
$log();

// --- no reason in the answer: the message is as before
$r = $connectionCheck([500, ['error' => 'x']]);
$check(is_array($r) && $r['result'] === false && $r['message'] === 'PMPro: Coinsnap server is disconnected (Webhook)', 'no reason from the API: the old message');
$log();

// --- webhook accepted: unchanged
$r = $connectionCheck([200, ['id' => '7', 'secret' => 'whsecret', 'url' => 'https://shop.test/index.php?pmp-listener=coinsnap']]);
$check(is_array($r) && $r['result'] === true, 'webhook accepted: connected');
$log();

// --- invoice refused at checkout: reason in the log, generic text for the member
$GLOBALS['pmpro_currency'] = 'EUR';
function wp_get_current_user() { return (object) ['user_email' => 'member@example.com', 'user_firstname' => 'A', 'user_lastname' => 'B']; }
class T_Gateway extends PMProGateway_coinsnap { public function coinsnappmpro_invoiceMetadata($order, $buyerEmail, string $buyerName): array { return ['orderNumber' => 'X']; } }
$GLOBALS['t_invoice'] = [400, ['message' => 'redirectUrl must be an absolute http or https URL', 'field' => 'redirectUrl']];
$order = (object) ['id' => 5, 'total' => '10', 'subtotal' => '10', 'membership_id' => 1];
$shown = (new T_Gateway())->coinsnappmpro_getInvoice($order);
$check($shown === 'The payment could not be started. Please try again later.', 'invoice refused: the member sees the generic message only');
$l = $log();
$check(strpos($l, '400') !== false && strpos($l, 'redirectUrl must be an absolute http or https URL') !== false, 'invoice refused: the log has the status and the reason');
$check(strpos($l, 'SECRETAPIKEY') === false && strpos($l, 'member@example.com') === false, 'invoice refused: no API key or member data in the log');

echo $fail ? "FAILED: $fail\n" : "ALL PASS\n";
exit($fail ? 1 : 0);
