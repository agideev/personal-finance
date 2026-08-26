<?php

Router::middleware('AuthMiddleware', function () {

    Router::add('GET', '/categories', 'CategoryController@index');
    Router::add('GET', '/categories/create', 'CategoryController@create');
    Router::add('GET', '/categories/edit/{id}', 'CategoryController@edit');
    Router::add('GET', '/categories/delete/{id}', 'CategoryController@delete');

});

