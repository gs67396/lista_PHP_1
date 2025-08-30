<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 07 - Verificar se o número é perfeito.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" name="verificar_perfeito">Verificar</button>
    </form>

    <?php
    function somarDivisores($numero){
        $soma = 0;
        for ($i = 1; $i <= $numero / 2; $i++) {
            if ($numero % $i === 0) {
                $soma += $i;
            }
        }
        return $soma;
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['verificar_perfeito'])) {
            $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);
            if ($numero === false) {
                echo "Número inválido!";
            } elseif(somarDivisores($numero) === $numero) {
                echo "Esse numero é perfeito";
            } else {
                echo "Esse numero não é perfeito";
            }
        }
    }
    ?>
</body>

</html>