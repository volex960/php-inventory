<?php
/**
 * Record a stock movement (in or out).
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

$errs = array();
$pid  = input_int( 'product' );

if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
	if ( ! csrf_ok( input( 'csrf' ) ) ) {
		$errs[] = 'انتهت صلاحية النموذج، حاول مرة أخرى.';
	} else {
		$pid    = input_int( 'product' );
		$kind   = input( 'kind', 'in' );
		$qty    = input_int( 'qty' );
		$reason = input( 'reason' );
		if ( ! in_array( $kind, array( 'in', 'out' ), true ) ) {
			$errs[] = 'نوع الحركة غير صحيح.';
		}
		if ( $qty <= 0 ) {
			$errs[] = 'الكمية يجب أن تكون أكبر من صفر.';
		}
		$stmt = $pdo->prepare( 'SELECT * FROM products WHERE id = ?' );
		$stmt->execute( array( $pid ) );
		$product = $stmt->fetch();
		if ( ! $product ) {
			$errs[] = 'اختر صنفًا موجودًا.';
		} elseif ( 'out' === $kind && $qty > (int) $product['qty'] ) {
			$errs[] = 'الكمية المطلوبة أكبر من المتاح (' . (int) $product['qty'] . ').';
		}
		if ( ! $errs ) {
			$pdo->beginTransaction();
			$delta = 'in' === $kind ? $qty : -$qty;
			$pdo->prepare( 'UPDATE products SET qty = qty + ? WHERE id = ?' )->execute( array( $delta, $pid ) );
			$pdo->prepare( 'INSERT INTO movements ( product_id, kind, qty, reason, note, user_id, created_at ) VALUES ( ?, ?, ?, ?, ?, ?, ? )' )
				->execute( array( $pid, $kind, $qty, $reason, input( 'note' ), (int) $user['id'], gmdate( 'Y-m-d H:i:s' ) ) );
			$pdo->commit();
			flash( 'تم تسجيل الحركة وتحديث الكمية.' );
			redirect( 'index.php?r=movements' );
		}
	}
}

$products = $pdo->query( 'SELECT id, sku, name, qty FROM products ORDER BY name ASC' )->fetchAll();

view_head( 'تسجيل حركة', $user, 'movements' );
?>
<div class="page-head">
	<div>
		<h1>تسجيل حركة</h1>
		<p class="muted">توريد يزيد الكمية، وصرف ينقصها. الحركة تُسجَّل بتاريخها وتُحدِّث الصنف في نفس المعاملة.</p>
	</div>
	<a class="btn ghost" href="index.php?r=movements">سجل الحركات</a>
</div>

<?php foreach ( $errs as $err ) : ?>
	<p class="flash err"><?php echo e( $err ); ?></p>
<?php endforeach; ?>

<form class="form" method="post" action="index.php?r=movement">
	<input type="hidden" name="csrf" value="<?php echo e( csrf_token() ); ?>">
	<div class="frow full"><label>الصنف</label>
		<select name="product" required>
			<option value="">— اختر صنفًا —</option>
			<?php foreach ( $products as $p ) : ?>
			<option value="<?php echo (int) $p['id']; ?>" <?php echo $pid === (int) $p['id'] ? 'selected' : ''; ?>>
				<?php echo e( $p['name'] ); ?> — <?php echo e( $p['sku'] ); ?> (المتاح: <?php echo (int) $p['qty']; ?>)
			</option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="frow"><label>نوع الحركة</label>
		<select name="kind">
			<option value="in">توريد (زيادة)</option>
			<option value="out">صرف (نقص)</option>
		</select>
	</div>
	<div class="frow"><label>الكمية</label><input name="qty" type="number" min="1" value="1" required></div>
	<div class="frow"><label>السبب</label><input name="reason" placeholder="توريد / صرف / جرد" value="توريد"></div>
	<div class="frow"><label>ملاحظة</label><input name="note" placeholder="رقم فاتورة أو اسم القسم (اختياري)"></div>
	<div class="frow full"><button class="btn" type="submit">تسجيل</button></div>
</form>
<?php
view_foot();
