<?php

    class Usuario {
        private static $usuarios = [
            ['nome'=> 'Alice Silva', 'email' => 'alice@email.com', 'senha' => '123456'],
            ['nome'=> 'Bruno Souza', 'email' => 'bruno@email.com', 'senha' => 'admin']
        ];

        public static function autenticar($email , $senha){
            foreach (self::$usuarios as $usuario){
                if($usuario['email'] == $email && $usuario['senha'] === $senha){
                    return $usuario;
                }
            }
        return false;
        }
    }
?>