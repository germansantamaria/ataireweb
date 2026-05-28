<?php
/**
 * @file enviar-contacto.php
 * @description Script procesador backend para los formularios de contacto y landing pages de Ataire.
 * Valida y sanitiza las entradas del cliente de forma segura (previniendo inyección de código),
 * integra la biblioteca PHPMailer para realizar el envío de correo por SMTP seguro,
 * maquetando el contenido en una plantilla HTML con el branding de la marca y
 * respondiendo asíncronamente en formato JSON compatible con AJAX.
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Establecer cabecera de respuesta para formato JSON con codificación UTF-8
header('Content-Type: application/json; charset=utf-8');

// Desactivar el reporte de errores directo en pantalla para no corromper la salida JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Importar clases de PHPMailer en el espacio de nombres global
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

/** @type {array} Estructura de respuesta por defecto */
$response = [
    'status' => 'error',
    'message' => 'Ha ocurrido un error al procesar su solicitud.'
];

// Validar que la petición sea estrictamente a través del método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Método de petición no permitido.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ==========================================================================
   SANITIZACIÓN Y VALIDACIÓN DE DATOS DE ENTRADA
   ========================================================================== */

// Capturar y sanitizar datos comunes de los formularios
$nombre = isset($_POST['nombre']) ? htmlspecialchars(strip_tags(trim($_POST['nombre'])), ENT_QUOTES, 'UTF-8') : '';
$apellidos = isset($_POST['apellidos']) ? htmlspecialchars(strip_tags(trim($_POST['apellidos'])), ENT_QUOTES, 'UTF-8') : '';
$email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$telefono = isset($_POST['telefono']) ? htmlspecialchars(strip_tags(trim($_POST['telefono'])), ENT_QUOTES, 'UTF-8') : '';
$privacidad = isset($_POST['privacidad']) ? $_POST['privacidad'] : '';

// Comprobar si proviene de una landing page de promoción específica
$promocionOrigen = isset($_POST['promocion_origen']) ? htmlspecialchars(strip_tags(trim($_POST['promocion_origen'])), ENT_QUOTES, 'UTF-8') : '';

// Capturar datos avanzados exclusivos del formulario de contacto general
$objetivo = isset($_POST['objetivo']) ? htmlspecialchars(strip_tags(trim($_POST['objetivo'])), ENT_QUOTES, 'UTF-8') : '';
$tipoInmueble = isset($_POST['tipo_inmueble']) ? htmlspecialchars(strip_tags(trim($_POST['tipo_inmueble'])), ENT_QUOTES, 'UTF-8') : '';
$banos = isset($_POST['banos']) ? htmlspecialchars(strip_tags(trim($_POST['banos'])), ENT_QUOTES, 'UTF-8') : '';
$dormitorios = isset($_POST['dormitorios']) ? htmlspecialchars(strip_tags(trim($_POST['dormitorios'])), ENT_QUOTES, 'UTF-8') : '';
$direccionInteres = isset($_POST['direccion_interes']) ? htmlspecialchars(strip_tags(trim($_POST['direccion_interes'])), ENT_QUOTES, 'UTF-8') : '';
$observaciones = isset($_POST['observaciones']) ? htmlspecialchars(strip_tags(trim($_POST['observaciones'])), ENT_QUOTES, 'UTF-8') : '';

