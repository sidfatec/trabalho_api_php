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
<html>
<head>
    <title>Editar Produto</title>
</head>
<body>

<h2>Editar Produto</h2>

<form action="put.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">

    <label>Título:</label><br>
    <input type="text" name="title" value="<?php echo $produto['title']; ?>"><br><br>

    <label>Preço:</label><br>
    <input type="number" step="0.01" name="price" value="<?php echo $produto['price']; ?>"><br><br>

    <label>Descrição:</label><br>
    <textarea name="description"><?php echo $produto['description']; ?></textarea><br><br>

    <label>Categoria:</label><br>
    <input type="text" name="category" value="<?php echo $produto['category']; ?>"><br><br>

    <label>Imagem (URL):</label><br>
    <input type="text" name="image" value="<?php echo $produto['image']; ?>"><br><br>

    <button type="submit">Atualizar</button>
</form>

<br>
<a href="index.php">Voltar</a>

</body>
</html>