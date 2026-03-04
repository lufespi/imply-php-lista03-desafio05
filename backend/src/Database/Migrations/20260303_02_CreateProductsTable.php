<?php

class CreateProductsTable
{
    public function up(\PDO $pdo): void
    {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS products (
                id             VARCHAR PRIMARY KEY,
                name           VARCHAR NOT NULL,
                category_id    VARCHAR NOT NULL,
                price_in_cents INT     NOT NULL,
                stock          INT     NOT NULL,
                created_at     TIMESTAMP NOT NULL DEFAULT now(),

                CONSTRAINT fk_products_category
                    FOREIGN KEY (category_id) REFERENCES categories(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT ck_products_price_nonneg  CHECK (price_in_cents >= 0),
                CONSTRAINT ck_products_stock_nonneg  CHECK (stock >= 0)
            )"
        );

        $pdo->exec(
            'CREATE INDEX IF NOT EXISTS idx_products_category_id
             ON products(category_id)'
        );
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec("DROP TABLE IF EXISTS products CASCADE");
    }
}
