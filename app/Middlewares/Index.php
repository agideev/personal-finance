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
        redirect('/dashboard');
    }
}

function CurrencyMiddleware()
    {
        $user_id = Auth::id();

        // Sem usuário logado: deixa o AuthMiddleware cuidar
        if (!$user_id) {
            return;
        }

        // Evita loop: se já está em /currency, não redireciona
        $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        if ($currentPath === '/currency' || strpos($currentPath, '/currency/') === 0) {
            return;
        }

        $userModel = new User();
        $user = $userModel->find($user_id);

        if (!$user) {
            return;
        }

        $currency = strtolower($user['currency'] ?? 'none');

        if ($currency === 'none' || $currency === '') {
            setmessage('warning', 'Por favor, selecione a sua moeda para continuar.');
            redirect('/currency');
            exit;
        }
    }
