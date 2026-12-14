<?php

return [
    // Domínio principal do site (SITE_CANONICAL_HOST, definido no vercel.json).
    // Vazio desliga o redirecionamento.
    'canonical_host' => env('SITE_CANONICAL_HOST'),

    // Hosts que respondem 301 para o domínio principal.
    'redirect_hosts' => [
        'www.m0abl1.dev',
        'm0abl1-dev.vercel.app',
    ],
];
