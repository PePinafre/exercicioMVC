<?php
class Produto {
    private static $produtos = [
            1 => ['id' => 1, 'nome' => 'Teclado Mecânico', 'preco' => 250.00],
            2 => ['id' => 2, 'nome' => 'Mouse Gamer', 'preco' => 150.00],
            3 => ['id' => 3, 'nome' => 'Monitor 24"', 'preco' => 800.00],
            4 => ['id' => 4, 'nome' => 'Headset USB', 'preco' => 200.00],
            5 => ['id' => 5, 'nome' => 'Webcam HD', 'preco' => 300.00],
        ];
        
        public static function todos() {
            return self::$produtos;
        }

        public static function buscaPorId($id) {
            return self::$produtos[$id] ?? null;
        }
    }
?>