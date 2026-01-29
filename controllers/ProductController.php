<?php
require_once 'config/database.php';
require_once 'models/Product.php';

class ProductController {
    private $product;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->product = new Product($this->conn);
    }
    
    public function index() {
        $_SESSION['products'] = $this->product->allActive();  // Pass via session
        include 'views/index.php';
    }
    
    public function search() {
        echo $this->product->search($_POST['q']);
    }
    
    public function create() {
        $this->product->create($_POST);
        header('Location: index.php'); exit;
    }
    
    public function update() {
        $this->product->update($_POST['id'], $_POST);
        header('Location: index.php'); exit;
    }
    
    public function delete() {
        $this->product->softDelete($_POST['id']);
        header('Location: index.php'); exit;
    }
    
    public function edit() {
        $product = $this->product->find($_GET['id']);
        if ($product) {
            $_SESSION['edit_product'] = $product;
            include 'views/edit.php';
        }
    }
    
    public function deleteConfirm() {
        $product = $this->product->find($_GET['id']);
        if ($product) {
            $_SESSION['delete_product'] = $product;
            include 'views/delete_confirm.php';
        }
    }
}
?>
