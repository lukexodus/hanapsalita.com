<?php
class Database {
    private static $dsn = 'mysql:host=localhost;port=3306;dbname=hanapsalita';
    private static $username = 'hanapsalita';
    private static $password;
    private static $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
    private static $db;

    private function __construct() {}

    // Credentials are configuration, not source. Provide the password one of two ways:
    //   1. model/db.config.php  — copy model/db.config.example.php and fill it in; git ignores it
    //   2. the HANAPSALITA_DB_PASSWORD environment variable
    // A password used to be written here. See SECURITY-postmortem-2026-12.md.
    private static function password() {
        if (self::$password !== null) {
            return self::$password;
        }

        $configPath = __DIR__ . '/db.config.php';
        if (is_file($configPath)) {
            $config = require $configPath;
            self::$password = isset($config['password']) ? $config['password'] : '';
            return self::$password;
        }

        $fromEnv = getenv('HANAPSALITA_DB_PASSWORD');
        if ($fromEnv === false || $fromEnv === '') {
            file_put_contents('error.log', 'No database password configured: see model/db.config.example.php');
            self::displayError('The database is not configured.');
        }

        self::$password = $fromEnv;
        return self::$password;
    }

    public static function getDB() {
        if (!isset(self::$db)) {
            try {
                self::$db = new PDO(self::$dsn,
                    self::$username,
                    self::password(),
                    self::$options);
            } catch (PDOException $e) {
                $errorMessage = $e->getMessage();
                file_put_contents('error.log', $errorMessage);
                self::displayError($e->getMessage());
            }
        }
        return self::$db;
    }

    public static function displayError($error_message) {
        global $app_path;
        include 'errors/db_error.php';
        exit();
    }
}
?>
