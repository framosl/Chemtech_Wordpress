<?php 
/* Template Name: Página Industrial */
get_header(); 
?>

<header class="category-hero" style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1920&q=80'); background-size: cover;">
    <div class="container" style="background: rgba(0,0,0,0.6); padding: 40px; border-radius: 15px;">
        <h1 class="display-4 fw-bold">División Industrial</h1>
        <p class="lead text-warning">Insumos químicos para la industria moderna.</p>
    </div>
</header>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            
            <div class="col-md-3 mb-4">
                <div class="sidebar-container">
                    <a href="<?php echo home_url('/agroquimicos'); ?>" class="sidebar-btn">Agroquímicos</a>
                    <a href="<?php echo home_url('/industrial'); ?>" class="sidebar-btn active">Industrial</a>
                    <a href="<?php echo home_url('/salud-animal'); ?>" class="sidebar-btn">Salud Animal</a>
                </div>
            </div>

            <div class="col-md-9">
                <h3 class="fw-bold mb-4">Productos Industriales</h3>
                <div class="row g-4">
                    
                    <div class="col-md-6 col-lg-4">
                        <div class="item-card">
                            <div class="bg-light rounded mb-3 p-4"><i class="fas fa-flask fa-3x text-warning"></i></div>
                            <h4 class="item-title">Tratamiento de Aguas</h4>
                            <p class="item-desc">Floculantes y coagulantes de alta eficiencia.</p>
                            </div>
                    </div>

                    </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>