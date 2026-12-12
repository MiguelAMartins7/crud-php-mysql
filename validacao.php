<?php
function falhar(string $mensagem, ?string $campo = null): void {
    http_response_code(400);
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['tipo' => 'validacao', 'mensagem' => $mensagem, 'campo' => $campo], JSON_UNESCAPED_UNICODE);
        exit;
    }
    echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8');
    echo ' <a href="index.html">Voltar ao menu</a>';
    exit;
}

function exigirPost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido.');
    }
}

function codigoRegistro(): int {
    $codigo = filter_input(INPUT_POST, 'txtcodigo', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($codigo === false || $codigo === null) {
        falhar('Informe um código válido.', 'txtcodigo');
    }
    return $codigo;
}

function dadosRegistro(bool $senhaObrigatoria): array {
    $nome = trim((string) ($_POST['txtnome'] ?? ''));
    $email = trim((string) ($_POST['txtemail'] ?? ''));
    $senha = (string) ($_POST['txtsenha'] ?? '');
    $sexo = $_POST['txtsexo'] ?? null;
    $data = $_POST['txtdata'] ?? '';
    if ($nome === '' || mb_strlen($nome) > 40) {
        falhar('Informe um nome válido.', 'txtnome');
    }
    if (strlen($email) > 40 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        falhar('Informe um e-mail válido.', 'txtemail');
    }
    if (($senhaObrigatoria || $senha !== '') && (strlen($senha) < 8 || strlen($senha) > 72)) {
        falhar('A senha deve conter de 8 a 72 bytes.', 'txtsenha');
    }
    if ($sexo !== null && !in_array($sexo, ['F', 'M'], true)) {
        falhar('Seleção inválida.');
    }
    if ($data !== '') {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
        if (!$d || $d->format('Y-m-d') !== $data || $data < '1000-01-01' || $data > date('Y-m-d')) {
            falhar('Informe uma data de nascimento válida, que não esteja no futuro.', 'txtdata');
        }
    }
    return [$nome, $email, $senha, $sexo, $data === '' ? null : $data];
}

function respostaFormulario(string $tipo, string $mensagem): void {
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
        http_response_code($tipo === 'duplicado' ? 409 : 200);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['tipo' => $tipo, 'mensagem' => $mensagem], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($tipo === 'duplicado') falhar($mensagem);
}
