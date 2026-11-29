<?php


Router::middleware(['AuthMiddleware', 'CurrencyMiddleware'], function () {
    Router::add('GET', '/dashboard', 'DashboardController@index');
});
