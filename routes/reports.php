<?php
// Rotas de perfil (exigem autenticação)
Router::middleware(['AuthMiddleware', 'CurrencyMiddleware'], function () {
   Router::add('GET', '/reports', 'ReportController@index');
});
