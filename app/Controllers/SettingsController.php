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

        return view('settings/index', [
            'title'    => 'Definições - Personal Finance',
            'currency' => $user['currency'] ?? 'none',
        ]);
    }
}
