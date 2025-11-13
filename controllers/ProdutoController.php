<?php
require_once "config/database.php";
require_once "models/Produto.php";

class ProdutoController {
    private $produto;

    public function __construct() {
        $database = new Database();
        $db = $database->conectar();
        $this->produto = new Produto($db);
    }

    public function listar() {
        $stmt = $this->produto->listar();
        include "views/produtos/listar.php";
    }

    public function criar($dados) {
        $this->produto->nome = $dados['nome'];
        $this->produto->preco = $dados['preco'];
        $this->produto->categoria = $dados['categoria'];
        $this->produto->criar();
        header("Location: index.php");
    }

    public function excluir($id) {
        $this->produto->id = $id;
        $this->produto->excluir();
        header("Location: index.php");
    }

    public function editar($id) {
        $this->produto->id = $id;
        $dados = $this->produto->buscarPorId();
        include "views/produtos/editar.php";
    }

    public function atualizar($dados) {
        $this->produto->id = $dados['id'];
        $this->produto->nome = $dados['nome'];
        $this->produto->preco = $dados['preco'];
        $this->produto->categoria = $dados['categoria'];
        $this->produto->atualizar();
        header("Location: index.php");
    }
}
?>
`
