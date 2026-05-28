<?php
/**
 * @file promociones.php
 * @description Catálogo general de promociones inmobiliarias activas de Ataire.
 * Muestra el listado de proyectos vigentes en la provincia de Sevilla, incorporando
 * filtros interactivos y tarjetas detalladas de especificaciones con enlaces directos
 * a sus respectivas landing pages optimizadas para campañas de marketing.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el helper de SEO y los componentes
require_once __DIR__ . '/includes/seo-helper.php';

// Configurar el objeto SEO específico para Promociones
$seo = new SEOHelper(
    'Promociones Activas en Sevilla | Viviendas Exclusivas',
    'Explore nuestra selección de promociones activas de obra nueva y entrega inmediata en Sevilla. Residenciales de lujo con acabados premium y sostenibilidad certificada.'
);
$seo->setKeywords('viviendas obra nueva sevilla, comprar casa sevilla, residencial sanlucar, promociones inmobiliarias sevilla, pisos de lujo sevilla');

// Incluir la cabecera
require_once __DIR__ . '/includes/header.php';
?>

<main>
    
    <!-- ==========================================================================
         CABECERA DE PÁGINA (PAGE HEADER)
         ========================================================================== -->
    <header class="page-header">
        <div class="container reveal">
            <h1>Nuestras Promociones</h1>
            <p>Viviendas exclusivas con calidades de primera en ubicaciones estratégicas de Sevilla.</p>
        </div>
    </header>

    <!-- ==========================================================================
         SECCIÓN DE CATÁLOGO (FILTROS Y GRID)
         ========================================================================== -->
    <section class="section">
        <div class="container">
            
            <!-- Barra de Filtros Interactivos -->
            <div class="catalog-filters-bar reveal">
                <div class="filters-title">
                    <h2>Proyectos Disponibles</h2>
                    <p>Encuentre el hogar ideal para su estilo de vida</p>
                </div>
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">Todas</button>
                    <button class="filter-btn" data-filter="obra-nueva">Obra Nueva</button>
                    <button class="filter-btn" data-filter="inmediata">Inmediata</button>
                </div>
            </div>
            
            <!-- Grid de Promociones Inmobiliarias -->
            <div class="promo-grid">
                
                <!-- Promoción 1: Residencial Sanlúcar (Obra Nueva) -->
                <article class="promo-card reveal" data-category="obra-nueva">
                    <div class="promo-card-img">
                        <span class="promo-status-tag">Obra Nueva</span>
                        <img src="/Fotos promocion/Fachada esquina.jpeg" alt="Residencial Sanlúcar en Sanlúcar La Mayor">
                    </div>
                    <div class="promo-card-body">
                        <span class="location">Sanlúcar La Mayor</span>
                        <h3>Residencial Sanlúcar</h3>
                        <p class="excerpt">
                            Ubicación privilegiada con interiores amplios y luminosos. Complejo de viviendas unifamiliares sostenibles con jardines y terrazas privadas.
                        </p>
                        
                        <div class="promo-card-specs">
                            <div class="spec" title="Dormitorios">
                                <svg viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>
                                <span>3-4 Dorm.</span>
                            </div>
                            <div class="spec" title="Baños">
                                <svg viewBox="0 0 24 24"><path d="M20 13V4c0-1.1-.9-2-2-2H6c-1.1 0-2 .9-2 2v9c0 2.3 1.4 4.3 3.5 5.2L6 22h2.2l1.6-3.2h4.4l1.6 3.2H18l-1.5-3.8c2.1-.9 3.5-2.9 3.5-5.2zM6 4h12v4H6V4zm6 12.5c-1.9 0-3.5-1.6-3.5-3.5H12v3.5z"/></svg>
                                <span>2-3 Baños</span>
                            </div>
                            <div class="spec" title="Certificado energético">
                                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                                <span>Eficiencia A</span>
                            </div>
                        </div>
                        
                        <div class="promo-card-footer">
                            <div class="promo-price">
                                <span class="label">Precios desde</span>
                                <span class="val">215.000€</span>
                            </div>
                            <a href="/promociones/residencial-sanlucar.php" class="btn btn-dark">Ver Promoción</a>
                        </div>
                    </div>
                </article>
                
                <!-- Promoción 2: Residencial Triana (Entrega Inmediata) -->
                <article class="promo-card reveal reveal-delay-2" data-category="inmediata">
                    <div class="promo-card-img">
                        <span class="promo-status-tag" style="background-color: var(--color-gold); color: var(--color-dark-900);">Inmediata</span>
                        <img src="/Fotos promocion/Fachada.jpeg" alt="Residencial Triana en Sevilla">
                    </div>
                    <div class="promo-card-body">
                        <span class="location">Triana, Sevilla</span>
                        <h3>Residencial Triana</h3>
                        <p class="excerpt">
                            Viviendas de diseño contemporáneo y acabados premium en pleno corazón de Triana. Listas para entrar a vivir de inmediato.
                        </p>
                        
                        <div class="promo-card-specs">
                            <div class="spec" title="Dormitorios">
                                <svg viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>
                                <span>2-3 Dorm.</span>
                            </div>
                            <div class="spec" title="Baños">
                                <svg viewBox="0 0 24 24"><path d="M20 13V4c0-1.1-.9-2-2-2H6c-1.1 0-2 .9-2 2v9c0 2.3 1.4 4.3 3.5 5.2L6 22h2.2l1.6-3.2h4.4l1.6 3.2H18l-1.5-3.8c2.1-.9 3.5-2.9 3.5-5.2zM6 4h12v4H6V4zm6 12.5c-1.9 0-3.5-1.6-3.5-3.5H12v3.5z"/></svg>
                                <span>2 Baños</span>
                            </div>
                            <div class="spec" title="Certificado energético">
                                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                                <span>Eficiencia B</span>
                            </div>
                        </div>
                        
                        <div class="promo-card-footer">
                            <div class="promo-price">
                                <span class="label">Precios desde</span>
                                <span class="val">325.000€</span>
                            </div>
                            <a href="/promociones/residencial-triana.php" class="btn btn-dark">Ver Promoción</a>
                        </div>
                    </div>
                </article>
                
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECCIÓN DE CAPTACIÓN / NEWSLETTER INFERIOR
         ========================================================================== -->
    <section class="section section-bg-dark text-center">
        <div class="container reveal">
            <span class="subtitle-small" style="color: var(--color-gold); font-family: var(--font-heading); font-size: var(--text-xs); font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em;">Oportunidad Única</span>
            <h2 style="font-size: var(--text-3xl); margin-top: 5px; margin-bottom: var(--space-3); color: var(--color-light-100);">No pierdas la oportunidad</h2>
            <p style="color: var(--text-secondary-light); max-width: 580px; margin: 0 auto var(--space-8) auto;">
                Recibe acceso anticipado a nuestras nuevas promociones y lanzamientos exclusivos en la zona de Sevilla.
            </p>
            
            <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Gracias por suscribirse a nuestra lista de lanzamientos.'); this.reset();" style="max-width: 500px; margin: 0 auto; display: flex; gap: var(--space-2);">
                <input type="email" placeholder="Tu email" aria-label="Introducir correo para alertas" required style="flex-grow: 1; background-color: var(--color-dark-800); border: 1px solid var(--color-dark-700); padding: var(--space-3) var(--space-4); border-radius: var(--radius-sm); color: var(--color-light-100); font-size: var(--text-sm);">
                <button type="submit" class="btn btn-primary" style="flex-shrink: 0; padding: var(--space-3) var(--space-8);">Suscribirse</button>
            </form>
        </div>
    </section>

</main>

<!-- Lógica JS específica para el filtrado en el catálogo -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.promo-card');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Quitar clase activa de todos los botones y añadirla al pulsado
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            const filterValue = button.getAttribute('data-filter');

            cards.forEach(card => {
                const category = card.getAttribute('data-category');
                
                if (filterValue === 'all' || category === filterValue) {
                    card.style.display = 'block';
                    // Disparar un re-calculado de visibilidad para Intersection Observer
                    card.classList.add('active');
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php
// Incluir el pie de página
require_once __DIR__ . '/includes/footer.php';
?>
