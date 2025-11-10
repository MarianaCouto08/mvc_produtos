<?php
require_once("config.php");
require_once("controllers/ProdutoController.php");

$controller = new ProdutoController($conn);

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'adicionar':
        $controller->adicionar();
        break;
    case 'editar':
        $controller->editar($id);
        break;
    case 'excluir':
        $controller->excluir($id);
        break;
    default:
        $controller->index();
        break;
}
?>
