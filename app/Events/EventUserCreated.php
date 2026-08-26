<?php

function CreateDefaultUserCategories(int $user_id){

    $categories_incomes  = getCategories('income');
    $categories_expenses = getCategories('expense');

    $categoryModel = new Category();

    // categories incomes
    foreach ($categories_incomes as $income) {
        $categoryModel->create([
            'user_id' => $user_id,
            'name' => $income['name'],
            'type' => $income['type']
        ]);
    }

    // categories incomes
    foreach ($categories_expenses as $expense) {
        $categoryModel->create([
            'user_id' => $user_id,
            'name' => $expense['name'],
            'type' => $expense['type']
        ]);
    }

    return 1;
}
