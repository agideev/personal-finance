<?php

class IncomeController
{
    public function index()
    {
        $user_id = Auth::id();

        $incomeModel = new Income();
        $incomes = $incomeModel->getByUserId($user_id);

        $userModel = new User();
        $user = $userModel->find($user_id);

        return view('incomes/index', [
            'title'   => 'Receitas - Personal Finance',
            'incomes' => $incomes,
            'currency' => $user['currency'] ?? 'mzn',
        ]);
    }

    public function create()
    {
        $user_id = Auth::id();
        $categoryModel = new Category();
        $categories  = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'income']);

        $userModel = new User();
        $user = $userModel->find($user_id);

        return view('incomes/create', [
            'title'      => 'Nova Receita - Personal Finance',
            'categories' => $categories,
            'currency'   => $user['currency'] ?? 'mzn',
        ]);
    }
    public function store()
    {
        $data = post(['amount', 'description', 'category_id',]);
        $data['amount'] = (float)$data['amount'];
        $data['user_id'] = Auth::id();

        $validator = new Validator($data);
        $validator->validate([
            'amount'      => 'required|numeric|min:0.01',
            'description' => 'min:3|max:255',
            'category_id' => 'required|numeric'
        ], [
            'amount'      => 'Valor',
            'description' => 'Descrição',
            'category_id' => 'Categoria'
        ]);

        if ($validator->fails()) {
            return response(false, $validator->getFirstError(), [], 422);
        }

        $mt = (int) $data['amount'];

        $incomeModel = new Income();
        $incomeModel->create($data);

        $userModel = new user();
        $user = $userModel->find(Auth::id());
        $currency = $user['currency'] ?? 'mzn';

        setmessage(
            'success',
            'Receita adicionada com sucesso: + ' . format_currency($mt, $currency)
        );

        return response(true, 'Receita adicionada com sucesso', [], 200, url('/dashboard'));
    }
    public function edit(int $id)
    {
        $user_id = Auth::id();
        $categoryModel = new Category();
        $categories  = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'income']);

        $incomeModel = new Income();
        $income = $incomeModel->find($id);

        $userModel = new user();
        $user = $userModel->find($user_id);
        $currency = $user['currency'] ?? 'mzn';

        return view('incomes/edit', array_merge($income, [
            'title'      => 'Editar Receita - Personal Finance',
            'categories' => $categories,
            'currency'   => $currency
        ]));
    }
    public function update()
    {
        $data = post(['id', 'category_id', 'amount', 'description']);
        $data['amount'] = (int)$data['amount'];


        $id = $data['id'];
        unset($data['id']);

        $validator = new Validator($data);
        $validator->validate([
            'amount'      => 'required|numeric|min:0.01',
            'category_id' => 'required|numeric'
        ], [
            'amount'      => 'Valor',
            'category_id' => 'Categoria'
        ]);

        if ($validator->fails()) {
            return response(false, $validator->getFirstError(), [], 422);
        }

        $incomeModel = new Income();
        $income = $incomeModel->update($id, $data);
        setmessage('success', "Receita atualizada com sucesso");
        return response(true, 'Receita atualizada com sucesso', [], 200, url('/incomes'));
    }
    public function delete(int $id)
    {
        $incomeModel = new Income();
        $incomeModel->delete($id);
        return redirect('/incomes');
    }

}
