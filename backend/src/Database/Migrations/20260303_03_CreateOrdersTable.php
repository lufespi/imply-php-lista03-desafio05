<?php

class CreateOrdersTable
{
    public function up(\PDO $pdo): void
    {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS orders (
                id         VARCHAR   PRIMARY KEY,
                order_date TIMESTAMP NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT now()
            )"
        );
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec("DROP TABLE IF EXISTS orders CASCADE");
    }
}
