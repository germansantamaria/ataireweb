# Ataire Soluciones Inmobiliarias - Sitio Web Corporativo

Este proyecto representa el nuevo desarrollo web corporativo para **Ataire Soluciones Inmobiliarias**, una promotora de viviendas premium en el área de Sevilla. El sitio ha sido construido con una arquitectura moderna, profesional e interactiva, optimizada minuciosamente para el posicionamiento en buscadores (SEO) y con landing pages independientes ideales para campañas de publicidad de pago (PPC).

---

## Arquitectura y Estructura del Proyecto

Para garantizar la modularidad y el fácil mantenimiento sin necesidad de un complejo sistema de administración de contenidos (CMS), se ha utilizado una arquitectura basada en **PHP**. Esto permite centralizar componentes comunes y reutilizables como la cabecera, el pie de página, el faldón de cookies reglamentario y el procesamiento seguro de formularios.

```text
/ (Raíz del proyecto)
├── index.php                 # Página de Inicio (Home) con la promoción destacada
├── nosotros.php              # Página "Nosotros" (Historia, trayectoria y valores extraídos)
├── promociones.php           # Catálogo interactivo de promociones con filtros
├── contacto.php              # Formulario avanzado a dos columnas con campos segmentados
├── aviso-legal.php           # Página obligatoria de Aviso Legal (LSSI-CE)
├── politica-privacidad.php   # Página obligatoria de Política de Privacidad (RGPD)
├── politica-cookies.php     # Página obligatoria de Política de Cookies (RGPD)
├── enviar-contacto.php       # Procesador backend de formularios mediante PHPMailer
├── readme.md                 # Este manual explicativo a modo de resumen
│
├── includes/                 # Componentes y scripts PHP comunes
│   ├── header.php            # Cabecera global y menú de navegación adaptativo
│   ├── footer.php            # Pie de página global y faldón de cookies
│   ├── seo-helper.php        # Ayudante PHP para el control de SEO técnico y JSON-LD
│   └── phpmailer/            # Directorio que albergará la biblioteca PHPMailer standalone
│
├── promociones/              # Landing pages específicas para campañas de pago (SEO Independiente)
│   ├── residencial-sanlucar.php # Landing de la promoción "Residencial Sanlúcar" (Sanlúcar La Mayor)
│   └── residencial-triana.php   # Landing de la promoción "Residencial Triana" (Triana, Sevilla)
│
└── assets/                   # Recursos estáticos del sitio
    ├── css/
    │   ├── variables.css     # Sistema de diseño, paleta de colores HSL y tipografías
    │   ├── layout.css        # Estilos globales, cabecera persistente y pie de página
    │   └── pages.css         # Estilos específicos para cada sección, formulario y landings
    ├── js/
    │   ├── main.js           # Menú responsivo, slider de testimonios y animaciones al scroll
    │   └── cookies.js        # Lógica y consentimiento local del faldón de cookies (RGPD)
    └── img/                  # Logotipos e imágenes optimizadas del proyecto
```

---

## Sistema de Diseño y Estilos Premium

El sitio cuenta con un diseño visual de alta gama implementado con CSS nativo estructurado mediante variables personalizadas (`assets/css/variables.css`):
*   **Gama Cromática (HSL):** Combinación de fondos oscuros premium (Slate 900) con tonos claros limpios y un acento elegante en dorado/champán que transmite lujo, solidez y fiabilidad.
*   **Tipografía Sofisticada:** Importación de fuentes premium desde Google Fonts: *Outfit* para títulos principales (geométrica y moderna) e *Inter* para el cuerpo de texto (máxima legibilidad en pantallas).
*   **Movimientos y Animaciones:** Mediante la API nativa de JavaScript **Intersection Observer**, los elementos con la clase `.reveal` realizan transiciones fluidas de aparición (*fade-in up*, *slide-in*) al entrar en el campo visual del usuario al hacer scroll. Este método es extremadamente ligero y no penaliza la velocidad ni el SEO en comparación con librerías externas pesadas.

---

## Optimización SEO Independiente y Datos Estructurados

