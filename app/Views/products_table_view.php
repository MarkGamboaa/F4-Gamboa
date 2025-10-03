<header class="text-center mt-4">
    <h2><?= esc($title); ?></h2>
</header>
<main>
    <div class="container my-4">

       <a href="<?= base_url('products/add') ?>" class="btn btn-success mb-3">
           <i class="bi bi-plus-circle"></i> Add New Product
       </a>
    
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <img src="<?= base_url('public/images/pinarello-x7.png') ?>" alt="Pinarello X7" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: contain;">
                    </td>
                    <td>Pinarello X7 Ultegra Di2</td>
                    <td>$3,499.99</td>
                    <td>Bicycles</td>
                    <td>
                        <a href="<?= base_url('products/view/1') ?>" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?= base_url('products/edit/1') ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="#" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>
                        <img src="<?= base_url('public/images/pinarello-x1.png') ?>" alt="Pinarello F7" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: contain;">
                    </td>
                    <td>Pinarello F7 Sram Force</td>
                    <td>$2,999.99</td>
                    <td>Bicycles</td>
                    <td>
                        <a href="<?= base_url('products/view/2') ?>" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?= base_url('products/edit/2') ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="#" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>
                        <img src="<?= base_url('public/images/dogma-f-1k.png') ?>" alt="Dogma F 1K" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: contain;">
                    </td>
                    <td>Dogma F 1K</td>
                    <td>$4,999.99</td>
                    <td>Bicycles</td>
                    <td>
                        <a href="<?= base_url('products/view/3') ?>" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?= base_url('products/edit/3') ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="#" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>