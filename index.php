<?php
/**
 * VIZORA Inventory — front controller.
 *
 * Routes: dashboard, products, product, movement, movements, reports, export, login, logout.
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

require __DIR__ . '/config.php';
require __DIR__ . '/app/helpers.php';
require __DIR__ . '/app/db.php';
require __DIR__ . '/app/auth.php';
require __DIR__ . '/app/views.php';

vizora_session();

$pdo = vizora_db( VIZORA_DB_PATH );
if ( VIZORA_SEED_DEMO ) {
	vizora_seed( $pdo );
}

$route = input( 'r', 'dashboard' );
$user  = current_user( $pdo );

if ( 'login' === $route && 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
	if ( ! csrf_ok( input( 'csrf' ) ) ) {
		view_login( 'انتهت صلاحية النموذج، حاول مرة أخرى.' );
		exit;
	}
	if ( attempt_login( $pdo, input( 'email' ), (string) ( $_POST['password'] ?? '' ) ) ) {
		redirect( 'index.php?r=dashboard' );
	}
	view_login( 'البريد أو كلمة المرور غير صحيحة.' );
	exit;
}

if ( 'logout' === $route ) {
	logout();
	redirect( 'index.php?r=login' );
}

if ( ! $user ) {
	view_login();
	exit;
}

switch ( $route ) {
	case 'product':
		require __DIR__ . '/app/page-product.php';
		break;
	case 'movement':
		require __DIR__ . '/app/page-movement.php';
		break;
	case 'products':
		require __DIR__ . '/app/page-products.php';
		break;
	case 'movements':
		require __DIR__ . '/app/page-movements.php';
		break;
	case 'reports':
		require __DIR__ . '/app/page-reports.php';
		break;
	case 'export':
		require __DIR__ . '/app/page-export.php';
		break;
	default:
		require __DIR__ . '/app/page-dashboard.php';
}
