<?php

class SettingsController
{
    public function index()
    {
        $user_id = Auth::id();

        $userModel = new User();
        $user = $userModel->find($user_id);

        if (!$user) {
            setmessage('error', 'Usuário não encontrado');
            return redirect('/dashboard');
        }

        $categoryModel = new Category();
        // Contagem total (para o card)
        $categoriesCount = $categoryModel->countByUserId($user['id']);

        return view('settings/index', [
            'title'    => 'Definições - Personal Finance',
            'currency' => $user['currency'] ?? 'none',
            'categories_count' => $categoriesCount
        ]);
    }
}
