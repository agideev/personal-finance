<?php
function getCategories(string $type): array
{
    $incomeCategories = [
        ['name' => 'Salário', 'type' => 'income'],
        ['name' => 'Investimentos', 'type' => 'income'],
        ['name' => 'Freelance', 'type' => 'income'],
        ['name' => 'Vendas', 'type' => 'income'],
        ['name' => 'Rendimentos', 'type' => 'income'],
        ['name' => 'Outras Receitas', 'type' => 'income'],
    ];

    $expenseCategories = [
        ['name' => 'Alimentação', 'type' => 'expense'],
        ['name' => 'Moradia', 'type' => 'expense'],
        ['name' => 'Transporte', 'type' => 'expense'],
        ['name' => 'Lazer', 'type' => 'expense'],
        ['name' => 'Saúde', 'type' => 'expense'],
        ['name' => 'Educação', 'type' => 'expense'],
    ];

    return match (strtolower($type)) {
        'income' => $incomeCategories,
        'expense' => $expenseCategories,
        default => [],
    };
}
