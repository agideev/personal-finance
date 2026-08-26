<?php

abstract class Model
{
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';
    
    // Define quais colunas podem ser inseridas/atualizadas em massa.
    // Se estiver vazio, permite tudo (não recomendado).
    protected array $fillable = [];

    public function __construct()
    {
        $this->db = getDbConnection();
    }

    /**
     * Filtra os dados removendo chaves que não estão no array $fillable
     */
    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }

    public function create(array $data): ?array
    {
        // Limpa os dados de campos indesejados (como password_confirm, csrf_token, etc)
        $data = $this->filterFillable($data);

        $fields = array_keys($data);
        $columns = implode(', ', $fields);
        $placeholders = ':' . implode(', :', $fields);

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);

        if ($stmt->execute($data)) {
            $id = $this->db->lastInsertId();
            return $this->find((int) $id);
        }

        return null;
    }

    public function update(mixed $id, array $data): bool
    {
        $data = $this->filterFillable($data);

        $fields = [];
        foreach (array_keys($data) as $field) {
            $fields[] = "{$field} = :{$field}";
        }
        $setClause = implode(', ', $fields);

        // Usamos um placeholder único __pk_id para evitar colisão com colunas da tabela
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = :__pk_id";
        $stmt = $this->db->prepare($sql);

        $data['__pk_id'] = $id;

        return $stmt->execute($data);
    }

    public function delete(mixed $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function find(mixed $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retorna VÁRIOS registros (Ex: buscar todos os usuários ativos)
     */
    public function findBy(array $conditions): array
    {
        $whereClauses = [];
        foreach (array_keys($conditions) as $column) {
            $whereClauses[] = "{$column} = :{$column}";
        }
        $whereSql = implode(' AND ', $whereClauses);

        $sql = "SELECT * FROM {$this->table} WHERE {$whereSql}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($conditions);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * NOVO: Retorna APENAS UM registro (Ex: buscar e-mail único, cpf)
     */
    public function findOneBy(array $conditions): ?array
    {
        $whereClauses = [];
        foreach (array_keys($conditions) as $column) {
            $whereClauses[] = "{$column} = :{$column}";
        }
        $whereSql = implode(' AND ', $whereClauses);

        $sql = "SELECT * FROM {$this->table} WHERE {$whereSql} LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($conditions);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function exists(mixed $id): bool
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return (bool) $stmt->fetchColumn();
    }
}