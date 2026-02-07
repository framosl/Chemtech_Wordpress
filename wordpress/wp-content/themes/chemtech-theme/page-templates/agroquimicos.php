<?php 
/* Template Name: Página Agroquímicos */
get_header(); 
?>

<header class="category-hero hero-agroquimicos">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 hero-text-box" data-aos="fade-right">
                <h1 class="display-4 fw-bold">Línea Agroquímica</h1>
                <p>Soluciones integrales para la protección y nutrición de cultivos.</p>
            </div>
            <div class="col-lg-5 text-center text-lg-end" data-aos="fade-left">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ChemtechAgro_xmdi6jx8.png" alt="ChemTech Agro" class="hero-logo-right">
            </div>
        </div>
    </div>
</header>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-3 mb-5">
                <div class="sidebar-container">
                    <h5 class="sidebar-title">Categorías</h5>
                    <a href="<?php echo home_url('/agroquimicos/herbicidas'); ?>" class="sidebar-btn"><i class="fas fa-seedling me-2"></i> Herbicidas</a>
                    <a href="<?php echo home_url('/agroquimicos/fungicidas'); ?>" class="sidebar-btn"><i class="fas fa-shield-virus me-2"></i> Fungicidas</a>
                    <a href="<?php echo home_url('/agroquimicos/insecticidas'); ?>" class="sidebar-btn"><i class="fas fa-bug me-2"></i> Insecticidas</a>
                    <a href="<?php echo home_url('/agroquimicos/coadyuvantes'); ?>" class="sidebar-btn"><i class="fas fa-water me-2"></i> Coadyuvantes</a>
                </div>
            </div>

            <div class="col-lg-9">
                <h2 class="fw-bold mb-4 ps-2 border-start border-4 border-success">Nuestras Soluciones</h2>
                <div class="row g-4">
                    
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="item-card" onclick="window.location.href='<?php echo home_url('/agroquimicos/herbicidas'); ?>'">
                            <div class="bg-light rounded mb-3 p-4"><i class="fas fa-seedling fa-4x text-success"></i></div>
                            <h4 class="item-title">Herbicidas</h4>
                            <p class="item-desc px-3">Control efectivo de malezas.</p>
                            <a href="<?php echo home_url('/agroquimicos/herbicidas'); ?>" class="btn btn-outline-success mt-3 rounded-pill px-4 fw-bold">Ver Productos</a>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="item-card" onclick="window.location.href='<?php echo home_url('/agroquimicos/fungicidas'); ?>'">
                            <div class="bg-light rounded mb-3 p-4"><i class="fas fa-shield-virus fa-4x text-success"></i></div>
                            <h4 class="item-title">Fungicidas</h4>
                            <p class="item-desc px-3">Protección contra hongos.</p>
                            <a href="<?php echo home_url('/agroquimicos/fungicidas'); ?>" class="btn btn-outline-success mt-3 rounded-pill px-4 fw-bold">Ver Productos</a>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="item-card" onclick="window.location.href='<?php echo home_url('/agroquimicos/insecticidas'); ?>'">
                            <div class="bg-light rounded mb-3 p-4"><i class="fas fa-bug fa-4x text-success"></i></div>
                            <h4 class="item-title">Insecticidas</h4>
                            <p class="item-desc px-3">Control de plagas.</p>
                            <a href="<?php echo home_url('/agroquimicos/insecticidas'); ?>" class="btn btn-outline-success mt-3 rounded-pill px-4 fw-bold">Ver Productos</a>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="item-card" onclick="window.location.href='<?php echo home_url('/agroquimicos/coadyuvantes'); ?>'">
                            <div class="bg-light rounded mb-3 p-4"><i class="fas fa-water fa-4x text-success"></i></div>
                            <h4 class="item-title">Coadyuvantes</h4>
                            <p class="item-desc px-3">Potenciadores de aplicación.</p>
                            <a href="<?php echo home_url('/agroquimicos/coadyuvantes'); ?>" class="btn btn-outline-success mt-3 rounded-pill px-4 fw-bold">Ver Productos</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>