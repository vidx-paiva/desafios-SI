<?php

$host = "localhost";
$user = "root";
$password = "alunolab";
$database = "sistema_calculadora";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $operacao = $_POST["operacao"];

    switch ($operacao) {
        case "+":
            $resultado = $num1 + $num2;
            break;
        case "-":
            $resultado = $num1 - $num2;
            break;
        case "*":
            $resultado = $num1 * $num2;
            break;
        case "/":
            if ($num2 != 0) {
                $resultado = $num1 / $num2;
            } else {
                $resultado = "Erro: divisão por zero!";
            }
            break;
        default:
            $resultado = "Operação inválida";
    }

    // Corrigido SQL
    $sql = "INSERT INTO historico (num1, num2, operacao, resultado)
            VALUES (:n1, :n2, :operacao, :resultado)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':n1' => $num1,
        ':n2' => $num2,
        ':operacao' => $operacao,
        ':resultado' => $resultado
    ]);
}

// Buscar histórico
$historico = $pdo->query("SELECT * FROM historico ORDER BY data_calculo DESC LIMIT 5")
                 ->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Calculadora</h2>

    <form method="POST">
        <input type="number" step="any" name="num1" placeholder="Número 1" required>

        <select name="operacao">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>

        <!-- Corrigido name -->
        <input type="number" step="any" name="num2" placeholder="Número 2" required>

        <button type="submit">Calcular</button>
    </form>

    <!-- Corrigido variável -->
    <?php if ($resultado !== ""): ?>
        <div class="resultado">
            Resultado: <?php echo $resultado; ?>
        </div>
    <?php endif; ?>
</div>

<div class="historico-container">
    <h3>Últimos 5 cálculos</h3>

    <table>
        <thead>
            <tr>
                <th>N1</th>
                <th>Operação</th>
                <th>N2</th>
                <th>Resultado</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($historico) > 0): ?>
                <?php foreach ($historico as $linha): ?>
                    <tr>
                        <td><?= $linha['num1']; ?></td>
                        <td><?= $linha['operacao']; ?></td>
                        <td><?= $linha['num2']; ?></td>
                        <td><?= $linha['resultado']; ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($linha['data_calculo'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Nenhum cálculo no histórico.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>