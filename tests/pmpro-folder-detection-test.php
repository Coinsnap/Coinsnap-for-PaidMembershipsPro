<?php
// Run: php tests/pmpro-folder-detection-test.php
// Paid Memberships Pro is not always installed in the folder "paid-memberships-pro": it is closed on
// wordpress.org, and a download from GitHub unpacks under another name. The gateway must load from
// the folder Paid Memberships Pro reports itself (PMPRO_DIR), and the plugin must stay active.
if (PHP_SAPI !== 'cli') {
    exit;
}
$root = sys_get_temp_dir() . '/coinsnappmpro-test-' . getmypid();
$pmproDir = $root . '/plugins/paid-memberships-pro-dev';
mkdir($pmproDir . '/classes/gateways', 0777, true);
file_put_contents($pmproDir . '/classes/gateways/class.pmprogateway.php', '<?php class PMProGateway { public $gateway; }');

define('ABSPATH', '/');
define('WP_CONTENT_DIR', $root);
define('PMPRO_DIR', $pmproDir);
$GLOBALS['hooks'] = [];
$GLOBALS['deactivated'] = [];
function add_action($h, $cb, $p = 10, $a = 1) { $GLOBALS['hooks'][$h][] = $cb; }
function add_filter($h, $cb, $p = 10, $a = 1) { $GLOBALS['hooks'][$h][] = $cb; }
function hooked($h, $cb) { return in_array($cb, $GLOBALS['hooks'][$h] ?? [], true); }
function get_option($k, $d = false) { return $d; }
function update_option($k, $v, $a = null) { return true; }
function plugin_basename($f) { return 'coinsnap-for-paid-memberships-pro/' . basename($f); }
function is_plugin_active($p) { return $p === 'paid-memberships-pro-dev/paid-memberships-pro.php'; }
function deactivate_plugins($p) { $GLOBALS['deactivated'][] = $p; }
function esc_html_e($s, $d = null) { echo $s; }

require dirname(__DIR__) . '/coinsnap-for-paid-memberships-pro.php';

ob_start();
coinsnappmpro_init();
$output = ob_get_clean();

$fail = 0;
function ok($c, $m) { global $fail; echo ($c ? 'PASS ' : 'FAIL ') . $m . "\n"; if (!$c) { $fail++; } }

ok($GLOBALS['deactivated'] === [], 'the plugin stays active when Paid Memberships Pro runs from another folder');
ok(class_exists('PMProGateway_coinsnap', false), 'the Coinsnap gateway class is loaded');
ok(hooked('init', ['PMProGateway_coinsnap', 'init']), 'the Coinsnap gateway is registered');
ok(!hooked('admin_notices', 'coinsnappmpro_dependency_notice'), 'no "requires Paid Memberships Pro" notice');
ok($output === '', 'nothing is printed while plugins load');

unlink($pmproDir . '/classes/gateways/class.pmprogateway.php');
rmdir($pmproDir . '/classes/gateways'); rmdir($pmproDir . '/classes'); rmdir($pmproDir); rmdir($root . '/plugins'); rmdir($root);

echo $fail ? "FAILED: $fail\n" : "ALL PASS\n";
exit($fail ? 1 : 0);
