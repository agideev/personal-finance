<?php

class CurrencyController
{
    /**
     * Retorna a moeda atual do usuário (GET)
     */
    public function show()
    {
        $user_id = Auth::id();

        $userModel = new User();
        $user = $userModel->find($user_id);

        if (!$user) {
            setmessage('error', 'Usuário não encontrado');
            return redirect('/dashboard');
        }

        return view('currency/index', [
            'title'    => 'Selecionar Moeda - Personal Finance',
            'currency' => $user['currency'] ?? 'none',
        ]);
    }

    /**
     * Atualiza a moeda do usuário (SET)
     */
    public function set()
    {
        $user_id = Auth::id();
        $data = post(['currency']);


        $validator = new Validator($data);
        $validator->validate([
            'currency' => 'required|min:3|max:10'
        ], [
            'currency' => 'Moeda'
        ]);

        if ($validator->fails()) {
            return response(false, $validator->getFirstError(), [], 422);
        }

        $userModel = new User();
        $userModel->update($user_id, [
            'currency' => strtolower($data['currency'])
        ]);

        setmessage('success', 'Moeda selecionada com sucesso');

        redirect('dashboard');
        return 1;
    }
}
