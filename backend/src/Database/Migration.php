<?php

namespace Database;

class Migration
{
    private \PDO   $pdo;
    private string $migrations_path;

    public function __construct(\PDO $pdo, string $migrations_path)
    {
        $this->pdo             = $pdo;
        $this->migrations_path = rtrim($migrations_path, '/\\');
    }

    public function run(bool $verbose = false): bool
    {
        $cli = $verbose || PHP_SAPI === 'cli';

        $this->ensureMigrationsTable();

        $executed = $this->getExecuted();
        $files    = glob($this->migrations_path . DIRECTORY_SEPARATOR . '*.php');

        if ($files === false || count($files) === 0) {
            if ($cli) echo "  Nenhum arquivo de Migration encontrado.\n";
            return true;
        }

        $files = array_filter($files, fn($f) => basename($f) !== 'Migrate.php');

        sort($files);

        $ran    = 0;
        $errors = 0;

        foreach ($files as $file) {
            $basename = basename($file, '.php');

            if (in_array($basename, $executed, true)) {
                if ($cli) echo "  [IGNORADO] {$basename}\n";
                continue;
            }

            try {
                require_once $file;

                $class_name = explode('_', $basename, 3)[2];
                $migration  = new $class_name();
                $migration->up($this->pdo);
                $this->record($basename);

                if ($cli) echo "  [ OK ] {$basename}\n";
                $ran++;
            } catch (\Throwable $e) {
                if ($cli) echo "  [ERRO] {$basename}: {$e->getMessage()}\n";
                $errors++;
            }
        }

        if ($cli) {
            echo "\n";
            if ($errors > 0) {
                echo "{$errors} migration(s) falharam.\n";
            }
            if ($ran > 0) {
                echo "{$ran} migration(s) executadas com sucesso.\n";
            }
            if ($ran === 0 && $errors === 0) {
                echo "Nenhuma migration para executar. O banco está atualizado!\n";
            }
        }

        return $errors === 0;
    }

    private function ensureMigrationsTable(): void
    {
        $this->pdo->exec(
            'CREATE TABLE IF NOT EXISTS migrations (
                id           SERIAL PRIMARY KEY,
                migration    VARCHAR(255) NOT NULL UNIQUE,
                executed_at  TIMESTAMP    NOT NULL DEFAULT now()
            )'
        );
    }

    private function getExecuted(): array
    {
        $stmt = $this->pdo->query('SELECT migration FROM migrations ORDER BY id');
        return array_column($stmt->fetchAll(\PDO::FETCH_ASSOC), 'migration');
    }

    private function record(string $name): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO migrations (migration) VALUES (:name)'
        );
        $stmt->execute([':name' => $name]);
    }
}
