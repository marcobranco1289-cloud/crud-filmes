<?php
session_start();

$_SESSION['filmes'] ??= ["Velozes e Furiosos", "Homem-Aranha", "Batman"];
$filmes = &$_SESSION['filmes'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $indice = $_POST['indice'] ?? '';

    if ($nome != '' && $indice === '') {
        $filmes[] = $nome;
    } elseif ($nome != '' && isset($filmes[$indice])) {
        $filmes[$indice] = $nome;
    }

    header('Location: filmes.php');
    exit;
}

if (isset($_GET['remover'])) {
    array_splice($filmes, $_GET['remover'], 1);
    header('Location: filmes.php');
    exit;
}

$editar = $_GET['editar'] ?? '';
$valor = $editar !== '' && isset($filmes[$editar]) ? $filmes[$editar] : '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CRUD Filmes</title>
</head>
<body>
    <h1>CRUD Filmes</h1>

    <ul>
        <?php foreach ($filmes as $i => $filme): ?>
            <li>
                <?= htmlspecialchars($filme) ?>
                <a href="?editar=<?= $i ?>">Editar</a>
                <a href="?remover=<?= $i ?>">Remover</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <form method="post">
        <input type="hidden" name="indice" value="<?= htmlspecialchars($editar) ?>">
        <input type="text" name="nome" value="<?= htmlspecialchars($valor) ?>" placeholder="Nome do filme" required>
        <button type="submit"><?= $editar === '' ? 'Adicionar' : 'Salvar' ?></button>
        <?php if ($editar !== ''): ?>
            <a href="filmes.php">Cancelar</a>
        <?php endif; ?>
    </form>
</body>
</html>
