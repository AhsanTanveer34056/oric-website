<?php
/**
 * Database Connection Configuration
 * 
 * This file establishes the database connection for the ORIC website.
 * Modify these settings according to your XAMPP environment.
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Default XAMPP password is empty
define('DB_NAME', 'oric_uaf');
define('DB_CHARSET', 'utf8mb4');

// Allowed table names whitelist (prevents SQL injection via table name)
define('ALLOWED_TABLES', [
    'users',
    'publications',
    'events',
    'research_projects',
    'success_stories',
    'funding_opportunities',
    'news_announcements',
    'contact_submissions',
    'activity_logs',
    'newsletter_subscribers',
    'patents',
    'policies',
    'downloads',
    'startups',
    'research_centers',
    'team_members',
    'site_settings',
]);

/**
 * Validate table name against whitelist
 *
 * @param string $table Table name to validate
 * @throws InvalidArgumentException If table is not whitelisted
 */
function validateTableName($table) {
    if (!in_array($table, ALLOWED_TABLES, true)) {
        throw new InvalidArgumentException("Invalid table name: {$table}");
    }
}

/**
 * Validate a column name to prevent column injection
 *
 * @param string $column Column name to validate
 * @throws InvalidArgumentException If column name contains unsafe characters
 */
function validateColumnName($column) {
    if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column)) {
        throw new InvalidArgumentException("Invalid column name: {$column}");
    }
}

// Create database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USERNAME,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Log error and display user-friendly message
    error_log("Database connection failed: " . $e->getMessage());
    
    // In production, don't show detailed error messages
    if (ini_get('display_errors')) {
        die("Database connection failed: " . $e->getMessage());
    } else {
        die("Unable to connect to the database. Please try again later.");
    }
}

/**
 * Get PDO instance
 * 
 * @return PDO
 */
function getDB() {
    global $pdo;
    return $pdo;
}

/**
 * Execute a prepared query
 * 
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return PDOStatement
 */
function executeQuery($sql, $params = []) {
    $stmt = getDB()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Fetch a single row
 * 
 * @param string $sql SQL query
 * @param array $params Parameters
 * @return array|false
 */
function fetchOne($sql, $params = []) {
    return executeQuery($sql, $params)->fetch();
}

/**
 * Fetch all rows
 * 
 * @param string $sql SQL query
 * @param array $params Parameters
 * @return array
 */
function fetchAll($sql, $params = []) {
    return executeQuery($sql, $params)->fetchAll();
}

/**
 * Insert a record and return the ID
 * 
 * @param string $table Table name
 * @param array $data Associative array of column => value
 * @return int Inserted ID
 */
function insert($table, $data) {
    validateTableName($table);
    foreach (array_keys($data) as $col) {
        validateColumnName($col);
    }
    $columns = implode(', ', array_keys($data));
    $placeholders = ':' . implode(', :', array_keys($data));
    
    $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
    executeQuery($sql, $data);
    
    return getDB()->lastInsertId();
}

/**
 * Update a record
 * 
 * @param string $table Table name
 * @param array $data Associative array of column => value
 * @param string $where WHERE clause
 * @param array $whereParams WHERE parameters
 * @return int Number of affected rows
 */
function update($table, $data, $where, $whereParams = []) {
    validateTableName($table);
    $set = [];
    foreach ($data as $column => $value) {
        validateColumnName($column);
        $set[] = "{$column} = :{$column}";
    }
    $setClause = implode(', ', $set);
    
    $sql = "UPDATE {$table} SET {$setClause} WHERE {$where}";
    $stmt = executeQuery($sql, array_merge($data, $whereParams));
    
    return $stmt->rowCount();
}

/**
 * Delete a record
 * 
 * @param string $table Table name
 * @param string $where WHERE clause
 * @param array $params WHERE parameters
 * @return int Number of affected rows
 */
function delete($table, $where, $params = []) {
    validateTableName($table);
    $sql = "DELETE FROM {$table} WHERE {$where}";
    $stmt = executeQuery($sql, $params);
    return $stmt->rowCount();
}
