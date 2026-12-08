<?php
/**
 * Demo entry point: runs the real app with a request injected by the browser harness.
 *
 * @package vizora-inventory
 */

define( 'VIZORA_DEMO_MODE', true ); // بيانات العرض تُزرع هنا فقط.

$req = json_decode( (string) file_get_contents( '/app/_req.json' ), true );
$req = is_array( $req ) ? $req : array();

$_GET     = isset( $req['get'] ) && is_array( $req['get'] ) ? $req['get'] : array();
$_POST    = isset( $req['post'] ) && is_array( $req['post'] ) ? $req['post'] : array();
$method   = isset( $req['method'] ) ? (string) $req['method'] : 'GET';
$_SERVER['REQUEST_METHOD'] = 'POST' === $method ? 'POST' : 'GET';
$_SERVER['HTTPS']          = '';

if ( PHP_SESSION_NONE === session_status() ) {
	session_start();
}

// The demo opens already signed in as the demo admin, except on the login screen.
if ( 'login' !== ( $_GET['r'] ?? '' ) && empty( $_SESSION['uid'] ) ) {
	$_SESSION['uid'] = 1;
}
if ( empty( $_SESSION['csrf'] ) ) {
	$_SESSION['csrf'] = 'demo-csrf-token';
}

require '/app/index.php';
