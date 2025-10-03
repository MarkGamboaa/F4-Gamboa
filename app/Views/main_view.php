<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4"><?= esc($title); ?></h1>
                <p class="lead mb-4">Discover premium bicycles and cycling gear for every adventure. From professional racing bikes to everyday commuters, we have everything you need to ride in style.</p>
                <div class="d-flex gap-3">
                    <a href="<?= base_url('products') ?>" class="btn btn-light btn-lg">
                        <i class="bi bi-bicycle"></i> Browse Products
                    </a>
                    <a href="#featured" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-arrow-down"></i> Learn More
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?= base_url('/public/images/pinarello-x7.png') ?>" alt="Featured Bicycle" class="img-fluid" style="max-height: 400px;">
            </div>
        </div>
    </div>
</section>

<main>
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-12">
                    <h2 class="display-6 fw-bold mb-3">Why Choose Our Bikes?</h2>
                    <p class="lead text-muted">Quality, performance, and style in every ride</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-award fs-4"></i>
                            </div>
                            <h4 class="card-title">Premium Quality</h4>
                            <p class="card-text text-muted">Hand-selected bicycles from top brands worldwide, ensuring the highest quality and performance standards.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-tools fs-4"></i>
                            </div>
                            <h4 class="card-title">Expert Service</h4>
                            <p class="card-text text-muted">Professional maintenance and repair services by certified technicians to keep your bike in perfect condition.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-lightning fs-4"></i>
                            </div>
                            <h4 class="card-title">Fast Delivery</h4>
                            <p class="card-text text-muted">Quick and secure delivery to your doorstep, with professional assembly available upon request.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="featured" class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12 text-center">
                    <h2 class="display-6 fw-bold mb-3">Featured Bicycles</h2>
                    <p class="lead text-muted">Discover our most popular and premium bicycle collection</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow">
                        <img src="<?= base_url('public/images/pinarello-x7.png') ?>" class="card-img-top" alt="Pinarello X7" style="height: 250px; object-fit: contain; background: #f8f9fa;">
                        <div class="card-body">
                            <h5 class="card-title">Pinarello X7 Ultegra Di2</h5>
                            <p class="card-text text-muted">High-performance road bike with electronic shifting system. Perfect for competitive cycling.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">$3,499.99</span>
                                <a href="<?= base_url('products/view/1') ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow">
                        <img src="<?= base_url('public/images/pinarello-x1.png') ?>" class="card-img-top" alt="Pinarello X1" style="height: 250px; object-fit: contain; background: #f8f9fa;">
                        <div class="card-body">
                            <h5 class="card-title">Pinarello F7 Sram Force</h5>
                            <p class="card-text text-muted">Professional racing bike with advanced carbon fiber construction and premium components.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">$2,999.99</span>
                                <a href="<?= base_url('products/view/2') ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow">
                        <img src="<?= base_url('public/images/dogma-f-1k.png') ?>" class="card-img-top" alt="Dogma F" style="height: 250px; object-fit: contain; background: #f8f9fa;">
                        <div class="card-body">
                            <h5 class="card-title">Dogma F 1K</h5>
                            <p class="card-text text-muted">Ultimate performance road bike used by professional cyclists worldwide. Unmatched quality.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">$4,999.99</span>
                                <a href="<?= base_url('products/view/3') ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-2">Ready to Start Your Cycling Journey?</h3>
                    <p class="mb-0 text-light">Explore our collection and find the perfect bike for your next adventure.</p>
                </div>
            </div>
        </div>
    </section>
</main>
        