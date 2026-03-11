<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas</title>
</head>
<body>
    <h1>Tarefas</h1>
    <form action="index.php?action=salvar" method="POST">
        <input type="text" name="descricao" placeholder="Nova tarefa..." required>
        <button type="submit">Adicionar ➕</button>
    </form>
    <ul>
        <?php foreach ($tarefas as $posicao => $tarefa): ?>
                <li>
                    <?php echo $tarefa['nome']?> -
                    <span style="color: <?php echo ($tarefa['status'] === 'concluido') ? 'green' : 'red'; ?>;">
                        <?php echo $tarefa['status'];?>
                    </span>
                    <?php if ($tarefa['status'] === 'pendente'): ?>
                        <a href="index.php?action=concluir&id=<?php echo $posicao; ?>"> [Concluir✅]</a>
                    <?php endif; ?>
                </li>
        <?php endforeach;?>        
    </ul>
    
</body>
</html>