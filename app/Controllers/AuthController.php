<?php


class AuthController
{
    public function login()
    {
        return view('auth/login', [
            'title' => 'Login - Personal Finance'
        ]);
    }

    // POST
    public function authenticate()
    {
        // Obtém os dados do formulário
        $data = post(['email', 'password']);

        // 1. Instancia o validador com os dados
        $validator = new Validator($data);

        // 2. Executa a validação com regras no 1º parâmetro e labels no 2º
        $validator->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email'    => 'E-mail',
            'password' => 'Senha',
        ]);

        // 3. Verifica se falhou
        if ($validator->fails()) {
            $errorMessage = $validator->getFirstError();
            return response(false, $errorMessage, [], 422);
        }

        try {
            // Busca usuário pelo e-mail
            $userModel = new User();
            $users = $userModel->findBy(['email' => $data['email']]);
            $user = !empty($users) ? $users[0] : null;

            // Verifica se o usuário existe
            if (!$user) {
                return response(false, 'E-mail ou senha incorretos.', [], 401);
            }

            // Verifica a senha
            if (!password_verify($data['password'], $user['password'])) {
                return response(false, 'E-mail ou senha incorretos.', [], 401);
            }

            // Autenticar
            Auth::login($user);
            setmessage('success', "Ola ".$user['name'].", Bem vindo devolta!");
            return response(true, 'Login realizado com sucesso.', [], 200, url('dashboard'));
        
        } catch (Exception $e) {
            return response(false, 'Erro ao registrar usuario: ' . $e->getMessage(), [], 500);
        }
    }

    public function register()
    {
        return view('auth/register', [
            'title' => 'Registro - Personal Finance'
        ]);
    }

    // POST
    public function store()
    {
        $data = post(['name', 'email', 'password', 'password_confirm', 'terms']);

        // 1. Validação
        $validator = new Validator($data);
        $validator->validate([
            'name'             => 'required|min:3',
            'email'            => 'required|email',
            'password'         => 'required|min:6',
            'password_confirm' => 'required|match:password',
            'terms'            => 'required',
        ], [
            'name'             => 'Nome',
            'email'            => 'E-mail',
            'password'         => 'Senha',
            'password_confirm' => 'Confirmação de Senha'
        ], [
            'terms.required' => 'Concorde com os termos para acessar a plataforma.'
        ]);

        if ($validator->fails()) {
            return response(false, $validator->getFirstError(), [], 422);
        }
        try {

            $userModel = new User();

            // 2. Usando findOneBy (muito mais rápido no banco com LIMIT 1)
            if ($userModel->findOneBy(['email' => $data['email']])) {
                return response(false, 'Este e-mail já está cadastrado.', [], 409);
            }

            // Hash da senha (substitui no array)
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

            // 3. Salva no banco (O Model filtrará automaticamente apenas name, email e password)
            $user = $userModel->create($data);

            if (!$user) {
                return response(false, 'Erro ao registrar usuário. Tente novamente.', [], 500);
            }

            CreateDefaultUserCategories($user['id']);

            // Autenticar
            setmessage('success', "Ola ".$user['name'].", Conta criada com sucesso!");
            Auth::login($user);
            return response(true, 'Conta criada com sucesso!', [], 200, url('dashboard'));

        } catch (Exception $e) {
            return response(false, 'Erro ao registrar usuario: ' . $e->getMessage(), [], 500);
        }
    }

    // POST
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
