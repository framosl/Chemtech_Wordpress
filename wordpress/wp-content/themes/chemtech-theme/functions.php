<?php
function chemtech_scripts() {
    // 1. Estilos Globales (Siempre se cargan)
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
    wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css');
    wp_enqueue_style('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.css');
    wp_enqueue_style('chemtech-global', get_template_directory_uri() . '/assets/css/global.css', array(), '1.0');

    // 2. Scripts Globales
    wp_enqueue_script('sweetalert', 'https://cdn.jsdelivr.net/npm/sweetalert2@11', array(), null, true);
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), null, true);
    wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), null, true);
    wp_enqueue_script('chemtech-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);

    // --- CONDICIONALES POR PÁGINA ---

    // A) Si es la página de INICIO (Home)
    if (is_front_page() || is_home()) {
        wp_enqueue_style('chemtech-home', get_template_directory_uri() . '/assets/css/home.css', array(), '1.0');
    }

    // B) Si es la página de CONTACTO
    if (is_page('contacto')) {
        wp_enqueue_style('chemtech-contact-css', get_template_directory_uri() . '/assets/css/contact.css', array(), '1.0');
        
        // Scripts del formulario
        wp_enqueue_script('emailjs', 'https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js', array(), null, true);
        wp_enqueue_script('recaptcha', 'https://www.google.com/recaptcha/api.js?onload=iniciarCaptcha&render=explicit', array(), null, true);
        wp_enqueue_script('chemtech-contact-js', get_template_directory_uri() . '/assets/js/contact.js', array(), '1.0', true);
    }

    // C) Si es la página de QUIÉNES SOMOS
    if (is_page('quienes-somos')) {
        wp_enqueue_style('chemtech-about-css', get_template_directory_uri() . '/assets/css/about.css', array(), '1.0');
    }
    // D) Si es cualquiera de las páginas de PRODUCTOS o SUB-CATEGORÍAS
    // Agregamos aquí 'herbicidas', 'fungicidas', etc.
    if (is_page(array(
        'agroquimicos', 
        'industrial', 
        'salud-animal',
        'herbicidas',
        'fungicidas',
        'insecticidas',
        'coadyuvantes'
    ))) {
        wp_enqueue_style('chemtech-category-css', get_template_directory_uri() . '/assets/css/category.css', array(), '1.0');
    }
}
add_action('wp_enqueue_scripts', 'chemtech_scripts');
add_theme_support('title-tag');
?>
