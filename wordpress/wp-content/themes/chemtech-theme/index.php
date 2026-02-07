<?php get_header(); ?>

    <header class="hero-section">
        <div class="container text-center text-lg-start">
            <div class="row align-items-center">
                <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ChemtechIndustrial.png" alt="ChemTech Industrial" class="hero-logo-industrial" style="max-width: 400px; margin-bottom: 20px;">
                    <h1 class="display-4 fw-bold text-white mb-4" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">Soluciones Químicas <br><span class="text-warning">Alto Rendimiento.</span></h1>
                    <p class="lead mb-5 text-white opacity-90 fw-light">Optimizamos tus procesos industriales con tecnología de punta y materias primas estandarizadas.</p>
                    <div class="d-flex gap-3 flex-column flex-sm-row justify-content-center justify-content-lg-start">
                        <a href="#" class="btn btn-gradient">VER PRODUCTOS</a>
                        <a href="<?php echo home_url('/contacto'); ?>" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold">CONTACTAR</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="welcome-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 position-relative" data-aos="fade-right">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/chemtech_random2.jpg" alt="Oficinas ChemTech" class="welcome-img" onerror="this.src='https://images.unsplash.com/photo-1497366216548-37526070297c?w=800'">
                    <div style="position: absolute; bottom: -20px; right: 20px; background: var(--chem-orange); padding: 20px; border-radius: 15px; color: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                        <h2 class="fw-bold mb-0 text-center"><span class="counter" data-target="31">0</span>+</h2>
                        <span class="small fw-bold">AÑOS DE EXPERIENCIA</span>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                    <span style="color:var(--chem-orange); font-weight:700; letter-spacing: 2px;">BIENVENIDO</span>
                    <h2 class="welcome-title mt-2">CHEMTECH S.A.</h2>
                    <p style="color:#555; line-height:1.8; font-size: 1.1rem;">Es una empresa ecuatoriana con más de <strong>31 años de experiencia</strong> en el mercado, enfocada en la importación, formulación, producción y comercialización de materias primas de la más alta calidad.</p>
                    <div class="row mt-4 mb-4">
                        <div class="col-6"><h3 class="fw-bold text-success"><span class="counter" data-target="500">0</span>+</h3><p class="text-muted small fw-bold">CLIENTES SATISFECHOS</p></div>
                        <div class="col-6"><h3 class="fw-bold text-success"><span class="counter" data-target="100">0</span>%</h3><p class="text-muted small fw-bold">CALIDAD GARANTIZADA</p></div>
                    </div>
                    <a href="<?php echo home_url('/quienes-somos'); ?>" class="btn btn-outline-success rounded-pill px-4 fw-bold">CONOCE MÁS</a>
                </div>
            </div>
        </div>
    </section>

    <section class="quality-section">
        <div class="container">
            <h2 class="quality-title" data-aos="fade-up">Productos de Calidad</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4" data-aos="zoom-in"><div class="gallery-card"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/galeria/foto1.jpg" onerror="this.src='https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=800'"><div class="gallery-overlay"><span class="gallery-tag">NOSOTROS</span><h4>Presencia Comercial</h4></div></div></div>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100"><div class="gallery-card"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/galeria/foto2.jpg" onerror="this.src='https://images.unsplash.com/photo-1568294464522-3837936a048a?w=800'"><div class="gallery-overlay"><span class="gallery-tag">ACUÍCOLA</span><h4>Soluciones para Camarón</h4></div></div></div>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="200"><div class="gallery-card"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/galeria/foto3.jpg" onerror="this.src='https://images.unsplash.com/photo-1605658667825-4a6ff417865c?w=800'"><div class="gallery-overlay"><span class="gallery-tag">INSUMOS</span><h4>Calidad Garantizada</h4></div></div></div>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="300"><div class="gallery-card"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/galeria/foto4.jpg" onerror="this.src='https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?w=800'"><div class="gallery-overlay"><span class="gallery-tag">AGRO</span><h4>¡Cosechamos Juntos!</h4></div></div></div>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="400"><div class="gallery-card"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/galeria/foto5.jpg" onerror="this.src='https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?w=800'"><div class="gallery-overlay"><span class="gallery-tag">TECNOLOGÍA</span><h4>Innovación</h4></div></div></div>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="500"><div class="gallery-card"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/galeria/foto6.jpg" onerror="this.src='https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=800'"><div class="gallery-overlay"><span class="gallery-tag">SERVICIO</span><h4>Logística</h4></div></div></div>
            </div>
        </div>
    </section>

    <section class="slider-area">
        <div class="container">
            <h2 class="slider-title">Marcas que colaboran con nosotros:</h2>
            <div class="logo-grid" data-aos="fade-up">
                <div class="logo-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/marcas/rotam2_thumb.png" alt="Rotam"></div>
                <div class="logo-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/marcas/inquiport2_thumb.png" alt="Inquiport"></div>
                <div class="logo-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/marcas/Leiber2_thumb.png" alt="Leiber"></div>
                <div class="logo-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/marcas/pyochemical2_thumb.png" alt="Pyochemical"></div>
                <div class="logo-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/marcas/Sharda2_thumb.png" alt="Sharda"></div>
                <div class="logo-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/marcas/dostofarm2_thumb.png" alt="Dostofarm"></div>
                <div class="logo-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/marcas/Bestenfelden_thumb_cf4xbcb2.png" alt="Bestenfelden"></div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
