<?php
Router::middleware('GuestMiddleware', function () {

    Router::add('GET', '/login', 'AuthController@login');
    Router::add('GET', 'register', 'AuthController@register');    

});

// Rotas de perfil (exigem autenticação)
Router::middleware('AuthMiddleware', function () {
    Router::add('POST', '/logout', 'AuthController@logout');

    Router::add('GET',  '/settings', 'SettingsController@index');

    // Currency
    Router::add('GET',  '/currency', 'CurrencyController@show');
    Router::add('POST', '/currency', 'CurrencyController@set');
});
