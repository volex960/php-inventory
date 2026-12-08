<?php
/**
 * Session authentication for the single admin account.
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

/**
 * Start the session with safe cookie flags.
 */
function vizora_session(): void {
	if ( PHP_SESSION_ACTIVE === session_status() ) {
		return;
	}
	session_set_cookie_params(
		array(
			'httponly' => true,
			'samesite' => 'Lax',
			'secure'   => ! empty( $_SERVER['HTTPS'] ),
		)
	);
	session_start();
}

/**
 * The signed-in user, or null.
 *
 * @param PDO $pdo Connection.
 * @return array|null
 */
function current_user( PDO $pdo ): ?array {
	if ( empty( $_SESSION['uid'] ) ) {
		return null;
	}
	$stmt = $pdo->prepare( 'SELECT id, email, name FROM users WHERE id = ?' );
	$stmt->execute( array( (int) $_SESSION['uid'] ) );
	$user = $stmt->fetch();
	return $user ?: null;
}

/**
 * Try to sign in.
 *
 * @param PDO    $pdo      Connection.
 * @param string $email    Email.
 * @param string $password Plain password.
 * @return bool
 */
function attempt_login( PDO $pdo, string $email, string $password ): bool {
	$stmt = $pdo->prepare( 'SELECT id, pass_hash FROM users WHERE email = ?' );
	$stmt->execute( array( $email ) );
	$row = $stmt->fetch();
	if ( ! $row || ! password_verify( $password, $row['pass_hash'] ) ) {
		return false;
	}
	session_regenerate_id( true );
	$_SESSION['uid'] = (int) $row['id'];
	return true;
}

/**
 * Sign out.
 */
function logout(): void {
	$_SESSION = array();
	session_destroy();
}

/**
 * عدد حسابات الإدارة الموجودة.
 *
 * @param PDO $pdo Connection.
 * @return int
 */
function vizora_users_count( PDO $pdo ): int {
	try {
		return (int) $pdo->query( 'SELECT COUNT(*) FROM users' )->fetchColumn();
	} catch ( Throwable $e ) {
		return 0;
	}
}

/**
 * ينشئ أول حساب إدارة فقط، ويرفض لو كان هناك حساب موجود.
 *
 * @param PDO    $pdo      Connection.
 * @param string $email    Email.
 * @param string $password Plain password.
 * @param string $name     Display name.
 * @return bool
 */
function vizora_create_first_user( PDO $pdo, string $email, string $password, string $name ): bool {
	if ( vizora_users_count( $pdo ) > 0 ) {
		return false;
	}
	$stmt = $pdo->prepare( 'INSERT INTO users ( email, pass_hash, name, created_at ) VALUES ( ?, ?, ?, ? )' );
	$stmt->execute( array( $email, password_hash( $password, PASSWORD_DEFAULT ), $name, gmdate( 'Y-m-d H:i:s' ) ) );
	return true;
}
