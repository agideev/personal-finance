<?php

// Rotas de perfil (exigem autenticação)
Router::middleware('AuthMiddleware', function () {
    Router::add('GET', '/profile', 'ProfileController@index');
    Router::add('GET', '/profile/edit', 'ProfileController@edit');
    Router::add('GET', '/profile/password', 'ProfileController@editPassword');

    // deletar perfil
    Router::add('POST', '/profile/delete', 'ProfileController@delete');

});
