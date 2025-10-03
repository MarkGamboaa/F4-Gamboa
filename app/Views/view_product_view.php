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
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Product ID:</label>
                                <div class="col-sm-9">
                                    <input type="text"class="form-control-plaintext" value="<?= isset($id) ? $id : '1' ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Product Name:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control-plaintext" value="Pinarello X7 Ultegra Di2">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Price:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control-plaintext" value="$3,499.99">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Category:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control-plaintext" value="Bicycles">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Description:</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control-plaintext" rows="3">High-performance road bike with Ultegra Di2 electronic shifting system. Perfect for competitive cycling and long rides.</textarea>
                                </div>
                            </div>

                        <div class="mt-4">
                            <a href="<?= base_url('products') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Products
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