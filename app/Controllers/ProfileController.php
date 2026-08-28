<?php

class ProfileController
{
    public function index()
    {
        $user_id = SessionManager::get('user_id');

        $userModel = new User();
        $user = $userModel->find($user_id);

        return view('profile/index', [
            'title' => 'Perfil - Personal Finance',
            'user'  => $user
        ]);
    }

    // GET
    public function edit()
    {
        $user_id = SessionManager::get('user_id');

        $userModel = new User();
        $user = $userModel->find($user_id);

        return view('profile/edit', array_merge($user, [
            'title' => 'Editar Perfil - Personal Finance'
        ]));
    }

    // POST
    public function update()
    {
        // Obtém os dados do formulário
        $data = post(['name', 'email']);

        // 1. Instancia o validador com os dados
        $validator = new Validator($data);

        // 2. Executa a validação com regras no 1º parâmetro e labels no 2º
        $validator->validate([
            'name'  => 'required|min:3',
            'email' => 'required|email',
        ], [
            'name'  => 'Nome',
            'email' => 'E-mail',
        ]);

        // 3. Verifica se falhou
        if ($validator->fails()) {
            $errorMessage = $validator->getFirstError();
            return response(false, $errorMessage, [], 422);
        }
        try{
            $user_id = SessionManager::get('user_id');

            $userModel = new User();
            $user = $userModel->find($user_id);

            $userModel->update($user_id, $data);

            setmessage('success', 'Perfil atualizado com sucesso');
            return response(false, 'Perfil atualizado com sucesso', [], 200, url('/profile'));
        } catch (Exception $e) {
            return response(false, 'Erro ao registrar usuario: ' . $e->getMessage(), [], 500);
        }
    }

    public function editPassword()
    {
        return view('profile/password', [
            'title' => 'Alterar Senha - Personal Finance'
        ]);
    }

    // POST
    public function updatePassword()
    {
        // Obtém os dados do formulário
        $data = post(['current_password', 'new_password']);

        // 1. Instancia o validador com os dados
        $validator = new Validator($data);

        // 2. Executa a validação apenas com as regras e os labels dos campos
        $validator->validate([
            'current_password' => 'required|min:6',
            'new_password'     => 'required|min:6',
        ], [
            'current_password' => 'Senha Atual',
            'new_password'     => 'Nova Senha',
        ]);

        // 3. Verifica se falhou
        if ($validator->fails()) {
            $errorMessage = $validator->getFirstError();
            return response(false, $errorMessage, [], 422);
        }

        try{

            $user_id = SessionManager::get('user_id');

            $userModel = new User();
            $user = $userModel->find($user_id);

            if(!password_verify($data['current_password'], $user['password'])){
                return response(false, 'Senha atual errada', [], 422);
            }

            $user = $userModel->update($user_id, [
                'password' => password_hash($data['new_password'], PASSWORD_BCRYPT)
            ]);
            setmessage('success', 'Senha atualizada com sucesso');
            return response(false, 'Senha atualizada com sucesso', [], 200, url('/profile'));

        } catch (Exception $e) {
            return response(false, 'Erro ao registrar usuario: ' . $e->getMessage(), [], 500);
        }
    }

    // POST
    public function delete()
    {
        if(!csrf_verify()){
            return redirect('forbidden');
        }

        $user_id = SessionManager::get('user_id');
        $userModel = new User();
        $userModel->delete($user_id);
        Auth::logout();
        return redirect('/login');
    }
}
