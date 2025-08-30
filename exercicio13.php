<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 13 - Converter graus Celsius para Fahrenheit.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite uma temperatura em graus Celsius:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="converter_celsius">Coverter</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['converter_celsius'])) {
            $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);
            if ($numero === false) {
                echo "Número inválido!";
            } else {
                $Fahrenheit = ($numero*1.8) + 32;
                echo $numero."°C = ".$Fahrenheit." °F ";
            }
        }
    }
    ?>
</body>

</html