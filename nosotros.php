<?php
/**
 * @file nosotros.php
 * @description Página corporativa "Nosotros" para Ataire Soluciones Inmobiliarias.
 * Muestra la historia, trayectoria, valores definitorios de la firma, capacidades
 * estratégicas de gestión integral y el manifiesto corporativo de su Misión,
 * diseñado a partir de los contenidos de los planos de diseño previos.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el helper de SEO y los componentes
require_once __DIR__ . '/includes/seo-helper.php';

// Configurar el objeto SEO específico para Nosotros
$seo = new SEOHelper(
    'Sobre Nosotros | Construyendo el Futuro de la Vivienda',
    'Conoce la trayectoria de Ataire Soluciones Inmobiliarias en Sevilla. Promoción inmobiliaria con excelencia técnica, compromiso real y desarrollo sostenible desde 1988.'
);
$seo->setKeywords('nosotros ataire, ataire soluciones inmobiliarias, trayectoria ataire, mision valores inmobiliaria sevilla');

// Incluir la cabecera
require_once __DIR__ . '/includes/header.php';
?>

<main>
    
    <!-- ==========================================================================
         CABECERA DE PÁGINA (PAGE HEADER)
         ========================================================================== -->
    <header class="page-header">
        <div class="container reveal">
            <h1>Construyendo el Futuro de la Vivienda</h1>
            <p>
                Desde 1988, Ataire Soluciones Inmobiliarias se ha consolidado como un referente de prestigio y seriedad en el sector de la promoción inmobiliaria, uniendo experiencia y visión de futuro.
            </p>
        </div>
    </header>

    <!-- ==========================================================================
         SECCIÓN TRAYECTORIA (HISTORIA Y EQUIPO)
         ========================================================================== -->
    <section class="trajectory-section">
        <div class="container trajectory-grid">
            <div class="trajectory-content reveal">
                <h2>Nuestra Trayectoria</h2>
                <p>
                    Valores como el trabajo y la responsabilidad son los pilares sobre los que se cimenta la dilatada experiencia de Ataire Soluciones Inmobiliarias. Nuestra firma se dedica al servicio integral de la promoción y gestión inmobiliaria.
                </p>
                <p>
                    Integrada por profesionales con amplia experiencia en todos los campos del sector, Ataire se ha consolidado como una firma de garantía dentro del sector inmobiliario andaluz y un referente en el área metropolitana de Sevilla.
                </p>
            </div>
            <div class="trajectory-image reveal reveal-delay-2">
                <!-- Imagen en blanco y negro del equipo histórico o edificio corporativo representativo -->
                <img src="/Fotos promocion/Fachada.jpeg" alt="Equipo profesional e histórico de Ataire Soluciones Inmobiliarias" style="filter: grayscale(100%);">
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECCIÓN VALORES QUE NOS DEFINEN (3 COLUMNAS INTERACTIVAS)
         ========================================================================== -->
    <section class="values-section section-bg-light">
        <div class="container">
            <div class="text-center reveal" style="margin-bottom: var(--space-8);">
                <h2>Valores que nos Definen</h2>
                <div style="width: 50px; height: 3px; background-color: var(--color-gold); margin: var(--space-2) auto 0 auto;"></div>
            </div>
            
            <div class="values-grid">
                
                <!-- Valor 1: Excelencia Técnica -->
                <div class="value-card reveal">
                    <div class="value-icon">
                        <!-- Icono de medalla con estrella -->
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H7c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"/></svg>
                    </div>
                    <h3>Excelencia Técnica</h3>
                    <p>Supervisión técnica rigurosa y control de calidad en cada fase de la obra civil y edificación.</p>
                </div>
                
                <!-- Valor 2: Compromiso Real -->
                <div class="value-card reveal reveal-delay-1">
                    <div class="value-icon">
                        <!-- Icono de apretón de manos -->
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 16H9v-2h2v2zm0-4H9V7h2v7zm4 2h-2v-2h2v2zm0-4h-2V7h2v7z"/></svg>
                    </div>
                    <h3>Compromiso Real</h3>
                    <p>Transparencia absoluta en cada contrato y un firme respeto por los plazos y necesidades de nuestros clientes.</p>
                </div>
                
                <!-- Valor 3: Desarrollo Sostenible -->
                <div class="value-card reveal reveal-delay-2">
                    <div class="value-icon">
                        <!-- Icono de edificio sostenible -->
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                    </div>
                    <h3>Desarrollo Sostenible</h3>
                    <p>Integramos el respeto hacia el patrimonio inmobiliario existente y el medio ambiente en cada proyecto.</p>
                </div>
                
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECCIÓN CAPACIDADES ESTRATÉGICAS Y MISIÓN (GRID DE CONTRASTE)
         ========================================================================== -->
    <section class="capabilities-section">
        <div class="container capabilities-grid">
            
            <!-- Izquierda: Listado de Capacidades -->
            <div class="capabilities-list reveal">
                <h2>Capacidades Estratégicas</h2>
                <p class="desc">
                    Abarcamos el proceso completo de la promoción inmobiliaria, desde la adquisición y desarrollo del suelo hasta la entrega de llaves.
                </p>
                <div class="check-list">
                    <div class="check-item">
                        <!-- Checkmark Icono -->
                        <svg class="check-icon" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.42L9 19 21 7l-1.42-1.42z"/></svg>
                        <span>Soporte para la gestión de venta y alquiler de activos.</span>
                    </div>
                    <div class="check-item">
                        <svg class="check-icon" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.42L9 19 21 7l-1.42-1.42z"/></svg>
                        <span>Servicios de auditoría de activos inmobiliarios.</span>
                    </div>
                    <div class="check-item">
                        <svg class="check-icon" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.42L9 19 21 7l-1.42-1.42z"/></svg>
                        <span>Estudios de mercado y viabilidad para la toma de decisiones.</span>
                    </div>
                    <div class="check-item">
                        <svg class="check-icon" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.42L9 19 21 7l-1.42-1.42z"/></svg>
                        <span>Gestión integral del activo en cualquier fase.</span>
                    </div>
                </div>
            </div>
            
            <!-- Derecha: Bloque Azul Oscuro Misión -->
            <div class="reveal reveal-delay-2">
                <div class="mission-card">
                    <h3>Nuestra Misión</h3>
                    <blockquote class="mission-quote">
                        "Adecuar las viviendas e inmuebles que entregamos a las necesidades de nuestros clientes, manteniendo un profundo respeto hacia el patrimonio inmobiliario de nuestras ciudades."
                    </blockquote>
                    <div class="mission-signature">
                        <h4>Ataire Soluciones Inmobiliarias</h4>
                        <p>Líderes en Promoción Inmobiliaria</p>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

</main>

<?php
// Incluir el pie de página
require_once __DIR__ . '/includes/footer.php';
?>
