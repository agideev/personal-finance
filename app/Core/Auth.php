<?php

class Auth
{
    // Verifica se o usuário está autenticado
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    // Retorna o ID do usuário autenticado
    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    // Retorna os dados do usuário autenticado
    public static function user(): ?array
    {

        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);

        return $user;
    }

    // Autentica o usuário
    public static function login(array $user): void
    {
        $_SESSION['user_id'] = $user['id'];
    }

    // Encerra a autenticação
    public static function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['user']);
    }
}