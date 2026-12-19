<?php
require_once 'conexao.php';

$sqlselect = 'SELECT * FROM usuarios 
ORDER BY id DESC';

$stmt = $pdo->prepare($sqlselect);

$stmt->execute();

$geral = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>calculadora imc</title>
</head>

<body>
  <main class="container">
    <h1>Calculadora de IMC</h1>
    <p class="subtitle">Preencha seus dados e calcule seu IMC</p>

    <form action="cadastrar.php" method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" placeholder="Seu nome" required>

        <label for="peso">Peso (kg):</label>
        <input type="number" id="peso" name="peso" placeholder="Ex: 70.5" step="0.01" min="0" required>

        <label for="altura">Altura (cm):</label>
        <input type="number" id="altura" name="alturaCM" placeholder="Ex: 175" step="0.01" min="0" required>

        <input type="submit" value="Calcular IMC">
    </form>

    <h2>Pessoas cadastradas</h2>
    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Peso</th>
                <th>Altura</th>
                <th>IMC</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($geral as $geraldo): ?>
            <?php
                $imc = floatval($geraldo['IMC'] ?? 0);
                $classeImc = $imc < 18.5 ? 'imc-baixo'
                    : ($imc < 25 ? 'imc-normal'
                    : ($imc < 30 ? 'imc-sobre' : 'imc-alto'));
            ?>
            <tr>
                <td><?= $geraldo['id'] ?></td>
                <td class="nome"><?= htmlspecialchars($geraldo['nome']) ?></td>
                <td><?= htmlspecialchars($geraldo['peso']) ?></td>
                <td><?= htmlspecialchars($geraldo['alturaCM']) ?></td>
                <td><span class="imc-badge <?= $classeImc ?>"><?= htmlspecialchars($geraldo['IMC'] ?? '') ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
  </main>
</body>

</html>
