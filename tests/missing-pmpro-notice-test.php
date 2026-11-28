<?php
// Run: php tests/missing-pmpro-notice-test.php
// Without Paid Memberships Pro the plugin deactivates itself and tells the admin why. The message
// must go through admin_notices; printed while plugins load it lands before the page and its headers.
if (PHP_SAPI !== 'cli') {
    exit;
}
define('ABSPATH', '/');
define('WP_CONTENT_DIR', sys_get_temp_dir() . '/coinsnappmpro-none-' . getmypid());
$GLOBALS['hooks'] = [];
$GLOBALS['deactivated'] = [];
function add_action($h, $cb, $p = 10, $a = 1) { $GLOBALS['hooks'][$h][] = $cb; }
function add_filter($h, $cb, $p = 10, $a = 1) { $GLOBALS['hooks'][$h][] = $cb; }
function hooked($h, $cb) { return in_array($cb, $GLOBALS['hooks'][$h] ?? [], true); }
function has_action($h, $cb = false) { return hooked($h, $cb); }
function get_option($k, $d = false) { return $d; }
function update_option($k, $v, $a = null) { return true; }
function plugin_basename($f) { return 'coinsnap-for-paid-memberships-pro/' . basename($f); }
function is_plugin_active($p) { return false; }
function deactivate_plugins($p) { $GLOBALS['deactivated'][] = $p; }
function esc_html_e($s, $d = null) { echo $s; }

require dirname(__DIR__) . '/coinsnap-for-paid-memberships-pro.php';

$_GET['activate'] = 'true';
ob_start();
coinsnappmpro_init();
$output = ob_get_clean();

$fail = 0;
function ok($c, $m) { global $fail; echo ($c ? 'PASS ' : 'FAIL ') . $m . "\n"; if (!$c) { $fail++; } }

ok($GLOBALS['deactivated'] === ['coinsnap-for-paid-memberships-pro/coinsnap-for-paid-memberships-pro.php'], 'the plugin deactivates itself without Paid Memberships Pro');
ok(hooked('admin_notices', 'coinsnappmpro_dependency_notice'), 'the admin gets the "requires Paid Memberships Pro" notice');
ok($output === '', 'nothing is printed while plugins load');
ok(!isset($_GET['activate']), '"Plugin activated." is not printed next to the notice');

ob_start();
coinsnappmpro_dependency_notice();
$notice = ob_get_clean();
ok(strpos($notice, 'paidmembershipspro.com') !== false, 'the notice says where to get Paid Memberships Pro');

echo $fail ? "FAILED: $fail\n" : "ALL PASS\n";
exit($fail ? 1 : 0);
