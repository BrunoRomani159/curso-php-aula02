<?php
    $venda = [
        "produto" => "Tênis Nike Air",
        "Preco" => 299.90,
        "qtd" => 2,
        "desconto" => 20.00,
        "frete" => 19.90
        ];

    $totalBruto = $venda["Preco"] * $venda["qtd"];
    $totalPagar = $totalBruto - $venda["desconto"];
    $totalcomFrete = $venda["frete"] * $venda["qtd"] + $totalPagar;

    $totalFormatado = number_format($totalcomFrete, 2,',', '.');
    ?>

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Caixa da Loja</title>
</head>
<body class="bg-dark text-light">
    <div class="container mt-5">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h4><?php echo $venda["produto"]; ?></h4>
                <hr>
                <p>Preço: <?php echo $venda["Preco"]; ?></p>
                <p>Qtd: <?php echo $venda["qtd"]; ?></p>
                <p>Desconto: <?php echo $venda["desconto"]; ?></p>
                <p>Frete: <?php echo $venda["frete"]; ?></p>
                <div class="alert alert-success">
                    <h2>Total: R$ <?php echo $totalcomFrete; ?></h2>
                </div>
            </div>
        </div>
    </div>
</body>
</html>