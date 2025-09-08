<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $password;
    public $role;
    public $full_name;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Method baru untuk mengecek apakah username sudah ada
    public function usernameExists() {
        $query = "SELECT id 
                  FROM " . $this->table_name . " 
                  WHERE username = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->username);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function login() {
        $query = "SELECT id, username, password, role, full_name 
                  FROM " . $this->table_name . " 
                  WHERE username = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->username = $row['username'];
                $this->role = $row['role'];
                $this->full_name = $row['full_name'];
                return true;
            }
        }
        return false;
    }

    public function create() {
        // Cek dulu apakah username sudah ada
        if ($this->usernameExists()) {
            return false;
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  SET username=:username, password=:password, 
                  role=:role, full_name=:full_name";

        $stmt = $this->conn->prepare($query);

        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->role = htmlspecialchars(strip_tags($this->role));
        $this->full_name = htmlspecialchars(strip_tags($this->full_name));

        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":full_name", $this->full_name);

        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);
        $stmt->bindParam(":password", $password_hash);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>