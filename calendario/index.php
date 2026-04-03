<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

$mesAtual = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('m');
$anoAtual = isset($_GET['ano']) ? (int)$_GET['ano'] : (int)date('Y');
$dataAtual = strtotime("$anoAtual-$mesAtual-01");

$mesAnt = date('m', strtotime('-1 month', $dataAtual));
$anoAnt = date('Y', strtotime('-1 month', $dataAtual));
$mesProx = date('m', strtotime('+1 month', $dataAtual));
$anoProx = date('Y', strtotime('+1 month', $dataAtual));

$primeiroDia = date('w', $dataAtual);
$diasMes = date('t', $dataAtual);

$diaHoje = (int)date('j');
$mesHoje = (int)date('m');
$anoHoje = (int)date('Y');

$conn = new mysqli("localhost", "root", "alunolab", "db_calendario");

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$eventos = [];
$usuario_id = $_SESSION['logado']; // Pega o ID da sessão atual

// Busca APENAS os eventos onde o usuario_id é igual ao ID do logado
$stmt = $conn->prepare("SELECT data, titulo FROM eventos WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    // Organiza o array por data para facilitar a exibição nos quadrados
    $eventos[$row['data']][] = $row['titulo'];
}
$stmt->close();

$feriadosFixos = [
    '01-01' => 'Ano Novo',
    '04-21' => 'Tiradentes',
    '05-01' => 'Dia do Trabalho',
    '09-07' => 'Independência',
    '10-12' => 'Nsa. Sra. Aparecida',
    '11-02' => 'Finados',
    '11-15' => 'Procl. República',
    '12-25' => 'Natal'
];
?>

<div class="container">
    <h2>CALENDÁRIO: <?php echo strtoupper(date('F Y', $dataAtual)); ?></h2>

    <div class="nav">
        <a href="?mes=<?php echo $mesAnt; ?>&ano=<?php echo $anoAnt; ?>">&lt;- Anterior</a>
        <a href="?mes=<?php echo $mesProx; ?>&ano=<?php echo $anoProx; ?>">Próximo -&gt;</a>
        <a href="logout.php" style="background: #eb4d4b; color: white;">Sair</a>
    </div>

    <?php if (isset($_GET['data'])): ?>
        <form method="POST" action="salvar.php">
            <h3>Adicionar evento em <?php echo $_GET['data']; ?></h3>
            <input type="hidden" name="data" value="<?php echo $_GET['data']; ?>">
            <input type="text" name="titulo" placeholder="Digite o evento" required>
            <button type="submit">Salvar</button>
        </form>
    <?php endif; ?>

    <table>
        <tr>
            <th>Dom</th><th>Seg</th><th>Ter</th><th>Qua</th><th>Qui</th><th>Sex</th><th>Sab</th>
        </tr>
        <tr>
        <?php
        for ($i = 0; $i < $primeiroDia; $i++) {
            echo '<td class="empty"></td>';
        }

        $dia = 1;
        for ($i = $primeiroDia; $i < 42; $i++) {
            if ($i % 7 == 0 && $i != 0) echo "</tr><tr>";

            if ($dia <= $diasMes) {
                $classe = '';
                if ($dia == $diaHoje && $mesAtual == $mesHoje && $anoAtual == $anoHoje) $classe = 'hoje';
                if ($i % 7 == 0 || $i % 7 == 6) $classe .= ' fim-semana';

                $dataCompleta = date('Y-m-d', strtotime("$anoAtual-$mesAtual-$dia"));
                $mesDia = date('m-d', strtotime($dataCompleta));

                echo "<td class='$classe' style='padding: 0;'>"; // Padding 0 para o link ocupar tudo
                
                // Se NÃO for feriado, abre o link que cobre o quadrado todo
                if (!isset($feriadosFixos[$mesDia])) {
                    echo "<a href='?mes=$mesAtual&ano=$anoAtual&data=$dataCompleta' style='display: block; width: 100%; height: 100%; text-decoration: none; color: inherit;'>";
                }

                // Container interno para alinhar tudo à esquerda
                echo "<div style='display: flex; flex-direction: column; align-items: flex-start; justify-content: flex-start; height: 100%; width: 100%; padding: 5px; box-sizing: border-box;'>";

                    // Número do Dia
                    echo "<span style='font-weight: bold; margin-bottom: 5px;'>$dia</span>"; 

                    // Eventos do Usuário
                    if (isset($eventos[$dataCompleta])) {
                        foreach ($eventos[$dataCompleta] as $evento) {
                            echo "<div class='evento'>$evento</div>";
                        }
                    }

                    // Exibição do Feriado
                    if (isset($feriadosFixos[$mesDia])) {
                        // Feriado com borda e fundo transparente/vermelho seguindo seu novo estilo
                        echo "<div class='evento' style='background: rgba(235, 77, 75, 0.2); border: 1px solid #eb4d4b; color: #eb4d4b;'> " . $feriadosFixos[$mesDia] . "</div>";
                    }

                echo "</div>"; 

                if (!isset($feriadosFixos[$mesDia])) {
                    echo "</a>"; 
                }
                
                echo "</td>";
                $dia++;
            } else {
                echo '<td class="empty"></td>';
            }
        }
        ?>
        </tr>
    </table>
</div>
</body>
</html>