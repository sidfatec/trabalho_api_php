<?php
$url = "https://fakestoreapi.com/products";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
curl_close($curl);

$produtos = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        h1 {
            text-align: center;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .produto {
            background: white;
            width: 250px;
            margin: 10px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .produto img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }

        .produto h3 {
            font-size: 16px;
        }

        .preco {
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>Lista de Produtos</h1>
    <form action="NovoProduto.php" method="GET" style="text-align: center; margin-bottom: 20px;">
        <button type="submit">Adicionar Novo Produto</button>
    </form>
    

    <div class="container">

        <?php foreach ($produtos as $produto): ?>

            <div class="produto">
                <img src="<?php echo $produto['image']; ?>" alt="produto">

                <h3><?php echo $produto['title']; ?></h3>

                <p class="preco">R$ <?php echo $produto['price']; ?></p>

                <p><?php echo substr($produto['description'], 0, 80); ?>...</p>

                <p><strong>Categoria:</strong> <?php echo $produto['category']; ?></p>

                <form action="get.php" method="GET" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                    <button type="submit">Ver Detalhes</button>
                </form>
                <form action="delete.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                    <button type="submit">Excluir</button>
                </form>

                <form action="editar.php" method="GET" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                    <button type="submit">Editar</button>
                </form>

                <form action="editPacial.php" method="GET" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                    <button type="submit">Edição Parcial</button>
                </form>
            </div>

        <?php endforeach; ?>

    </div>
</body>

</html>