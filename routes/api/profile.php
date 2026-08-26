<?php


// profile
Router::middleware('ApiAuthMiddleware', function () {
    Router::add('POST', 'api/profile/update', 'ProfileController@update');
    Router::add('POST', 'api/profile/password', 'ProfileController@updatePassword');
});
