<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.png?v=3">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    
    <div id="preloader">
        <div class="loader-content">
            <div class="spinner-ring"></div>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.png" alt="Cargando..." class="loader-logo">
        </div>
    </div>

    <nav class="navbar navbar-expand-lg sticky-top shadow-sm" id="mainNav">
        <div class="container">
            <a class="navbar-brand py-2" href="<?php echo home_url(); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-main.png" alt="ChemTech S.A." style="max-height: 50px; width: auto;">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo (is_front_page()) ? 'active' : ''; ?>" href="<?php echo home_url(); ?>">Inicio</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo (is_page('quienes-somos')) ? 'active' : ''; ?>" href="<?php echo home_url('/quienes-somos'); ?>">Quiénes Somos</a>
                    </li>
                    
                    <?php 
                        // Lista de páginas que pertenecen a esta sección para iluminar el menú padre
                        $paginas_negocio = array('agroquimicos', 'herbicidas', 'fungicidas', 'insecticidas', 'coadyuvantes', 'industrial', 'salud-animal');
                        $clase_active_negocio = (is_page($paginas_negocio)) ? 'active' : '';
                    ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo $clase_active_negocio; ?>" href="#" role="button" data-bs-toggle="dropdown">Líneas de negocio</a>
                        <ul class="dropdown-menu">
                            
                            <li class="dropend">
                                <a class="dropdown-item dropdown-toggle" href="<?php echo home_url('/agroquimicos'); ?>">
                                    <i class="fas fa-leaf text-success me-2"></i> Agroquímicos
                                </a>
                                <ul class="dropdown-menu shadow">
                                    <li><a class="dropdown-item" href="<?php echo home_url('/herbicidas'); ?>">Herbicidas</a></li>
                                    <li><a class="dropdown-item" href="<?php echo home_url('/fungicidas'); ?>">Fungicidas</a></li>
                                    <li><a class="dropdown-item" href="<?php echo home_url('/insecticidas'); ?>">Insecticidas</a></li>
                                    <li><a class="dropdown-item" href="<?php echo home_url('/coadyuvantes'); ?>">Coadyuvantes</a></li>
                                </ul>
                            </li>
                            
                            <li><hr class="dropdown-divider"></li>
                            
                            <li>
                                <a class="dropdown-item" href="<?php echo home_url('/industrial'); ?>">
                                    <i class="fas fa-industry text-warning me-2"></i> Industrial
                                </a>
                            </li>
                            
                            <li>
                                <a class="dropdown-item" href="<?php echo home_url('/salud-animal'); ?>">
                                    <i class="fas fa-paw text-primary me-2"></i> Salud animal
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <li class="nav-item ms-3">
                        <a href="<?php echo home_url('/contacto'); ?>" class="btn btn-outline-success rounded-pill fw-bold px-4">COTIZAR</a>
                    </li>
                    
                </ul>
            </div>
        </div>
    </nav>