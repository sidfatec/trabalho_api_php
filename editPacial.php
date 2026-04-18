<?php

$id = $_GET['id'];

$url = "https://fakestoreapi.com/products/$id";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
curl_close($curl);

$produto = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edição Parcial</title>
</head>
<body>
    <form action="patch.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
        <input type="text" name="title" value="<?php echo $produto['title']; ?>" placeholder="Novo título"><br>
        <input type="number" step="0.01" name="price" value="<?php echo $produto['price']; ?>" placeholder="Novo preço"><br>
        <button type="submit">Atualizar parcialmente</button>
    </form>

</body>
</html>