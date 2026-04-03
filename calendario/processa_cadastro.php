<?php
session_start();

// 1. Conexão com o banco de dados
$host = "localhost";
$user = "root";
$pass = "alunolab";
$db   = "db_calendario";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// 2. Verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Captura e limpa os dados
    $nome    = trim($_POST['nome']);
    $usuario = trim($_POST['usuario']);
    $senha   = $_POST['senha'];

    // 3. Validação básica
    if (empty($nome) || empty($usuario) || empty($senha)) {
        header("Location: cadastro.php?erro=campos_vazios");
        exit;
    }

    // 4. Verifica se o nome de usuário já existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Usuário já cadastrado
        header("Location: cadastro.php?erro=usuario_existe");
        exit;
    }
    $stmt->close();

    // 5. Criptografia da senha (Segurança)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // 6. Insere o novo usuário no banco
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, usuario, senha) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $usuario, $senhaHash);

    if ($stmt->execute()) {
        // Sucesso! Redireciona para o login com mensagem
        header("Location: login.php?msg=sucesso");
    } else {
        // Erro no banco
        header("Location: cadastro.php?erro=falha_sistema");
    }

    $stmt->close();
}

$conn->close();
?>