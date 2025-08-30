<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 09 - Receber dois números e exibir a soma de todos os números entre eles.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numeroA">Digite um número:</label>
        <input type="number" id="numeroA" name="numeroA" required>
        <label for="numeroB">Digite Outro número:</label>
        <input type="number" id="numeroB" name="numeroB" required>
        <button type="submit" name="somar_numeros_entre">Somar</button>
    </form>

    <?php
    function getNumbersBetween($a, $b){
        if ($a > $b) {
            $start = $a;
            $end = $b;
        } else {
            $start = $b;
            $end = $a;
        }

        if ($start >= $end - 1) {
            return [];
        }
        return range($start + 1, $end - 1);
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['somar_numeros_entre'])) {
            $numeroA = filter_var($_POST['numeroA'], FILTER_VALIDATE_INT);
            $numeroB = filter_var($_POST['numeroB'], FILTER_VALIDATE_INT);
            if ($numeroA === false || $numeroB === false) {
                echo "Número inválido!";
            } else {

            }
        }
    }
    ?>
</body>

</html>