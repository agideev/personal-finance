<?php

class ReportController
{
    public function index()
    {
        $userId = Auth::id();

        $month = (int) date('n'); // mês atual (1-12)
        $year  = (int) date('Y'); // ano atual

        $incomeModel  = new Income();
        $expenseModel = new Expense();
        $reportModel  = new Report();

        // Totais do mês
        $totalIncome  = $incomeModel->sumAmountByUserAndMonth($userId, $month, $year);
        $totalExpense = $expenseModel->sumAmountByUserAndMonth($userId, $month, $year);

        // Contagens
        $countIncome  = $incomeModel->countByUserAndMonth($userId, $month, $year);
        $countExpense = $expenseModel->countByUserAndMonth($userId, $month, $year);

        // Por categoria
        $incomeByCategory  = $incomeModel->getTotalsByCategoryByMonth($userId, $month, $year);
        $expenseByCategory = $expenseModel->getTotalsByCategoryByMonth($userId, $month, $year);

        // DEBUG — remover depois


        // Últimas 10 mistas
        $recent = $reportModel->getRecentMixed($userId, 10);

        $userModel = new user();
        $user = $userModel->find(Auth::id());
        $currency = $user['currency'] ?? 'mzn';

        return view('reports/index', [
            'title' => 'Relatório - Personal Finance',

            'period' => [
                'month' => $month,
                'year'  => $year,
            ],

            'summary' => [
                'total_income'  => $totalIncome,
                'total_expense' => $totalExpense,
                'balance'       => $totalIncome - $totalExpense,
                'count_income'  => $countIncome,
                'count_expense' => $countExpense,
                'count_total'   => $countIncome + $countExpense,
            ],

            'by_category' => [
                'income'  => $incomeByCategory,
                'expense' => $expenseByCategory,
            ],

            'recent' => $recent,
            'currency' => $currency
        ]);
    }
}
