<?php

class DashboardController
{
    public function index()
    {
        $user_id = Auth::id();

        $incomeModel  = new Income();
        $expenseModel = new Expense();

        // 1. Total de Receitas e Despesas
        $sumIncomes  = $incomeModel->sumAmountByUserId($user_id);
        $sumExpenses = $expenseModel->sumAmountByUserId($user_id);

        // 2. Regra de Negócio: Dados para o Gráfico (Ex: Entradas e Saídas por Mês)
        $chartData = [
            'labels'   => ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
            'incomes'  => $incomeModel->getMonthlyTotalsByUserId($user_id),  // Retorna array com 12 posições
            'expenses' => $expenseModel->getMonthlyTotalsByUserId($user_id)  // Retorna array com 12 posições
        ];

        // 3. Saldo Atual (Métrica complementar recomendada)
        $balance = $sumIncomes - $sumExpenses;


        $userModel = new User();
        $user = $userModel->find($user_id);

        // Disponibiliza os dados para a View
        return view('dashboard/index', [
            'title'       => 'Dashboard - Personal Finance',
            'sumIncomes'  => $sumIncomes,
            'sumExpenses' => $sumExpenses,
            'balance'     => $balance,
            'chartData'   => $chartData,
            'currency'    => $user['currency']
        ]);
    }
}
