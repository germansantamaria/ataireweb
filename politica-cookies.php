<?php
/**
 * @file politica-cookies.php
 * @description Página legal de Política de Cookies de acuerdo con la LSSI-CE.
 * Comparte el header y footer corporativos para mantener la consistencia estética.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el helper de SEO y los componentes
require_once __DIR__ . '/includes/seo-helper.php';

// Configurar el objeto SEO específico
$seo = new SEOHelper(
    'Política de Cookies',
    'Información detallada sobre el uso de cookies propias y de terceros en el sitio web de Ataire Soluciones Inmobiliarias Sevilla.'
);
$seo->setKeywords('politica cookies ataire, cookies ataire, desactivar cookies ataire');

// Incluir la cabecera
require_once __DIR__ . '/includes/header.php';
?>

<main style="padding-top: 100px;">
    <section class="section">
        <div class="container reveal" style="max-width: 800px;">
            <h1 style="font-size: var(--text-3xl); margin-bottom: var(--space-6); text-align: center; border-bottom: 2px solid var(--color-gold); padding-bottom: var(--space-3);">Política de Cookies</h1>
            
            <p style="margin-bottom: var(--space-4);">
                En Ataire Soluciones Inmobiliarias utilizamos cookies y tecnologías similares propias y de terceros para optimizar su experiencia de navegación, analizar el rendimiento de nuestro sitio web y mostrarle publicidad adaptada a sus preferencias en base a sus hábitos de navegación.
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">1. ¿Qué es una Cookie?</h3>
            <p style="margin-bottom: var(--space-4);">
                Una cookie es un pequeño archivo de texto que un sitio web almacena en el navegador de su ordenador, smartphone o tableta cuando lo visita. Las cookies permiten, entre otras cosas, almacenar y recuperar información sobre los hábitos de navegación del usuario o de su equipo, recordar sus preferencias técnicas y optimizar el rendimiento del portal.
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">2. Tipos de Cookies Utilizadas</h3>
            <p style="margin-bottom: var(--space-4);">
                Este sitio web utiliza las siguientes tipologías de cookies:
            </p>
            <ul style="list-style-type: disc; padding-left: 20px; margin-bottom: var(--space-4); font-size: var(--text-sm); color: var(--text-secondary-dark);">
                <li style="margin-bottom: var(--space-2);"><strong>Cookies Técnicas Obligatorias:</strong> Son indispensables para el correcto funcionamiento del sitio. Permiten la navegación, el control del tráfico de red y la gestión de la sesión del usuario (incluyendo la grabación de la propia aceptación o rechazo de cookies).</li>
                <li style="margin-bottom: var(--space-2);"><strong>Cookies de Personalización o Funcionales:</strong> Recuerdan la configuración o las preferencias escogidas por el usuario (como el idioma seleccionado o la resolución de pantalla) para mejorar su experiencia.</li>
                <li style="margin-bottom: var(--space-2);"><strong>Cookies de Análisis Estadístico (Opcionales):</strong> Tratadas por nosotros o por terceros (como Google Analytics), nos permiten cuantificar el número de usuarios y realizar mediciones y análisis estadísticos del comportamiento para introducir mejoras en la estructura y velocidad del sitio.</li>
            </ul>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">3. ¿Cómo Deshabilitar o Eliminar las Cookies?</h3>
            <p style="margin-bottom: var(--space-4);">
                El usuario puede en cualquier momento bloquear, restringir o eliminar las cookies instaladas en su equipo mediante la configuración de las opciones del navegador que tenga instalado. A continuación, indicamos los enlaces oficiales para los navegadores más utilizados:
            </p>
            <ul style="list-style-type: disc; padding-left: 20px; margin-bottom: var(--space-4); font-size: var(--text-sm); color: var(--text-secondary-dark);">
                <li style="margin-bottom: var(--space-2);"><a href="https://support.google.com/chrome/answer/95647" target="_blank" style="color: var(--color-gold-dark); text-decoration: underline;">Google Chrome</a></li>
                <li style="margin-bottom: var(--space-2);"><a href="https://support.mozilla.org/es/kb/habilitar-y-deshabilitar-cookies-sitios-web-rastrear-preferencias" target="_blank" style="color: var(--color-gold-dark); text-decoration: underline;">Mozilla Firefox</a></li>
                <li style="margin-bottom: var(--space-2);"><a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" style="color: var(--color-gold-dark); text-decoration: underline;">Apple Safari</a></li>
                <li style="margin-bottom: var(--space-2);"><a href="https://support.microsoft.com/es-es/windows/eliminar-y-administrar-cookies-168dab11-0753-043d-7c16-ede5947fc64d" target="_blank" style="color: var(--color-gold-dark); text-decoration: underline;">Microsoft Edge</a></li>
            </ul>
        </div>
    </section>
</main>

<?php
// Incluir el pie de página
require_once __DIR__ . '/includes/footer.php';
?>
