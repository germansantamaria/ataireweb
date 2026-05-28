<?php
/**
 * @file seo-helper.php
 * @description Ayudante para la gestión dinámica y centralizada de metadatos SEO.
 * Permite que cada página defina su título, metadescripción, etiquetas Open Graph
 * y marcado de datos estructurados JSON-LD (Schema.org) para optimizar el posicionamiento.
 *
 * @author Antigravity
 * @version 1.0.0
 */

class SEOHelper {
    /** @var string Título de la página */
    private $title;
    
    /** @var string Descripción para motores de búsqueda */
    private $description;
    
    /** @var string Palabras clave descriptivas */
    private $keywords;
    
    /** @var string URL canónica de la página */
    private $canonicalUrl;
    
    /** @var string Tipo de página Open Graph (website, article, etc.) */
    private $ogType;
    
    /** @var string URL de la imagen para compartir en redes sociales */
    private $ogImage;
    
    /** @var array Arreglo de datos estructurados adicionales en JSON-LD */
    private $jsonLdData;

    /**
     * Constructor del ayudante SEO. Inicializa valores por defecto.
     *
     * @param string $title Título específico de la página.
     * @param string $description Descripción específica de la página.
     */
    public function __construct($title = '', $description = '') {
        $this->title = $title ? "$title | Ataire Soluciones Inmobiliarias Sevilla" : "Ataire Soluciones Inmobiliarias | Promoción de Viviendas en Sevilla";
        $this->description = $description ? $description : "Desde 1988, Ataire se ha consolidado como un referente de prestigio y seriedad en la promoción de viviendas en el área metropolitana de Sevilla.";
        $this->keywords = "ataire, soluciones inmobiliarias, promocion de viviendas sevilla, viviendas de obra nueva sevilla, pisos en sevilla, ataire sevilla";
        
        // Obtener la URL canónica actual de forma dinámica
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $this->canonicalUrl = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        
        $this->ogType = 'website';
        $this->ogImage = $protocol . $_SERVER['HTTP_HOST'] . '/assets/img/logo-ataire.png';
        $this->jsonLdData = [];
    }

    /**
     * Define las palabras clave específicas de la página.
     *
     * @param string $keywords Palabras clave separadas por comas.
     */
    public function setKeywords($keywords) {
        $this->keywords = $keywords;
    }

    /**
     * Define el tipo de objeto para Open Graph.
     *
     * @param string $type Tipo de objeto (ej. 'website' o 'article').
     */
    public function setOgType($type) {
        $this->ogType = $type;
    }

    /**
     * Define la imagen representativa de la página para redes sociales.
     *
     * @param string $imageUrl URL completa o absoluta de la imagen.
     */
    public function setOgImage($imageUrl) {
        $this->ogImage = $imageUrl;
    }

    /**
     * Añade datos estructurados en formato Schema.org (JSON-LD).
     *
     * @param array $schemaData Estructura asociativa de datos Schema.
     */
    public function addJsonLd($schemaData) {
        $this->jsonLdData[] = $schemaData;
    }

    /**
     * Genera e imprime en pantalla todas las etiquetas meta de SEO y redes sociales.
     */
    public function renderTags() {
        echo '<!-- SEO Básico -->'."\n";
        echo '<title>' . htmlspecialchars($this->title) . '</title>'."\n";
        echo '<meta name="description" content="' . htmlspecialchars($this->description) . '">'."\n";
        echo '<meta name="keywords" content="' . htmlspecialchars($this->keywords) . '">'."\n";
        echo '<link rel="canonical" href="' . htmlspecialchars($this->canonicalUrl) . '">'."\n";
        
        echo '<!-- Open Graph / Facebook -->'."\n";
        echo '<meta property="og:type" content="' . htmlspecialchars($this->ogType) . '">'."\n";
        echo '<meta property="og:title" content="' . htmlspecialchars($this->title) . '">'."\n";
        echo '<meta property="og:description" content="' . htmlspecialchars($this->description) . '">'."\n";
        echo '<meta property="og:url" content="' . htmlspecialchars($this->canonicalUrl) . '">'."\n";
        echo '<meta property="og:image" content="' . htmlspecialchars($this->ogImage) . '">'."\n";
        echo '<meta property="og:site_name" content="Ataire Soluciones Inmobiliarias">'."\n";
        
        echo '<!-- Twitter Cards -->'."\n";
        echo '<meta name="twitter:card" content="summary_large_image">'."\n";
        echo '<meta name="twitter:title" content="' . htmlspecialchars($this->title) . '">'."\n";
        echo '<meta name="twitter:description" content="' . htmlspecialchars($this->description) . '">'."\n";
        echo '<meta name="twitter:image" content="' . htmlspecialchars($this->ogImage) . '">'."\n";
    }

    /**
     * Genera e imprime en pantalla el marcado de datos estructurados JSON-LD.
     * Incluye por defecto el marcado de LocalBusiness para la sede central.
     */
    public function renderJsonLd() {
        // Marcado de negocio local base
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $siteUrl = $protocol . $_SERVER['HTTP_HOST'];
        
        $localBusiness = [
            "@context" => "https://schema.org",
            "@type" => "RealEstateAgent",
            "name" => "Ataire Soluciones Inmobiliarias",
            "image" => $siteUrl . "/assets/img/logo-ataire.png",
            "@id" => $siteUrl . "/#organization",
            "url" => $siteUrl,
            "telephone" => "+34954444444",
            "priceRange" => "$$$",
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => "Calle Sierpes 48, 3ºB",
                "addressLocality" => "Sevilla",
                "postalCode" => "41004",
                "addressCountry" => "ES"
            ],
            "geo" => [
                "@type" => "GeoCoordinates",
                "latitude" => 37.3896,
                "longitude" => -5.9953
            ],
            "openingHoursSpecification" => [
                "@type" => "OpeningHoursSpecification",
                "dayOfWeek" => [
                    "Monday",
                    "Tuesday",
                    "Wednesday",
                    "Thursday",
                    "Friday"
                ],
                "opens" => "09:00",
                "closes" => "19:00"
            ],
            "sameAs" => [
                "https://www.linkedin.com/company/ataire",
                "https://www.instagram.com/ataire"
            ]
        ];

        $schemas = [$localBusiness];
        
        if (!empty($this->jsonLdData)) {
            foreach ($this->jsonLdData as $customSchema) {
                $schemas[] = $customSchema;
            }
        }

        echo '<script type="application/ld+json">'."\n";
        echo json_encode($schemas, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        echo "\n" . '</script>'."\n";
    }
}
?>
