<?php
class Journal {
    private $conn;
    private $table_name = "journals";

    public $id;
    public $user_id;
    public $tanggal;
    public $jenis_kegiatan;
    public $catatan_penting;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, tanggal=:tanggal, 
                  jenis_kegiatan=:jenis_kegiatan, catatan_penting=:catatan_penting";

        $stmt = $this->conn->prepare($query);

        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->tanggal = htmlspecialchars(strip_tags($this->tanggal));
        $this->jenis_kegiatan = htmlspecialchars(strip_tags($this->jenis_kegiatan));
        $this->catatan_penting = htmlspecialchars(strip_tags($this->catatan_penting));

        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":tanggal", $this->tanggal);
        $stmt->bindParam(":jenis_kegiatan", $this->jenis_kegiatan);
        $stmt->bindParam(":catatan_penting", $this->catatan_penting);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function readAll($user_id = null, $role = null) {
    $query = "SELECT j.*, u.full_name 
              FROM " . $this->table_name . " j 
              LEFT JOIN users u ON j.user_id = u.id";
    
    // Hanya guru yang melihat jurnal mereka sendiri
    if ($role === 'guru' && $user_id) {
        $query .= " WHERE j.user_id = :user_id";
    }
    
    $query .= " ORDER BY j.tanggal DESC";
    
    $stmt = $this->conn->prepare($query);
    
    // Bind parameter hanya jika role adalah guru
    if ($role === 'guru' && $user_id) {
        $stmt->bindParam(":user_id", $user_id);
    }
    
    $stmt->execute();
    return $stmt;
}

    public function readOne() {
        $query = "SELECT j.*, u.full_name 
                  FROM " . $this->table_name . " j 
                  LEFT JOIN users u ON j.user_id = u.id 
                  WHERE j.id = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->user_id = $row['user_id'];
            $this->tanggal = $row['tanggal'];
            $this->jenis_kegiatan = $row['jenis_kegiatan'];
            $this->catatan_penting = $row['catatan_penting'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            $this->full_name = $row['full_name'];
        }
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET tanggal=:tanggal, jenis_kegiatan=:jenis_kegiatan, 
                  catatan_penting=:catatan_penting 
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->tanggal = htmlspecialchars(strip_tags($this->tanggal));
        $this->jenis_kegiatan = htmlspecialchars(strip_tags($this->jenis_kegiatan));
        $this->catatan_penting = htmlspecialchars(strip_tags($this->catatan_penting));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":tanggal", $this->tanggal);
        $stmt->bindParam(":jenis_kegiatan", $this->jenis_kegiatan);
        $stmt->bindParam(":catatan_penting", $this->catatan_penting);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>