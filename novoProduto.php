<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Produto</title>
</head>
<body>
    <form action="post.php" method="POST">
        <input type="text" name="title" placeholder="Título"><br>
        <input type="number" step="0.01" name="price" placeholder="Preço"><br>
        <input type="text" name="description" placeholder="Descrição"><br>
        <input type="text" name="category" placeholder="Categoria"><br>
        <input type="text" name="image" placeholder="URL da imagem"><br>
        <button type="submit">Criar Produto</button>
    </form>
</body>
</html>