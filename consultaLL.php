<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta</title>
</head>
<body>
    <h1>
        consulta de cadastros
    </h1>

    <h2>cliente</h2>
    <?= nl2br(file_get_contents("cadastros/cliente.txt")) ?><br>

    <h2>Fornecedor</h2>
    <?= nl2br(file_get_contents("cadastros/fornecedor.txt")) ?><br>

    <h2>funcionario</h2>
    <?= nl2br(file_get_contents("cadastros/funcionario.txt")) ?><br>

    <h2>produto</h2>
    <?= nl2br(file_get_contents("cadastros/produto.txt")) ?><br>

    <h2>usuarios</h2>
    <?= nl2br(file_get_contents("cadastros/usuarios.txt")) ?><br>




</body>
</html>