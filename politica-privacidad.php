<?php
/**
 * @file politica-privacidad.php
 * @description Página legal de Política de Privacidad de acuerdo con el RGPD y LOPDGDD.
 * Comparte el header y footer corporativos para mantener la consistencia estética.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el helper de SEO y los componentes
require_once __DIR__ . '/includes/seo-helper.php';

// Configurar el objeto SEO específico
$seo = new SEOHelper(
    'Política de Privacidad',
    'Tratamiento de datos personales y política de privacidad de Ataire Soluciones Inmobiliarias Sevilla de acuerdo con el RGPD.'
);
$seo->setKeywords('politica privacidad ataire, rgpd ataire, proteccion de datos ataire');

// Incluir la cabecera
require_once __DIR__ . '/includes/header.php';
?>

<main style="padding-top: 100px;">
    <section class="section">
        <div class="container reveal" style="max-width: 800px;">
            <h1 style="font-size: var(--text-3xl); margin-bottom: var(--space-6); text-align: center; border-bottom: 2px solid var(--color-gold); padding-bottom: var(--space-3);">Política de Privacidad</h1>
            
            <p style="margin-bottom: var(--space-4);">
                Ataire Soluciones Inmobiliarias, S.L. está comprometida con la protección de la privacidad de sus usuarios y el tratamiento seguro de sus datos de carácter personal. A continuación, detallamos de forma transparente cómo recopilamos, tratamos y protegemos la información a través de este sitio web de acuerdo con el Reglamento (UE) 2016/679 (RGPD).
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">1. Responsable del Tratamiento</h3>
            <p style="margin-bottom: var(--space-4);">
                El responsable del tratamiento de los datos recabados en este sitio web es:<br>
                <strong>Ataire Soluciones Inmobiliarias, S.L.</strong><br>
                C.I.F.: B-00000000<br>
                Dirección Postal: Calle Sierpes 48, 3ºB, 41004 Sevilla<br>
                Email: info@ataire.com
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">2. Finalidad del Tratamiento</h3>
            <p style="margin-bottom: var(--space-4);">
                Tratamos los datos proporcionados por los usuarios con las siguientes finalidades principales:
            </p>
            <ul style="list-style-type: disc; padding-left: 20px; margin-bottom: var(--space-4); font-size: var(--text-sm); color: var(--text-secondary-dark);">
                <li style="margin-bottom: var(--space-2);">Gestionar las consultas, solicitudes de información y peticiones de dossiers comerciales recibidos a través del formulario de contacto general o de las landing pages de promociones específicas.</li>
                <li style="margin-bottom: var(--space-2);">Remitir nuestro boletín informativo de lanzamientos inmobiliarios y noticias del sector a aquellos usuarios que se hayan suscrito voluntariamente.</li>
                <li style="margin-bottom: var(--space-2);">Gestionar la relación contractual o precontractual en caso de que decida reservar un inmueble.</li>
            </ul>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">3. Legitimación del Tratamiento</h3>
            <p style="margin-bottom: var(--space-4);">
                La base legal para el tratamiento de sus datos es el <strong>consentimiento explícito</strong> del interesado al marcar la casilla de aceptación y enviar el formulario de contacto o suscripción. Para la gestión de visitas previas a la venta, la base legitimadora es la aplicación de medidas precontractuales.
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">4. Plazo de Conservación</h3>
            <p style="margin-bottom: var(--space-4);">
                Los datos personales proporcionados se conservarán durante el tiempo necesario para cumplir con la finalidad para la que se recabaron y para determinar las posibles responsabilidades que se pudieran derivar de dicha finalidad y de la legislación de protección de datos aplicable.
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">5. Derechos del Usuario</h3>
            <p style="margin-bottom: var(--space-4);">
                Tiene derecho a acceder a sus datos personales, solicitar la rectificación de los datos inexactos, solicitar su supresión cuando ya no sean necesarios, oponerse al tratamiento o solicitar la limitación del mismo. Para ejercer estos derechos, puede enviar una solicitud por escrito junto con una copia de su documento de identidad al correo electrónico <a href="mailto:info@ataire.com" style="color: var(--color-gold-dark); text-decoration: underline;">info@ataire.com</a>.
            </p>
        </div>
    </section>
</main>

<?php
// Incluir el pie de página
require_once __DIR__ . '/includes/footer.php';
?>
