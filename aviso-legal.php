<?php
/**
 * @file aviso-legal.php
 * @description Página legal de Aviso Legal obligatoria de acuerdo con la LSSI-CE.
 * Comparte el header y footer corporativos para mantener la consistencia estética.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Requerir el helper de SEO y los componentes
require_once __DIR__ . '/includes/seo-helper.php';

// Configurar el objeto SEO específico
$seo = new SEOHelper(
    'Aviso Legal',
    'Condiciones de uso y aviso legal del sitio web de Ataire Soluciones Inmobiliarias Sevilla.'
);
$seo->setKeywords('aviso legal ataire, condiciones de uso ataire, ataire sevilla');

// Incluir la cabecera
require_once __DIR__ . '/includes/header.php';
?>

<main style="padding-top: 100px;">
    <section class="section">
        <div class="container reveal" style="max-width: 800px;">
            <h1 style="font-size: var(--text-3xl); margin-bottom: var(--space-6); text-align: center; border-bottom: 2px solid var(--color-gold); padding-bottom: var(--space-3);">Aviso Legal</h1>
            
            <p style="margin-bottom: var(--space-4);">
                En cumplimiento del artículo 10 de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y Comercio Electrónico (LSSI-CE), se exponen a continuación los datos identificativos de la empresa propietaria de este sitio web:
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">1. Datos Identificativos</h3>
            <p style="margin-bottom: var(--space-4);">
                El titular del sitio web es <strong>Ataire Soluciones Inmobiliarias, S.L.</strong>, con domicilio social en Calle Sierpes 48, 3ºB, 41004 Sevilla, provista de C.I.F. número B-00000000 e inscrita en el Registro Mercantil de Sevilla al Tomo 0000, Folio 00, Hoja SE-0000. Correo electrónico de contacto: <a href="mailto:info@ataire.com" style="color: var(--color-gold-dark); text-decoration: underline;">info@ataire.com</a>.
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">2. Condiciones de Uso</h3>
            <p style="margin-bottom: var(--space-4);">
                El acceso y/o uso de este portal atribuye la condición de USUARIO, que acepta, desde dicho acceso y/o uso, las Condiciones Generales de Uso aquí reflejadas. El usuario asume la responsabilidad del uso del portal. Dicha responsabilidad se extiende al registro o envío de formularios que fuese necesario para acceder a determinados servicios o contenidos.
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">3. Propiedad Intelectual e Industrial</h3>
            <p style="margin-bottom: var(--space-4);">
                Ataire Soluciones Inmobiliarias es propietaria de todos los derechos de propiedad intelectual e industrial de su página web, así como de los elementos contenidos en la misma (a título enunciativo, imágenes, sonido, audio, vídeo, software o textos; marcas o logotipos, combinaciones de colores, estructura y diseño, selección de materiales usados, etc.), titularidad de Ataire o bien de sus licenciantes. Todos los derechos reservados.
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">4. Exclusión de Garantías y Responsabilidad</h3>
            <p style="margin-bottom: var(--space-4);">
                Ataire Soluciones Inmobiliarias no se hace responsable, en ningún caso, de los daños y perjuicios de cualquier naturaleza que pudieran ocasionar, a título enunciativo: errores u omisiones en los contenidos, falta de disponibilidad del portal o la transmisión de virus o programas maliciosos o lesivos en los contenidos, a pesar de haber adoptado todas las medidas tecnológicas necesarias para evitarlo.
            </p>
            
            <h3 style="font-size: var(--text-lg); margin-top: var(--space-6); margin-bottom: var(--space-2);">5. Modificaciones y Enlaces</h3>
            <p style="margin-bottom: var(--space-4);">
                Ataire se reserva el derecho de efectuar sin previo aviso las modificaciones que considere oportunas en su portal, pudiendo cambiar, suprimir o añadir tanto los contenidos y servicios que se presten a través de la misma como la forma en la que éstos aparezcan presentados o localizados en su portal. Asimismo, en el caso de que se dispusiesen enlaces hacia otros sitios de Internet, Ataire no ejercerá ningún tipo de control sobre dichos sitios y contenidos.
            </p>
        </div>
    </section>
</main>

<?php
// Incluir el pie de página
require_once __DIR__ . '/includes/footer.php';
?>
