<?php
/**
 * @file index.php
 * @description Página de inicio (Home) de la web corporativa de Ataire.
 * Incluye un Hero Section de impacto, una Sección de Promoción Destacada (con gran relevancia visual
 * y características principales del Residencial Sanlúcar), los servicios de la firma,
 * testimonios de clientes con un slider y una sección final de Call to Action (CTA).
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el archivo de cabecera y el helper SEO
require_once __DIR__ . '/includes/seo-helper.php';

// Crear y configurar el objeto SEO específico para la página de inicio
$seo = new SEOHelper(
    'Tu Próximo Hogar con Ataire',
    'Abarcamos el proceso completo de la promoción inmobiliaria en Sevilla: adquisición, desarrollo, diseño y comercialización de viviendas exclusivas de alta calidad.'
);
$seo->setKeywords('promocion inmobiliaria sevilla, casas obra nueva sevilla, ataire, residencial sanlucar, comprar vivienda sevilla');

// Incluir la cabecera
require_once __DIR__ . '/includes/header.php';
?>

<main>
    
    <!-- ==========================================================================
         HERO SECTION (PRESENTACIÓN CORPORATIVA)
         ========================================================================== -->
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-content reveal">
                <span class="subtitle-small">Estrategia & Innovación</span>
                <h1>Tu Próximo Hogar con Ataire</h1>
                <p>
                    La estructura de Ataire Soluciones Inmobiliarias abarca el proceso completo de la promoción inmobiliaria, desde la adquisición y desarrollo del suelo hasta el diseño y comercialización. Con más de dos décadas de experiencia, adecuamos cada inmueble a las necesidades reales de nuestros clientes, respetando siempre el patrimonio arquitectónico de nuestras ciudades.
                </p>
                <div class="hero-actions">
                    <a href="#servicios" class="btn btn-dark">Explorar Servicios</a>
                    <a href="/promociones.php" class="btn btn-secondary">Ver Promociones</a>
                </div>
            </div>
            <div class="hero-image reveal reveal-delay-2">
                <!-- Imagen representativa de viviendas limpias y modernas en blanco -->
                <img src="/Fotos promocion/Fachada.jpeg" alt="Promoción de viviendas exclusivas Ataire en Sevilla">
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECCIÓN DE PROMOCIÓN DESTACADA (PROMOCIÓN ESTRELLA)
         ========================================================================== -->
    <section class="featured-promo-section">
        <div class="container">
            <div class="text-center reveal" style="margin-bottom: var(--space-8);">
                <span class="subtitle-small" style="color: var(--color-gold); font-family: var(--font-heading); font-size: var(--text-xs); font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em;">Lanzamiento Destacado</span>
                <h2 style="font-size: var(--text-3xl); margin-top: 5px;">Vivienda de Autor en Sevilla</h2>
            </div>
            
            <div class="featured-grid">
                <!-- Imágenes en cuadrícula premium interactiva -->
                <div class="featured-visuals reveal">
                    <div class="featured-img-large">
                        <img src="/Fotos promocion/Fachada esquina.jpeg" alt="Fachada exterior de Residencial Sanlúcar en Sevilla">
                    </div>
                    <div class="featured-img-thumbs">
                        <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.22.jpeg" alt="Interior salón de Residencial Sanlúcar">
                        <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.23.jpeg" alt="Dormitorio de diseño Residencial Sanlúcar">
                    </div>
                </div>
                
                <!-- Detalles de la promoción con alta conversión -->
                <div class="featured-details reveal reveal-delay-2">
                    <span class="tag">Obra Nueva</span>
                    <h3>Residencial Sanlúcar</h3>
                    <p>
                        Ubicación privilegiada con interiores amplios y luminosos. Este proyecto en Sanlúcar La Mayor redefine la vida urbana con un enfoque en la sostenibilidad y el diseño contemporáneo, maximizando la luz natural con amplias terrazas y acabados premium.
                    </p>
                    
                    <div class="featured-specs">
                        <div class="spec-item">
                            <!-- Icono de dormitorio -->
                            <svg viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>
                            <span>3 y 4 Dormitorios</span>
                        </div>
                        <div class="spec-item">
                            <!-- Icono de baño -->
                            <svg viewBox="0 0 24 24"><path d="M20 13V4c0-1.1-.9-2-2-2H6c-1.1 0-2 .9-2 2v9c0 2.3 1.4 4.3 3.5 5.2L6 22h2.2l1.6-3.2h4.4l1.6 3.2H18l-1.5-3.8c2.1-.9 3.5-2.9 3.5-5.2zM6 4h12v4H6V4zm6 12.5c-1.9 0-3.5-1.6-3.5-3.5H12v3.5z"/></svg>
                            <span>2 y 3 Baños</span>
                        </div>
                        <div class="spec-item">
                            <!-- Icono de eficiencia -->
                            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                            <span>Clase Energética A</span>
                        </div>
                        <div class="spec-item">
                            <!-- Icono de garaje -->
                            <svg viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
                            <span>Garaje y Trastero</span>
                        </div>
                    </div>
                    
                    <a href="/promociones/residencial-sanlucar.php" class="btn btn-primary">Ver Detalles de Promoción</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECCIÓN DE NUESTROS SERVICIOS
         ========================================================================== -->
    <section class="section" id="servicios">
        <div class="container">
            <div class="services-header text-center reveal">
                <h2>Nuestros Servicios</h2>
                <p>Acompañamiento y rigor profesional en cada una de las fases de la edificación residencial.</p>
            </div>
            
            <div class="services-grid">
                <!-- Tarjeta 1: Adquisición & Desarrollo -->
                <div class="service-card reveal">
                    <div class="service-icon">
                        <!-- Icono de casa con cimientos -->
                        <svg viewBox="0 0 24 24"><path d="M12 3L2 12h3v8h14v-8h3L12 3zm0 10c-1.1 0-2-.9-2-2s.9-2 2-2 2.9-.9 2-2-.9 2-2 2zm-4 4v-2h8v2H8z"/></svg>
                    </div>
                    <h3>Adquisición & Desarrollo</h3>
                    <p>Identificamos oportunidades estratégicas de suelo y gestionamos el desarrollo integral de proyectos urbanísticos.</p>
                    <a href="/nosotros.php" class="service-link">
                        Saber más
                        <svg viewBox="0 0 24 24"><path d="M5 13h11.86l-5.43 5.43 1.42 1.42L21 12l-8.15-8.15-1.42 1.42 5.43 5.43H5v2z"/></svg>
                    </a>
                </div>
                
                <!-- Tarjeta 2: Diseño de Proyecto (DESTACADO / TARJETA NEGRA) -->
                <div class="service-card featured-card reveal reveal-delay-1">
                    <div class="service-icon">
                        <!-- Icono de compás de dibujo -->
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H7c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"/></svg>
                    </div>
                    <h3>Diseño de Proyecto</h3>
                    <p>Arquitectura vanguardista que respeta el patrimonio y optimiza la funcionalidad del espacio habitable corporativo.</p>
                    <a href="/nosotros.php" class="service-link">
                        Saber más
                        <svg viewBox="0 0 24 24"><path d="M5 13h11.86l-5.43 5.43 1.42 1.42L21 12l-8.15-8.15-1.42 1.42 5.43 5.43H5v2z"/></svg>
                    </a>
                </div>
                
                <!-- Tarjeta 3: Comercialización -->
                <div class="service-card reveal">
                    <div class="service-icon">
                        <!-- Icono de llave e inmueble -->
                        <svg viewBox="0 0 24 24"><path d="M12.65 10C11.83 7.67 9.61 6 7 6c-3.31 0-6 2.69-6 6s2.69 6 6 6c2.61 0 4.83-1.67 5.65-4H17v4h4v-4h2v-4H12.65zM7 14c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/></svg>
                    </div>
                    <h3>Comercialización</h3>
                    <p>Estrategias de venta personalizadas y gestión experta de la relación directa con el cliente comprador final.</p>
                    <a href="/nosotros.php" class="service-link">
                        Saber más
                        <svg viewBox="0 0 24 24"><path d="M5 13h11.86l-5.43 5.43 1.42 1.42L21 12l-8.15-8.15-1.42 1.42 5.43 5.43H5v2z"/></svg>
                    </a>
                </div>
                
                <!-- Tarjeta 4: Gestión de Activos -->
                <div class="service-card reveal reveal-delay-1">
                    <div class="service-icon">
                        <!-- Icono de edificio con columnas -->
                        <svg viewBox="0 0 24 24"><path d="M4 10h3v7H4zm6.5 0h3v7h-3zM2 19h20v3H2zm15-9h3v7h-3zm-5-9L2 6v2h20V6L12 1z"/></svg>
                    </div>
                    <h3>Gestión de Activos</h3>
                    <p>Maximización del valor del patrimonio inmobiliario mediante una administración profesional y altamente estratégica.</p>
                    <a href="/nosotros.php" class="service-link">
                        Saber más
                        <svg viewBox="0 0 24 24"><path d="M5 13h11.86l-5.43 5.43 1.42 1.42L21 12l-8.15-8.15-1.42 1.42 5.43 5.43H5v2z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECCIÓN DE TESTIMONIOS (INTERACTIVO)
         ========================================================================== -->
    <section class="section section-bg-light">
        <div class="container testimonials-grid">
            <div class="testimonials-intro reveal">
                <span class="subtitle-small">Testimonios</span>
                <h2>Lo que dicen nuestros clientes.</h2>
                <p>Nuestra mayor recompensa es la satisfacción y tranquilidad de quienes confían en Ataire para su inversión inmobiliaria.</p>
                <div class="testimonial-controls">
                    <button class="control-btn" id="testi-prev" aria-label="Testimonio anterior">
                        <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                    </button>
                    <button class="control-btn" id="testi-next" aria-label="Siguiente testimonio">
                        <svg viewBox="0 0 24 24"><path d="M8.59 16.59L10 18l6-6-6-6-1.41 1.41L13.17 12z"/></svg>
                    </button>
                </div>
            </div>
            
            <div class="testimonial-slider reveal reveal-delay-2">
                
                <!-- Testimonio 1 -->
                <div class="testimonial-card">
                    <span class="quote-icon">“</span>
                    <p class="testimonial-text">
                        Ataire no solo nos proporcionó una vivienda excelente, sino que se convirtieron en un socio fundamental para nuestra expansión. Su enfoque en el detalle y la calidad nos permitió encontrar exactamente lo que buscábamos en tiempo récord.
                    </p>
                    <div class="testimonial-author">
                        <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.25 (2).jpeg" alt="Julián Casablancas" class="author-img">
                        <div class="author-info">
                            <h4>Julián Casablancas</h4>
                            <p>Director General, TechCore Solutions</p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonio 2 (Oculto inicialmente por JS) -->
                <div class="testimonial-card" style="display: none;">
                    <span class="quote-icon">“</span>
                    <p class="testimonial-text">
                        La experiencia de compra de nuestra vivienda adosada en Sevilla ha sido intachable. Transparencia absoluta en los plazos y una ejecución técnica impecable. La atención al cliente y el soporte post-entrega marcan verdaderamente la diferencia.
                    </p>
                    <div class="testimonial-author">
                        <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.25 (3).jpeg" alt="María José Sánchez" class="author-img">
                        <div class="author-info">
                            <h4>María José Sánchez</h4>
                            <p>Propietaria de Residencial Sanlúcar</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         CALL TO ACTION (CTA)
         ========================================================================== -->
    <section class="cta-banner-section">
        <div class="container reveal">
            <div class="cta-banner-card">
                <h2>¿Listo para encontrar su inmueble ideal?</h2>
                <p>Solicite una asesoría personalizada hoy mismo y descubra las mejores promociones de nuestra cartera.</p>
                <a href="/contacto.php" class="btn btn-primary">Agendar Consultoría</a>
            </div>
        </div>
    </section>

</main>

<?php
// Incluir el pie de página
require_once __DIR__ . '/includes/footer.php';
?>
