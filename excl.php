<?php
require 'validacao.php';
exigirPost();
require 'conexao.php';

$codigo = codigoRegistro();

$excluir=$cmd->prepare("delete from tbteste where codi_t=?");
$excluir->execute([$codigo]);

if($excluir->rowCount()>0){
echo "<script>
alert('Registro excluído com sucesso!');
location.href='crud_excl.php';
</script>";
}else{
echo "<script>
alert('Registro não encontrado!');
location.href='crud_excl.php';
</script>";
}
?>