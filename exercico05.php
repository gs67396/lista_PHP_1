<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar se dois números formam um número amigo.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numeroA">Digite um número:</label>
        <input type="number" id="numeroA" name="numeroA" required>
        <label for="numeroB">Digite Outro número:</label>
        <input type="number" id="numeroB" name="numeroB" required>
        <button type="submit" name="verificar_numero_amigo">Verificar</button>
    </form>

    <?php

    function somarDivisores($numero)
    {
        $soma = 0;
        for ($i = 1; $i <= $numero / 2; $i++) {
            if ($numero % $i === 0) {
                $soma += $i;
            }
        }
        return $soma;
    }

    function verificarNumerosAmigos($A, $B){
        return somarDivisores($A) === $B && somarDivisores($B) === $A;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['verificar_numero_amigo'])) {
            $numeroA = filter_var($_POST['numeroA'], FILTER_VALIDATE_INT);
            $numeroB = filter_var($_POST['numeroB'], FILTER_VALIDATE_INT);

            if ($numeroA === false || $numeroB === false) {
                echo "Número inválido!";
            } else {
                if (verificarNumerosAmigos($numeroA, $numeroB)){
                    echo "são numeros amigos.";
                } else {
                    echo "não são numeros amigos.";
                }
            }
        }
    }
    ?>
</body>

</html>