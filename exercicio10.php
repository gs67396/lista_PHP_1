<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10 - Receber um número e exibir a sequência de Fibonacci até esse número.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="exibir_fibonacci">Exibir</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['exibir_fibonacci'])) {
            $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);
            if ($numero === false) {
                echo "Número inválido!";
            } else {
                $fibo1 = 0;
                $fibo2 = 1;
                $fibotroca = 0;
                do {
                 $fibotroca = $fibo1;
                    $fibo1 += $fibo2;

                    echo "<p>$fibo1</p>";

                    $fibo2 = $fibotroca;
                    } while (($fibo1 + $fibo2) < $numero);

            }
        }
    }
    ?>
</body>

</html