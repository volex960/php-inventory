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
if ( VIZORA_SEED_DEMO || ( defined( 'VIZORA_DEMO_MODE' ) && VIZORA_DEMO_MODE ) ) {
	vizora_seed( $pdo );
}

$route = input( 'r', 'dashboard' );
$user  = current_user( $pdo );

// أول تشغيل: لا يوجد أي حساب بعد — شاشة إنشاء حساب الإدارة قبل أي شيء آخر.
if ( vizora_users_count( $pdo ) === 0 ) {
	$setup_error = '';
	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) && 'setup' === $route ) {
		if ( ! csrf_ok( input( 'csrf' ) ) ) {
			$setup_error = 'انتهت صلاحية النموذج، حاول مرة أخرى.';
		} else {
			$setup_email = trim( input( 'email' ) );
			$setup_name  = trim( input( 'name' ) );
			$setup_pass  = (string) ( $_POST['password'] ?? '' );
			$setup_pass2 = (string) ( $_POST['password_confirm'] ?? '' );
			if ( ! filter_var( $setup_email, FILTER_VALIDATE_EMAIL ) ) {
				$setup_error = 'اكتب بريداً إلكترونياً صحيحاً.';
			} elseif ( mb_strlen( $setup_pass ) < 8 ) {
				$setup_error = 'كلمة المرور 8 أحرف على الأقل.';
			} elseif ( $setup_pass !== $setup_pass2 ) {
				$setup_error = 'كلمتا المرور غير متطابقتين.';
			} elseif ( vizora_create_first_user( $pdo, $setup_email, $setup_pass, '' !== $setup_name ? $setup_name : 'مدير المخزن' ) ) {
				attempt_login( $pdo, $setup_email, $setup_pass );
				redirect( 'index.php?r=dashboard' );
			} else {
				$setup_error = 'تعذر إنشاء الحساب: يوجد حساب بالفعل.';
			}
		}
	}
	view_setup( $setup_error );
	exit;
}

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
