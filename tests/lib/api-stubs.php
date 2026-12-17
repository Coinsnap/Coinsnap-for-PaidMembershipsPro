<?php
// Minimal WordPress / Paid Memberships Pro stubs and a fake HTTP API that answers the webhook and invoice
// calls the way the real Coinsnap backend does. Included by the standalone tests; not a test itself.
if (PHP_SAPI !== 'cli') { exit; }
error_reporting(E_ALL & ~E_DEPRECATED);
define('ABSPATH', '/');
define('COINSNAP_SERVER_URL', 'https://app.coinsnap.io');
define('COINSNAP_SERVER_PATH', 'stores');
define('COINSNAP_API_PATH', '/api/v1/');
define('COINSNAPPMPRO_REFERRAL_CODE', 'TEST');
define('COINSNAPPMPRO_PLUGIN_VERSION', 'test');
$GLOBALS['t_options'] = ['pmpro_coinsnap_provider' => 'coinsnap', 'pmpro_coinsnap_store_id' => 'store1', 'pmpro_coinsnap_api_key' => 'SECRETAPIKEY'];
$GLOBALS['t_webhooks'] = [];     // webhooks on the server
$GLOBALS['t_list'] = null;       // [status, body] overrides the answer to the list call
$GLOBALS['t_create'] = null;     // [status, body] overrides the answer to the create call
$GLOBALS['t_invoice'] = null;    // [status, body] overrides the answer to the create-invoice call
$GLOBALS['t_posts'] = 0;
// The library reads the host with wp_parse_url() (Plugin Check asks for it instead of parse_url()).
if (!function_exists('wp_parse_url')) { function wp_parse_url($url, $component = -1) { return parse_url($url, $component); } }
function add_action(...$a) {}
function add_filter(...$a) {}
function is_admin() { return true; }
function __($s, $d = null) { return $s; }
function esc_html__($s, $d = null) { return $s; }
function esc_html($s) { return htmlspecialchars((string) $s, ENT_QUOTES); }
function wp_specialchars_decode($s, $q = ENT_NOQUOTES) { return htmlspecialchars_decode((string) $s, $q); }
function wp_strip_all_tags($s) { return trim(strip_tags((string) $s)); }
function esc_url($s) { return $s; }
function esc_url_raw($s) { return $s; }
function add_query_arg($args, $url) { return $url . '?' . http_build_query($args); }
function home_url($p = '') { return 'https://shop.test/' . $p; }
function site_url() { return 'https://shop.test'; }
function get_option($k, $d = false) { return $GLOBALS['t_options'][$k] ?? $d; }
function update_option($k, $v, $a = null) { $GLOBALS['t_options'][$k] = $v; return true; }
function pmpro_getOption($k) { return $GLOBALS['t_options']['pmpro_' . $k] ?? ''; }
function pmpro_getGateway() { return 'coinsnap'; }
function wp_json_encode($v, $f = 0) { return json_encode($v, $f); }
function is_wp_error($v) { return false; }
function wp_verify_nonce($n, $a) { return true; }
function current_user_can($c) { return true; }
class T_Headers { public function getAll() { return []; } }
function wp_remote_retrieve_headers($r) { return new T_Headers(); }
function wp_remote_request($url, $args) {
    $json = function ($v, $code = 200) { return ['response' => ['code' => $code], 'body' => json_encode($v)]; };
    $m = $args['method'];
    if ($m === 'GET' && substr($url, -14) === '/stores/store1') { return $json(['storeId' => 'store1', 'name' => 'Test store']); }
    if ($m === 'GET' && substr($url, -9) === '/webhooks') {
        if ($GLOBALS['t_list'] !== null) { return $json($GLOBALS['t_list'][1], $GLOBALS['t_list'][0]); }
        return $GLOBALS['t_webhooks'] ? $json(array_values($GLOBALS['t_webhooks'])) : $json(['message' => 'No webhooks found.'], 400);
    }
    if ($m === 'GET' && preg_match('#/webhooks/(\w+)$#', $url, $mm)) {
        return isset($GLOBALS['t_webhooks'][$mm[1]]) ? $json($GLOBALS['t_webhooks'][$mm[1]]) : $json(['message' => "Webhook doesn't exist"], 400);
    }
    if ($m === 'DELETE' && preg_match('#/webhooks/(\w+)$#', $url, $mm)) {
        if (!isset($GLOBALS['t_webhooks'][$mm[1]])) { return $json(['errors' => [['message' => 'Webhook not found.']]], 404); }
        unset($GLOBALS['t_webhooks'][$mm[1]]);
        return ['response' => ['code' => 204], 'body' => ''];
    }
    if ($m === 'POST' && substr($url, -9) === '/webhooks') {
        $GLOBALS['t_posts']++;
        if ($GLOBALS['t_create'] !== null) { return $json($GLOBALS['t_create'][1], $GLOBALS['t_create'][0]); }
        $body = json_decode($args['body'], true);
        $GLOBALS['t_webhooks']['7'] = ['id' => '7', 'enabled' => 1, 'url' => $body['url'], 'events' => ['New']];
        return $json(['id' => '7', 'secret' => 'whsecret', 'url' => $body['url'], 'events' => ['New']]);
    }
    if ($m === 'POST' && substr($url, -9) === '/invoices') {
        if ($GLOBALS['t_invoice'] !== null) { return $json($GLOBALS['t_invoice'][1], $GLOBALS['t_invoice'][0]); }
        return $json(['id' => 'inv1', 'checkoutLink' => 'https://app.coinsnap.io/i/inv1']);
    }
    return ['response' => ['code' => 404], 'body' => '{}'];
}
class PMProGateway { public $gateway; }
require dirname(__DIR__, 2) . '/library/loader.php';
require dirname(__DIR__, 2) . '/coinsnap-for-pmpro-class.php';
