<?php
$boletim = [
    ["Ana Silva", 8.5, 7.0, 9.0],
    ["Carlos Maia", 5.0, 6.5, 4.5,],
    ["Beatriz Lima", 9.0, 9.5, 10.0],
    ["João Souza", 4.0, 5.0, 5.5],
    ["Mariana Vaz", 7.5, 8.0, 8.5]
];
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstra
p.min.css" rel="stylesheet"> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container mt-4">
        <h2>Teste de Coordenadas da Matriz</h2>
        <ul>
            <li>A aluna <?php echo $boletim[2][0]; ?> tirou <?php echo $boletim[2][3]; ?> no 3° Bimestre.</li>
        <li>O aluno <?php echo $boletim[1][0]; ?> tirou <?php echo $boletim[1][1]; ?> no 1° Bimestre.</li>
        </ul>
        </div>
        
</body>
</html>