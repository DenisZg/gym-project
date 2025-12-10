<?php
/**
 * Configurare Conexiune Baza de Date
 * 
 * Acest fisier gestioneaza conexiunea la baza de date folosind PDO
 * Actualizeaza credentialele de mai jos pentru configuratia ta XAMPP MySQL
 */

// Configurare baza de date
define('DB_HOST', 'localhost');
define('DB_NAME', 'gym_db');
define('DB_USER', 'root');           // Username implicit XAMPP MySQL
define('DB_PASS', '');               // Parola implicita XAMPP MySQL (goala)
define('DB_CHARSET', 'utf8mb4');

// Optiuni PDO pentru securitate si performanta
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
];

try {
    // Creeaza conexiunea PDO
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Seteaza timezone-ul pentru a se potrivi cu timezone-ul local
    $pdo->exec("SET time_zone = '+00:00'");
    
} catch (PDOException $e) {
    // Loghează eroarea in loc să o afișeze in productie
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Afișează mesaj prietenos pentru utilizator
    if (defined('DEVELOPMENT_MODE') && DEVELOPMENT_MODE === true) {
        die("Database connection failed: " . $e->getMessage());
    } else {
        die("Database connection failed. Please contact support.");
    }
}

/**
 * Execute a prepared statement and return results
 * 
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return PDOStatement
 */
function executeQuery($sql, $params = []) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage() . " SQL: " . $sql);
        throw new Exception("Database query failed");
    }
}

/**
 * Get database connection instance
 * 
 * @return PDO
 */
function getDB() {
    global $pdo;
    return $pdo;
}

/**
 * Begin database transaction
 */
function beginTransaction() {
    global $pdo;
    $pdo->beginTransaction();
}

/**
 * Commit database transaction
 */
function commitTransaction() {
    global $pdo;
    $pdo->commit();
}

/**
 * Rollback database transaction
 */
function rollbackTransaction() {
    global $pdo;
    $pdo->rollBack();
}

/**
 * Check if database connection is alive
 * 
 * @return bool
 */
function isDatabaseConnected() {
    global $pdo;
    try {
        $pdo->query('SELECT 1');
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// Defineste modul de dezvoltare (seteaza pe false in productie)
define('DEVELOPMENT_MODE', true);

// Seteaza raportarea erorilor pe baza mediului
if (DEVELOPMENT_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>