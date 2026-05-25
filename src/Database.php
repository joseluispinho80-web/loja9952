<?php
namespace App;

use PDO;
use PDOException;

class Database
{
	private static ?PDO $instance = null;

	public static function getConnection(): PDO
	{
		if (self::$instance instanceof PDO) {
			return self::$instance;
		}

		$driver = $_ENV['DB_DRIVER'] ?? (isset($_ENV['DB_DSN']) ? 'custom' : 'sqlite');

		$dsn = $_ENV['DB_DSN'] ?? null;
		if ($dsn !== null) {
			// Use provided DB_DSN
		} elseif ($driver === 'sqlite') {
			$path = $_ENV['DB_SQLITE_PATH'] ?? __DIR__ . '/../data/database.sqlite';
			$dir  = dirname($path);
			if (!is_dir($dir)) {
				@mkdir($dir, 0755, true);
			}
			// Try to ensure the file exists (may fail on read-only), fallback to memory if not writable
			if (!file_exists($path)) {
				@touch($path);
			}
			if (!is_readable($path) || !is_writable($path)) {
				$dsn = 'sqlite::memory:';
			} else {
				$dsn = 'sqlite:' . $path;
			}
		} else {
			$host    = $_ENV['DB_HOST'] ?? '127.0.0.1';
			$port    = $_ENV['DB_PORT'] ?? '3306';
			$dbname  = $_ENV['DB_NAME'] ?? 'test';
			$charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';
			$dsn     = sprintf('%s:host=%s;port=%s;dbname=%s;charset=%s', $driver, $host, $port, $dbname, $charset);
		}

		try {
			$options = [
				PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
				PDO::ATTR_EMULATE_PREPARES   => false,
			];

			if (str_starts_with($dsn, 'sqlite:')) {
				self::$instance = new PDO($dsn, null, null, $options);
			} else {
				$user = $_ENV['DB_USER'] ?? ($_ENV['DB_USERNAME'] ?? 'root');
				$pass = $_ENV['DB_PASS'] ?? ($_ENV['DB_PASSWORD'] ?? '');
				self::$instance = new PDO($dsn, $user, $pass, $options);
			}

			return self::$instance;
		} catch (PDOException $e) {
			throw new \RuntimeException('Falha na ligação à base de dados: ' . $e->getMessage());
		}
	}
}

