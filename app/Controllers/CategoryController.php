<?php

class CategoryController
{
    public function index()
    {
        $user_id = Auth::id();

        $categoryModel = new Category();

        $categories_incomes  = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'income']);
        $categories_expenses = $categoryModel->findBy(['user_id' => $user_id, 'type' => 'expense']);

        return view('categories/index', [
            'title'               => 'Categorias - Personal Finance',
            'categories_incomes'  => $categories_incomes,
            'categories_expenses' => $categories_expenses,
        ]);
    }
    public function create()
    {
        return view('categories/create', [
            'title' => 'Nova Categoria - Personal Finance'
        ]);
    }
    public function store()
    {
        $data = post(['name', 'type']);

        $validator = new Validator($data);
        $validator->validate([
            'name' => 'required|min:3|max:100',
            'type' => 'required'
        ], [
            'name' => 'Nome',
            'type' => 'Tipo'
        ]);

        if ($validator->fails()) {
            return response(false, $validator->getFirstError(), [], 422);
        }
        $data['user_id'] = Auth::id();

        $categoryModel = new Category();
        $category = $categoryModel->create($data);

        setmessage('success', 'Categoria criada com sucesso');
        return response(true, 'Categoria criada com sucesso', [], 200, url('/categories'));
    }
    public function edit($id)
    {
        $categoryModel = new Category();
        $category = $categoryModel->find($id);

        return view('categories/edit', array_merge($category, [
            'title' => 'Editar Categoria - Personal Finance'
        ]));
    }

    public function update()
    {
        $data = post(['id', 'name', 'type']);
        $id = $data['id'];
        unset($data['id']);

        $validator = new Validator($data);
        $validator->validate([
            'name' => 'required|min:3|max:100',
            'type' => 'required'
        ], [
            'name' => 'Nome',
            'type' => 'Tipo'
        ]);

        if ($validator->fails()) {
            return response(false, $validator->getFirstError(), [], 422);
        }

        $categoryModel = new Category();
        $categoryModel->update($id, $data);
        setmessage('success', 'Categoria atualizada com sucesso');
        return response(true, 'Categoria atualizada com sucesso', [], 200, url('/categories'));

    }

    public function delete($id)
    {
        $categoryModel = new Category();
        $categoryModel->delete($id);
        setmessage('warning', 'Categoria deletada com sucesso');
        return redirect('/categories');
    }
}
