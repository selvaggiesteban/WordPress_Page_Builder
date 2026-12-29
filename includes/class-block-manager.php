<?php
/**
 * Gestor de Bloques - Define y gestiona todos los tipos de bloques disponibles
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_Block_Manager {

    /**
     * Tipos de bloques registrados
     */
    private static $block_types = [];

    /**
     * Inicializar bloques predefinidos
     */
    public static function init() {
        self::register_default_blocks();
    }

    /**
     * Registrar bloques por defecto
     */
    private static function register_default_blocks() {
        // Hero Section
        self::register_block('hero', [
            'name'        => __('Hero', 'landing-builder-pro'),
            'description' => __('Sección principal con título, subtítulo y CTAs', 'landing-builder-pro'),
            'icon'        => 'dashicons-cover-image',
            'category'    => 'header',
            'fields'      => [
                'badge_icon'      => ['type' => 'icon', 'label' => __('Icono del badge', 'landing-builder-pro')],
                'badge_text'      => ['type' => 'text', 'label' => __('Texto del badge', 'landing-builder-pro')],
                'title'           => ['type' => 'text', 'label' => __('Título H1', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'        => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'background_type' => ['type' => 'select', 'label' => __('Tipo de fondo', 'landing-builder-pro'), 'options' => ['image' => 'Imagen', 'video' => 'Video', 'color' => 'Color sólido']],
                'background_image'=> ['type' => 'image', 'label' => __('Imagen de fondo', 'landing-builder-pro')],
                'background_video'=> ['type' => 'text', 'label' => __('URL del video', 'landing-builder-pro')],
                'background_color'=> ['type' => 'color', 'label' => __('Color de fondo', 'landing-builder-pro')],
                'overlay_opacity' => ['type' => 'range', 'label' => __('Opacidad del overlay', 'landing-builder-pro'), 'min' => 0, 'max' => 100],
                'cta_primary_text'=> ['type' => 'text', 'label' => __('Texto botón primario', 'landing-builder-pro')],
                'cta_primary_url' => ['type' => 'text', 'label' => __('URL botón primario', 'landing-builder-pro')],
                'cta_primary_icon'=> ['type' => 'icon', 'label' => __('Icono botón primario', 'landing-builder-pro')],
                'cta_secondary_text' => ['type' => 'text', 'label' => __('Texto botón secundario', 'landing-builder-pro')],
                'cta_secondary_url'  => ['type' => 'text', 'label' => __('URL botón secundario', 'landing-builder-pro')],
                'cta_secondary_icon' => ['type' => 'icon', 'label' => __('Icono botón secundario', 'landing-builder-pro')],
                'stats'           => ['type' => 'repeater', 'label' => __('Estadísticas', 'landing-builder-pro'), 'fields' => [
                    'number' => ['type' => 'text', 'label' => __('Número', 'landing-builder-pro')],
                    'suffix' => ['type' => 'text', 'label' => __('Sufijo (+, %, etc)', 'landing-builder-pro')],
                    'label'  => ['type' => 'text', 'label' => __('Etiqueta', 'landing-builder-pro')],
                ]],
                'show_scroll_indicator' => ['type' => 'checkbox', 'label' => __('Mostrar indicador de scroll', 'landing-builder-pro')],
            ]
        ]);

        // Why Us / Features
        self::register_block('why_us', [
            'name'        => __('Por qué elegirnos', 'landing-builder-pro'),
            'description' => __('Grid de características con iconos', 'landing-builder-pro'),
            'icon'        => 'dashicons-awards',
            'category'    => 'content',
            'fields'      => [
                'section_tag'     => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'           => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'        => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'features'        => ['type' => 'repeater', 'label' => __('Características', 'landing-builder-pro'), 'max' => 6, 'fields' => [
                    'icon'        => ['type' => 'icon', 'label' => __('Icono', 'landing-builder-pro')],
                    'title'       => ['type' => 'text', 'label' => __('Título', 'landing-builder-pro')],
                    'description' => ['type' => 'textarea', 'label' => __('Descripción', 'landing-builder-pro')],
                ]],
                'columns'         => ['type' => 'select', 'label' => __('Columnas', 'landing-builder-pro'), 'options' => ['2' => '2', '3' => '3', '4' => '4']],
            ]
        ]);

        // Process / Timeline
        self::register_block('process', [
            'name'        => __('Proceso', 'landing-builder-pro'),
            'description' => __('Timeline de pasos del proceso', 'landing-builder-pro'),
            'icon'        => 'dashicons-editor-ol',
            'category'    => 'content',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'    => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'steps'       => ['type' => 'repeater', 'label' => __('Pasos', 'landing-builder-pro'), 'max' => 10, 'fields' => [
                    'icon'        => ['type' => 'icon', 'label' => __('Icono', 'landing-builder-pro')],
                    'title'       => ['type' => 'text', 'label' => __('Título', 'landing-builder-pro')],
                    'description' => ['type' => 'textarea', 'label' => __('Descripción', 'landing-builder-pro')],
                ]],
            ]
        ]);

        // Gallery / Projects
        self::register_block('gallery', [
            'name'        => __('Galería de Proyectos', 'landing-builder-pro'),
            'description' => __('Galería masonry con filtros por categoría', 'landing-builder-pro'),
            'icon'        => 'dashicons-format-gallery',
            'category'    => 'content',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'    => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'show_filters'=> ['type' => 'checkbox', 'label' => __('Mostrar filtros', 'landing-builder-pro')],
                'categories'  => ['type' => 'repeater', 'label' => __('Categorías', 'landing-builder-pro'), 'fields' => [
                    'slug'  => ['type' => 'text', 'label' => __('Slug', 'landing-builder-pro')],
                    'label' => ['type' => 'text', 'label' => __('Etiqueta', 'landing-builder-pro')],
                ]],
                'projects'    => ['type' => 'repeater', 'label' => __('Proyectos', 'landing-builder-pro'), 'fields' => [
                    'image'    => ['type' => 'image', 'label' => __('Imagen', 'landing-builder-pro')],
                    'title'    => ['type' => 'text', 'label' => __('Título', 'landing-builder-pro')],
                    'location' => ['type' => 'text', 'label' => __('Ubicación', 'landing-builder-pro')],
                    'category' => ['type' => 'text', 'label' => __('Categoría (slug)', 'landing-builder-pro')],
                    'tag'      => ['type' => 'text', 'label' => __('Etiqueta', 'landing-builder-pro')],
                    'size'     => ['type' => 'select', 'label' => __('Tamaño', 'landing-builder-pro'), 'options' => ['normal' => 'Normal', 'large' => 'Grande']],
                ]],
            ]
        ]);

        // Services
        self::register_block('services', [
            'name'        => __('Servicios', 'landing-builder-pro'),
            'description' => __('Cards de servicios con características', 'landing-builder-pro'),
            'icon'        => 'dashicons-hammer',
            'category'    => 'content',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'    => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'services'    => ['type' => 'repeater', 'label' => __('Servicios', 'landing-builder-pro'), 'fields' => [
                    'icon'        => ['type' => 'icon', 'label' => __('Icono', 'landing-builder-pro')],
                    'title'       => ['type' => 'text', 'label' => __('Título', 'landing-builder-pro')],
                    'description' => ['type' => 'textarea', 'label' => __('Descripción', 'landing-builder-pro')],
                    'features'    => ['type' => 'repeater', 'label' => __('Características', 'landing-builder-pro'), 'fields' => [
                        'text' => ['type' => 'text', 'label' => __('Texto', 'landing-builder-pro')],
                    ]],
                    'cta_text'    => ['type' => 'text', 'label' => __('Texto del enlace', 'landing-builder-pro')],
                    'cta_url'     => ['type' => 'text', 'label' => __('URL del enlace', 'landing-builder-pro')],
                    'is_featured' => ['type' => 'checkbox', 'label' => __('Destacar', 'landing-builder-pro')],
                    'badge_text'  => ['type' => 'text', 'label' => __('Texto del badge', 'landing-builder-pro')],
                ]],
            ]
        ]);

        // Calculator
        self::register_block('calculator', [
            'name'        => __('Calculadora', 'landing-builder-pro'),
            'description' => __('Formulario multi-step de presupuesto', 'landing-builder-pro'),
            'icon'        => 'dashicons-calculator',
            'category'    => 'forms',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'    => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'steps'       => ['type' => 'repeater', 'label' => __('Pasos del formulario', 'landing-builder-pro'), 'fields' => [
                    'title'   => ['type' => 'text', 'label' => __('Título del paso', 'landing-builder-pro')],
                    'type'    => ['type' => 'select', 'label' => __('Tipo', 'landing-builder-pro'), 'options' => [
                        'options' => 'Opciones (cards)',
                        'slider'  => 'Slider numérico',
                        'quality' => 'Niveles de calidad',
                        'contact' => 'Formulario de contacto'
                    ]],
                    'options' => ['type' => 'repeater', 'label' => __('Opciones', 'landing-builder-pro'), 'fields' => [
                        'value' => ['type' => 'text', 'label' => __('Valor', 'landing-builder-pro')],
                        'label' => ['type' => 'text', 'label' => __('Etiqueta', 'landing-builder-pro')],
                        'icon'  => ['type' => 'icon', 'label' => __('Icono', 'landing-builder-pro')],
                        'price_multiplier' => ['type' => 'number', 'label' => __('Multiplicador de precio', 'landing-builder-pro')],
                    ]],
                    'slider_min'   => ['type' => 'number', 'label' => __('Valor mínimo', 'landing-builder-pro')],
                    'slider_max'   => ['type' => 'number', 'label' => __('Valor máximo', 'landing-builder-pro')],
                    'slider_unit'  => ['type' => 'text', 'label' => __('Unidad (m², €, etc)', 'landing-builder-pro')],
                    'slider_price_per_unit' => ['type' => 'number', 'label' => __('Precio por unidad', 'landing-builder-pro')],
                ]],
                'base_price'  => ['type' => 'number', 'label' => __('Precio base', 'landing-builder-pro')],
                'show_preview'=> ['type' => 'checkbox', 'label' => __('Mostrar preview del presupuesto', 'landing-builder-pro')],
                'success_message' => ['type' => 'textarea', 'label' => __('Mensaje de éxito', 'landing-builder-pro')],
                'trust_badges' => ['type' => 'repeater', 'label' => __('Badges de confianza', 'landing-builder-pro'), 'fields' => [
                    'icon' => ['type' => 'icon', 'label' => __('Icono', 'landing-builder-pro')],
                    'text' => ['type' => 'text', 'label' => __('Texto', 'landing-builder-pro')],
                ]],
            ]
        ]);

        // Testimonials
        self::register_block('testimonials', [
            'name'        => __('Testimonios', 'landing-builder-pro'),
            'description' => __('Slider de testimonios de clientes', 'landing-builder-pro'),
            'icon'        => 'dashicons-format-quote',
            'category'    => 'social',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'testimonials'=> ['type' => 'repeater', 'label' => __('Testimonios', 'landing-builder-pro'), 'fields' => [
                    'text'     => ['type' => 'textarea', 'label' => __('Texto', 'landing-builder-pro')],
                    'author'   => ['type' => 'text', 'label' => __('Nombre', 'landing-builder-pro')],
                    'location' => ['type' => 'text', 'label' => __('Ubicación', 'landing-builder-pro')],
                    'avatar'   => ['type' => 'image', 'label' => __('Avatar', 'landing-builder-pro')],
                    'rating'   => ['type' => 'select', 'label' => __('Rating', 'landing-builder-pro'), 'options' => ['5' => '5 estrellas', '4' => '4 estrellas', '3' => '3 estrellas']],
                ]],
                'auto_slide'  => ['type' => 'checkbox', 'label' => __('Auto-slide', 'landing-builder-pro')],
                'slide_interval' => ['type' => 'number', 'label' => __('Intervalo (ms)', 'landing-builder-pro')],
            ]
        ]);

        // CTA Section
        self::register_block('cta', [
            'name'        => __('Llamada a la acción', 'landing-builder-pro'),
            'description' => __('Sección CTA con botones', 'landing-builder-pro'),
            'icon'        => 'dashicons-megaphone',
            'category'    => 'cta',
            'fields'      => [
                'title'           => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'subtitle'        => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'cta_primary_text'=> ['type' => 'text', 'label' => __('Texto botón primario', 'landing-builder-pro')],
                'cta_primary_url' => ['type' => 'text', 'label' => __('URL botón primario', 'landing-builder-pro')],
                'cta_primary_icon'=> ['type' => 'icon', 'label' => __('Icono botón primario', 'landing-builder-pro')],
                'cta_secondary_text' => ['type' => 'text', 'label' => __('Texto botón secundario', 'landing-builder-pro')],
                'cta_secondary_url'  => ['type' => 'text', 'label' => __('URL botón secundario', 'landing-builder-pro')],
                'cta_secondary_icon' => ['type' => 'icon', 'label' => __('Icono botón secundario', 'landing-builder-pro')],
                'background_type' => ['type' => 'select', 'label' => __('Tipo de fondo', 'landing-builder-pro'), 'options' => ['gradient' => 'Gradiente', 'color' => 'Color sólido', 'image' => 'Imagen']],
                'background_color'=> ['type' => 'color', 'label' => __('Color de fondo', 'landing-builder-pro')],
                'background_image'=> ['type' => 'image', 'label' => __('Imagen de fondo', 'landing-builder-pro')],
            ]
        ]);

        // FAQ
        self::register_block('faq', [
            'name'        => __('Preguntas Frecuentes', 'landing-builder-pro'),
            'description' => __('Acordeón de FAQ', 'landing-builder-pro'),
            'icon'        => 'dashicons-editor-help',
            'category'    => 'content',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'    => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'questions'   => ['type' => 'repeater', 'label' => __('Preguntas', 'landing-builder-pro'), 'fields' => [
                    'question' => ['type' => 'text', 'label' => __('Pregunta', 'landing-builder-pro')],
                    'answer'   => ['type' => 'wysiwyg', 'label' => __('Respuesta', 'landing-builder-pro')],
                ]],
                'open_first'  => ['type' => 'checkbox', 'label' => __('Abrir primera por defecto', 'landing-builder-pro')],
            ]
        ]);

        // Team
        self::register_block('team', [
            'name'        => __('Equipo', 'landing-builder-pro'),
            'description' => __('Grid de miembros del equipo', 'landing-builder-pro'),
            'icon'        => 'dashicons-groups',
            'category'    => 'content',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'    => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'members'     => ['type' => 'repeater', 'label' => __('Miembros', 'landing-builder-pro'), 'fields' => [
                    'photo'    => ['type' => 'image', 'label' => __('Foto', 'landing-builder-pro')],
                    'name'     => ['type' => 'text', 'label' => __('Nombre', 'landing-builder-pro')],
                    'role'     => ['type' => 'text', 'label' => __('Cargo', 'landing-builder-pro')],
                    'bio'      => ['type' => 'textarea', 'label' => __('Bio', 'landing-builder-pro')],
                    'linkedin' => ['type' => 'text', 'label' => __('LinkedIn', 'landing-builder-pro')],
                    'twitter'  => ['type' => 'text', 'label' => __('Twitter', 'landing-builder-pro')],
                ]],
            ]
        ]);

        // Coverage Map
        self::register_block('coverage', [
            'name'        => __('Zona de Cobertura', 'landing-builder-pro'),
            'description' => __('Mapa y lista de zonas de servicio', 'landing-builder-pro'),
            'icon'        => 'dashicons-location-alt',
            'category'    => 'content',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'    => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'map_embed'   => ['type' => 'textarea', 'label' => __('Código embed del mapa', 'landing-builder-pro')],
                'zones'       => ['type' => 'repeater', 'label' => __('Zonas', 'landing-builder-pro'), 'fields' => [
                    'name'    => ['type' => 'text', 'label' => __('Nombre de zona', 'landing-builder-pro')],
                    'icon'    => ['type' => 'icon', 'label' => __('Icono', 'landing-builder-pro')],
                ]],
            ]
        ]);

        // Contact Form
        self::register_block('contact', [
            'name'        => __('Formulario de Contacto', 'landing-builder-pro'),
            'description' => __('Formulario de contacto simple', 'landing-builder-pro'),
            'icon'        => 'dashicons-email-alt',
            'category'    => 'forms',
            'fields'      => [
                'section_tag' => ['type' => 'text', 'label' => __('Etiqueta de sección', 'landing-builder-pro')],
                'title'       => ['type' => 'text', 'label' => __('Título H2', 'landing-builder-pro')],
                'title_highlight' => ['type' => 'text', 'label' => __('Palabra destacada', 'landing-builder-pro')],
                'subtitle'    => ['type' => 'textarea', 'label' => __('Subtítulo', 'landing-builder-pro')],
                'fields'      => ['type' => 'repeater', 'label' => __('Campos', 'landing-builder-pro'), 'fields' => [
                    'type'        => ['type' => 'select', 'label' => __('Tipo', 'landing-builder-pro'), 'options' => ['text' => 'Texto', 'email' => 'Email', 'phone' => 'Teléfono', 'textarea' => 'Área de texto', 'select' => 'Selector']],
                    'name'        => ['type' => 'text', 'label' => __('Nombre del campo', 'landing-builder-pro')],
                    'label'       => ['type' => 'text', 'label' => __('Etiqueta', 'landing-builder-pro')],
                    'placeholder' => ['type' => 'text', 'label' => __('Placeholder', 'landing-builder-pro')],
                    'required'    => ['type' => 'checkbox', 'label' => __('Requerido', 'landing-builder-pro')],
                    'options'     => ['type' => 'textarea', 'label' => __('Opciones (una por línea)', 'landing-builder-pro')],
                ]],
                'submit_text' => ['type' => 'text', 'label' => __('Texto del botón', 'landing-builder-pro')],
                'success_message' => ['type' => 'textarea', 'label' => __('Mensaje de éxito', 'landing-builder-pro')],
            ]
        ]);

        // Footer
        self::register_block('footer', [
            'name'        => __('Footer', 'landing-builder-pro'),
            'description' => __('Pie de página completo', 'landing-builder-pro'),
            'icon'        => 'dashicons-align-full-width',
            'category'    => 'footer',
            'fields'      => [
                'logo'            => ['type' => 'image', 'label' => __('Logo', 'landing-builder-pro')],
                'logo_text'       => ['type' => 'text', 'label' => __('Texto del logo', 'landing-builder-pro')],
                'description'     => ['type' => 'textarea', 'label' => __('Descripción', 'landing-builder-pro')],
                'social_links'    => ['type' => 'repeater', 'label' => __('Redes sociales', 'landing-builder-pro'), 'fields' => [
                    'platform' => ['type' => 'select', 'label' => __('Plataforma', 'landing-builder-pro'), 'options' => [
                        'instagram' => 'Instagram',
                        'facebook'  => 'Facebook',
                        'twitter'   => 'Twitter/X',
                        'linkedin'  => 'LinkedIn',
                        'youtube'   => 'YouTube',
                        'tiktok'    => 'TikTok',
                        'pinterest' => 'Pinterest'
                    ]],
                    'url' => ['type' => 'text', 'label' => __('URL', 'landing-builder-pro')],
                ]],
                'menu_columns'    => ['type' => 'repeater', 'label' => __('Columnas de menú', 'landing-builder-pro'), 'fields' => [
                    'title' => ['type' => 'text', 'label' => __('Título', 'landing-builder-pro')],
                    'links' => ['type' => 'repeater', 'label' => __('Enlaces', 'landing-builder-pro'), 'fields' => [
                        'text' => ['type' => 'text', 'label' => __('Texto', 'landing-builder-pro')],
                        'url'  => ['type' => 'text', 'label' => __('URL', 'landing-builder-pro')],
                    ]],
                ]],
                'contact_info'    => ['type' => 'group', 'label' => __('Información de contacto', 'landing-builder-pro'), 'fields' => [
                    'address' => ['type' => 'text', 'label' => __('Dirección', 'landing-builder-pro')],
                    'phone'   => ['type' => 'text', 'label' => __('Teléfono', 'landing-builder-pro')],
                    'email'   => ['type' => 'text', 'label' => __('Email', 'landing-builder-pro')],
                    'hours'   => ['type' => 'text', 'label' => __('Horario', 'landing-builder-pro')],
                ]],
                'copyright_text'  => ['type' => 'text', 'label' => __('Texto de copyright', 'landing-builder-pro')],
                'legal_links'     => ['type' => 'repeater', 'label' => __('Enlaces legales', 'landing-builder-pro'), 'fields' => [
                    'text' => ['type' => 'text', 'label' => __('Texto', 'landing-builder-pro')],
                    'url'  => ['type' => 'text', 'label' => __('URL', 'landing-builder-pro')],
                ]],
            ]
        ]);

        // WhatsApp Float Button
        self::register_block('whatsapp_button', [
            'name'        => __('Botón WhatsApp', 'landing-builder-pro'),
            'description' => __('Botón flotante de WhatsApp', 'landing-builder-pro'),
            'icon'        => 'dashicons-whatsapp',
            'category'    => 'cta',
            'fields'      => [
                'phone_number'    => ['type' => 'text', 'label' => __('Número (con código país)', 'landing-builder-pro')],
                'default_message' => ['type' => 'textarea', 'label' => __('Mensaje predeterminado', 'landing-builder-pro')],
                'tooltip_text'    => ['type' => 'text', 'label' => __('Texto del tooltip', 'landing-builder-pro')],
                'position'        => ['type' => 'select', 'label' => __('Posición', 'landing-builder-pro'), 'options' => [
                    'bottom-right' => 'Abajo derecha',
                    'bottom-left'  => 'Abajo izquierda'
                ]],
            ]
        ]);
    }

    /**
     * Registrar un tipo de bloque
     */
    public static function register_block($type, $config) {
        self::$block_types[$type] = $config;
    }

    /**
     * Obtener todos los tipos de bloques
     */
    public static function get_block_types() {
        if (empty(self::$block_types)) {
            self::init();
        }
        return self::$block_types;
    }

    /**
     * Obtener un tipo de bloque específico
     */
    public static function get_block_type($type) {
        $types = self::get_block_types();
        return isset($types[$type]) ? $types[$type] : null;
    }

    /**
     * Obtener bloques por categoría
     */
    public static function get_blocks_by_category($category) {
        $types = self::get_block_types();
        $filtered = [];
        foreach ($types as $type => $config) {
            if ($config['category'] === $category) {
                $filtered[$type] = $config;
            }
        }
        return $filtered;
    }

    /**
     * Crear un nuevo bloque con valores por defecto
     */
    public static function create_block($type, $data = []) {
        $block_type = self::get_block_type($type);
        if (!$block_type) {
            return null;
        }

        return [
            'id'       => uniqid('block_'),
            'type'     => $type,
            'order'    => 0,
            'settings' => wp_parse_args($data, self::get_default_values($block_type['fields'])),
        ];
    }

    /**
     * Obtener valores por defecto para los campos
     */
    private static function get_default_values($fields) {
        $defaults = [];
        foreach ($fields as $key => $field) {
            switch ($field['type']) {
                case 'repeater':
                    $defaults[$key] = [];
                    break;
                case 'checkbox':
                    $defaults[$key] = false;
                    break;
                case 'number':
                case 'range':
                    $defaults[$key] = isset($field['min']) ? $field['min'] : 0;
                    break;
                default:
                    $defaults[$key] = '';
            }
        }
        return $defaults;
    }
}

// Inicializar al cargar
add_action('init', ['LBP_Block_Manager', 'init'], 5);
