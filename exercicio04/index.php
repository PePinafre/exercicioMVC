<?php
require_once 'Controller/tarefaController.php';

$controller = new tarefaController();

if (isset($_GET['action']) && $_GET['action'] == 'salvar') {
    $controller -> salvar();
} elseif (isset($_GET['action']) && $_GET['action'] == 'concluir') {
    $controller -> concluir();
} else {
        $controller -> listar(); 
}

?>