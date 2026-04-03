<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "alunolab";
$db   = "db_calendario";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $senha   = $_POST['senha'];

    // 1. Busca o usuário no banco
    $stmt = $conn->prepare("SELECT id, senha FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // 2. Verifica se a senha digitada combina com a senha criptografada (Hash)
        if (password_verify($senha, $row['senha'])) {
            // LOGIN COM SUCESSO
            $_SESSION['logado'] = $row['id']; // Guarda o ID do usuário na sessão
            header("Location: index.php"); // Vai para o calendário
            exit;
        } else {
            // Senha incorreta
            header("Location: login.php?erro=senha_errada");
            exit;
        }
    } else {
        // Usuário não encontrado
        header("Location: login.php?erro=usuario_nao_existe");
        exit;
    }
    $stmt->close();
}
$conn->close();
?>