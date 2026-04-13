<?php

return [
    'enabled' => true,

    // produção
    'base_url' => 'https://www.melhorenvio.com.br',

    // sandbox, se quiser testar depois:
    // 'base_url' => 'https://sandbox.melhorenvio.com.br',

    'user_agent' => 'Madame Isolda Boutique (contato@madameisolda.shop)',

    'oauth_config_file' => __DIR__ . '/melhor_envio_oauth_config.php',
    'token_file' => __DIR__ . '/../data/melhor_envio_tokens.json',

    'from' => [
        'postal_code' => '78460029', // ajuste para o CEP real da loja
        'address' => 'Rua chapeco',
        'number' => '428',
        'district' => 'Centro',
        'city' => 'Lucas do Rio Verde',
        'state_abbr' => 'MT',
        'country_id' => 'BR',
    ],

    'default_package' => [
        'weight' => 0.700, // kg
        'width' => 18,     // cm
        'height' => 8,     // cm
        'length' => 28,    // cm
    ],
];