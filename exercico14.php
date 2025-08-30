<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 14 - Verificar se um ano é bissexto</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um ano:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="verifcar_bissexto">Verificar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['verifcar_bissexto'])) {
            $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);
            if ($numero === false) {
                echo "Número inválido!";
            } else {
                if ($numero % 4 == 0) {
                    echo "O ano $numero é <strong>bissexto</strong>.";
                } else {
                    echo "O número $numero  <strong>não é bissexto</strong>.";
                }
            }
        }
    }
    ?>
</body>

</html