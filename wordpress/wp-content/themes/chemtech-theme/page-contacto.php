<?php 
/* Template Name: Página de Contacto */
get_header(); 
?>

<div class="container" style="margin-top: 80px;" data-aos="fade-up">
    
    <div class="contact-wrapper row g-0">
        <div class="col-lg-5 info-panel d-flex flex-column justify-content-center">
            <h3 class="fw-bold mb-4">Información de Contacto</h3>
            <p class="mb-5 opacity-75">Estamos listos para asesorarte con los mejores productos para tu cultivo o industria.</p>
            
            <div class="d-flex align-items-center mb-4">
                <div class="icon-circle me-3"><i class="fas fa-phone-alt"></i></div>
                <div><h6 class="fw-bold mb-0">Llámanos</h6><span class="opacity-75">+593 42 924 399</span></div>
            </div>

            <div class="d-flex align-items-center mb-4">
                <div class="icon-circle me-3"><i class="fas fa-envelope"></i></div>
                <div><h6 class="fw-bold mb-0">Escríbenos</h6><span class="opacity-75">importaciones@chemtechecuador.com</span></div>
            </div>

            <div class="d-flex align-items-center mb-4">
                <div class="icon-circle me-3"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                    <h6 class="fw-bold mb-0">Visítanos</h6>
                    <span class="opacity-75">Cdla. Vernaza Norte Mz 12 Solar 21,<br>Guayaquil, Ecuador</span>
                </div>
            </div>

            <div class="mt-4">
                <h6 class="text-white fw-bold mb-3">SÍGUENOS:</h6>
                <a href="https://www.facebook.com/ChemTechEc" target="_blank" class="text-white me-3 fs-4"><i class="fab fa-facebook"></i></a>
                <a href="https://www.instagram.com/chemtechecuador" target="_blank" class="text-white me-3 fs-4"><i class="fab fa-instagram"></i></a>
                <a href="https://x.com/ChemtechSA" target="_blank" class="text-white me-3 fs-4"><i  class="fa-brands fa-x-twitter"></i></a>
                <a href="https://ec.linkedin.com/company/chemtechecuador" target="_blank" class="text-white fs-4"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <div class="col-lg-7 form-panel">
            <h2 class="fw-bold mb-2" style="color: var(--chem-dark);">Envíanos un mensaje</h2>
            <p class="text-muted mb-4">Completa el formulario y te responderemos a la brevedad.</p>
            
            <form id="contactForm">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-muted small fw-bold">NOMBRE COMPLETO</label>
                        <input type="text" name="nombre" class="form-control-chem w-100" placeholder="Ej: Juan Pérez" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-muted small fw-bold">CORREO ELECTRÓNICO</label>
                        <input type="email" name="email" class="form-control-chem w-100" placeholder="Ej: juan@email.com" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">ASUNTO</label>
                    <select name="asunto" class="form-control-chem w-100">
                        <option>Cotización de productos</option>
                        <option>Asesoría Técnica</option>
                        <option>Proveedores</option>
                        <option>Otro</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">MENSAJE</label>
                    <textarea name="mensaje" rows="4" class="form-control-chem w-100" placeholder="Escribe tu mensaje aquí..." required></textarea>
                </div>

                <div id="caja-del-captcha" class="mb-4"></div>

                <button type="submit" class="btn btn-submit shadow">ENVIAR MENSAJE <i class="fas fa-paper-plane ms-2"></i></button>
            </form>
        </div>
    </div>

    <div class="map-container" data-aos="fade-up">
        <iframe src="https://maps.google.com/maps?q=Cdla.%20Vernaza%20Norte%20Mz%2012%20Solar%2021%2C%20Guayaquil&t=&z=17&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy"></iframe>
    </div>

</div>

<?php get_footer(); ?>