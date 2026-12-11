<?php

/*
 * Datos fijos de RMA Inmobiliaria que aparecen en las fichas generadas.
 * Cámbialos aquí y se actualizan en todas las fichas.
 */
return [
    'direccion' => 'Prol. Constituyentes Ote. 101, Fraccionamiento Zen, El Mirador, 76246 Santiago de Querétaro, Qro.',
    // Números de contacto fijos de las fichas (no se capturan por ficha):
    // ícono de WhatsApp → telefono_whatsapp · ícono de teléfono → telefono_oficina
    'telefono_whatsapp' => '442 551 5347',
    'telefono_oficina' => '442 598 3528',
    'email' => 'rma.inmobiliariaqro@gmail.com',
    'facebook_nombre' => 'RMA Inmobiliaria',
    'facebook_url' => 'https://www.facebook.com/inmobiliariaRMA',
    'instagram_url' => 'https://www.instagram.com/rma_inmobiliaria/',
    'email_marketing' => 'mkt@rmainmobiliaria.com.mx',
    'youtube_url' => 'https://www.youtube.com/@rmainmobiliaria',
    'sitio_url' => 'https://www.rmainmobiliaria.com.mx/',
    // IncrementaCRM: formulario web que registra cada clic de WhatsApp de las landings.
    // Déjalo vacío en .env (INCREMENTA_CRM_FORM_URL=) para desactivar el registro.
    // Campo del formulario de IncrementaCRM que recibe el detalle del clic (data[Client][campana_fb])
    'incrementa_campo' => 'campana_fb',
    'incrementa_form_url' => env('INCREMENTA_CRM_FORM_URL', 'https://incrementacrm.com/api/widget/web-form/f621605f0e76d5de2428186084dc3c699b6dde5a'),

    // Mensajes fijos de WhatsApp de los botones Catálogo y Simulador de las landings
    'mensajes_whatsapp' => [
        'catalogo' => '¡Hola! Me gustaría recibir el catálogo de propiedades disponibles y conocer las opciones que tienen para mí.',
        'simulador' => '¡Hola! Me gustaría realizar una simulación de crédito hipotecario para conocer mi capacidad de compra y las opciones de financiamiento disponibles.',
    ],

    // Botones de la landing (sección inferior)
    'catalogo_url' => 'https://rmainmobiliaria.com.mx/',
    'simulador_url' => 'https://propiedades.rmainmobiliaria.com.mx/Simulador/',

    // Logotipo serif (blanco, fondo transparente) para flyers y landings
    'logo_serif' => 'img/rma-serif-blanco.png',

    'terminos_url' => 'https://www.rmainmobiliaria.com.mx/terms-and-conditions/',

    // Categorías sugeridas para "Beneficios de la ubicación"
    'categorias_beneficios' => [
        'Vialidades',
        'Empresas o parques industriales',
        'Escuelas',
        'Tiendas pequeñas (OXXO, etc.)',
        'Frutería, ferretería, farmacia',
        'Supermercados y plazas comerciales',
        'Hospitales y clínicas',
    ],

    // Opciones sugeridas para "Características" (las primeras generan íconos en la Ficha Global)
    'opciones_caracteristicas' => [
        'Recámara principal con clóset',
        'Recámara principal con baño privado',
        'Walk-in closet',
        'Cocina integral',
        'Sala',
        'Comedor',
        'Sala-comedor',
        'Patio trasero',
        'Patio de servicio',
        'Cuarto de servicio',
        'Estudio',
        'Jardín',
        'Terraza',
        'Balcón',
        'Roof garden',
        'Cochera techada',
        'Bodega',
        'Persianas',
        'Calentador solar',
        'Cisterna',
        'Aire acondicionado',
    ],

    // Opciones sugeridas para "Amenidades" (cada una lleva ícono en la Ficha Técnica)
    'opciones_amenidades' => [
        'Acceso controlado',
        'Vigilancia 24 h',
        'Alberca',
        'Gym',
        'Gimnasio al aire libre',
        'Área para eventos',
        'Casa club',
        'Salón de usos múltiples',
        'Área de juegos',
        'Cancha de básquetbol',
        'Cancha de fútbol',
        'Cancha de pádel',
        'Áreas verdes',
        'Área para perros',
        'Asadores',
        'Ciclovía',
    ],

    /*
     * Molde general: valores con los que se prellena una ficha nueva al usar
     * "Nueva con molde". Los textos entre [CORCHETES] son para reemplazar.
     */
    'molde' => [
        'operacion' => 'Renta',
        'tipo_inmueble' => 'Casa',
        'incluye_mantenimiento' => 'Sí',
        'costo_mantenimiento' => '$[MONTO]',
        'recamaras' => 3,
        'banos' => '2.5',
        'estacionamientos' => 2,
        'plantas' => 2,
        'materiales' => 'Concreto',
        'condominio' => 'Sí',
        'amueblado' => 'No',
        'descripcion' => "Casa prototipo [PROTOTIPO] ubicada en [ZONA], Querétaro, distribuida en dos plantas y diseñada para brindar comodidad y funcionalidad a toda la familia. Cuenta con tres habitaciones, destacando la recámara principal con baño privado y walk-in closet, además de 1.5 baños adicionales, espacios para sala y comedor, cocina, patio trasero y dos cajones de estacionamiento.\n\nEl desarrollo ofrece amenidades pensadas para disfrutar y convivir, como acceso controlado, alberca, gimnasio y área para eventos, proporcionando un entorno cómodo, seguro y agradable para sus residentes.",
        'caracteristicas' => "Recámara principal con clóset\nComedor\nCocina integral\nSala\nPatio trasero",
        'amenidades' => "Acceso controlado\nAlberca\nGym\nÁrea para eventos",
        'acepta_mascotas' => 'Sí (1 mediana)',
        'acepta_ninos' => 'Sí',
        'perfil_profesional' => 'Familia - ejecutivos',
        'cupo_maximo' => 5,
        'uso_inmueble' => 'Habitacional',
        'vigencia_minima' => '1 año',
        'aval_sin_poliza' => 'No',
        'penalizacion_anticipada' => '2 meses',
        'forma_pago' => 'Cuenta',
        'plazo_gracia' => '2 días',
        'facturacion' => 'Sí',
        'internet' => 'Telmex',
        'agua' => 'Sí',
        'gas' => 'Estacionario',
        // Solo las categorías; los lugares se capturan en cada ficha
        'beneficios_ubicacion' => [
            ['categoria' => 'Vialidades', 'lugar' => '', 'km' => '', 'tiempo' => ''],
            ['categoria' => 'Empresas o parques industriales', 'lugar' => '', 'km' => '', 'tiempo' => ''],
            ['categoria' => 'Escuelas', 'lugar' => '', 'km' => '', 'tiempo' => ''],
            ['categoria' => 'Tiendas pequeñas (OXXO, etc.)', 'lugar' => '', 'km' => '', 'tiempo' => ''],
            ['categoria' => 'Frutería, ferretería, farmacia', 'lugar' => '', 'km' => '', 'tiempo' => ''],
        ],
    ],
];
