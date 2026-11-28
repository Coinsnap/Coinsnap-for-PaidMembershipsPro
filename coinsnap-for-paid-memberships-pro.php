<?php
/*
 * Plugin Name:     Bitcoin payment for Paid Memberships Pro
 * Plugin URI:      https://coinsnap.io/wp-add-ons/paid-memberships-pro/
 * Description:     With this Bitcoin payment plugin for Paid Memberships Pro you can now charge for your memberships in Bitcoin!
 * Version:         1.1.0
 * Author:          Coinsnap
 * Author URI:      https://coinsnap.io/
 * Text Domain:     coinsnap-for-paid-memberships-pro
 * Domain Path:     /languages
 * Requires PHP:    7.4
 * Tested up to:    6.9
 * Requires at least: 5.2
 * PMPro tested up to: 3.7.1
 * License:         GPL2
 * License URI:     https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Network:         true
 */ 

if (!defined( 'ABSPATH' )){ exit;}
if(!defined('COINSNAPPMPRO_PLUGIN_PHP_VERSION')){define( 'COINSNAPPMPRO_PLUGIN_PHP_VERSION', '7.4' );}
if(!defined('COINSNAPPMPRO_PLUGIN_VERSION')){define( 'COINSNAPPMPRO_PLUGIN_VERSION', '1.1.0' );}
if(!defined('COINSNAPPMPRO_REFERRAL_CODE')){define( 'COINSNAPPMPRO_REFERRAL_CODE', 'D12876' );}
if(!defined('COINSNAP_SERVER_URL')){define( 'COINSNAP_SERVER_URL', 'https://app.coinsnap.io' );}
if(!defined('COINSNAP_API_PATH')){define( 'COINSNAP_API_PATH', '/api/v1/');}
if(!defined('COINSNAP_SERVER_PATH')){define( 'COINSNAP_SERVER_PATH', 'stores' );}
if(!defined('COINSNAP_CURRENCIES')){define( 'COINSNAP_CURRENCIES', array("EUR","USD","SATS","BTC","CAD","JPY","GBP","CHF","RUB") );}

if (!function_exists('is_plugin_active')) {
    include_once(ABSPATH . 'wp-admin/includes/plugin.php');
}

// When invoice records started: webhooks for older orders without one are accepted only shortly after.
add_action('init', function () {
    if (!get_option('coinsnappmpro_records_since')) {
        update_option('coinsnappmpro_records_since', time(), true);
    }
});
require_once(dirname(__FILE__) . "/library/loader.php");
require_once(dirname(__FILE__) . "/includes/BtcpayKey.php");
require_once(dirname(__FILE__) . "/includes/Signature.php");
require_once(dirname(__FILE__) . "/includes/InvoiceDecision.php");
require_once(dirname(__FILE__) . "/includes/WebhookHandler.php");

// Paid Memberships Pro's own folder. It is not always "paid-memberships-pro": a download from GitHub unpacks under another name.
function coinsnappmpro_pmpro_dir(){
    return defined('PMPRO_DIR') ? PMPRO_DIR : '';
}

function coinsnappmpro_dependency_check(){
    if (coinsnappmpro_pmpro_dir() === '') {
        add_action('admin_notices', 'coinsnappmpro_dependency_notice');
        deactivate_plugins(plugin_basename(__FILE__));
        // Without this WordPress prints "Plugin activated." next to the notice.
        unset($_GET['activate']);
    }
}


function coinsnappmpro_dependency_notice(){?>
    <div class="notice notice-error">
        <p><?php esc_html_e('Bitcoin payment for Paid Memberships Pro was deactivated: it needs the Paid Memberships Pro plugin, installed and active. Paid Memberships Pro is not in the WordPress.org plugin directory; download it from paidmembershipspro.com, activate it, then activate this plugin again.','coinsnap-for-paid-memberships-pro'); ?></p>
    </div>
    <?php
}

function coinsnappmpro_gateway_notice(){?>
    <div class="notice notice-error">
        <p><?php echo esc_html_e("Paid Memberships Pro plugin gateway isn't loaded",'coinsnap-for-paid-memberships-pro'); ?></p>
    </div>
    <?php
}

add_action('init', function() {
    
// Setting up and handling custom endpoint for api key redirect from BTCPay Server.
    add_rewrite_endpoint('coinsnap-for-paid-memberships-pro-btcpay-settings-callback', EP_ROOT);
});

// To be able to use the endpoint without appended url segments we need to do this.
add_filter('request', function($vars) {
    if (isset($vars['coinsnap-for-paid-memberships-pro-btcpay-settings-callback'])) {
        $vars['coinsnap-for-paid-memberships-pro-btcpay-settings-callback'] = true;
    }
    return $vars;
});



add_action('plugins_loaded', 'coinsnappmpro_init');

function coinsnappmpro_init(){
    
    $gatewayFile = coinsnappmpro_pmpro_dir() . '/classes/gateways/class.pmprogateway.php';
    if(coinsnappmpro_pmpro_dir() === '' || !file_exists($gatewayFile)){
        coinsnappmpro_dependency_check();
        // Shown with the admin notices. Printed here, it landed before the page and its headers, also for visitors.
        if (!has_action('admin_notices', 'coinsnappmpro_dependency_notice')) {
            add_action('admin_notices', 'coinsnappmpro_dependency_notice');
        }
        return;
    }
    
    coinsnappmpro_dependency_check();
    
    require_once $gatewayFile;
    require_once(dirname(__FILE__) . "/coinsnap-for-pmpro-class.php");
    new PMProGateway_coinsnap();
    
    if (!class_exists('PMProGateway')) {
        
        add_action('admin_notices', 'coinsnappmpro_dependency_notice');
        return;
    }    
    
    add_action('init', array('PMProGateway_coinsnap', 'init'));
    add_action('init', array('PMProGateway_coinsnap', 'coinsnappmpro_processWebhook'));
    add_filter('plugin_action_links', array('PMProGateway_coinsnap', 'plugin_action_links'), 10, 2 );    
}

                                                                           