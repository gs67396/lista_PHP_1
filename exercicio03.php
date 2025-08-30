<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informar se um número é positivo, negativo ou zero.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="verificar_neg_posi">Verificar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['verificar_neg_posi'])) {
            $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);
            if ($numero === false) {
                echo "Número inválido!";
            } else {
                if ($numero <  0) {
                    echo "O número $numero é <strong>Negativo</strong>.";
                } elseif ($numero == 0) {
                    echo "O número $numero é <strong>Igual a zero</strong>.";
                } else {
                    echo "O número $numero é <strong>Positivo</strong>.";
                }
            }
        }
    }
    ?>
</body>

</html>