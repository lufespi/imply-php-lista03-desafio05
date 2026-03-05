<?php

namespace Database;

class QueryBuilder
{
    private \PDO $pdo;

    private string  $table    = '';
    private array   $columns  = ['*'];
    private array   $wheres   = [];
    private array   $bindings = [];
    private array   $joins    = [];
    private string  $order_by = '';

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function table(string $table): static
    {
        $this->table    = $table;
        $this->columns  = ['*'];
        $this->wheres   = [];
        $this->bindings = [];
        $this->joins    = [];
        $this->order_by = '';
        return $this;
    }

    public function select(array $columns): static
    {
        $this->columns = $columns;
        return $this;
    }

    public function join(string $table, string $first, string $operator, string $second): static
    {
        $this->joins[] = "JOIN {$table} ON {$first} {$operator} {$second}";
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): static
    {
        $this->order_by = " ORDER BY {$column} {$direction}";
        return $this;
    }

    public function where(string $column, mixed $value, string $operator = '='): static
    {
        $placeholder = ':w' . count($this->wheres);
        $this->wheres[]               = "{$column} {$operator} {$placeholder}";
        $this->bindings[$placeholder] = $value;
        return $this;
    }

    public function get(): array
    {
        $stmt = $this->pdo->prepare($this->buildSelect());
        $stmt->execute($this->bindings);
        return $stmt->fetchAll();
    }

    public function first(): ?array
    {
        $stmt = $this->pdo->prepare($this->buildSelect() . ' LIMIT 1');
        $stmt->execute($this->bindings);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function insert(array $data): bool
    {
        $columns      = array_keys($data);
        $placeholders = array_map(static fn($c) => ':' . $c, $columns);

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function update(array $data): int
    {
        if (empty($this->wheres)) {
            throw new \RuntimeException(
                'UPDATE sem WHERE não é permitido. Use where() antes de chamar update().'
            );
        }

        $set_parts       = [];
        $update_bindings = [];
        foreach ($data as $col => $val) {
            $placeholder                   = ':upd_' . count($update_bindings);
            $set_parts[]                   = "{$col} = {$placeholder}";
            $update_bindings[$placeholder] = $val;
        }

        $sql = sprintf(
            'UPDATE %s SET %s%s',
            $this->table,
            implode(', ', $set_parts),
            $this->buildWhere()
        );

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_merge($update_bindings, $this->bindings));
        return $stmt->rowCount();
    }

    public function delete(): int
    {
        if (empty($this->wheres)) {
            throw new \RuntimeException(
                'DELETE sem WHERE não é permitido. Use where() antes de chamar delete().'
            );
        }

        $sql  = 'DELETE FROM ' . $this->table . $this->buildWhere();
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        return $stmt->rowCount();
    }

    private function buildSelect(): string
    {
        $joins = empty($this->joins) ? '' : ' ' . implode(' ', $this->joins);
        return sprintf(
            'SELECT %s FROM %s%s%s%s',
            implode(', ', $this->columns),
            $this->table,
            $joins,
            $this->buildWhere(),
            $this->order_by
        );
    }

    private function buildWhere(): string
    {
        if (empty($this->wheres)) {
            return '';
        }
        return ' WHERE ' . implode(' AND ', $this->wheres);
    }
}
