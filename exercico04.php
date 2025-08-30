<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcular o fatorial de um número.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="calcular_fatorial">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST['calcular_fatorial'])) {
            $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);
          
          
            if ($numero === false || $numero < 0) {
                echo "Número inválido!";

            } else {
                $fatorial = 1;
                for ($i = 0; $i <= $numero; $i++) {
                    $fatorial *= $i;
                }
                echo $fatorial;
            }

        }
    }
    ?>
</body>