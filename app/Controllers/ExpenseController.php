<?php

class ExpenseController
{
    public function index()
    {
        $user_id = Auth::id();
        $expenseModel = new Expense();
        $expenses = $expenseModel->getByUserId($user_id);
        return view('expenses/index', ['expenses' => $expenses]);
    }

    public function create()
    {
        $user_id = Auth::id();
        $categoryModel = new Category();
        $categories  = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'expense']);

        return view('expenses/create', ['categories' => $categories]);
    }
    public function store()
    {
        $data = post(['amount', 'description', 'category_id',]);
        $data['amount'] = (float)$data['amount'];
        $data['user_id'] = Auth::id();

        $mt = (int) $data['amount'];

        $expenseModel = new Expense();
        $expenseModel->create($data);
        setmessage('success', "Despesa adicionada com sucesso: +{$mt}" . "MT");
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
        return view('expenses/edit', $expense);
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
