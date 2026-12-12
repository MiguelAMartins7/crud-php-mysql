<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Resultado da pesquisa</title><link rel="stylesheet" href="formata.css"></head>
<body>
<?php
require 'validacao.php';
exigirPost();
$vnome = trim((string) ($_POST['txtnome'] ?? ''));
if ($vnome === '' || mb_strlen($vnome) > 40) falhar('Informe um nome válido.');
require 'conexao.php';
$pesquisar = $cmd->prepare('SELECT codi_t,nome_t,email_t,sexo_t,dtna_t FROM tbteste WHERE nome_t LIKE :nome');
$pesquisar->execute(['nome' => '%' . $vnome . '%']);
echo '<h1>Resultado da Pesquisa</h1><hr>';
$encontrado = false;
while ($linha = $pesquisar->fetch()) {
    $encontrado = true;
    foreach (['codi_t'=>'Código','nome_t'=>'Nome','email_t'=>'E-mail','sexo_t'=>'Sexo','dtna_t'=>'Data'] as $campo => $rotulo) {
        echo $rotulo . ': ' . htmlspecialchars((string) ($linha[$campo] ?? ''), ENT_QUOTES, 'UTF-8') . '<br>';
    }
    echo '<hr>';
}
if (!$encontrado) echo 'Nenhum registro encontrado.<br>';
?>
<p><a href="crud_pesq.html">Voltar</a> | <a href="index.html">Menu</a></p>
</body>
</html>
