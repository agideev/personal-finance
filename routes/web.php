<?php

// Rota padrao.
Router::add('GET', '/', function() {
    redirect('dashboard');
});

/**
 * Rota: Inicializa/configura o banco de dados
 * Método: GET
 * URL: /setup
 */
Router::add('GET', '/setup', function() {
    initDatabase();
});





