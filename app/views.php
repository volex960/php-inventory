<?php
/**
 * Page renderers. Plain PHP, no template engine.
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

/**
 * Open the HTML document and print the sidebar + top bar.
 *
 * @param string     $title  Page title.
 * @param array|null $user   Signed-in user.
 * @param string     $active Active nav key.
 */
function view_head( string $title, ?array $user, string $active = '' ): void {
	$nav = array(
		'dashboard' => array( 'لوحة المخزن', 'r=dashboard' ),
		'products'  => array( 'الأصناف', 'r=products' ),
		'movements' => array( 'الحركات', 'r=movements' ),
		'reports'   => array( 'التقارير', 'r=reports' ),
	);
	?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e( $title ); ?> — <?php echo e( VIZORA_APP_NAME ); ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
	<div class="wrap">
		<a class="brand" href="index.php?r=dashboard"><?php echo e( VIZORA_APP_NAME ); ?><span>إدارة مخزن بلا تعقيد</span></a>
		<?php if ( $user ) : ?>
		<div class="who">
			<span><?php echo e( $user['name'] ); ?></span>
			<a class="out" href="index.php?r=logout">خروج</a>
		</div>
		<?php endif; ?>
	</div>
</header>
<?php if ( $user ) : ?>
<nav class="tabs"><div class="wrap">
	<?php foreach ( $nav as $key => $item ) : ?>
	<a class="<?php echo $key === $active ? 'on' : ''; ?>" href="index.php?<?php echo e( $item[1] ); ?>"><?php echo e( $item[0] ); ?></a>
	<?php endforeach; ?>
</div></nav>
<?php endif; ?>
<main class="wrap main">
<?php
	$f = flash();
	if ( $f ) {
		printf( '<p class="flash %s">%s</p>', 'err' === $f[1] ? 'err' : 'ok', e( $f[0] ) );
	}
}

/**
 * Close the document.
 */
function view_foot(): void {
	?>
</main>
<footer class="foot"><div class="wrap">
	<span><?php echo e( VIZORA_APP_NAME ); ?> — سكربت PHP بلا إطار عمل.</span>
	<span>البيانات في ملف SQLite واحد.</span>
</div></footer>
</body>
</html>
<?php
}

/**
 * Login screen.
 *
 * @param string $error Error message.
 */
function view_login( string $error = '' ): void {
	?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>دخول — <?php echo e( VIZORA_APP_NAME ); ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-body">
<form class="login" method="post" action="index.php?r=login">
	<h1><?php echo e( VIZORA_APP_NAME ); ?></h1>
	<p class="sub">إدارة مخزن بلا تعقيد: أصناف، حركات، وتنبيهات نقص.</p>
	<?php if ( $error ) : ?>
	<p class="flash err"><?php echo e( $error ); ?></p>
	<?php endif; ?>
	<label>البريد الإلكتروني
		<input type="email" name="email" value="admin@demo.com" required>
	</label>
	<label>كلمة المرور
		<input type="password" name="password" value="" required>
	</label>
	<input type="hidden" name="csrf" value="<?php echo e( csrf_token() ); ?>">
	<button type="submit">دخول</button>
	<p class="hint">بيانات التجربة: <b>admin@demo.com</b> / <b>demo1234</b></p>
</form>
</body>
</html>
<?php
}
