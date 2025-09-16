<?php
$arquivo = 'usuarios.json';

// Pega os dados enviados
$email = $_POST['email'];
$senha = $_POST['senha'];

// Lê o arquivo JSON
$usuarios = json_decode(file_get_contents($arquivo), true);

// Verifica usuário
foreach ($usuarios as $usuario) {
    if ($usuario['email'] === $email && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario'] = $email;
        header("Location: perfil.php");
        exit;
    }
}

echo "E-mail ou senha inválidos! <a href='login.html'>Tentar novamente</a>";
?>