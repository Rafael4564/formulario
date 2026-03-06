<?php

    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $nascimento = $_POST['nascimento'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $banco = new Mysqli("localhost", "root", "", "2ds");

    $banco->query("INSERT INTO usuarios (nome, cpf, nascimento, email, senha) values
    ('$nome', '$cpf', '$nascimento', '$email', '$senha')");
?>

<link rel="stylesheet" href="style.css">
<title>Resultado</title>

<p>Nome: <?= $nome ?></p>
<p>CPF: <?= $cpf ?></p>
<p>Nascimento: <?= $nascimento ?></p>
<p>Email: <?= $email ?></p>
<p>Senha: <?= $senha ?></p>