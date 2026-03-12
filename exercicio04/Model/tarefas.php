<?php
class Tarefa {
    public static function adicionar($nomeTarefa) {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();

        if (!isset($_SESSION['tarefas'])){
            $_SESSION['tarefas'] = [];
        }

        array_push($_SESSION['tarefas'], $nomeTarefa);
    }
    public static function todos(){
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        return $_SESSION['tarefas'] ?? [];
    }

    public static function marcarComoConcluida($id){
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        if (isset($_SESSION['tarefas'][$id])){
            $_SESSION['tarefas'][$id]['status'] = 'concluido';
        }
    }

    public static function remover($id) {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();    
        if (isset($_SESSION['tarefas'][$id])) {
           unset($_SESSION['tarefas'][$id]);
        
           $_SESSION['tarefas'] = array_values($_SESSION['tarefas']);
        }
    }
}
?>