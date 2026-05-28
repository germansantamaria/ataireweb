<?php
/**
 * @file footer.php
 * @description Pie de página corporativo reutilizable.
 * Cierra la estructura semántica de la página, incluye los enlaces legales,
 * el faldón dinámico de cookies (cumplimiento RGPD) y enlaza la carga de scripts de cliente JS.
 *
 * @author Antigravity
 * @version 1.0.0
 */
?>
    <!-- PIE DE PÁGINA (FOOTER SEMÁNTICO) -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                
                <!-- Columna 1: Información de Marca -->
                <div class="footer-info">
                    <a href="/index.php" class="footer-logo" aria-label="Volver al Inicio">
                        <img src="/Disenos-viejos/logo-ataire.png" alt="Ataire Soluciones Inmobiliarias">
                    </a>
                    <p style="margin-top: 15px;">
                        Soluciones inmobiliarias de alto nivel. Construyendo con visión y precisión desde hace más de tres décadas.
                    </p>
                </div>
                
                <!-- Columna 2: Datos de Contacto Físico -->
                <div class="footer-col">
                    <h3 class="footer-title">Contacto</h3>
                    <ul class="footer-contact">
                        <li>
                            <!-- Icono SVG de Localización -->
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                            <span>Calle Sierpes 48-3ºB, Sevilla</span>
                        </li>
                        <li>
                            <!-- Icono SVG de Teléfono -->
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                            </svg>
                            <span>954 44 44 44</span>
                        </li>
                        <li>
                            <!-- Icono SVG de Correo Electrónico -->
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                            <a href="mailto:info@ataire.com">info@ataire.com</a>
                        </li>
                    </ul>
                </div>
                
                <!-- Columna 3: Enlaces de Exploración Rápida -->
                <div class="footer-col">
                    <h3 class="footer-title">Explorar</h3>
                    <ul class="footer-links">
                        <li><a href="/index.php">Inicio</a></li>
                        <li><a href="/nosotros.php">Sobre Nosotros</a></li>
                        <li><a href="/promociones.php">Promociones</a></li>
                        <li><a href="/contacto.php">Contacto</a></li>
                    </ul>
                </div>
                
                <!-- Columna 4: Boletín Informativo (Newsletter) -->
                <div class="footer-col">
                    <h3 class="footer-title">Boletín</h3>
                    <div class="footer-newsletter">
                        <p>Manténgase informado sobre nuestras novedades.</p>
                        <form class="newsletter-form" action="#" method="POST" onsubmit="event.preventDefault(); alert('Gracias por suscribirse a nuestro boletín.'); this.reset();">
                            <input type="email" placeholder="Su email" class="newsletter-input" aria-label="Introducir correo para boletín" required>
                            <button type="submit" class="newsletter-btn">OK</button>
                        </form>
                    </div>
                </div>
                
            </div>
            
            <!-- Faldón Inferior de Derechos y Enlaces Legales -->
            <div class="footer-bottom">
                <div class="footer-copyright">
                    © <?php echo date('Y'); ?> ATAIRE Soluciones Inmobiliarias. Todos los derechos reservados.
                </div>
                <div class="footer-legal-links">
                    <a href="/aviso-legal.php">Aviso Legal</a>
                    <a href="/politica-privacidad.php">Privacidad</a>
                    <a href="/politica-cookies.php">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- FALDÓN DE COOKIES REGLAMENTARIO (GDPR COMPLIANCE BANNER) -->
    <div class="cookies-banner" id="cookies-banner">
        <div class="container cookies-container">
            <div class="cookies-text">
                Utilizamos cookies propias y de terceros para analizar su navegación con fines estadísticos y publicitarios, ayudándonos a mejorar nuestros servicios. Puede aceptar todas las cookies, rechazarlas o configurar sus preferencias en nuestra <a href="/politica-cookies.php">Política de Cookies</a>.
            </div>
            <div class="cookies-actions">
                <button type="button" class="btn btn-secondary" id="cookies-reject">Rechazar</button>
                <button type="button" class="btn btn-primary" id="cookies-accept">Aceptar Todo</button>
            </div>
        </div>
    </div>

    <!-- CARGA DE SCRIPTS JAVASCRIPT -->
    <script src="/assets/js/cookies.js" defer></script>
    <script src="/assets/js/main.js" defer></script>
</body>
</html>
