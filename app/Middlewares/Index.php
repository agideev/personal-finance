<?php

function ApiAuthMiddleware()
{
    if (!Auth::check()) {
        response(false, 'Não autenticado', [], 401);
    }
}


function ApiGuestMiddleware(){
     if (Auth::check()) {
        response(false, 'Autenticado', [], 401);
    }
}

function AuthMiddleware(){
     if (!Auth::check()) {
        redirect('/login');
    }
}

function GuestMiddleware(){
     if (Auth::check()) {
        redirect('/profile');
    }
}

