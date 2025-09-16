<?php
// Arquivo JSON
$arquivo = 'usuarios.json';

// Pega os dados enviados do formulário
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // Criptografa a senha

// Lê o arquivo JSON
$usuarios = json_decode(file_get_contents($arquivo), true);

// Verifica se o email já existe
foreach ($usuarios as $usuario) {
    if ($usuario['email'] === $email) {
        die("E-mail já cadastrado! <a href='cadastro.html'>Voltar</a>");
    }
}

// Adiciona novo usuário
$usuarios[] = ['email' => $email, 'senha' => $senha];

// Salva no arquivo
file_put_contents($arquivo, json_encode($usuarios, JSON_PRETTY_PRINT));

echo "Cadastro realizado com sucesso! <a href='login.html'>Fazer login</a>";
?>
