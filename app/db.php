<?php
/**
 * Database connection, schema and demo seed.
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

/**
 * Open the SQLite database and create the schema on first run.
 *
 * @param string $path Database file path.
 * @return PDO
 */
function vizora_db( string $path ): PDO {
	$dir = dirname( $path );
	if ( ! is_dir( $dir ) ) {
		mkdir( $dir, 0775, true );
	}
	$new = ! file_exists( $path ) || 0 === filesize( $path );
	$pdo = new PDO( 'sqlite:' . $path );
	$pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
	$pdo->setAttribute( PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC );
	$pdo->exec( 'PRAGMA foreign_keys = ON' );

	if ( $new ) {
		vizora_schema( $pdo );
	}
	return $pdo;
}

/**
 * Create tables.
 *
 * @param PDO $pdo Connection.
 */
function vizora_schema( PDO $pdo ): void {
	$pdo->exec(
		'CREATE TABLE IF NOT EXISTS users (
			id INTEGER PRIMARY KEY AUTOINCREMENT,
			email TEXT NOT NULL UNIQUE,
			pass_hash TEXT NOT NULL,
			name TEXT NOT NULL,
			created_at TEXT NOT NULL
		);
		CREATE TABLE IF NOT EXISTS products (
			id INTEGER PRIMARY KEY AUTOINCREMENT,
			sku TEXT NOT NULL UNIQUE,
			name TEXT NOT NULL,
			category TEXT NOT NULL DEFAULT "",
			unit TEXT NOT NULL DEFAULT "قطعة",
			cost REAL NOT NULL DEFAULT 0,
			price REAL NOT NULL DEFAULT 0,
			qty INTEGER NOT NULL DEFAULT 0,
			reorder INTEGER NOT NULL DEFAULT 0,
			created_at TEXT NOT NULL
		);
		CREATE TABLE IF NOT EXISTS movements (
			id INTEGER PRIMARY KEY AUTOINCREMENT,
			product_id INTEGER NOT NULL REFERENCES products( id ) ON DELETE CASCADE,
			kind TEXT NOT NULL,
			qty INTEGER NOT NULL,
			reason TEXT NOT NULL DEFAULT "",
			note TEXT NOT NULL DEFAULT "",
			user_id INTEGER,
			created_at TEXT NOT NULL
		);
		CREATE INDEX IF NOT EXISTS movements_product ON movements( product_id );'
	);
}

/**
 * Insert the demo dataset once.
 *
 * @param PDO $pdo Connection.
 */
function vizora_seed( PDO $pdo ): void {
	$count = (int) $pdo->query( 'SELECT COUNT(*) FROM products' )->fetchColumn();
	if ( $count > 0 ) {
		return;
	}
	$now   = gmdate( 'Y-m-d H:i:s' );
	$admin = $pdo->prepare( 'INSERT INTO users ( email, pass_hash, name, created_at ) VALUES ( ?, ?, ?, ? )' );
	$admin->execute( array( 'admin@demo.com', password_hash( 'demo1234', PASSWORD_DEFAULT ), 'مدير المخزن (ديمو)', $now ) );

	$products = array(
		array( 'SKU-1001', 'كرتونة ورق A4', 'ورق', 'كرتونة', 240, 310, 42, 15 ),
		array( 'SKU-1002', 'حبر طابعة أسود', 'أحبار', 'خرطوشة', 480, 620, 8, 10 ),
		array( 'SKU-1003', 'دباسة مكتبية', 'أدوات مكتبية', 'قطعة', 35, 55, 120, 30 ),
		array( 'SKU-1004', 'ملف أرشيف مقوى', 'أدوات مكتبية', 'قطعة', 18, 30, 9, 25 ),
		array( 'SKU-1005', 'شريط لاصق عريض', 'أدوات مكتبية', 'قطعة', 12, 22, 210, 40 ),
		array( 'SKU-1006', 'ورق تصوير A3', 'ورق', 'رزمة', 320, 410, 0, 8 ),
	);
	$ins = $pdo->prepare( 'INSERT INTO products ( sku, name, category, unit, cost, price, qty, reorder, created_at ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ? )' );
	foreach ( $products as $p ) {
		$ins->execute( array_merge( $p, array( $now ) ) );
	}

	$moves = array(
		array( 1, 'in', 60, 'توريد', 'فاتورة مورد 4412', '-9 days' ),
		array( 1, 'out', 18, 'صرف', 'طلب قسم التصوير', '-6 days' ),
		array( 2, 'in', 12, 'توريد', 'فاتورة مورد 4501', '-5 days' ),
		array( 2, 'out', 4, 'صرف', 'استبدال خرطوشة', '-2 days' ),
		array( 4, 'out', 16, 'صرف', 'أرشيف الإدارة', '-3 days' ),
		array( 6, 'out', 5, 'صرف', 'مطبعة خارجية', '-1 days' ),
		array( 3, 'in', 120, 'توريد', 'فاتورة مورد 4488', '-8 days' ),
		array( 5, 'in', 210, 'توريد', 'فاتورة مورد 4490', '-7 days' ),
	);
	$mv = $pdo->prepare( 'INSERT INTO movements ( product_id, kind, qty, reason, note, user_id, created_at ) VALUES ( ?, ?, ?, ?, ?, 1, ? )' );
	foreach ( $moves as $m ) {
		$mv->execute( array( $m[0], $m[1], $m[2], $m[3], $m[4], gmdate( 'Y-m-d H:i:s', strtotime( $m[5] ) ) ) );
	}
}
