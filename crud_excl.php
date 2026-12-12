<html>
<head>
<title>Excluir Registros</title>
<link rel="stylesheet" href="formata.css">
</head>
<body>
<h1>Excluir Registros</h1>
<hr>

<form method="post" action="excl.php">
<label>Código do registro:</label>
<input type="number" name="txtcodigo" required/>

<br/><br/>

<input type="submit" value="Excluir"
onclick="return confirm('Deseja excluir este registro?')"/>

<input type="button" value="Menu"
onclick="location.href='index.html'"/>
</form>
</body>
</html>