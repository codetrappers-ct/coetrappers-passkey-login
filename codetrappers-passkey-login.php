<?php
/**
 * Plugin Name: Codetrappers Passkey Login
 * Description: Starter plugin for passwordless WordPress login with passkey-oriented hooks and settings.
 * Version: 0.1.0
 * Author: Codetrappers
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: codetrappers-passkey-login
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COETRAPPERS_PASSKEY_LOGIN_VERSION', '0.1.0' );
define( 'COETRAPPERS_PASSKEY_LOGIN_FILE', __FILE__ );
define( 'COETRAPPERS_PASSKEY_LOGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'COETRAPPERS_PASSKEY_LOGIN_URL', plugin_dir_url( __FILE__ ) );

require_once COETRAPPERS_PASSKEY_LOGIN_PATH . 'includes/class-codetrappers-passkey-login.php';

function codetrappers_passkey_login_bootstrap() {
	$plugin = new \Codetrappers\CodetrappersPasskeyLogin\CodetrappersPasskeyLoginPlugin();
	$plugin->boot();
}

codetrappers_passkey_login_bootstrap();
