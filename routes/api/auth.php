<?php

// autenticacao api
Router::middleware('ApiGuestMiddleware', function () {
    Router::add('POST', 'api/login', 'AuthController@authenticate');
    Router::add('POST', 'api/register', 'AuthController@store');
});



