<?php 
/* Template Name: Página Quiénes Somos */
get_header(); 
?>

<header class="about-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-3 fw-bold mb-4">Nuestra Historia</h1>
                <p class="lead text-white opacity-90" style="font-weight: 400; font-size: 1.2rem; line-height: 1.8;">
                    <strong>Chem-Tech S.A.</strong> es una empresa ecuatoriana con más de <strong>31 años de experiencia</strong> en el mercado, enfocada en la importación, formulación, producción y comercialización de materias primas de la más alta calidad.
                </p>
            </div>
            <div class="col-lg-6 text-center text-lg-end" data-aos="fade-left">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/LOGO-CHEMTECH-Blanco.png" alt="ChemTech Logo" class="about-logo-overlay">
            </div>
        </div>
    </div>
</header>

<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="zoom-in">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ima_MyV/ChemtechVision.jpg" alt="Visión ChemTech" class="section-img">
            </div>
            <div class="col-lg-6 ps-lg-5 text-box" data-aos="fade-left">
                <h2>Visión</h2>
                <p>
                    Ser una organización líder en el mercado ecuatoriano que, como aliado estratégico, impulse la optimización de la producción sostenible del sector <strong>Agrícola, Industrial y Acuícola</strong> al ofrecer materias primas y productos de alta calidad.
                </p>
            </div>
        </div>
    </div>
</section>

<div class="values-bar" data-aos="fade-up">
    <div class="container">
        <h3 class="values-title">Nuestros valores: <span class="values-highlight">Confiabilidad</span></h3>
    </div>
</div>

<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-2 order-lg-1 pe-lg-5 text-box" data-aos="fade-right">
                <h2>Misión</h2>
                <p>
                    Ofrecer al sector productivo; materia prima y productos de calidad, complementando nuestro servicio con una asesoría técnica especializada.
                </p>
                <ul class="list-unstyled mt-4">
                    <li class="mb-3 fs-5"><i class="fas fa-check-circle text-success me-2"></i> Calidad Certificada</li>
                    <li class="mb-3 fs-5"><i class="fas fa-check-circle text-success me-2"></i> Asesoría Técnica</li>
                    <li class="mb-3 fs-5"><i class="fas fa-check-circle text-success me-2"></i> Innovación Constante</li>
                </ul>
            </div>
            <div class="col-lg-6 order-1 order-lg-2 mb-4 mb-lg-0" data-aos="zoom-in">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ima_MyV/ChemtechMision.jpg" alt="Misión ChemTech" class="section-img">
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>