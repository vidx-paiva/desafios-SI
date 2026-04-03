<?php
session_start();

// Se o usuário já estiver logado, manda direto para o calendário
if (isset($_SESSION['logado'])) {
    header("Location: index.php");
    exit;
}

$erro = "";

if (isset($_POST['logar'])) {
    $conn = new mysqli("localhost", "root", "alunolab", "db_calendario");

    if ($conn->connect_error) {
        die("Erro de conexão: " . $conn->connect_error);
    }

    $user = $_POST['usuario'];
    $pass = $_POST['senha'];

    // Busca o usuário no banco
    $stmt = $conn->prepare("SELECT id, senha FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($dados = $result->fetch_assoc()) {
        // Verifica se a senha digitada bate com o hash do banco
        if (password_verify($pass, $dados['senha'])) {
            $_SESSION['logado'] = $dados['id'];
            $_SESSION['usuario_nome'] = $user;
            header("Location: index.php");
            exit;
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Usuário não encontrado!";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Calendário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="width: 350px;">
        <h2>LOGIN</h2>
        
        <form method="POST" action="login.php">
            <div style="margin-bottom: 15px;">
                <input type="text" name="usuario" placeholder="Usuário" required 
                       style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <input type="password" name="senha" placeholder="Senha" required 
                       style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
            </div>

            <button type="submit" name="logar" 
                    style="width:100%; padding:10px; background: var(--azul-escuro); color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;">
                ENTRAR
            </button>
        </form>

        <?php if ($erro != ""): ?>
            <p style="color: #eb4d4b; text-align: center; margin-top: 15px; font-weight: bold;">
                <?php echo $erro; ?>
            </p>
        <?php endif; ?>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

        <div style="text-align: center;">
            <p style="font-size: 14px; color: #666;">Ainda não tem uma conta?</p>
            <a href="cadastro.php" style="color: var(--azul-claro); text-decoration: none; font-weight: bold;">
                Cadastre-se aqui
            </a>
        </div>
    </div>
</body>
</html>