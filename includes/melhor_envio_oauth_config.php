<?php

return [
    'base_url' => 'https://www.melhorenvio.com.br',

    // cole aqui os dados NOVOS
    'client_id' => '23921',
    'client_secret' => 'ftLNGycbRx9U1r15tqnmWiYP9ShWNwG8d1sLGb07',

    // precisa ser exatamente a mesma callback cadastrada no app
    'redirect_uri' => 'https://orangered-ibis-693668.hostingersite.com/melhor-envio-callback.php',

    // pedir só o necessário
    'scope' => 'shipping-calculate',

    // onde salvar os tokens
    'token_file' => __DIR__ . '/../data/melhor_envio_tokens.json',
];