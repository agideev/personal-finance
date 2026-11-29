<?php
// Rotas de perfil (exigem autenticação)
Router::middleware('AuthMiddleware', function () {
   Router::add('GET', '/reports', 'ReportController@index');
});
