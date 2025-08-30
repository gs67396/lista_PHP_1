<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 02 - Calcular a tabuada de um número informado.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="gerar_tabuada">Gerar tabuada</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['gerar_tabuada'])) {
            $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);

            for ($i = 1; $i < 11; $i++) {
                $resultado = $numero*$i;
                echo "<p> $numero X $i = $resultado  </p>";
            }


        }
    }


    ?>

</body>

</html>