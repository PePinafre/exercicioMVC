<h1><?php echo $produto['nome']; ?></h1>
<p>ID: <?php echo ($produto['id'])?></p>
<p>Preço: R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
<a href="index.php">Voltar para a lista</a>