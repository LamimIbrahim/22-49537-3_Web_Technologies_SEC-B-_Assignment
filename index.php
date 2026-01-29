<?php
session_start();
require_once 'controllers/ProductController.php';

$controller = new ProductController();
$action = $_POST['action'] ?? $_GET['action'] ?? 'index';

switch ($action) {
    case 'create': $controller->create(); break;
    case 'update': $controller->update(); break;
    case 'delete': $controller->delete(); break;
    case 'search': $controller->search(); break;
    case 'edit': $controller->edit($_GET['id']); break;
    case 'delete-confirm': $controller->deleteConfirm($_GET['id']); break;
    default: $controller->index(); break;
}
?>
