<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $data_nasc = $_POST['data_nasc'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $experiencias = $_POST['experiencias'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Currículo v2</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
        $("#addExp").click(function(){
            $("#experiencias").append('<input type="text" name="experiencias[]" placeholder="Experiência profissional" class="border p-2 w-full rounded mt-2">');
        });
    });
    </script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">
    <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-lg">
        <h1 class="text-2xl font-bold mb-4 text-center">Gerador de Currículo</h1>
        <form method="POST">
            <input type="text" name="nome" placeholder="Nome completo" required class="border p-2 w-full rounded mb-2">
            <input type="date" name="data_nasc" required class="border p-2 w-full rounded mb-2">
            <input type="email" name="email" placeholder="E-mail" required class="border p-2 w-full rounded mb-2">
            <input type="text" name="telefone" placeholder="Telefone" required class="border p-2 w-full rounded mb-2">
            <div id="experiencias">
                <label class="block mt-3 font-semibold">Experiências:</label>
                <input type="text" name="experiencias[]" placeholder="Experiência profissional" class="border p-2 w-full rounded mt-2">
            </div>
            <button type="button" id="addExp" class="bg-blue-500 text-white px-3 py-1 rounded mt-2">+</button>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded mt-4 w-full">Gerar Currículo</button>
        </form>
        <?php if (!empty($nome)): ?>
        <div class="mt-6 border-t pt-4">
            <h2 class="text-xl font-bold"><?php echo htmlspecialchars($nome); ?></h2>
            <p><b>Data de Nascimento:</b> <?php echo htmlspecialchars($data_nasc); ?></p>
            <p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>
            <p><b>Telefone:</b> <?php echo htmlspecialchars($telefone); ?></p>
            <?php if (!empty($experiencias)): ?>
            <h3 class="font-semibold mt-3">Experiências:</h3>
            <ul class="list-disc ml-5">
                <?php foreach ($experiencias as $exp): ?>
                <li><?php echo htmlspecialchars($exp); ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
