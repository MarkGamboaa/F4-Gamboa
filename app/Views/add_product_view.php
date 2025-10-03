<header class="text-center mt-4">
    <h2><?= esc($title); ?></h2>
</header>
<main>
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="text-center p-4 bg-light">
                        <div id="image-preview" class="mb-3">
                            <img id="preview-img" src="<?= base_url('images/placeholder-product.png') ?>" alt="Product Image Preview" class="img-fluid rounded d-none" style="max-height: 300px; object-fit: contain;">
                            <div id="upload-placeholder" class="border border-2 border-dashed rounded p-5">
                                <i class="bi bi-image fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">Click to upload product image</p>
                                <small class="text-muted">JPG, PNG, GIF up to 5MB</small>
                            </div>
                        </div>
                        <input type="file" id="product-image" name="product_image" accept="image/*" class="form-control" onchange="return false;" style="display: none;">
                        <button type="button" class="btn btn-outline-primary" onclick="return false;">
                            <i class="bi bi-camera"></i> Choose Image
                        </button>
                        <button type="button" class="btn btn-outline-danger ms-2 d-none" id="remove-image" onclick="return false;">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>

                    <div class="card-body">
                        <form>
                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Product Name: *</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="product_name" placeholder="Enter product name" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Price: *</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" name="price" placeholder="0.00" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Category: *</label>
                                <div class="col-sm-9">
                                    <select class="form-select" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Bicycles">Bicycles</option>
                                        <option value="Accessories">Accessories</option>
                                        <option value="Parts">Parts</option>
                                        <option value="Clothing">Clothing</option>
                                        <option value="Electronics">Electronics</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Description:</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="description" rows="4" placeholder="Enter product description..."></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Stock Quantity: *</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control" name="stock" placeholder="0" min="0" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Status:</label>
                                <div class="col-sm-9">
                                    <select class="form-select" name="status">
                                        <option value="active" selected>Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="discontinued">Discontinued</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="button" class="btn btn-success" onclick="return false;">
                                    <i class="bi bi-plus-circle"></i> Add Product
                                </button>
                                <a href="<?= base_url('products') ?>" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>