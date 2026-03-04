<?php

class CreateMovementsTable
{
    public function up(\PDO $pdo): void
    {

        $pdo->exec(
            "DO \$\$
            BEGIN
                IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'movement_type') THEN
                    CREATE TYPE movement_type AS ENUM ('entrada', 'saida');
                END IF;

                IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'movement_reason') THEN
                    CREATE TYPE movement_reason AS ENUM ('venda', 'reajuste', 'reposicao');
                END IF;
            END\$\$"
        );

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS movements (
                id         VARCHAR        PRIMARY KEY,
                product_id VARCHAR        NOT NULL,
                order_id   VARCHAR        NULL,
                type       movement_type  NOT NULL,
                quantity   INT            NOT NULL,
                moved_at   TIMESTAMP      NOT NULL,
                reason     movement_reason NOT NULL,

                CONSTRAINT fk_movements_product
                    FOREIGN KEY (product_id) REFERENCES products(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT fk_movements_order
                    FOREIGN KEY (order_id) REFERENCES orders(id)
                    ON UPDATE CASCADE
                    ON DELETE SET NULL,

                CONSTRAINT ck_movements_quantity_pos CHECK (quantity > 0)
            )"
        );

        $pdo->exec(
            'CREATE INDEX IF NOT EXISTS idx_movements_product_id ON movements(product_id)'
        );
        $pdo->exec(
            'CREATE INDEX IF NOT EXISTS idx_movements_order_id ON movements(order_id)'
        );
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec("DROP TABLE IF EXISTS movements CASCADE");
        $pdo->exec("DROP TYPE IF EXISTS movement_type CASCADE");
        $pdo->exec("DROP TYPE IF EXISTS movement_reason CASCADE");
    }
}
