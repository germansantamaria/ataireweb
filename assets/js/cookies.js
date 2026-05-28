/**
 * @file cookies.js
 * @description Gestión interactiva y cumplimiento reglamentario del faldón de cookies (RGPD).
 * Guarda las preferencias de consentimiento en el almacenamiento local (localStorage)
 * y previene la carga de scripts de analítica antes de la aprobación del usuario.
 *
 * @author Antigravity
 * @version 1.0.0
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    /** @type {HTMLElement|null} Elemento que contiene el faldón de cookies */
    const cookiesBanner = document.getElementById('cookies-banner');
    
    /** @type {HTMLElement|null} Botón para aceptar el uso de cookies */
    const acceptBtn = document.getElementById('cookies-accept');
    
    /** @type {HTMLElement|null} Botón para rechazar el uso de cookies */
    const rejectBtn = document.getElementById('cookies-reject');

    // Si los elementos no existen en el DOM actual, abortar la ejecución del script
    if (!cookiesBanner || !acceptBtn || !rejectBtn) {
        return;
    }

    /**
     * Inicializa el estado del faldón de cookies verificando si ya existe un consentimiento previo.
     */
    function initCookies() {
        const consent = localStorage.getItem('ataire_cookies_consent');
        
        if (consent === null) {
            // Si no hay registro de consentimiento, mostrar el banner tras un breve retardo para suavizar la carga
            setTimeout(() => {
                cookiesBanner.classList.add('show');
            }, 1000);
        } else if (consent === 'accepted') {
            // Si el consentimiento fue otorgado previamente, cargar los scripts de analítica directamente
            loadAnalytics();
        }
    }

    /**
     * Registra la aceptación del usuario, guarda la configuración y oculta el faldón.
     */
    acceptBtn.addEventListener('click', function() {
        localStorage.setItem('ataire_cookies_consent', 'accepted');
        cookiesBanner.classList.remove('show');
        loadAnalytics();
    });

    /**
     * Registra el rechazo del usuario, guarda la configuración y oculta el faldón.
     */
    rejectBtn.addEventListener('click', function() {
        localStorage.setItem('ataire_cookies_consent', 'rejected');
        cookiesBanner.classList.remove('show');
        disableAnalytics();
    });

    /**
     * Función encargada de inyectar o disparar las herramientas de analítica web.
     * En una implementación real, aquí se inicializarían herramientas como Google Analytics.
     */
    function loadAnalytics() {
        // Ejemplo de inicialización de analítica respetando el consentimiento del usuario
        // console.log("Cookies aceptadas: Cargando scripts de analítica...");
    }

    /**
     * Función encargada de limpiar o deshabilitar cualquier cookie de seguimiento.
     */
    function disableAnalytics() {
        // console.log("Cookies rechazadas: Manteniendo privacidad estricta.");
    }

    // Ejecutar la inicialización
    initCookies();
});
