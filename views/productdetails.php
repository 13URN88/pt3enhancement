<?php
/** @var array $product */
ob_start();
$image = $product['fld_product_image'] ?? '';
$fields = [
    'Product ID' => $product['fld_product_num'],
    'Price' => 'RM ' . number_format((float) $product['fld_product_price'], 2),
    'Brand' => $product['fld_product_brand'],
    'Warranty' => $product['fld_product_warranty_period'] ?? '',
    'Compatibility' => $product['fld_product_compatibility'],
    'Quantity' => $product['fld_product_quantity'],
];
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2><?= htmlspecialchars($product['fld_product_name']) ?></h2>

        <?php if ($image !== ''): ?>
            <img src="<?= BASE_URL ?>images/<?= rawurlencode($image) ?>"
                 alt="<?= htmlspecialchars($product['fld_product_name']) ?>"
                 class="img-fluid rounded mb-3" style="max-height: 320px;">
        <?php else: ?>
            <p class="text-muted">No image available.</p>
        <?php endif; ?>

        <dl>
            <?php foreach ($fields as $label => $value): ?>
                <dt><?= htmlspecialchars($label) ?></dt>
                <dd><?= htmlspecialchars((string) $value) ?></dd>
            <?php endforeach; ?>
        </dl>

        <a href="<?= BASE_URL ?>productcontroller" class="btn btn-secondary">Back to Products</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';