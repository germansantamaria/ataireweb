<?php
/**
 * @file header.php
 * @description Cabecera de página global reutilizable.
 * Abre la estructura HTML, integra el ayudante SEO dinámico, enlaza las hojas de estilo CSS
 * y maqueta el menú superior adaptativo (con indicador de página activa).
 *
 * @author Antigravity
 * @version 1.0.0
 */

// Incluir el archivo ayudante de SEO si no ha sido cargado previamente
require_once __DIR__ . '/seo-helper.php';

// Si no se ha instanciado un objeto SEO en la página de origen, instanciar uno genérico
if (!isset($seo) || !($seo instanceof SEOHelper)) {
    $seo = new SEOHelper();
}

/** @type {string} Nombre del archivo actual que se está ejecutando */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- Renderizado Dinámico de Etiquetas SEO y Open Graph -->
    <?php $seo->renderTags(); ?>
    
    <!-- Favicon de marca -->
    <link rel="icon" type="image/png" href="/assets/img/logo-ataire.png">
    
    <!-- Hojas de Estilo CSS de Alta Gama -->
    <link rel="stylesheet" href="/assets/css/variables.css">
    <link rel="stylesheet" href="/assets/css/layout.css">
    <link rel="stylesheet" href="/assets/css/pages.css">
    
    <!-- Datos Estructurados JSON-LD (Motores de búsqueda) -->
    <?php $seo->renderJsonLd(); ?>
</head>
<body>

    <!-- CABECERA PRINCIPAL (NAV BAR WITH GLASSMORPHISM) -->
    <header class="site-header" id="site-header">
        <div class="container header-container">
            <!-- Logotipo Corporativo -->
            <a href="/index.php" class="site-logo" aria-label="Ataire - Volver al Inicio">
                <img src="/Disenos-viejos/logo-ataire.png" alt="Ataire Soluciones Inmobiliarias">
            </a>
            
            <!-- Botón de Menú Móvil (Hamburguesa) -->
            <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú de navegación" aria-controls="main-nav" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <!-- Menú de Navegación Semántico -->
            <nav class="main-nav" id="main-nav">
                <ul class="nav-list">
                    <li>
                        <a href="/index.php" class="nav-link <?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>">Inicio</a>
                    </li>
                    <li>
                        <a href="/nosotros.php" class="nav-link <?php echo ($currentPage === 'nosotros.php') ? 'active' : ''; ?>">Nosotros</a>
                    </li>
                    <li>
                        <a href="/promociones.php" class="nav-link <?php echo ($currentPage === 'promociones.php' || strpos($_SERVER['PHP_SELF'], '/promociones/') !== false) ? 'active' : ''; ?>">Promociones</a>
                    </li>
                    <li>
                        <a href="/contacto.php" class="nav-link <?php echo ($currentPage === 'contacto.php') ? 'active' : ''; ?>">Contacto</a>
                    </li>
                    <li>
                        <a href="/contacto.php" class="btn btn-primary" style="margin-left: 10px;">Solicitar Información</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
