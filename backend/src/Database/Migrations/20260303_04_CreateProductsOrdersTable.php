<?php

class CreateProductsOrdersTable
{
    public function up(\PDO $pdo): void
    {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS products_orders (
                product_id          VARCHAR NOT NULL,
                order_id            VARCHAR NOT NULL,
                quantity            INT     NOT NULL,
                unit_price_in_cents INT     NOT NULL,
                created_at          TIMESTAMP NOT NULL DEFAULT now(),

                CONSTRAINT pk_products_orders
                    PRIMARY KEY (order_id, product_id),

                CONSTRAINT fk_po_product
                    FOREIGN KEY (product_id) REFERENCES products(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT fk_po_order
                    FOREIGN KEY (order_id) REFERENCES orders(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT ck_po_quantity_pos       CHECK (quantity > 0),
                CONSTRAINT ck_po_unit_price_nonneg  CHECK (unit_price_in_cents >= 0)
            )"
        );

        $pdo->exec(
            'CREATE INDEX IF NOT EXISTS idx_products_orders_product_id
             ON products_orders(product_id)'
        );
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec("DROP TABLE IF EXISTS products_orders CASCADE");
    }
}
