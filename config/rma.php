<?php

/*
 * Datos fijos de RMA Inmobiliaria que aparecen en las fichas generadas.
 * Cámbialos aquí y se actualizan en todas las fichas.
 */
return [
    'direccion' => 'Prol. Constituyentes Ote. 101, Fraccionamiento Zen, El Mirador, 76246 Santiago de Querétaro, Qro.',
    // Teléfono de oficina (encabezado de la Ficha Técnica)
    'telefono_oficina' => '442-598-3528',
    // Teléfono / WhatsApp general (pie "Para más información")
    'telefono_contacto' => '442-278-3328',
    'email' => 'rma.inmobiliariaqro@gmail.com',
    'facebook_nombre' => 'RMA Inmobiliaria',
    'facebook_url' => 'https://www.facebook.com/inmobiliariaRMA',
    'instagram_url' => 'https://www.instagram.com/rma_inmobiliaria',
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
];
