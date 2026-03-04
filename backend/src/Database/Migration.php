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

        $files = array_filter($files, fn($f) => !in_array(basename($f), ['Migrate.php', 'RollbackMigrate.php'], true));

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

    public function rollback(bool $verbose = false): bool
    {
        $cli = $verbose || PHP_SAPI === 'cli';

        $this->ensureMigrationsTable();

        $executed = $this->getExecuted();

        if (count($executed) === 0) {
            if ($cli) echo "  Nenhuma migration para reverter.\n";
            return true;
        }

        // Reverte em ordem reversa (última executada primeiro)
        $executed = array_reverse($executed);

        $reverted = 0;
        $errors   = 0;

        foreach ($executed as $basename) {
            $file = $this->migrations_path . DIRECTORY_SEPARATOR . $basename . '.php';

            if (!file_exists($file)) {
                if ($cli) echo "  [ERRO] Arquivo não encontrado: {$basename}.php\n";
                $errors++;
                continue;
            }

            try {
                require_once $file;

                $class_name = explode('_', $basename, 3)[2];
                $migration  = new $class_name();
                
                if (!method_exists($migration, 'down')) {
                    if ($cli) echo "  [ERRO] Método down() não existe em: {$basename}\n";
                    $errors++;
                    continue;
                }

                $migration->down($this->pdo);
                $this->removeRecord($basename);

                if ($cli) echo "  [ OK ] {$basename} revertida\n";
                $reverted++;
            } catch (\Throwable $e) {
                if ($cli) echo "  [ERRO] {$basename}: {$e->getMessage()}\n";
                $errors++;
            }
        }

        if ($cli) {
            echo "\n";
            if ($errors > 0) {
                echo "{$errors} migration(s) falharam ao reverter.\n";
            }
            if ($reverted > 0) {
                echo "{$reverted} migration(s) revertidas com sucesso.\n";
            }
        }

        return $errors === 0;
    }

    private function removeRecord(string $name): void
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM migrations WHERE migration = :name'
        );
        $stmt->execute([':name' => $name]);
    }
}
