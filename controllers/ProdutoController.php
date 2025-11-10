<?php
require_once("models/Produto.php");

class ProdutoController {
    private $produto;

    public function __construct($conn) {
        $this->produto = new Produto($conn);
    }

    public function index() {
        $dados = $this->produto->listar();
        include("views/listar.php");
    }

    public function adicionar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->produto->adicionar($_POST['nome'], $_POST['preco'], $_POST['categoria']);
            header("Location: index.php");
        }
        include("views/adicionar.php");
    }

    public function editar($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->produto->editar($id, $_POST['nome'], $_POST['preco'], $_POST['categoria']);
            header("Location: index.php");
        }
        $produto = $this->produto->buscarPorId($id);
        include("views/editar.php");
    }

    public function excluir($id) {
        $this->produto->excluir($id);
        header("Location: index.php");
    }
}
?>
