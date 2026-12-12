<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8"/>
<title>Alterar Registros</title>
<link rel="stylesheet" type="text/css" href="formata.css"/>
</head>
<body>

<h1>Alterar Registros</h1>
<hr/>

<?php
include 'conexao.php';

$codigo=$_POST['txtcodigo'] ?? '';
$linha=[];

if($codigo!=''){
$consulta=$cmd->prepare("select * from tbteste where codi_t=?");
$consulta->execute([$codigo]);
$linha=$consulta->fetch(PDO::FETCH_ASSOC);
}
?>

<form method="post" action="crud_alter.php">

<label>Código do registro a ser alterado:</label>
<input type="number" name="txtcodigo" value="<?= htmlspecialchars($codigo) ?>" required/>

<br/><br/>

<label>Nome:</label>
<input type="text" name="txtnome" value="<?= htmlspecialchars($linha['nome_t'] ?? '') ?>" maxlength="40"/>

<br/><br/>

<label>E-mail:</label>
<input type="email" name="txtemail" value="<?= htmlspecialchars($linha['email_t'] ?? '') ?>" maxlength="40"/>

<br/><br/>

<label>Senha:</label>
<input type="password" name="txtsenha" minlength="8" maxlength="72"/>

<br/><br/>

<label>Sexo:</label>

<input type="radio" name="txtsexo" value="F"
<?= ($linha['sexo_t'] ?? '')=='F'?'checked':'' ?>/>F

<input type="radio" name="txtsexo" value="M"
<?= ($linha['sexo_t'] ?? '')=='M'?'checked':'' ?>/>M

<br/><br/>

<label>Nascimento:</label>
<input type="date" name="txtdata" value="<?= $linha['dtna_t'] ?? '' ?>"/>

<br/><br/>

<input type="submit" value="Consultar"/>

<?php if(!empty($linha)){ ?>
<input type="submit" value="Alterar" formaction="alter.php"/>
<?php } ?>

<input type="button" value="Menu" onclick="location.href='index.html'"/>

</form>

<?php
$listar=$cmd->query("select * from tbteste");

echo "<table border='1' align='center'>";

echo "<tr><th colspan='6'>Dados Cadastrados</th></tr>";

echo "<tr>
<th>Código</th>
<th>Nome</th>
<th>E-mail</th>
<th>Senha</th>
<th>Sexo</th>
<th>Nascimento</th>
</tr>";

while($dados=$listar->fetch(PDO::FETCH_ASSOC)){
echo "<tr>";
echo "<td>".$dados['codi_t']."</td>";
echo "<td>".htmlspecialchars($dados['nome_t'])."</td>";
echo "<td>".htmlspecialchars($dados['email_t'])."</td>";
echo "<td>********</td>";
echo "<td>".htmlspecialchars($dados['sexo_t'] ?? '')."</td>";
echo "<td>".$dados['dtna_t']."</td>";
echo "</tr>";
}

echo "</table>";
?>

<script src="validacao-email.js?v=2"></script>
</body>
</html>