<?php
/**
 * CSV export for products or movements.
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

$what = input( 'what', 'products' );

header( 'Content-Type: text/csv; charset=utf-8' );
header( 'Content-Disposition: attachment; filename="vizora-' . $what . '-' . gmdate( 'Y-m-d' ) . '.csv"' );

$out = fopen( 'php://output', 'w' );
fwrite( $out, "\xEF\xBB\xBF" ); // BOM so Excel opens Arabic correctly.

if ( 'movements' === $what ) {
	fputcsv( $out, array( 'التاريخ', 'الكود', 'الصنف', 'النوع', 'الكمية', 'السبب', 'ملاحظة' ) );
	$rows = $pdo->query( 'SELECT m.created_at, p.sku, p.name, m.kind, m.qty, m.reason, m.note FROM movements m JOIN products p ON p.id = m.product_id ORDER BY m.created_at DESC' )->fetchAll();
	foreach ( $rows as $r ) {
		fputcsv( $out, array( $r['created_at'], $r['sku'], $r['name'], 'in' === $r['kind'] ? 'توريد' : 'صرف', $r['qty'], $r['reason'], $r['note'] ) );
	}
} else {
	fputcsv( $out, array( 'الكود', 'الصنف', 'التصنيف', 'الوحدة', 'التكلفة', 'البيع', 'المتاح', 'حد الطلب', 'قيمة التكلفة' ) );
	$rows = $pdo->query( 'SELECT * FROM products ORDER BY name ASC' )->fetchAll();
	foreach ( $rows as $r ) {
		fputcsv( $out, array( $r['sku'], $r['name'], $r['category'], $r['unit'], $r['cost'], $r['price'], $r['qty'], $r['reorder'], (float) $r['cost'] * (int) $r['qty'] ) );
	}
}
fclose( $out );
exit;
