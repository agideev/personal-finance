<?php

class IncomeController
{
    public function index()
    {
        $user_id = Auth::id();

        $incomeModel = new Income();
        $incomes = $incomeModel->getByUserId($user_id);

        return view('incomes/index', ['incomes' => $incomes]);
    }

    public function create()
    {
        $user_id = Auth::id();
        $categoryModel = new Category();
        $categories  = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'income']);

        return view('incomes/create', ['categories' => $categories]);
    }
    public function store()
    {
        $data = post(['amount', 'description', 'category_id',]);
        $data['amount'] = (float)$data['amount'];
        $data['user_id'] = Auth::id();

        $mt = (int) $data['amount'];

        $incomeModel = new Income();
        $incomeModel->create($data);
        setmessage('success', "Receita adicionada com sucesso: +{$mt}" . "MT");
        return response(true, 'Receita adicionada com sucesso', [], 200, url('/dashboard'));
    }
    public function edit(int $id)
    {
        $user_id = Auth::id();
        $categoryModel = new Category();
        $categories  = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'income']);

        $incomeModel = new Income();
        $income = $incomeModel->find($id);
        $income['categories'] = $categories;
        return view('incomes/edit', $income);
    }
    public function update()
    {
        $data = post(['id', 'category_id', 'amount', 'name', 'description']);
        $data['amount'] = (float)$data['amount'];
        $id = $data['id'];
        unset($data['id']);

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
