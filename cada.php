<?php
require 'validacao.php';
exigirPost();
[$nome, $email, $senha, $sexo, $data] = dadosRegistro(true);
require 'conexao.php';
$cadastrar = $cmd->prepare('INSERT INTO tbteste (nome_t,email_t,senha_t,sexo_t,dtna_t) VALUES (?,?,?,?,?)');
$consulta = $cmd->prepare('SELECT 1 FROM tbteste WHERE email_t = ? LIMIT 1');
$consulta->execute([$email]);
if ($consulta->fetchColumn()) respostaFormulario('duplicado', 'Este e-mail já está cadastrado.');
try {
    $cadastrar->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $sexo, $data]);
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1062) respostaFormulario('duplicado', 'Este e-mail já está cadastrado.');
    throw $e;
}
respostaFormulario('sucesso', 'Dados cadastrados com sucesso!');
echo "<script>alert('Dados cadastrados com sucesso!'); location.href='crud_cada.html';</script>";
