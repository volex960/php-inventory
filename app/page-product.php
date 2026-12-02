<?php
/**
 * Create or edit a product.
 *
 * @package vizora-inventory
 */

declare( strict_types = 1 );

$id   = input_int( 'id' );
$row  = array( 'sku' => '', 'name' => '', 'category' => '', 'unit' => 'قطعة', 'cost' => 0, 'price' => 0, 'qty' => 0, 'reorder' => 0 );
$errs = array();

if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
	if ( ! csrf_ok( input( 'csrf' ) ) ) {
		$errs[] = 'انتهت صلاحية النموذج، حاول مرة أخرى.';
	} else {
		$row = array(
			'sku'      => input( 'sku' ),
			'name'     => input( 'name' ),
			'category' => input( 'category' ),
			'unit'     => input( 'unit', 'قطعة' ),
			'cost'     => input_float( 'cost' ),
			'price'    => input_float( 'price' ),
			'qty'      => input_int( 'qty' ),
			'reorder'  => input_int( 'reorder' ),
		);
		if ( '' === $row['sku'] ) {
			$errs[] = 'كود الصنف مطلوب.';
		}
		if ( '' === $row['name'] ) {
			$errs[] = 'اسم الصنف مطلوب.';
		}
		if ( $row['cost'] < 0 || $row['price'] < 0 || $row['qty'] < 0 || $row['reorder'] < 0 ) {
			$errs[] = 'الأرقام لا تكون سالبة.';
		}
		if ( ! $errs ) {
			try {
				if ( $id > 0 ) {
					$stmt = $pdo->prepare( 'UPDATE products SET sku = ?, name = ?, category = ?, unit = ?, cost = ?, price = ?, qty = ?, reorder = ? WHERE id = ?' );
					$stmt->execute( array( $row['sku'], $row['name'], $row['category'], $row['unit'], $row['cost'], $row['price'], $row['qty'], $row['reorder'], $id ) );
					flash( 'تم تحديث الصنف.' );
				} else {
					$stmt = $pdo->prepare( 'INSERT INTO products ( sku, name, category, unit, cost, price, qty, reorder, created_at ) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ? )' );
					$stmt->execute( array( $row['sku'], $row['name'], $row['category'], $row['unit'], $row['cost'], $row['price'], $row['qty'], $row['reorder'], gmdate( 'Y-m-d H:i:s' ) ) );
					flash( 'تمت إضافة الصنف.' );
				}
				redirect( 'index.php?r=products' );
			} catch ( PDOException $ex ) {
				$errs[] = 'الكود مستخدم بالفعل لصنف آخر.';
			}
		}
	}
} elseif ( $id > 0 ) {
	$stmt = $pdo->prepare( 'SELECT * FROM products WHERE id = ?' );
	$stmt->execute( array( $id ) );
	$found = $stmt->fetch();
	if ( ! $found ) {
		flash( 'الصنف غير موجود.', 'err' );
		redirect( 'index.php?r=products' );
	}
	$row = $found;
}

view_head( $id > 0 ? 'تعديل صنف' : 'صنف جديد', $user, 'products' );
?>
<div class="page-head">
	<div>
		<h1><?php echo $id > 0 ? 'تعديل صنف' : 'صنف جديد'; ?></h1>
		<p class="muted">الكمية هنا تُعدَّل مباشرة عند الجرد. للحركات اليومية استخدم شاشة الحركة.</p>
	</div>
	<a class="btn ghost" href="index.php?r=products">رجوع</a>
</div>

<?php foreach ( $errs as $err ) : ?>
	<p class="flash err"><?php echo e( $err ); ?></p>
<?php endforeach; ?>

<form class="form" method="post" action="index.php?r=product<?php echo $id > 0 ? '&amp;id=' . (int) $id : ''; ?>">
	<input type="hidden" name="csrf" value="<?php echo e( csrf_token() ); ?>">
	<div class="frow"><label>كود الصنف</label><input name="sku" value="<?php echo e( $row['sku'] ); ?>" required></div>
	<div class="frow"><label>اسم الصنف</label><input name="name" value="<?php echo e( $row['name'] ); ?>" required></div>
	<div class="frow"><label>التصنيف</label><input name="category" value="<?php echo e( $row['category'] ); ?>"></div>
	<div class="frow"><label>الوحدة</label><input name="unit" value="<?php echo e( $row['unit'] ); ?>"></div>
	<div class="frow"><label>سعر التكلفة</label><input name="cost" type="number" step="0.01" min="0" value="<?php echo e( $row['cost'] ); ?>"></div>
	<div class="frow"><label>سعر البيع</label><input name="price" type="number" step="0.01" min="0" value="<?php echo e( $row['price'] ); ?>"></div>
	<div class="frow"><label>الكمية المتاحة</label><input name="qty" type="number" min="0" value="<?php echo e( $row['qty'] ); ?>"></div>
	<div class="frow"><label>حد الطلب</label><input name="reorder" type="number" min="0" value="<?php echo e( $row['reorder'] ); ?>"></div>
	<div class="frow full"><button class="btn" type="submit">حفظ</button></div>
</form>
<?php
view_foot();
