<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 12 - Receber uma string e exibir a quantidade de vogais.</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite uma palavra:</label>
        <input type="text" id="texto" name="texto" required>
        <button type="submit" name="contar_vogais">Contar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['contar_vogais'])) {

            $texto =  preg_replace('/\s+/', '', $_POST['texto']);
            

            echo "Tem <strong>".preg_match_all('/[aeiou]/i',$texto,$matches)." vogais</strong> na palavra <strong>".$texto."</strong>";
        }
    }
    ?>
</body>

</html