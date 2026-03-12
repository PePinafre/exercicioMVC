<?php

require_once 'Model/produtos.php';

class produtoController {
    public function listar(){
    $produtos = Produto::todos();
    
    include 'View/produtos-lista.php';
    }

    public function pesquisar(){
        $id = $_GET['id'];
        $produto = Produto::buscaPorId($id);
    
        if ($produto){
            include 'View/produto-detalhe.php';
        } else {
            echo "Produto não encontrado";
        }
    }
}