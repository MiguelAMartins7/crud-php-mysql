<?php
require 'validacao.php';
exigirPost();
$codigo = codigoRegistro();
[$nome, $email, $senha, $sexo, $data] = dadosRegistro(false);
require 'conexao.php';
$consulta = $cmd->prepare('SELECT 1 FROM tbteste WHERE email_t = ? AND codi_t <> ? LIMIT 1');
$consulta->execute([$email, $codigo]);
if ($consulta->fetchColumn()) respostaFormulario('duplicado', 'Este e-mail já está cadastrado.');
try {
if ($senha === '') {
    $alterar = $cmd->prepare('UPDATE tbteste SET nome_t=?, email_t=?, sexo_t=?, dtna_t=? WHERE codi_t=?');
    $alterar->execute([$nome, $email, $sexo, $data, $codigo]);
} else {
    $alterar = $cmd->prepare('UPDATE tbteste SET nome_t=?, email_t=?, senha_t=?, sexo_t=?, dtna_t=? WHERE codi_t=?');
    $alterar->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $sexo, $data, $codigo]);
}
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1062) respostaFormulario('duplicado', 'Este e-mail já está cadastrado.');
    throw $e;
}
respostaFormulario('sucesso', 'Operação de alteração concluída.');
echo "<script>alert('Operação de alteração concluída.'); location.href='crud_alter.php';</script>";
