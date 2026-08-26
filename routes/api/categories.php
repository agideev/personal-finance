<?php

Router::middleware('ApiAuthMiddleware', function () {
    Router::add('POST', 'api/categories', 'CategoryController@store');
    Router::add('POST', '/api/categories/update', 'CategoryController@update');
});
