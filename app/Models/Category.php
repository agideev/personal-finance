<?php

class Category extends Model
{
    protected string $table = 'categories';

    // Proteção Mass-Assignment: Impede inserção de campos acidentais/maliciosos
    protected array $fillable = [
        'user_id',
        'name',
        'icon',
        'type'
    ];

    /**
     * Retorna todas as categorias de um usuário.
     */
    public function getByUserId(int $userId): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retorna todas as categorias de um usuário filtradas por tipo.
     *
     * @param int    $userId
     * @param string $type   'income' | 'expense'
     */
    public function getByUserIdAndType(int $userId, string $type): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = :user_id
                  AND type = :type
                ORDER BY name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'type'    => $type,
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Conta o total de categorias de um usuário.
     *
     * @param int $userId ID do usuário
     * @return int Total de categorias (0 se não houver registros)
     */
    public function countByUserId(int $userId): int
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Conta categorias de um usuário filtradas por tipo.
     *
     * @param int    $userId ID do usuário
     * @param string $type   'income' | 'expense'
     * @return int Total de categorias do tipo informado
     */
    public function countByUserIdAndType(int $userId, string $type): int
    {
        $sql = "SELECT COUNT(*) AS total
                FROM {$this->table}
                WHERE user_id = :user_id
                  AND type = :type";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'type'    => $type,
        ]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Retorna a contagem de categorias agrupadas por tipo.
     * Útil para exibir estatísticas na dashboard.
     *
     * Retorna: ['income' => int, 'expense' => int, 'total' => int]
     */
    public function countGroupedByType(int $userId): array
    {
        $sql = "SELECT type, COUNT(*) AS total
                FROM {$this->table}
                WHERE user_id = :user_id
                GROUP BY type";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [
            'income'  => 0,
            'expense' => 0,
            'total'   => 0,
        ];

        foreach ($rows as $row) {
            $type  = $row['type'];
            $total = (int) $row['total'];

            if (array_key_exists($type, $result)) {
                $result[$type] = $total;
            }
            $result['total'] += $total;
        }

        return $result;
    }
}
