<?php


Router::middleware('AuthMiddleware', function () {
    Router::add('GET', '/incomes', 'IncomeController@index');
    Router::add('GET', '/incomes/create', 'IncomeController@create');
    Router::add('GET', '/incomes/edit/{id}', 'IncomeController@edit');
    Router::add('GET', '/incomes/delete/{id}', 'IncomeController@delete');
});
