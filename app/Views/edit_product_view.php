<header class="text-center mt-4">
    <h2><?= esc($title); ?></h2>
</header>
<main>
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="text-center p-4 bg-light">
                        <img src="<?= base_url('public/images/pinarello-x7.png') ?>" alt="Product Image" class="img-fluid rounded" style="max-height: 300px; object-fit: contain;">
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="return false;">
                                <i class="bi bi-camera"></i> Change Image
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <form>
                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Product ID:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control-plaintext" value="<?= isset($id) ? $id : '1' ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Product Name: *</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="product_name" value="Pinarello X7 Ultegra Di2" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Price: *</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" name="price" value="3499.99" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Category: *</label>
                                <div class="col-sm-9">
                                    <select class="form-select" name="category" required>
                                        <option value="Bicycles" selected>Bicycles</option>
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
                                    <textarea class="form-control" name="description" rows="4">High-performance road bike with Ultegra Di2 electronic shifting system. Perfect for competitive cycling and long rides.</textarea>
                                </div>
                            </div>
                        </form>

                        <div class="mt-4">
                            <button type="button" class="btn btn-warning">
                                <i class="bi bi-check-circle"></i> Update Product
                            </button>
                            <a href="<?= base_url('products') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                            <button type="button" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Delete Product
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
                