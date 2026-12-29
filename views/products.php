<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your products</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
 
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($aproduct) ? 'Edit Product' : 'Product Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a product</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>
         
        <hr>
 
      <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" id="product-form" class="needs-validation" novalidate>
            <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num" value="<?= htmlspecialchars($originalProductNum ?? $aproduct['fld_product_num']) ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_num" id="pid" type="text" class="form-control" placeholder="Enter Product ID" value="<?= htmlspecialchars($aproduct['fld_product_num'] ?? '') ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Product ID.
                    </div>

                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name" value="<?= htmlspecialchars($aproduct['fld_product_name'] ?? '') ?>" required>
                    <div class="invalid-feedback">Please enter the product name.</div>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Price (RM) <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price" value="<?= htmlspecialchars((string) ($aproduct['fld_product_price'] ?? '')) ?>" required min="0" step="0.01">
                    <div class="invalid-feedback">Please enter a valid price (0 or more).</div>
                </div>
                <div class="col-md-3">
                    <label for="brand" class="form-label">Brand <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $brands = ['Axial', 'HPI Racing', 'Kyosho', 'Losi', 'Mugen Seiki', 'Nissan', 'Tamiya', 'Traxxas'];
                    $selectedBrand = $aproduct['fld_product_brand'] ?? '';
                    if ($selectedBrand !== '' && !in_array($selectedBrand, $brands, true)) {
                        $brands[] = $selectedBrand;
                    }
                    ?>
                    <select name="product_brand" id="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand) ?>" <?= $selectedBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div class="invalid-feedback">
                         Please select a brand for this product.
                    </div>            
                </div>
 
                <div class="col-md-3">
                    <label for="warranty" class="form-label">Warranty Period <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php $selectedWarranty = $aproduct['fld_product_warranty_period'] ?? ''; ?>
                    <select name="warranty_period" id="warranty" class="form-select" required>
                        <option value="">Select Warranty</option>
                        <?php foreach (['No Warranty', '3 Months', '6 Months', '12 Months', '24 Months'] as $warranty): ?>
                            <option value="<?= htmlspecialchars($warranty) ?>" <?= $selectedWarranty === $warranty ? 'selected' : '' ?>><?= htmlspecialchars($warranty) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Please select a warranty period.</div>
                </div>
                <div class="col-md-3">
                    <label for="compatibility" class="form-label">Vehicle Compatibility <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php $selectedCompatibility = $aproduct['fld_product_compatibility'] ?? ''; ?>
                    <select name="compatibility" id="compatibility" class="form-select" required>
                        <option value="">Select Compatibility</option>
                        <?php foreach (['On-Road', 'Off-Road', 'Drift', 'Crawler', 'Monster Truck'] as $compatibility): ?>
                            <option value="<?= htmlspecialchars($compatibility) ?>" <?= $selectedCompatibility === $compatibility ? 'selected' : '' ?>><?= htmlspecialchars($compatibility) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Please select a vehicle compatibility option.</div>
                </div>
                 
                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity" value="<?= htmlspecialchars((string) ($aproduct['fld_product_quantity'] ?? '')) ?>" required min="0">
                    <div class="invalid-feedback">Please enter a quantity (0 or more).</div>
                </div>
                <div class="col-md-3">
                    <label for="product_image" class="form-label">Image</label>
                    <input name="product_image" id="product_image" type="text" class="form-control" placeholder="Enter image filename" value="<?= htmlspecialchars($aproduct['fld_product_image'] ?? '') ?>">
                </div>
            </div>
             
            <hr class="mt-4 mb-3">
             
            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>
        </form>

        
    </div>
</div>

products 
<div class="card shadow-sm">
    <div class="card-body">
  
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($products ?? []) ?> items</span>
            </div>
        </div>
 
        <hr>
 
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                     <?php if (!empty($products)): ?>
      <?php foreach ($products as $product): ?>
          <tr>
              <td><?php echo htmlspecialchars($product['fld_product_num']); ?></td>
              <td><?php echo htmlspecialchars($product['fld_product_name']); ?></td>
              <td>RM <?= number_format((float) $product['fld_product_price'], 2) ?></td>
              <td><?php echo htmlspecialchars($product['fld_product_brand']); ?></td>
              <td>
                  <a href="<?= BASE_URL ?>productcontroller/edit/<?= rawurlencode($product['fld_product_num']) ?>" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                 <a href="#" class="btn btn-sm btn-info text-white"
                        data-bs-toggle="modal"
                        data-bs-target="#imageModal"
                        data-image="<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>"
                        data-product="<?= htmlspecialchars($product['fld_product_num'] . ' - ' . $product['fld_product_name']) ?>">
                     <i class="bi bi-image"></i>
                 </a>
                  <a href="<?= BASE_URL ?>productcontroller/delete/<?= rawurlencode($product['fld_product_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?');">
                      <i class="bi bi-trash"></i>
                  </a>
              </td>
          </tr>
      <?php endforeach; ?>
  <?php else: ?>
      <tr>
          <td colspan="5" class="text-center">No products found</td>
      </tr>
  <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Product image" class="img-fluid rounded">
                <p id="modalNoImage" class="text-muted d-none mt-3">No image available for this product.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageModal = document.getElementById('imageModal');
    if (!imageModal) return;

    imageModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const imageFile = button.getAttribute('data-image');
        const productLabel = button.getAttribute('data-product');

        const modalImage = document.getElementById('modalImage');
        const modalNoImage = document.getElementById('modalNoImage');
        const modalTitle = document.getElementById('imageModalLabel');

        modalTitle.textContent = productLabel || 'Product Image';

        if (imageFile && imageFile.trim() !== '') {
            modalImage.src = '<?= BASE_URL ?>images/' + imageFile;
            modalImage.classList.remove('d-none');
            modalNoImage.classList.add('d-none');
        } else {
            modalImage.src = '';
            modalImage.classList.add('d-none');
            modalNoImage.classList.remove('d-none');
        }
    });
});
</script>
<?php if (!empty($flash)): ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="productToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('productToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>
<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
