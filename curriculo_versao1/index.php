<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $data_nasc = $_POST['data_nasc'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Currículo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gerador de Currículo</h1>
        <form method="POST">
            <label>Nome:</label>
            <input type="text" name="nome" required>
            <label>Data de Nascimento:</label>
            <input type="date" name="data_nasc" required>
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Telefone:</label>
            <input type="text" name="telefone" required>
            <button type="submit">Gerar Currículo</button>
        </form>
        <?php if (!empty($nome)): ?>
        <div class="curriculo">
            <h2><?php echo htmlspecialchars($nome); ?></h2>
            <p><b>Data de Nascimento:</b> <?php echo htmlspecialchars($data_nasc); ?></p>
            <p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>
            <p><b>Telefone:</b> <?php echo htmlspecialchars($telefone); ?></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
