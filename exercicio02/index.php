<?php
require_once 'Controller/tarefaController.php';

$controller = new tarefaController();

if (isset($_GET['action']) && $_GET['action'] == 'salvar') {
    $controller -> salvar();
} else {
    $controller -> listar();
}

?>