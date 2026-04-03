<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Calendário VIP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body"> 
    <div class="login-container">
        <div class="login-box">
            <h2>CADASTRO</h2>
            <p>Crie sua conta para gerenciar seus eventos</p>
            
            <?php
            if(isset($_GET['erro'])) {
                $msg = "";
                if($_GET['erro'] == 'usuario_existe') $msg = "Este nome de usuário já está em uso.";
                if($_GET['erro'] == 'campos_vazios') $msg = "Preencha todos os campos!";
                if($_GET['erro'] == 'falha_sistema') $msg = "Erro ao conectar ao banco.";
                
                echo "<p style='color: #ffb86c; font-size: 13px; font-weight: bold; margin-bottom: 15px;'>$msg</p>";
            }

            if(isset($_GET['msg']) && $_GET['msg'] == 'sucesso') {
                echo "<p style='color: #50fa7b; font-size: 13px; font-weight: bold; margin-bottom: 15px;'>Cadastro realizado com sucesso!</p>";
                echo "<p><a href='login.php' style='color: #8be9fd; text-decoration: underline;'>Faça login aqui</a></p>";
            }
            ?>

            <form method="POST" action="processa_cadastro.php">
                <div class="input-group">
                    <input type="text" name="nome" required>
                    <label>Nome Completo</label>
                </div>

                <div class="input-group">
                    <input type="text" name="usuario" required>
                    <label>Escolha um Usuário</label>
                </div>
                
                <div class="input-group">
                    <input type="password" name="senha" required>
                    <label>Crie uma Senha</label>
                </div>
                
                <button type="submit" name="btn_cadastrar" class="btn-login">CADASTRAR</button>
                
                <div class="login-footer">
                    <span>Já possui uma conta? <a href="login.php">Faça Login</a></span>
                </div>
            </form>
        </div>
    </div>
</body>
</html>