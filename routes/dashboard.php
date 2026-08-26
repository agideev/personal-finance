<?php


Router::middleware('AuthMiddleware', function () {
    Router::add('GET', '/dashboard', 'DashboardController@index');
});
