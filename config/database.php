<?php
declare(strict_types=1);

/**
 * Clase de conexión a la base de datos (PDO).
 * Versión para InfinityFree (hosting remoto).
 */
class Database
{
    private const HOST    = 'sql111.infinityfree.com';
    private const DB_NAME = 'if0_43631351_dblibreria';   // el nombre exacto que muestre tu panel
    private const USER    = 'if0_43631351';
    private const PASS    = 'TFQ0Dg0MFbBN7nC';
    private const CHARSET = 'utf8mb4';

    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
        if ($this->conn === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                self::HOST,
                self::DB_NAME,
                self::CHARSET
            );

            try {
                $this->conn = new PDO($dsn, self::USER, self::PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // No exponer credenciales ni detalles internos al usuario.
                error_log('Error de conexión: ' . $e->getMessage());
                http_response_code(500);
                exit('No se pudo conectar a la base de datos. Revisa config/database.php.');
            }
        }

        return $this->conn;
    }
}