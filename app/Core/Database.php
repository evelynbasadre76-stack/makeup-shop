<?php
class Database {
    private static $pdo = null;

    public static function conn() {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                // El detalle va al log; al visitante no se le muestran datos internos
                Logger::error('Conexión a la base de datos fallida: ' . $e->getMessage());
                http_response_code(500);
                require APP_PATH . '/Views/errors/500.php';
                exit;
            }
        }
        return self::$pdo;
    }
}
