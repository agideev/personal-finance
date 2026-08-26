<?php


// profile
Router::middleware('ApiAuthMiddleware', function () {
    Router::add('POST', 'api/incomes', 'IncomeController@store');
    Router::add('POST', 'api/incomes/update', 'IncomeController@update');
});
