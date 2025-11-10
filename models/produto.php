<?php
class Produto {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function listar() {
        $sql = "SELECT * FROM produtos";
        return $this->conn->query($sql);
    }

    public function adicionar($nome, $preco, $categoria) {
        $sql = "INSERT INTO produtos (nome, preco, categoria) VALUES ('$nome', '$preco', '$categoria')";
        return $this->conn->query($sql);
    }

    public function excluir($id) {
        $sql = "DELETE FROM produtos WHERE id = $id";
        return $this->conn->query($sql);
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM produtos WHERE id = $id";
        return $this->conn->query($sql)->fetch_assoc();
    }

    public function editar($id, $nome, $preco, $categoria) {
        $sql = "UPDATE produtos SET nome='$nome', preco='$preco', categoria='$categoria' WHERE id=$id";
        return $this->conn->query($sql);
    }
}
?>
