<?php

require_once 'Model/tarefas.php';

class tarefaController {
    public function listar(){
        $tarefas = Tarefa::todos();

        include 'View/tarefa-lista.php';
    }
}

?>