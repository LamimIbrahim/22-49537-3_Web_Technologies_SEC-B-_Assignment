<?php
class Product {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function create($data) {
        $name = $this->conn->real_escape_string($data['name']);
        $price = floatval($data['price']);
        $desc = $this->conn->real_escape_string($data['description']);
        $display = $this->conn->real_escape_string($data['display']);
        return $this->conn->query("INSERT INTO products (name, price, description, display) VALUES ('$name', $price, '$desc', '$display')");
    }
    
    public function update($id, $data) {
        $id = intval($id);
        $name = $this->conn->real_escape_string($data['name']);
        $price = floatval($data['price']);
        $desc = $this->conn->real_escape_string($data['description']);
        $display = $this->conn->real_escape_string($data['display']);
        return $this->conn->query("UPDATE products SET name='$name', price=$price, description='$desc', display='$display' WHERE id=$id");
    }
    
    public function softDelete($id) {
        $id = intval($id);
        return $this->conn->query("UPDATE products SET display='No' WHERE id=$id");
    }
    
    public function find($id) {
        $id = intval($id);
        $result = $this->conn->query("SELECT * FROM products WHERE id=$id");
        return $result ? $result->fetch_assoc() : null;
    }
    
    public function allActive() {
        return $this->conn->query("SELECT * FROM products WHERE display='Yes'");
    }
    
    public function search($query) {
        $q = $this->conn->real_escape_string($query);
        $result = $this->conn->query("SELECT * FROM products WHERE name LIKE '%$q%' AND display='Yes'");
        $output = '<ul>';
        while ($row = $result->fetch_assoc()) {
            $output .= '<li>' . $row['name'] . ' - $' . number_format($row['price'], 2) . '</li>';
        }
        $output .= '</ul>';
        return $output;
    }
}
?>
