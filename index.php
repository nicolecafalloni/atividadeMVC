<?php
require_once "controllers/ProdutoController.php";
$controller = new ProdutoController();

if (isset($_GET['acao'])) {
    switch ($_GET['acao']) {
        case 'novo':
            include "views/produtos/criar.php";
            break;
        case 'criar':
            $controller->criar($_POST);
            break;
        case 'editar':
            $controller->editar($_GET['id']);
            break;
        case 'atualizar':
            $controller->atualizar($_POST);
            break;
        case 'excluir':
            $controller->excluir($_GET['id']);
            break;
        default:
            $controller->listar();
    }
} else {
    $controller->listar();
}
?>
