<?php

namespace App\Core;

abstract class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $hidden = [];
    protected bool $timestamps = true;

    public function __construct()
    {
        if (empty($this->table)) {
            $this->table = strtolower(class_basename(static::class)) . 's';
        }
    }

    public function find(int|string $id): ?array
    {
        $db = Database::getInstance();
        return $db->fetch("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]);
    }

    public function findOrFail(int|string $id): array
    {
        $result = $this->find($id);
        if (!$result) {
            throw new \RuntimeException("Kayıt bulunamadı: {$id}");
        }
        return $result;
    }

    public function where(string $column, mixed $value): self
    {
        $this->queryConditions[] = "{$column} = ?";
        $this->queryParams[] = $value;
        return $this;
    }

    public function whereIn(string $column, array $values): self
    {
        $placeholders = implode(',', array_fill(0, count($values), '?'));
        $this->queryConditions[] = "{$column} IN ({$placeholders})";
        $this->queryParams = array_merge($this->queryParams, $values);
        return $this;
    }

    public function whereRaw(string $sql, array $params = []): self
    {
        $this->queryConditions[] = $sql;
        $this->queryParams = array_merge($this->queryParams, $params);
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->queryOrderBy = "ORDER BY {$column} {$direction}";
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->queryLimit = "LIMIT {$limit}";
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->queryOffset = "OFFSET {$offset}";
        return $this;
    }

    public function get(): array
    {
        $db = Database::getInstance();
        $sql = "SELECT * FROM {$this->table}";

        if (!empty($this->queryConditions)) {
            $sql .= " WHERE " . implode(' AND ', $this->queryConditions);
        }

        if ($this->queryOrderBy) {
            $sql .= " " . $this->queryOrderBy;
        }

        if ($this->queryLimit) {
            $sql .= " " . $this->queryLimit;
        }

        if ($this->queryOffset) {
            $sql .= " " . $this->queryOffset;
        }

        $results = $db->fetchAll($sql, $this->queryParams);
        $this->resetQuery();

        return $results;
    }

    public function first(): ?array
    {
        $this->queryLimit = "LIMIT 1";
        $results = $this->get();
        return $results[0] ?? null;
    }

    public function count(string $column = '*'): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT({$column}) as cnt FROM {$this->table}";

        if (!empty($this->queryConditions)) {
            $sql .= " WHERE " . implode(' AND ', $this->queryConditions);
        }

        $result = $db->fetch($sql, $this->queryParams);
        $this->resetQuery();

        return (int) ($result['cnt'] ?? 0);
    }

    public function create(array $data): int
    {
        $db = Database::getInstance();

        if ($this->timestamps) {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        $data = array_intersect_key($data, array_flip($this->fillable));
        return $db->insert($this->table, $data);
    }

    public function updateById(int|string $id, array $data): bool
    {
        $db = Database::getInstance();

        if ($this->timestamps) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        $data = array_intersect_key($data, array_flip($this->fillable));
        $affected = $db->update($this->table, $data, "{$this->primaryKey} = ?", [$id]);
        return $affected > 0;
    }

    public function deleteById(int|string $id): bool
    {
        $db = Database::getInstance();
        $affected = $db->delete($this->table, "{$this->primaryKey} = ?", [$id]);
        return $affected > 0;
    }

    public function paginate(int $page = 1, int $perPage = 15): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $countSql = "SELECT COUNT(*) as cnt FROM {$this->table}";
        if (!empty($this->queryConditions)) {
            $countSql .= " WHERE " . implode(' AND ', $this->queryConditions);
        }
        $total = (int) ($db->fetch($countSql, $this->queryParams)['cnt'] ?? 0);

        $sql = "SELECT * FROM {$this->table}";
        if (!empty($this->queryConditions)) {
            $sql .= " WHERE " . implode(' AND ', $this->queryConditions);
        }
        if ($this->queryOrderBy) {
            $sql .= " " . $this->queryOrderBy;
        }
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";

        $data = $db->fetchAll($sql, $this->queryParams);
        $this->resetQuery();

        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ];
    }

    private array $queryConditions = [];
    private array $queryParams = [];
    private ?string $queryOrderBy = null;
    private ?string $queryLimit = null;
    private ?string $queryOffset = null;

    private function resetQuery(): void
    {
        $this->queryConditions = [];
        $this->queryParams = [];
        $this->queryOrderBy = null;
        $this->queryLimit = null;
        $this->queryOffset = null;
    }
}
