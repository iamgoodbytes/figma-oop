<?php
    namespace Figma;

    use PDO;

    class Db {
        // the ONE shared connection (static = belongs to the class, not to an object)
        private static ?PDO $conn = null;

        // private constructor: nobody can do "new Db()" from outside
        private function __construct() {}

        // the only way to get the connection
        public static function getInstance(): PDO {
            if (self::$conn === null) {
                // first time: read .env and connect
                $env = self::loadEnv();

                $dsn = "mysql:host={$env['DB_HOST']};dbname={$env['DB_NAME']};charset=utf8mb4";
                self::$conn = new PDO($dsn, $env['DB_USER'], $env['DB_PASSWORD'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]);
            }
            // every next time: just give back the same connection
            return self::$conn;
        }

        // read the .env file in the project root into an array
        private static function loadEnv(): array {
            $file = __DIR__ . '/../../.env';
            if (!file_exists($file)) {
                throw new \Exception(".env file not found. Copy .env.example to .env and fill it in.");
            }
            return parse_ini_file($file);
        }
    }
