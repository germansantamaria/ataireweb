/**
 * @file main.js
 * @description Comportamiento interactivo y dinámico del sitio web de Ataire.
 * Gestiona el menú de navegación adaptativo, los efectos de scroll en la cabecera,
 * la interactividad de los testimonios, las animaciones fluidas mediante Intersection Observer
 * y el envío asíncrono (AJAX) del formulario de contacto.
 *
 * @author Antigravity
 * @version 1.0.0
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    /* ==========================================================================
       CABECERA DINÁMICA (SCROLL HEADER)
       ========================================================================== */
    
    /** @type {HTMLElement|null} Elemento header principal del sitio */
    const siteHeader = document.querySelector('.site-header');

    if (siteHeader) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                siteHeader.classList.add('scrolled');
            } else {
                siteHeader.classList.remove('scrolled');
            }
        });
    }

    /* ==========================================================================
       MENÚ MÓVIL INTERACTIVO
       ========================================================================== */
    
    /** @type {HTMLElement|null} Botón para desplegar el menú móvil */
    const menuToggle = document.getElementById('menu-toggle');
    
    /** @type {HTMLElement|null} Contenedor del menú de navegación */
    const mainNav = document.getElementById('main-nav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            const isOpen = mainNav.classList.contains('open');
            if (isOpen) {
                mainNav.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            } else {
                mainNav.classList.add('open');
                menuToggle.setAttribute('aria-expanded', 'true');
            }
        });

        // Cerrar el menú automáticamente al hacer clic en un enlace de navegación
        const navLinks = mainNav.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                mainNav.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* ==========================================================================
       ANIMACIÓN AL SCROLL (INTERSECTION OBSERVER)
       ========================================================================== */
    
    /** @type {NodeListOf<Element>} Elementos con clase reveal para animar al aparecer */
    const revealElements = document.querySelectorAll('.reveal');

    if (revealElements.length > 0) {
        /** @type {IntersectionObserverInit} Opciones del observador de intersección */
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.15
        };

        /**
         * Callback que procesa los elementos observados y añade la clase active cuando son visibles.
         * 
         * @param {IntersectionObserverEntry[]} entries Entradas observadas
         * @param {IntersectionObserver} observer Instancia del observador
         */
        const revealCallback = function(entries, observer) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    // Una vez animado, dejar de observar para mejorar rendimiento
                    observer.unobserve(entry.target);
                }
            });
        };

        const observer = new IntersectionObserver(revealCallback, observerOptions);
        
        revealElements.forEach(element => {
            observer.observe(element);
        });
    }

    /* ==========================================================================
       SLIDER DE TESTIMONIOS INTERACTIVO
       ========================================================================== */
    
    /** @type {HTMLElement|null} Botón para ir al testimonio anterior */
    const prevBtn = document.getElementById('testi-prev');
    
    /** @type {HTMLElement|null} Botón para ir al testimonio siguiente */
    const nextBtn = document.getElementById('testi-next');
    
    /** @type {NodeListOf<Element>} Listado de tarjetas de testimonios */
    const testimonials = document.querySelectorAll('.testimonial-card');

    if (testimonials.length > 0 && prevBtn && nextBtn) {
        /** @type {number} Índice del testimonio que está actualmente visible */
        let currentIndex = 0;

        /**
         * Oculta todas las tarjetas y muestra únicamente la del índice actual.
         * 
         * @param {number} index Índice del testimonio a mostrar
         */
        function showTestimonial(index) {
            testimonials.forEach((card, i) => {
                card.style.display = i === index ? 'block' : 'none';
            });
        }

        prevBtn.addEventListener('click', function() {
            currentIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
            showTestimonial(currentIndex);
        });

        nextBtn.addEventListener('click', function() {
            currentIndex = (currentIndex + 1) % testimonials.length;
            showTestimonial(currentIndex);
        });

        // Inicializar mostrando la primera tarjeta
        showTestimonial(currentIndex);
    }

    /* ==========================================================================
       PROCESAMIENTO ASÍNCRONO DE FORMULARIOS (CONTACTO)
       ========================================================================== */
    
    /** @type {HTMLElement|null} Formulario de contacto avanzado */
    const contactForm = document.getElementById('ataire-contact-form');
    
    /** @type {HTMLElement|null} Contenedor del mensaje de respuesta */
    const formMessage = document.getElementById('form-message');

    if (contactForm && formMessage) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Ocultar mensaje previo y cambiar botón a estado de carga
            formMessage.style.display = 'none';
            formMessage.className = 'form-message';
            
            /** @type {HTMLButtonElement|null} Botón de envío */
            const submitBtn = contactForm.querySelector('.btn-submit');
            let originalBtnText = '';
            
            if (submitBtn) {
                originalBtnText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Enviando solicitud...';
            }

            /** @type {FormData} Recopilación de los datos del formulario */
            const formData = new FormData(contactForm);

            // Realizar petición asíncrona mediante Fetch API
            fetch('enviar-contacto.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en el servidor al enviar la solicitud.');
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    formMessage.classList.add('success');
                    formMessage.innerHTML = data.message;
                    contactForm.reset();
                } else {
                    formMessage.classList.add('error');
                    formMessage.innerHTML = data.message || 'Ha ocurrido un error inesperado al procesar la solicitud.';
                }
            })
            .catch(error => {
                formMessage.classList.add('error');
                formMessage.innerHTML = 'No se ha podido enviar el mensaje. Por favor, inténtelo de nuevo más tarde o póngase en contacto directamente vía email.';
                console.error('Error de red/servidor:', error);
            })
            .finally(() => {
                // Restaurar el estado original del botón
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
                // Desplazar la vista de forma suave al mensaje de respuesta
                formMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });
    }
});
