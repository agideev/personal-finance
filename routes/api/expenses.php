<?php
Router::middleware('ApiAuthMiddleware', function () {
    Router::add('POST', 'api/expenses', 'ExpenseController@store');
    Router::add('POST', 'api/expenses/update', 'ExpenseController@update');
});
