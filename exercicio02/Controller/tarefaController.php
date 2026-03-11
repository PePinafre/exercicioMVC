<?php

require_once 'Model/tarefas.php';

class tarefaController {
    public function listar(){
        $tarefas = Tarefa::todos();
        include 'View/tarefa-lista.php';
    }

    public function salvar() {
        $texto = $_POST['descricao'];
        Tarefa::adicionar(['nome' => $texto, 'status' => 'pendente' ]);
        header('Location: index.php');
    }
}

?>