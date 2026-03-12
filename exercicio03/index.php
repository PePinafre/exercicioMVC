<?php
require_once 'Controller/produtoController.php';

$controller = new produtoController();

$action = $_GET['action'] ?? 'listar';

if ($action === 'pesquisar') {
    $controller -> pesquisar();
} else {
    $controller -> listar();
}
?>