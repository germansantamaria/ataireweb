<?php
/**
 * @file contacto.php
 * @description Página de Contacto de Ataire Soluciones Inmobiliarias.
 * Incorpora el formulario de segmentación avanzado a dos columnas (basado exactamente en
 * el diseño 04-contacto-escritorio.png) con procesamiento AJAX, una tarjeta de datos físicos
 * de contacto y un banner integrado para suscripción al boletín de noticias inmobiliarias.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el helper de SEO y los componentes
require_once __DIR__ . '/includes/seo-helper.php';

// Configurar el objeto SEO específico para Contacto
$seo = new SEOHelper(
    'Contacto | Estamos a un mensaje de distancia',
    'Póngase en contacto con el equipo de especialistas de Ataire en Sevilla. Solicite asesoramiento personalizado para la compra, venta o alquiler de viviendas de lujo.'
);
$seo->setKeywords('contacto ataire, ataire sevilla, inmobiliaria calle sierpes, ataire telefono, comprar piso sevilla');

// Incluir la cabecera
require_once __DIR__ . '/includes/header.php';
?>

<main>
    
    <!-- ==========================================================================
         CABECERA DE PÁGINA (PAGE HEADER)
         ========================================================================== -->
    <header class="page-header">
        <div class="container reveal">
            <span class="subtitle-small" style="color: var(--color-gold-dark); font-family: var(--font-heading); font-size: var(--text-xs); font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em;">Hablemos</span>
            <h1>Estamos a un mensaje de distancia.</h1>
            <p>
                Ya sea para comprar la casa de tus sueños o vender tu propiedad al mejor precio, nuestro equipo de especialistas inmobiliarios está listo para asesorarte.
            </p>
        </div>
    </header>

    <!-- ==========================================================================
         SECCIÓN PRINCIPAL DE CONTACTO (FORMULARIO Y DATOS FÍSICOS)
         ========================================================================== -->
    <section class="contact-section">
        <div class="container contact-grid">
            
            <!-- Columna Izquierda: Formulario Avanzado de Conversión -->
            <div class="contact-form-container reveal">
                <h2>Envía un mensaje</h2>
                
                <!-- Contenedor para notificaciones AJAX de éxito o error -->
                <div id="form-message" class="form-message"></div>
                
                <form id="ataire-contact-form" action="enviar-contacto.php" method="POST" novalidate>
                    
                    <!-- Fila 1: Nombre y Apellidos -->
                    <div class="form-group-row">
                        <div class="form-group">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Tu nombre" required>
                        </div>
                        <div class="form-group">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" id="apellidos" name="apellidos" class="form-control" placeholder="Tus apellidos" required>
                        </div>
                    </div>
                    
                    <!-- Fila 2: Email y Teléfono -->
                    <div class="form-group-row">
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="email@ejemplo.com" required>
                        </div>
                        <div class="form-group">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" id="telefono" name="telefono" class="form-control" placeholder="666 666 666" required>
                        </div>
                    </div>
                    
                    <!-- Fila 3: Mi objetivo es (Segmentación) -->
                    <div class="form-group">
                        <span class="form-label">Mi objetivo es</span>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="objetivo" value="vender" checked>
                                <span>Vender</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="objetivo" value="comprar">
                                <span>Comprar</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="objetivo" value="alquilar">
                                <span>Alquilar</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Fila 4: Tipo de inmueble -->
                    <div class="form-group">
                        <label for="tipo_inmueble" class="form-label">Tipo de Inmueble</label>
                        <input type="text" id="tipo_inmueble" name="tipo_inmueble" class="form-control" placeholder="Piso, Chalet, Local, etc.">
                    </div>
                    
                    <!-- Fila 5: Baños y Dormitorios -->
                    <div class="form-group-row">
                        <div class="form-group">
                            <label for="banos" class="form-label">Baños</label>
                            <select id="banos" name="banos" class="form-control">
                                <option value="1 baño" selected>1 baño</option>
                                <option value="2 baños">2 baños</option>
                                <option value="3 baños o más">3 baños o más</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="dormitorios" class="form-label">Dormitorios</label>
                            <select id="dormitorios" name="dormitorios" class="form-control">
                                <option value="1 dormitorio" selected>1 dormitorio</option>
                                <option value="2 dormitorios">2 dormitorios</option>
                                <option value="3 dormitorios">3 dormitorios</option>
                                <option value="4 dormitorios o más">4 dormitorios o más</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Fila 6: Dirección / Zona de interés -->
                    <div class="form-group">
                        <label for="direccion_interes" class="form-label">Dirección / Zona de Interés</label>
                        <input type="text" id="direccion_interes" name="direccion_interes" class="form-control" placeholder="Dirección completa o zona">
                    </div>
                    
                    <!-- Fila 7: Observaciones -->
                    <div class="form-group">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea id="observaciones" name="observaciones" class="form-control" rows="5" placeholder="Cuéntanos más sobre lo que buscas..." required></textarea>
                    </div>
                    
                    <!-- Fila 8: Aceptación Legal (RGPD) -->
                    <div class="form-checkbox">
                        <label class="checkbox-label">
                            <input type="checkbox" name="privacidad" value="aceptado" required>
                            <span>He leído y acepto la <a href="/politica-privacidad.php" target="_blank">Política de Privacidad</a> de Ataire Soluciones Inmobiliarias.</span>
                        </label>
                    </div>
                    
                    <!-- Botón de Envío -->
                    <button type="submit" class="btn btn-dark btn-submit">
                        Enviar Solicitud
                        <span style="margin-left: 5px;">&gt;</span>
                    </button>
                    
                </form>
            </div>
            
            <!-- Columna Derecha: Tarjeta Física de Localización e Info -->
            <div class="contact-info-column reveal reveal-delay-2">
                
                <!-- Tarjeta con imagen de fachada moderna y tag Sevilla -->
                <div class="contact-image-card">
                    <img src="/Fotos promocion/Fachada.jpeg" alt="Fachada corporativa Ataire Sevilla">
                    <div class="contact-image-info">
                        <div class="contact-tag">
                            <!-- Pin de localización SVG -->
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            <span>SEVILLA, ESPAÑA</span>
                        </div>
                        <p>Calle Sierpes, 48 - 3ºB<br>41004 Sevilla</p>
                    </div>
                </div>
                
                <!-- Tarjeta corporativa oscura de contacto directo -->
                <div class="contact-dark-card">
                    
                    <!-- Email -->
                    <div class="contact-block">
                        <div class="contact-block-icon">
                            <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        </div>
                        <div class="contact-block-text">
                            <span class="label">Escríbenos</span>
                            <a href="mailto:info@ataireinmobiliaria.com">info@ataireinmobiliaria.com</a>
                        </div>
                    </div>
                    
                    <!-- Teléfono -->
                    <div class="contact-block">
                        <div class="contact-block-icon">
                            <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                        </div>
                        <div class="contact-block-text">
                            <span class="label">Llámanos</span>
                            <a href="tel:+34954444444">954 44 44 44</a>
                        </div>
                    </div>
                    
                </div>
                
                <!-- Redes sociales en Grid 2x2 -->
                <div class="social-grid">
                    <a href="https://linkedin.com" target="_blank" class="social-btn">
                        <span>LinkedIn</span>
                        <svg viewBox="0 0 24 24"><path d="M19 19h-3.15v-5.02c0-1.2-.02-2.73-1.66-2.73-1.67 0-1.92 1.3-1.92 2.64V19H9.12V9h3V10.3h.04c.42-.8 1.45-1.64 3-1.64 3.2 0 3.8 2.1 3.8 4.84V19zM5.34 7.62c-1.01 0-1.83-.82-1.83-1.83 0-1 .82-1.83 1.83-1.83 1.01 0 1.83.82 1.83 1.83 0 1.01-.82 1.83-1.83 1.83zM6.84 19H3.84V9h3v10z"/></svg>
                    </a>
                    <a href="https://twitter.com" target="_blank" class="social-btn">
                        <span>Twitter</span>
                        <svg viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.52 8.52 0 0 1-5.3 1.83 8.4 8.4 0 0 1-1-.06A12.08 12.08 0 0 0 6.29 19c7.55 0 11.68-6.26 11.68-11.68 0-.17 0-.35-.01-.52.8-.57 1.49-1.3 2.04-2.12z"/></svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" class="social-btn">
                        <span>Instagram</span>
                        <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" class="social-btn">
                        <span>Facebook</span>
                        <svg viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.8c4.56-.93 8-4.96 8-9.8z"/></svg>
                    </a>
                </div>
                
            </div>
            
        </div>
    </section>

    <!-- ==========================================================================
         BANNER DE SUSCRIPCIÓN COMPACTO (Newsletter)
         ========================================================================== -->
    <div class="container reveal">
        <section class="newsletter-banner-compact">
            <div class="newsletter-compact-text">
                <h3>Suscríbete a nuestro boletín</h3>
                <p>Recibe actualizaciones sobre el mercado inmobiliario, nuevas propiedades y consejos de inversión en Sevilla.</p>
            </div>
            <form class="newsletter-compact-form" action="#" method="POST" onsubmit="event.preventDefault(); alert('Gracias por suscribirse a nuestro boletín.'); this.reset();">
                <input type="email" placeholder="Tu email" aria-label="Introducir correo para boletín" required>
                <button type="submit" class="btn btn-dark">Unirse</button>
            </form>
        </section>
    </div>

</main>

<?php
// Incluir el pie de página
require_once __DIR__ . '/includes/footer.php';
?>
