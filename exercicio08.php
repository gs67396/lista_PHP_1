<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 08 - Contar quantos números pares existem entre 1 e o número informado.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="contar_numeros_pares">Contar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['contar_numeros_pares'])) {
            $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);
            if ($numero === false) {
                echo "Número inválido!";
            } else {
                $soma = 0;
                for ($i = 0; $i < $numero; $i++) {
                    if ($i %2== 0) {
                        $soma += 1;
                    }
                }
                echo "existem <strong>$soma</strong> numeros pares entre 1 e esse número"
                ;
            }
        }
    }
    ?>
</body>

</html>