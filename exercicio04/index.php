<?php
require_once 'Controller/tarefaController.php';

$controller = new tarefaController();

if (isset($_GET['action']) && $_GET['action'] == 'salvar') {
    $controller -> salvar();
} elseif (isset($_GET['action']) && $_GET['action'] == 'concluir') {
    $controller -> concluir();
} elseif (isset($_GET['action']) && $_GET['action'] == 'remover') {
    $controller -> remover();
} else {
        $controller -> listar(); 
}

?>