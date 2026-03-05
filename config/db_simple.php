<?php
// Simple Database Configuration for FashionHub
// Using MySQLi for better compatibility

class Database {
    private $host = "localhost";
    private $db_name = "fashionhub";
    private $username = "root";
    private $password = "";
    
    public $conn;
    
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8mb4");
            
        } catch(Exception $exception) {
            echo "Database connection error: " . $exception->getMessage();
            return null;
        }
        
        return $this->conn;
    }
}

// Global database connection
$db = new Database();
$conn = $db->getConnection();

// Helper functions for database operations
function executeQuery($sql, $params = array()) {
    global $conn;
    if (!$conn) return false;
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo "Prepare error: " . $conn->error;
        return false;
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    if ($stmt->execute()) {
        return $stmt;
    } else {
        echo "Execute error: " . $stmt->error;
        return false;
    }
}

function fetchAll($sql, $params = array()) {
    $stmt = executeQuery($sql, $params);
    if ($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    return array();
}

function fetchOne($sql, $params = array()) {
    $stmt = executeQuery($sql, $params);
    if ($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    return null;
}

function insertRecord($table, $data) {
    global $conn;
    if (!$conn) return false;
    
    $columns = implode(', ', array_keys($data));
    $placeholders = implode(', ', array_fill(0, count($data), '?'));
    $values = array_values($data);
    
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    
    $stmt = executeQuery($sql, $values);
    if ($stmt) {
        return $conn->insert_id;
    }
    return false;
}

function updateRecord($table, $data, $where, $whereParams = array()) {
    global $conn;
    if (!$conn) return false;
    
    $setParts = array();
    $values = array();
    
    foreach ($data as $column => $value) {
        $setParts[] = "$column = ?";
        $values[] = $value;
    }
    
    $setClause = implode(', ', $setParts);
    $values = array_merge($values, $whereParams);
    
    $sql = "UPDATE $table SET $setClause WHERE $where";
    
    $stmt = executeQuery($sql, $values);
    if ($stmt) {
        return $stmt->affected_rows;
    }
    return false;
}

// Authentication helper functions
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function sanitizeInput($input) {
    global $conn;
    if ($conn) {
        return $conn->real_escape_string(trim($input));
    }
    return trim($input);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

// Session helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('auth/login_fixed.php');
    }
}

function requireRole($role) {
    requireLogin();
    if (getUserRole() !== $role) {
        redirect('auth/login_fixed.php');
    }
}

function requireAdmin() {
    requireRole('admin');
}

function requireSeller() {
    requireRole('seller');
}

function requireCustomer() {
    requireRole('customer');
}
?>
