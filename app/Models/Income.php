<?php

class Income extends Model
{
    protected string $table = 'incomes';

    /**
     * Retorna todas as receitas de um usuário com o nome e tipo da categoria.
     */
    public function getByUserId(int $userId): array
    {
        $sql = "SELECT
                    i.*,
                    c.name AS category_name,
                    c.type AS category_type
                FROM {$this->table} i
                INNER JOIN categories c ON c.id = i.category_id
                WHERE i.user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Soma o valor total de todas as receitas de um usuário.
     *
     * @param int $userId ID do usuário
     * @return float Total das receitas (0.0 se não houver registros)
     */
    public function sumAmountByUserId(int $userId): float
    {
        $sql = "SELECT SUM(amount) AS total FROM {$this->table} WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Ajustado de (int) para (float) para não perder centavos
        return (float) ($result['total'] ?? 0.0);
    }

    /**
     * Retorna os totais de receitas agrupados por mês (1 a 12) para um determinado ano.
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
        /**
     * Soma das receitas num mês/ano específico.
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
     * Totais de receitas agrupados por categoria num mês/ano.
     * Retorna: [['name' => ..., 'total' => float], ...]
     */
    public function getTotalsByCategoryByMonth(int $userId, int $month, int $year): array
    {
        $sql = "SELECT c.name AS name, SUM(i.amount) AS total
                FROM {$this->table} i
                INNER JOIN categories c ON c.id = i.category_id
                WHERE i.user_id = :user_id
                  AND MONTH(i.created_at) = :month
                  AND YEAR(i.created_at) = :year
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
     * Conta receitas num mês/ano.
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


}
