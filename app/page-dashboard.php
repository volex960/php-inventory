<?php
/**
 * Dashboard: totals, low stock, recent movements.
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

$totals = $pdo->query( 'SELECT COUNT(*) AS items, COALESCE(SUM(qty),0) AS units, COALESCE(SUM(qty * cost),0) AS cost_value, COALESCE(SUM(qty * price),0) AS sale_value FROM products' )->fetch();
$low    = $pdo->query( 'SELECT * FROM products WHERE qty <= reorder ORDER BY ( reorder - qty ) DESC, name ASC LIMIT 6' )->fetchAll();
$recent = $pdo->query( 'SELECT m.*, p.name, p.sku FROM movements m JOIN products p ON p.id = m.product_id ORDER BY m.created_at DESC, m.id DESC LIMIT 8' )->fetchAll();

view_head( 'لوحة المخزن', $user, 'dashboard' );
?>
<div class="page-head">
	<div>
		<h1>لوحة المخزن</h1>
		<p class="muted">صورة سريعة لما في المخزن الآن، وما يحتاج إعادة طلب.</p>
	</div>
	<div class="actions">
		<a class="btn" href="index.php?r=product">صنف جديد</a>
		<a class="btn ghost" href="index.php?r=movement">تسجيل حركة</a>
	</div>
</div>

<div class="cards">
	<div class="card"><span>أصناف مسجّلة</span><b><?php echo (int) $totals['items']; ?></b></div>
	<div class="card"><span>وحدات في المخزن</span><b><?php echo number_format( (float) $totals['units'] ); ?></b></div>
	<div class="card"><span>قيمة المخزن بسعر التكلفة</span><b><?php echo e( money( (float) $totals['cost_value'] ) ); ?></b></div>
	<div class="card"><span>القيمة بسعر البيع</span><b><?php echo e( money( (float) $totals['sale_value'] ) ); ?></b></div>
</div>

<section class="block">
	<h2>أصناف تحت حد الطلب</h2>
	<?php if ( ! $low ) : ?>
		<p class="muted">لا يوجد صنف تحت حد الطلب الآن.</p>
	<?php else : ?>
	<table>
		<thead><tr><th>الكود</th><th>الصنف</th><th>المتاح</th><th>حد الطلب</th><th>النقص</th><th></th></tr></thead>
		<tbody>
		<?php foreach ( $low as $p ) : ?>
			<tr>
				<td class="mono"><?php echo e( $p['sku'] ); ?></td>
				<td><?php echo e( $p['name'] ); ?></td>
				<td class="num <?php echo (int) $p['qty'] <= 0 ? 'zero' : 'warn'; ?>"><?php echo (int) $p['qty']; ?></td>
				<td class="num"><?php echo (int) $p['reorder']; ?></td>
				<td class="num"><?php echo max( 0, (int) $p['reorder'] - (int) $p['qty'] ); ?></td>
				<td><a href="index.php?r=movement&amp;product=<?php echo (int) $p['id']; ?>">توريد</a></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<?php endif; ?>
</section>

<section class="block">
	<h2>آخر الحركات</h2>
	<table>
		<thead><tr><th>التاريخ</th><th>الصنف</th><th>النوع</th><th>الكمية</th><th>السبب</th></tr></thead>
		<tbody>
		<?php foreach ( $recent as $m ) : ?>
			<tr>
				<td class="mono"><?php echo e( substr( $m['created_at'], 0, 10 ) ); ?></td>
				<td><?php echo e( $m['name'] ); ?> <span class="mono muted"><?php echo e( $m['sku'] ); ?></span></td>
				<td><span class="tag <?php echo 'in' === $m['kind'] ? 'in' : 'out'; ?>"><?php echo 'in' === $m['kind'] ? 'توريد' : 'صرف'; ?></span></td>
				<td class="num"><?php echo (int) $m['qty']; ?></td>
				<td class="muted"><?php echo e( $m['reason'] ); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</section>
<?php
view_foot();
