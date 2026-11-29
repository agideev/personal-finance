<?php

class Expense extends Model
{
    protected string $table = 'expenses';

    /**
     * Retorna todas as despesas de um usuário com o nome e tipo da categoria.
     */
    public function getByUserId(int $userId): array
    {
        $sql = "SELECT
                    e.*,
                    c.name AS category_name,
                    c.type AS category_type
                FROM {$this->table} e
                INNER JOIN categories c ON c.id = e.category_id
                WHERE e.user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Soma das despesas num mês/ano específico.
     */
    public function sumAmountByUserAndMonth(int $userId, int $month, int $year): float
    {
        $sql = "SELECT SUM(amount) AS total
                FROM {$this->table}
                WHERE user_id = :user_id
                  AND MONTH(created_at) = :month
                  AND YEAR(created_at) = :year";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'month'   => $month,
            'year'    => $year,
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['total'] ?? 0.0);
    }

    /**
     * Totais de despesas agrupados por categoria num mês/ano.
     * Retorna: [['name' => ..., 'total' => float], ...]
     */
    public function getTotalsByCategoryByMonth(int $userId, int $month, int $year): array
    {
        $sql = "SELECT c.name AS name, SUM(e.amount) AS total
                FROM {$this->table} e
                INNER JOIN categories c ON c.id = e.category_id
                WHERE e.user_id = :user_id
                  AND MONTH(e.created_at) = :month
                  AND YEAR(e.created_at) = :year
                GROUP BY c.id, c.name
                ORDER BY total DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'month'   => $month,
            'year'    => $year,
        ]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(static function (array $row): array {
            return [
                'name'  => $row['name'],
                'total' => (float) $row['total'],
            ];
        }, $rows);
    }

    /**
     * Conta despesas num mês/ano.
     */
    public function countByUserAndMonth(int $userId, int $month, int $year): int
    {
        $sql = "SELECT COUNT(*) AS total
                FROM {$this->table}
                WHERE user_id = :user_id
                  AND MONTH(created_at) = :month
                  AND YEAR(created_at) = :year";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'month'   => $month,
            'year'    => $year,
        ]);

        return (int) $stmt->fetchColumn();
    }

        /**
     * Soma o valor total de todas as despesas de um usuário.
     *
     * @param int $userId ID do usuário
     * @return float Total das despesas (0.0 se não houver registros)
     */
    public function sumAmountByUserId(int $userId): float
    {
        $sql = "SELECT SUM(amount) AS total FROM {$this->table} WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (float) ($result['total'] ?? 0.0);
    }
        /**
     * Retorna os totais de despesas agrupados por mês (1 a 12) para um determinado ano.
     * Preenche os meses sem registro com 0.0 para manter o array com 12 posições.
     *
     * @param int $userId ID do usuário
     * @param int|null $year Ano desejado (padrão: ano atual)
     * @return array Array indexado de 0 a 11 com os valores mensais
     */
    public function getMonthlyTotalsByUserId(int $userId, ?int $year = null): array
    {
        $year = $year ?? (int) date('Y');

        $sql = "SELECT
                    MONTH(created_at) AS month,
                    SUM(amount) AS total
                FROM {$this->table}
                WHERE user_id = :user_id
                  AND YEAR(created_at) = :year
                GROUP BY MONTH(created_at)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'year'    => $year
        ]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Inicializa o array com 12 meses zerados (Janeiro = 1, Dezembro = 12)
        $monthlyTotals = array_fill(1, 12, 0.0);

        // Preenche os meses que possuem dados no banco
        foreach ($rows as $row) {
            $month = (int) $row['month'];
            $monthlyTotals[$month] = (float) $row['total'];
        }

        // Retorna um array indexado numérico padrão (0 a 11) para facilitar no Chart.js
        return array_values($monthlyTotals);
    }

}
