<?php
session_start();

// Verifica se o usuário está logado para pegar o ID da sessão
if (!isset($_SESSION['logado'])) {
    exit("Acesso negado.");
}

$conn = new mysqli("localhost", "root", "alunolab", "db_calendario");

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = $_POST['data'];
    $titulo = $_POST['titulo'];
    $usuario_id = $_SESSION['logado']; // ID vindo da sessão de login

    // Removemos o 'ON DUPLICATE KEY' para permitir múltiplos eventos
    // Agora o banco apenas insere um novo registro atrelado ao seu ID
    $stmt = $conn->prepare("INSERT INTO eventos (data, titulo, usuario_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $data, $titulo, $usuario_id);

    if ($stmt->execute()) {
        // Redireciona de volta para o mês/ano que o usuário estava vendo
        header("Location: index.php");
        exit;
    } else {
        echo "Erro ao salvar evento: " . $stmt->error;
    }
    
    $stmt->close();
}
$conn->close();
?>