Cada página del sitio (con especial énfasis en las landing pages de promociones individuales) se posiciona de forma autónoma gracias a la integración del ayudante dinámico `includes/seo-helper.php`:
*   **Metadatos Únicos:** Títulos descriptivos, metadescripciones optimizadas y palabras clave específicas por página.
*   **Canónicas:** Inyección dinámica de la URL canónica para prevenir contenido duplicado en subdirectorios.
*   **Datos Estructurados (JSON-LD):** Marcado Schema.org que describe el negocio local (`RealEstateAgent`) y las características de las promociones inmobiliarias (`RealEstateListing` y `Offer`) con sus correspondientes rangos de precio y descripciones estructuradas. Esto facilita que los motores de búsqueda muestren fragmentos enriquecidos (*rich snippets*) en los resultados de búsqueda.

---

## Envío de Formularios Mediante PHPMailer

El procesamiento de solicitudes de información y suscripción a alertas está totalmente automatizado y se realiza de forma asíncrona (sin recargas de página) mediante Fetch API en el cliente y **PHPMailer** en el servidor:
1.  El usuario rellena y envía el formulario de contacto o el formulario rápido de la landing.
2.  `assets/js/main.js` captura el evento `submit`, desactiva el botón de envío y realiza una petición POST asíncrona a `enviar-contacto.php`.
3.  `enviar-contacto.php` valida que se haya aceptado la política de privacidad, sanitiza rigurosamente todas las entradas y construye una plantilla de correo electrónico HTML de diseño responsivo y elegante.
4.  Si los archivos de PHPMailer están subidos a `includes/phpmailer/`, el script realiza una conexión SMTP saliente cifrada y segura (a través de TLS/SSL) utilizando las credenciales provistas, y envía la notificación al administrador de Ataire.
5.  El script devuelve una respuesta formateada en JSON con el estado de la operación.
6.  El cliente muestra un mensaje visual de éxito o error en color suave y desplaza suavemente la pantalla al aviso sin recargar el sitio.

### Puesta en Marcha de PHPMailer

Para activar el envío real por correo electrónico a través de SMTP:
1.  Descargue la versión oficial de [PHPMailer en GitHub](https://github.com/PHPMailer/PHPMailer).
2.  Copie los archivos `Exception.php`, `PHPMailer.php` y `SMTP.php` de la carpeta `src/` del repositorio descargado dentro del directorio local `/includes/phpmailer/`.
3.  Abra el archivo `/enviar-contacto.php` y configure los siguientes campos en la sección de configuración SMTP (líneas 173-181 aprox.):
    *   `$mail->Host`: Su servidor de correo de salida SMTP (ej. `smtp.suhosting.com` o `smtp.gmail.com`).
    *   `$mail->Username`: La cuenta de correo emisora oficial (ej. `leads@midominio.com`).
    *   `$mail->Password`: La contraseña segura de dicha cuenta.
    *   `$mail->Port`: Puerto SMTP de salida (`587` para cifrado TLS o `465` para SSL).
    *   `$mail->addAddress(...)`: Dirección de correo electrónico de destino donde el administrador de Ataire desea recibir los mensajes (ej. `info@ataire.com`).

*Nota:* Si el script detecta que los archivos de PHPMailer aún no han sido subidos a la carpeta `/includes/phpmailer/`, activará automáticamente un **modo de prueba seguro**. Este modo simulará la recepción con éxito y devolverá respuestas en JSON de forma correcta para que toda la maquetación y la interactividad web puedan ser probadas en entornos de desarrollo local sin producir errores de código PHP.

---

## Ley de Cookies (RGPD y LSSI)

El proyecto incluye un cumplimiento riguroso de la legislación europea de privacidad:
*   Un faldón estético de cookies con efecto de desenfoque translúcido (*glassmorphism*) aparece de forma no intrusiva desde la base de la pantalla si no existe un consentimiento previo.
*   `assets/js/cookies.js` gestiona la decisión del usuario (Aceptar/Rechazar) guardándola de forma persistente en el navegador del cliente mediante `localStorage`.
*   El banner se oculta mediante animaciones CSS fluidas y no se volverá a mostrar en visitas sucesivas de la sesión a menos que el usuario limpie la caché de almacenamiento de su navegador.
