<?php 
/* Template Name: Página Salud Animal */
get_header(); 
?>

<header class="category-hero hero-salud-animal">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 hero-text-box" data-aos="fade-right">
                <h1 class="display-4 fw-bold">Salud Animal</h1>
                <p class="lead">Bienestar, nutrición y bioseguridad para potenciar el rendimiento del sector pecuario.</p>
            </div>
            </div>
    </div>
</header>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-3 mb-5">
                <div class="sidebar-container">
                    <h5 class="sidebar-title">Líneas de Negocio</h5>
                    <a href="<?php echo home_url('/agroquimicos'); ?>" class="sidebar-btn"><i class="fas fa-leaf me-2"></i> Agroquímicos</a>
                    <a href="<?php echo home_url('/industrial'); ?>" class="sidebar-btn"><i class="fas fa-industry me-2"></i> Industrial</a>
                    <a href="<?php echo home_url('/salud-animal'); ?>" class="sidebar-btn active"><i class="fas fa-paw me-2"></i> Salud Animal</a>
                </div>
            </div>

            <div class="col-lg-9">
                <h2 class="fw-bold mb-4 ps-2 border-start border-4 border-primary">Catálogo de Productos</h2>
                <div class="row g-4">
                    
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="item-card">
                            <div class="bg-white rounded-circle shadow-sm mb-4 p-4 d-inline-flex justify-content-center align-items-center" style="width: 100px; height: 100px;">
                                <i class="fas fa-syringe fa-3x text-primary"></i>
                            </div>
                            <h4 class="item-title">VITA-PLUS</h4>
                            <span class="badge bg-primary mb-3">Suplementos</span>
                            <p class="item-desc px-3">Complejo vitamínico inyectable de alta concentración para mejorar el rendimiento y salud del animal.</p>
                            <a href="<?php echo home_url('/contacto'); ?>" class="btn btn-outline-primary rounded-pill mt-2">Más Información</a>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="item-card">
                            <div class="bg-white rounded-circle shadow-sm mb-4 p-4 d-inline-flex justify-content-center align-items-center" style="width: 100px; height: 100px;">
                                <i class="fas fa-shield-virus fa-3x text-primary"></i>
                            </div>
                            <h4 class="item-title">BIO-SAFE</h4>
                            <span class="badge bg-primary mb-3">Bioseguridad</span>
                            <p class="item-desc px-3">Desinfectante de amplio espectro para instalaciones pecuarias. Elimina virus, bacterias y hongos.</p>
                            <a href="<?php echo home_url('/contacto'); ?>" class="btn btn-outline-primary rounded-pill mt-2">Más Información</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>