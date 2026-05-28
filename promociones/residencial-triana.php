<?php
/**
 * @file residencial-triana.php
 * @description Landing page de conversión y posicionamiento SEO independiente
 * para la promoción inmobiliaria "Residencial Triana" en el barrio de Triana (Sevilla).
 * Dispone de cabecera temática, galería fotográfica premium, bloque destacado de precios
 * para entrega inmediata, especificaciones técnicas y formulario de captación optimizado.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el helper de SEO y los componentes
require_once __DIR__ . '/../includes/seo-helper.php';

// Configurar el objeto SEO específico para la promoción
$seo = new SEOHelper(
    'Residencial Triana | Viviendas de Lujo en Triana, Sevilla',
    'Exclusivo complejo de viviendas de diseño contemporáneo y acabados premium en pleno corazón de Triana, Sevilla. Listas para entregar. Garaje y trastero incluidos.'
);
$seo->setKeywords('pisos de obra nueva en triana, viviendas de lujo triana sevilla, residencial triana sevilla, comprar casa triana');
$seo->setOgType('article');
$seo->setOgImage('/Fotos promocion/Fachada.jpeg');

// Agregar esquema de datos estructurados para una oferta inmobiliaria
$seo->addJsonLd([
    "@context" => "https://schema.org",
    "@type" => "RealEstateListing",
    "name" => "Residencial Triana - Exclusividad Histórica",
    "description" => "Pisos de diseño contemporáneo listos para entrar a vivir en el barrio de Triana, Sevilla.",
    "image" => "/Fotos promocion/Fachada.jpeg",
    "datePosted" => "2026-02-10",
    "offers" => [
        "@type" => "Offer",
        "price" => "325000",
        "priceCurrency" => "EUR",
        "eligibleTransactionVolume" => [
            "@type" => "PriceSpecification",
            "price" => "325000",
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
    <section class="landing-hero" style="background-color: var(--color-dark-800);">
        <div class="container landing-hero-grid">
            <div class="landing-hero-content reveal">
                <span class="label" style="background-color: var(--color-gold); color: var(--color-dark-900);">Entrega Inmediata</span>
                <h1>Residencial Triana</h1>
                <p>
                    Viviendas de diseño contemporáneo y acabados premium en pleno corazón del emblemático barrio de Triana, Sevilla. Listas para entrar a vivir.
                </p>
            </div>
            <div class="landing-hero-image reveal reveal-delay-2">
                <img src="/Fotos promocion/Fachada.jpeg" alt="Perspectiva exterior de Residencial Triana">
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         GALERÍA EN CUADRÍCULA PREMIUM DE FOTOS
         ========================================================================== -->
    <section class="gallery-section">
        <div class="container">
            <div class="text-center reveal" style="margin-bottom: var(--space-8);">
                <span class="subtitle-small" style="color: var(--color-gold-dark); font-family: var(--font-heading); font-size: var(--text-xs); font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em;">Galería de Imágenes</span>
                <h2 style="font-size: var(--text-2xl); margin-top: 5px;">Diseño urbano de primer nivel</h2>
            </div>
            
            <div class="gallery-grid reveal">
                <!-- Imagen Grande -->
                <div class="large-img">
                    <img src="/Fotos promocion/Fachada esquina.jpeg" alt="Fachada lateral del Residencial Triana">
                </div>
                <!-- Imágenes Medianas -->
                <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.25 (6).jpeg" alt="Salón moderno del Residencial Triana">
                <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.25 (7).jpeg" alt="Dormitorio con acabados de alta gama">
                <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.25 (8).jpeg" alt="Cuarto de baño de diseño">
                <img src="/Fotos promocion/WhatsApp Image 2026-01-17 at 10.00.25 (9).jpeg" alt="Cocina completamente equipada">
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
                <span class="subtitle-small" style="color: var(--color-gold-dark); font-family: var(--font-heading); font-size: var(--text-xs); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: var(--space-2);">El Proyecto</span>
                <h2>Exclusividad Histórica</h2>
                <p>
                    Ubicado en una de las zonas más solicitadas de Sevilla capital, Residencial Triana aúna la riqueza cultural del barrio tradicional con el vanguardismo arquitectónico. Viviendas amplias con aislamientos térmico-acústicos de última generación y acabados de mármol y maderas nobles.
                </p>
                
                <div class="badges-row">
                    <div class="badge">
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                        <span>Entrega Llave en Mano</span>
                    </div>
                    <div class="badge">
                        <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        <span>Barrio de Triana</span>
                    </div>
                </div>
                
                <div style="border-top: 1px solid var(--color-light-300); padding-top: var(--space-6); text-align: left;">
                    <a href="/contacto.php?promocion=triana" class="btn btn-dark">Solicitar Visita Piloto</a>
                </div>
            </div>
            
            <!-- Columna Derecha: Tarjeta de Captación (Entrega Inmediata) -->
            <div class="landing-lead-card reveal reveal-delay-2" style="background-color: var(--color-dark-800);">
                <span class="card-label" style="color: var(--color-gold);">Últimas Unidades</span>
                <h3>Desde 325.000€</h3>
                <p>Plazas de garaje y trastero incluidos.</p>
                
                <!-- Mensaje de respuesta del formulario rápido -->
                <div id="form-message" class="form-message"></div>
                
                <!-- Formulario compacto para captación en AdWords/PPC -->
                <form id="ataire-contact-form" action="../enviar-contacto.php" method="POST">
                    <!-- Campo oculto para identificar el lead de esta landing -->
                    <input type="hidden" name="promocion_origen" value="Residencial Triana">
                    
                    <div class="form-group" style="margin-bottom: var(--space-3); text-align: left;">
                        <label for="nombre" class="form-label" style="color: var(--color-light-100);">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" style="background-color: var(--color-dark-900); border-color: var(--color-dark-700); color: var(--color-light-100);" placeholder="Tu nombre" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: var(--space-3); text-align: left;">
                        <label for="email" class="form-label" style="color: var(--color-light-100);">Email</label>
                        <input type="email" id="email" name="email" class="form-control" style="background-color: var(--color-dark-900); border-color: var(--color-dark-700); color: var(--color-light-100);" placeholder="email@ejemplo.com" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: var(--space-3); text-align: left;">
                        <label for="telefono" class="form-label" style="color: var(--color-light-100);">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" class="form-control" style="background-color: var(--color-dark-900); border-color: var(--color-dark-700); color: var(--color-light-100);" placeholder="666 666 666" required>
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
    </section>

</main>

<?php
// Incluir el pie de página
require_once __DIR__ . '/../includes/footer.php';
?>
