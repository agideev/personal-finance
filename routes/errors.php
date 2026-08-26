<?php

Router::add('GET', '/notfound', function() {
    return view('errors/404');
});

Router::add('GET', '/forbidden', function() {
    return view('errors/403');
});

Router::setNotFound(function(){
    return redirect('/notfound');
});
