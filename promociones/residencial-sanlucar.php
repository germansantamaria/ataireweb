<?php
/**
 * @file residencial-sanlucar.php
 * @description Landing page de conversión y posicionamiento SEO independiente
 * para la promoción inmobiliaria "Residencial Sanlúcar" en Sanlúcar La Mayor (Sevilla).
 * Dispone de una cabecera temática, galería fotográfica premium, bloque destacado de precios,
 * especificaciones técnicas y un formulario optimizado para captación en campañas de pago.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el helper de SEO y los componentes
require_once __DIR__ . '/../includes/seo-helper.php';

// Configurar el objeto SEO específico para la promoción
$seo = new SEOHelper(
    'Residencial Sanlúcar | Obra Nueva en Sanlúcar La Mayor',
    'Descubra el Residencial Sanlúcar: complejo exclusivo de viviendas unifamiliares con diseño vanguardista, terrazas privadas, garaje e innovación en sostenibilidad Clase A.'
);
$seo->setKeywords('pisos obra nueva sanlucar la mayor, chalet sanlucar la mayor, residencial sanlucar, comprar casa sanlucar la mayor');
$seo->setOgType('article');
$seo->setOgImage('/Fotos promocion/Fachada esquina.jpeg');

// Agregar esquema de datos estructurados para una oferta inmobiliaria
$seo->addJsonLd([
    "@context" => "https://schema.org",
    "@type" => "RealEstateListing",
    "name" => "Residencial Sanlúcar - Viviendas de Autor",
    "description" => "Complejo de viviendas unifamiliares de diseño contemporáneo y alta eficiencia energética en Sanlúcar La Mayor.",
    "image" => "/Fotos promocion/Fachada esquina.jpeg",
    "datePosted" => "2026-01-15",
    "offers" => [
        "@type" => "Offer",
        "price" => "215000",
        "priceCurrency" => "EUR",
        "eligibleTransactionVolume" => [
            "@type" => "PriceSpecification",
            "price" => "215000",
            "priceCurrency" => "EUR",
            "valueAddedTaxIncluded" => true
        ]
    ]
]);

// Incluir la cabecera
require_once __DIR__ . '/../includes/header.php';
?>

<main>
    
    <!-- ==========================================================================
         HERO LANDING DE LA PROMOCIÓN
         ========================================================================== -->
    <section class="landing-hero">
        <div class="container landing-hero-grid">
            <div class="landing-hero-content reveal">
                <span class="label">Nueva Promoción</span>
                <h1>Sanlúcar La Mayor</h1>
                <p>
                    Descubre nuestro nuevo complejo residencial de diseño vanguardista con acabados de alta calidad y espacios pensados para el bienestar.
                </p>
            </div>
            <div class="landing-hero-image reveal reveal-delay-2">
                <img src="/Fotos promocion/Fachada esquina.jpeg" alt="Perspectiva 3D del Residencial Sanlúcar">
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         GALERÍA EN CUADRÍCULA PREMIUM DE FOTOS REALES / RENDERS
         ========================================================================== -->
    <section class="gallery-section">
        <div class="container">
            <div class="text-center reveal" style="margin-bottom: var(--space-8);">
                <span class="subtitle-small" style="color: var(--color-gold-dark); font-family: var(--font-heading); font-size: var(--text-xs); font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em;">Galería de Imágenes</span>
                <h2 style="font-size: var(--text-2xl); margin-top: 5px;">Exclusividad en cada detalle</h2>
            </div>
            
            <div class="gallery-grid reveal">
                <!-- Imagen Grande -->
                <div class="large-img">
                    <img src="/Fotos promocion/Fachada.jpeg" alt="Fachada principal del Residencial">
                </div>
                <!-- Imágenes Medianas -->
                <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.22.jpeg" alt="Interior salón y comedor del Residencial">
                <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.23.jpeg" alt="Dormitorio principal con gran iluminación">
                <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.25 (10).jpeg" alt="Cocina de diseño contemporáneo">
                <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.25 (11).jpeg" alt="Detalle del cuarto de baño premium">
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         INFORMACIÓN TÉCNICA Y FORMULARIO DE CAPTACIÓN DIRECTA
         ========================================================================== -->
    <section class="landing-info-section">
        <div class="container landing-info-grid">
            
            <!-- Columna Izquierda: Descripción del Proyecto -->
            <div class="landing-desc-card reveal">
                <span class="subtitle-small" style="color: var(--color-gold-dark); font-family: var(--font-heading); font-size: var(--text-xs); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: var(--space-2);">Detalles del Proyecto</span>
                <h2>Viviendas de Autor</h2>
                <p>
                    Este proyecto en Sanlúcar La Mayor redefine la vida urbana con un enfoque en la sostenibilidad y el diseño contemporáneo. Cada unidad ha sido diseñada para maximizar la luz natural, con amplias terrazas y acabados premium que garantizan una inversión segura y un hogar excepcional en Sevilla.
                </p>
                
                <div class="badges-row">
                    <div class="badge">
                        <!-- Icono SVG de check o eficiencia -->
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                        <span>Eficiencia Clase A</span>
                    </div>
                    <div class="badge">
                        <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        <span>Centro de Sanlúcar</span>
                    </div>
                </div>
                
                <div style="border-top: 1px solid var(--color-light-300); padding-top: var(--space-6); text-align: left;">
                    <a href="/contacto.php?promocion=sanlucar" class="btn btn-dark">Solicitar Dossier Informativo</a>
                </div>
            </div>
            
            <!-- Columna Derecha: Tarjeta de Captación (Oferta de Lanzamiento) -->
            <div class="landing-lead-card reveal reveal-delay-2">
                <span class="card-label">Oferta de Lanzamiento</span>
                <h3>Desde 215.000€</h3>
                <p>Plazas de garaje y trastero incluidos.</p>
                
                <!-- Mensaje de respuesta del formulario rápido -->
                <div id="form-message" class="form-message"></div>
                
                <!-- Formulario compacto para captación en AdWords/PPC -->
                <form id="ataire-contact-form" action="../enviar-contacto.php" method="POST">
                    <!-- Campo oculto para identificar el lead de esta landing -->
                    <input type="hidden" name="promocion_origen" value="Residencial Sanlúcar">
                    
                    <div class="form-group" style="margin-bottom: var(--space-3); text-align: left;">
                        <label for="nombre" class="form-label" style="color: var(--color-light-100);">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" style="background-color: var(--color-dark-800); border-color: var(--color-dark-700); color: var(--color-light-100);" placeholder="Tu nombre" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: var(--space-3); text-align: left;">
                        <label for="email" class="form-label" style="color: var(--color-light-100);">Email</label>
                        <input type="email" id="email" name="email" class="form-control" style="background-color: var(--color-dark-800); border-color: var(--color-dark-700); color: var(--color-light-100);" placeholder="email@ejemplo.com" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: var(--space-3); text-align: left;">
                        <label for="telefono" class="form-label" style="color: var(--color-light-100);">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" class="form-control" style="background-color: var(--color-dark-800); border-color: var(--color-dark-700); color: var(--color-light-100);" placeholder="666 666 666" required>
                    </div>
                    
                    <div class="form-checkbox" style="margin-bottom: var(--space-4); text-align: left;">
                        <label class="checkbox-label" style="color: var(--text-secondary-light);">
                            <input type="checkbox" name="privacidad" value="aceptado" required>
                            <span>Acepto la <a href="/politica-privacidad.php" target="_blank" style="color: var(--color-gold);">Política de Privacidad</a></span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-submit" style="width: 100%; border: 1px solid var(--color-gold);">
                        Contactar Asesor
                    </button>
                </form>
            </div>
            
        </div>
        
        <!-- ==========================================================================
             SECCIÓN EXTRAS / OTROS MODELOS DE ESTA PROMOCIÓN
             ========================================================================== -->
        <div class="container">
            <div class="extras-grid reveal">
                
                <!-- Tarjeta 1: Áticos Exclusivos -->
                <div class="extra-card">
                    <div class="icon-placeholder">
                        <!-- Icono de Ático / Vistas -->
                        <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/></svg>
                    </div>
                    <h4>Áticos Exclusivos</h4>
                    <p>Viviendas de última planta con terrazas privadas de más de 40m² y vistas panorámicas.</p>
                    <div class="extra-footer">
                        <span style="font-size: var(--text-xs); color: var(--color-success); font-weight: 700;">Ahorro de lanzamiento</span>
                        <span class="price-tag">15.000€</span>
                    </div>
                </div>
                
                <!-- Tarjeta 2: Villas de Lujo -->
                <div class="extra-card">
                    <div class="icon-placeholder">
                        <!-- Icono de Villa / Casa con Jardín -->
                        <svg viewBox="0 0 24 24"><path d="M12 5.69l5 4.5V18h-2v-6H9v6H7v-7.81l5-4.5M12 3L2 12h3v8h6v-6h2v6h6v-8h3L12 3z"/></svg>
                    </div>
                    <h4>Villas de Lujo</h4>
                    <p>Casas unifamiliares con jardín propio y acabados de lujo altamente personalizables.</p>
                    <div class="extra-footer">
                        <span style="font-size: var(--text-xs); color: var(--color-success); font-weight: 700;">Descuento exclusivo</span>
                        <span class="price-tag">-5%</span>
                    </div>
                </div>
                
                <!-- Tarjeta 3: Pack Mobiliario -->
                <div class="extra-card">
                    <div class="icon-placeholder">
                        <!-- Icono de Mobiliario / Sillón -->
                        <svg viewBox="0 0 24 24"><path d="M20 8h-3V4H3v12h14v-4h3c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-5-2v8H5V6h10zm5 4h-3v2h3v-2z"/></svg>
                    </div>
                    <h4>Pack Mobiliario</h4>
                    <p>Completa tu nueva vivienda con nuestro servicio de interiorismo y equipamiento premium.</p>
                    <div class="extra-footer">
                        <span style="font-size: var(--text-xs); color: var(--text-secondary-dark);">Desde</span>
                        <span class="price-tag">4.500€</span>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

</main>

<?php
// Incluir el pie de página
require_once __DIR__ . '/../includes/footer.php';
?>
