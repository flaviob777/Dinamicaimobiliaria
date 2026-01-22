<?php
require 'conexao.php.php';
require 'dinamica_formularios.php';
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'formulario_dinamica';

$conexao = new mysqli($host, $user, $pass, $db);

if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}



?>