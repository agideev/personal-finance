<?php


Router::middleware(['AuthMiddleware', 'CurrencyMiddleware'], function () {
    Router::add('GET', '/expenses', 'ExpenseController@index');
    Router::add('GET', '/expenses/create', 'ExpenseController@create');
    Router::add('GET', '/expenses/edit/{id}', 'ExpenseController@edit');
    Router::add('GET', '/expenses/delete/{id}', 'ExpenseController@delete');
});