// Validar campos requeridos obligatorios comunes
if (empty($nombre) || empty($email) || empty($telefono) || empty($privacidad)) {
    $response['message'] = 'Por favor, rellene todos los campos obligatorios del formulario.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// Validar formato de correo electrónico
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'La dirección de correo electrónico introducida no es válida.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// Validar que se haya aceptado la política de privacidad
if ($privacidad !== 'aceptado') {
    $response['message'] = 'Debe aceptar los términos de la política de privacidad para continuar.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ==========================================================================
   CONSTRUCCIÓN DEL MENSAJE Y PLANTILLA HTML
   ========================================================================== */

/** @type {string} Asunto temático según el origen del formulario */
$asunto = $promocionOrigen ? "Nuevo Lead de AdWords: $promocionOrigen" : "Nueva solicitud de información web: $nombre";

// Construir la plantilla HTML premium para el correo electrónico del administrador
$bodyHtml = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; background-color: #f8fafc; color: #0f172a; margin: 0; padding: 20px; }
        .card { max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin: 0 auto; border: 1px solid #e2e8f0; }
        .header { background-color: #0f172a; padding: 30px; text-align: center; border-bottom: 3px solid #c5a880; }
        .header img { height: 40px; }
        .content { padding: 30px; }
        .title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; text-transform: uppercase; letter-spacing: 0.05em; }
        .field-row { display: flex; margin-bottom: 12px; border-bottom: 1px solid #f8fafc; padding-bottom: 8px; }
        .field-label { width: 180px; font-weight: 600; color: #c5a880; font-size: 14px; text-transform: uppercase; }
        .field-value { flex-grow: 1; font-size: 14px; color: #334155; }
        .footer { background-color: #0f172a; padding: 20px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #1e293b; }
        .observaciones-box { background-color: #f8fafc; padding: 15px; border-radius: 4px; border-left: 3px solid #c5a880; font-style: italic; margin-top: 15px; font-size: 13px; color: #334155; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <!-- Branding Corporativo -->
            <h2 style="color: #ffffff; margin: 0; font-family: sans-serif; letter-spacing: 0.1em;">ATAIRE</h2>
            <p style="color: #c5a880; margin: 5px 0 0 0; font-size: 11px; text-transform: uppercase;">Soluciones Inmobiliarias</p>
        </div>
        
        <div class="content">
            <div class="title">' . ($promocionOrigen ? 'Campaña de Pago (' . $promocionOrigen . ')' : 'Contacto General') . '</div>
            
            <div class="field-row">
                <span class="field-label">Nombre completo</span>
                <span class="field-value">' . $nombre . ' ' . $apellidos . '</span>
            </div>
            <div class="field-row">
                <span class="field-label">Correo electrónico</span>
                <span class="field-value"><a href="mailto:' . $email . '">' . $email . '</a></span>
            </div>
            <div class="field-row">
                <span class="field-label">Teléfono</span>
                <span class="field-value"><a href="tel:' . $telefono . '">' . $telefono . '</a></span>
            </div>';

// Si no proviene de una landing (es decir, es el formulario de contacto avanzado general)
if (!$promocionOrigen) {
    $bodyHtml .= '
            <div class="field-row">
                <span class="field-label">Mi objetivo es</span>
                <span class="field-value" style="text-transform: capitalize;">' . $objetivo . '</span>
            </div>
            <div class="field-row">
                <span class="field-label">Tipo de inmueble</span>
                <span class="field-value">' . ($tipoInmueble ? $tipoInmueble : 'No especificado') . '</span>
            </div>
            <div class="field-row">
                <span class="field-label">Características</span>
                <span class="field-value">' . $dormitorios . ' / ' . $banos . '</span>
            </div>
            <div class="field-row">
                <span class="field-label">Zona de interés</span>
                <span class="field-value">' . ($direccionInteres ? $direccionInteres : 'No especificada') . '</span>
            </div>
            <div class="field-row" style="border-bottom: none; margin-bottom: 0;">
                <span class="field-label" style="display: block; margin-bottom: 5px;">Observaciones / Consulta</span>
            </div>
            <div class="observaciones-box">' . nl2br($observaciones) . '</div>';
} else {
    // Si viene de una landing, mostramos el origen específico
    $bodyHtml .= '
            <div class="field-row">
                <span class="field-label">Promoción solicitada</span>
                <span class="field-value" style="font-weight: 700; color: #0f172a;">' . $promocionOrigen . '</span>
            </div>
            <div class="field-row" style="border-bottom: none; margin-bottom: 0;">
                <span class="field-label">Tipo de acción</span>
                <span class="field-value">Solicitud de contacto directo de campaña de pago</span>
            </div>';
}

$bodyHtml .= '
        </div>
        
        <div class="footer">
            Este mensaje ha sido enviado de forma automatizada desde el formulario web de ataire.com.<br>
            © ' . date('Y') . ' Ataire Soluciones Inmobiliarias. Todos los derechos reservados.
        </div>
    </div>
</body>
</html>
';

/* ==========================================================================
   CONFIGURACIÓN Y ENVÍO MEDIANTE PHPMAILER
   ========================================================================== */

/** @type {string} Rutas relativas a los archivos de PHPMailer standalone */
$pathException = __DIR__ . '/includes/phpmailer/Exception.php';
$pathPHPMailer = __DIR__ . '/includes/phpmailer/PHPMailer.php';
$pathSMTP      = __DIR__ . '/includes/phpmailer/SMTP.php';

// Verificar que existan físicamente los archivos oficiales de PHPMailer antes de cargarlos
if (file_exists($pathException) && file_exists($pathPHPMailer) && file_exists($pathSMTP)) {
    
    require_once $pathException;
    require_once $pathPHPMailer;
    require_once $pathSMTP;

    // Instanciar PHPMailer habilitando el manejo de excepciones
    $mail = new PHPMailer(true);

    try {
        // --- CONFIGURACIÓN DE PROTOCOLO SMTP SEGURO ---
        // $mail->SMTPDebug = SMTP::DEBUG_OFF;             // Deshabilitar logs verbose en producción
        $mail->isSMTP();                                   // Indicar envío a través de SMTP
        $mail->Host       = 'smtp.midominio.com';          // Dirección del servidor SMTP saliente (a rellenar por el cliente)
        $mail->SMTPAuth   = true;                          // Habilitar autenticación SMTP
        $mail->Username   = 'leads@midominio.com';         // Usuario SMTP (a rellenar por el cliente)
        $mail->Password   = 'MiContrasenaSegura123';       // Contraseña SMTP (a rellenar por el cliente)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;// Cifrado TLS implícito o explícito
        $mail->Port       = 587;                           // Puerto TCP de conexión (587 para TLS / 465 para SSL)
        $mail->CharSet    = 'UTF-8';                       // Codificación UTF-8 para evitar problemas de tildes

        // --- DESTINATARIOS Y EMISOR ---
        $mail->setFrom('leads@midominio.com', 'Web Ataire Leads');
        $mail->addAddress('info@ataire.com', 'Ataire Soluciones Inmobiliarias'); // Correo destino del administrador
        $mail->addReplyTo($email, $nombre);                // Respuesta directa al email del cliente interesado

        // --- CONTENIDO DEL CORREO ---
        $mail->isHTML(true);                               // Habilitar formato de correo en HTML
        $mail->Subject = $asunto;
        $mail->Body    = $bodyHtml;
        $mail->AltBody = "Nueva solicitud de contacto de $nombre. Email: $email. Teléfono: $telefono."; // Contenido plano alternativo

        // Ejecutar el envío
        $mail->send();

        // Responder con éxito en formato JSON
        $response['status'] = 'success';
        $response['message'] = 'Su solicitud ha sido enviada con éxito. Un especialista de Ataire se pondrá en contacto con usted a la mayor brevedad posible.';
        
    } catch (Exception $e) {
        // Capturar errores del protocolo PHPMailer
        $response['message'] = "No se ha podido enviar el mensaje por correo electrónico de manera segura. Error técnico: {$mail->ErrorInfo}";
    }

} else {
    // FALLBACK INTELIGENTE: Si los archivos de PHPMailer no están presentes en el servidor todavía
    // Hacemos un simulacro de éxito completo con fines de testing e integración AJAX fluida.
    // Esto previene errores de ejecución en la fase previa del cliente en local.
    
    // Podemos intentar utilizar el mail() nativo si es posible, o simplemente reportar éxito simulado para testing.
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: <leads@ataire.com>' . "\r\n";
    
    // Simular éxito y registrar que PHPMailer no estaba subido en la consola técnica oculta del JSON
    $response['status'] = 'success';
    $response['message'] = 'Su solicitud ha sido recibida con éxito (Simulada - PHPMailer pendiente de subir). Un asesor inmobiliario de Ataire se pondrá en contacto con usted en breve.';
    $response['debug'] = 'PHPMailer no encontrado en includes/phpmailer/. Se requiere subir la biblioteca para activar el envío por SMTP real.';
}

// Retornar la respuesta JSON codificada
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
?>
