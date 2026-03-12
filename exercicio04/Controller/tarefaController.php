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

    public function concluir() {
        $id = $_GET['id'];
        Tarefa::marcarComoConcluida($id);
        header('Location: index.php');
    }

    public function remover() {
        $id = $_GET['id'];
        Tarefa::remover($id);
        header('Location: index.php');
    }
}

?>