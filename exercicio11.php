<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 11 - Verificar se uma palavra é um palíndromo</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="text" id="texto" name="texto" required>
        <button type="submit" name="verifcar_palindromo">Verificar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['verifcar_palindromo'])) {

            $texto =  preg_replace('/\s+/', '', $_POST['texto']);
            $reverse = strrev($texto);

            if ($texto === $reverse ){
                echo "<p> <strong>$texto</strong> é um palíndromo </p>";
            }
        }
    }
    ?>
</body>

</html