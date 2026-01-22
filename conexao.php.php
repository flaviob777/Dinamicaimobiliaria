<?php
require 'config.php.php';
require 'dinamica_formularios.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome     = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email    = $_POST['email'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';

    if (empty($nome) || empty($telefone) || empty($email)) {
        die("Preencha todos os campos obrigatórios.");
    }

    $stmt = $conexao->prepare(
        "INSERT INTO contatos (nome, telefone, email, mensagem) 
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $nome, $telefone, $email, $mensagem);

    if ($stmt->execute()) {
        echo "Formulário enviado com sucesso!";
    } else {
        echo "Erro ao salvar: " . $stmt->error;
    }

    $stmt->close();
}
