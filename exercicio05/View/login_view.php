<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Login</title>
</head>
<body>
    <?php if(isset($usuarioAutenticado) && $usuarioAutenticado): ?>
        <h1>Bem-Vindo, <?php echo $usuarioAutenticado['nome']; ?></h1>
        <p>Você está logado com o e-mail: <?php echo $usuarioAutenticado['email']?></p>
        <a href="">Sair</a>
        
    <?php else: ?>
        <h2>Acesse sua conta</h2>

        <?php if(isset($erro)): ?>
            <p style=""></p>


</body>
</html>