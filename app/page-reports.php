<?php
/**
 * Reports: stock value by category, low stock, movement totals.
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

$byCat = $pdo->query( 'SELECT category, COUNT(*) AS items, SUM(qty) AS units, SUM(qty * cost) AS cost_value, SUM(qty * price) AS sale_value FROM products GROUP BY category ORDER BY cost_value DESC' )->fetchAll();
$low   = $pdo->query( 'SELECT * FROM products WHERE qty <= reorder ORDER BY ( reorder - qty ) DESC' )->fetchAll();
$tot   = $pdo->query( "SELECT kind, COUNT(*) AS moves, SUM(qty) AS units FROM movements GROUP BY kind" )->fetchAll();
$totIn  = 0;
$totOut = 0;
foreach ( $tot as $t ) {
	if ( 'in' === $t['kind'] ) {
		$totIn = (int) $t['units'];
	} else {
		$totOut = (int) $t['units'];
	}
}

view_head( 'التقارير', $user, 'reports' );
?>
<div class="page-head">
	<div>
		<h1>التقارير</h1>
		<p class="muted">قيمة المخزن، النقص، وحركة الوحدات داخل وخارج المخزن.</p>
	</div>
	<a class="btn ghost" href="index.php?r=export&amp;what=products">تصدير الأصناف CSV</a>
</div>

<div class="cards">
	<div class="card"><span>وحدات موردة</span><b><?php echo number_format( $totIn ); ?></b></div>
	<div class="card"><span>وحدات مصروفة</span><b><?php echo number_format( $totOut ); ?></b></div>
	<div class="card"><span>أصناف تحت حد الطلب</span><b><?php echo count( $low ); ?></b></div>
</div>

<section class="block">
	<h2>القيمة حسب التصنيف</h2>
	<table>
		<thead><tr><th>التصنيف</th><th>الأصناف</th><th>الوحدات</th><th>قيمة التكلفة</th><th>قيمة البيع</th></tr></thead>
		<tbody>
		<?php foreach ( $byCat as $c ) : ?>
			<tr>
				<td><?php echo e( '' === $c['category'] ? 'بدون تصنيف' : $c['category'] ); ?></td>
				<td class="num"><?php echo (int) $c['items']; ?></td>
				<td class="num"><?php echo (int) $c['units']; ?></td>
				<td class="num"><?php echo e( money( (float) $c['cost_value'] ) ); ?></td>
				<td class="num"><?php echo e( money( (float) $c['sale_value'] ) ); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</section>

<section class="block">
	<h2>ما يحتاج إعادة طلب</h2>
	<?php if ( ! $low ) : ?>
		<p class="muted">لا شيء تحت حد الطلب الآن.</p>
	<?php else : ?>
	<table>
		<thead><tr><th>الكود</th><th>الصنف</th><th>المتاح</th><th>حد الطلب</th><th>اقتراح طلب</th></tr></thead>
		<tbody>
		<?php foreach ( $low as $p ) : ?>
			<tr>
				<td class="mono"><?php echo e( $p['sku'] ); ?></td>
				<td><?php echo e( $p['name'] ); ?></td>
				<td class="num warn"><?php echo (int) $p['qty']; ?></td>
				<td class="num"><?php echo (int) $p['reorder']; ?></td>
				<td class="num"><?php echo max( 0, (int) $p['reorder'] * 2 - (int) $p['qty'] ); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<?php endif; ?>
</section>
<?php
view_foot();
