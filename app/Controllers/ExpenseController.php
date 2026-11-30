<?php

class ExpenseController
{
    public function index()
    {
        $user_id = Auth::id();
        $expenseModel = new Expense();
        $expenses = $expenseModel->getByUserId($user_id);

        $userModel = new user();
        $user = $userModel->find($user_id);
        $currency = $user['currency'] ?? 'mzn';

        return view('expenses/index', [
            'title'    => 'Despesas - Personal Finance',
            'expenses' => $expenses,
            'currency' => $currency
        ]);
    }

    public function create()
    {
        $user_id = Auth::id();
        $categoryModel = new Category();
        $categories  = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'expense']);

        $userModel = new user();
        $user = $userModel->find($user_id);
        $currency = $user['currency'] ?? 'mzn';

        return view('expenses/create', [
            'title'      => 'Nova Despesa - Personal Finance',
            'categories' => $categories,
            'currency' => $currency
        ]);
    }
    public function store()
    {
        $data = post(['amount', 'description', 'category_id']);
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

        $expenseModel = new Expense();
        $expenseModel->create($data);

        $userModel = new user();
        $user = $userModel->find(Auth::id());
        $currency = $user['currency'] ?? 'mzn';

        setmessage(
            'success',
            'Despesa adicionada com sucesso: ' . format_currency($mt, $currency)
        );
        return response(true, 'Despesa adicionada com sucesso', [], 200, url('/dashboard'));
    }
    public function edit(int $id)
    {
        $user_id = Auth::id();
        $categoryModel = new Category();
        $categories  = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'expense']);

        $expenseModel = new Expense();
        $expense = $expenseModel->find($id);
        $expense['categories'] = $categories;

        $userModel = new user();
        $user = $userModel->find($user_id);
        $currency = $user['currency'] ?? 'mzn';

        return view('expenses/edit', array_merge($expense, [
            'title' => 'Editar Despesa - Personal Finance',
            'currency' => $currency
        ]));
    }
    public function update()
    {
        $data = post(['id', 'category_id', 'amount', 'name', 'description']);
        $data['amount'] = (float)$data['amount'];
        $id = $data['id'];
        unset($data['id']);

        $expenseModel = new Expense();
        $expense = $expenseModel->update($id, $data);
        setmessage('success', "Despesa atualizada com sucesso");
        return response(true, 'Despesa atualizada com sucesso', [], 200, url('/expenses'));
    }
    public function delete(int $id)
    {
        $expenseModel = new Expense();
        $expenseModel->delete($id);
        return redirect('/expenses');
    }

}
