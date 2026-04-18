<?php
$get = $_GET['id'];

$url = "https://fakestoreapi.com/products/" . $_GET['id'];

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
curl_close($curl);

$produto = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <style>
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
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
<body>
    <div class="container">
        <div class="produto">
            <img src="<?php echo $produto['image']; ?>" alt="produto">

            <h3><?php echo $produto['title']; ?></h3>

            <p class="preco">R$ <?php echo $produto['price']; ?></p>

            <p><?php echo substr($produto['description'], 0, 80); ?>...</p>

            <p><strong>Categoria:</strong> <?php echo $produto['category']; ?></p>

            <p><strong>ID:</strong> <?php echo $produto['id']; ?></p>
        </div>
    </div>
        
</body>
</html>
