<?php

class CreateCategoriesTable
{
    public function up(\PDO $pdo): void
    {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS categories (
                id         VARCHAR PRIMARY KEY,
                name       VARCHAR NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT now()
            )"
        );
    }
}
