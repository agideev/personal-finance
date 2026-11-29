<?php

class Report extends Model
{
    // Não usa uma tabela direta — apenas queries de agregação.
    protected string $table = '';

    /**
     * Retorna as últimas N transações mistas (receitas + despesas)
     * do utilizador, ordenadas por created_at DESC.
     *
     * Cada item: [
     *   'kind' => 'income'|'expense',
     *   'id' => int,
     *   'amount' => float,
     *   'description' => string,
     *   'category_name' => string,
     *   'created_at' => string,
     * ]
     */
        /**
     * Retorna as últimas N transações mistas (receitas + despesas)
     * do utilizador, ordenadas por created_at DESC.
     *
     * Cada item: [
     *   'kind' => 'income'|'expense',
     *   'id' => int,
     *   'amount' => float,
     *   'description' => string,
     *   'category_name' => string,
     *   'created_at' => string,
     * ]
     */
    public function getRecentMixed(int $userId, int $limit = 10): array
    {
        $sql = "
            SELECT 'income' AS kind, i.id, i.amount, i.description, c.name AS category_name, i.created_at
            FROM incomes i
            INNER JOIN categories c ON c.id = i.category_id
            WHERE i.user_id = :user_id_income

            UNION ALL

            SELECT 'expense' AS kind, e.id, e.amount, e.description, c.name AS category_name, e.created_at
            FROM expenses e
            INNER JOIN categories c ON c.id = e.category_id
            WHERE e.user_id = :user_id_expense

            ORDER BY created_at DESC
            LIMIT :limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id_income',  $userId, PDO::PARAM_INT);
        $stmt->bindValue(':user_id_expense', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit',           $limit,  PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(static function (array $row): array {
            return [
                'kind'          => $row['kind'],
                'id'            => (int) $row['id'],
                'amount'        => (float) $row['amount'],
                'description'   => (string) ($row['description'] ?? ''),
                'category_name' => (string) $row['category_name'],
                'created_at'    => (string) $row['created_at'],
            ];
        }, $rows);
    }
}
