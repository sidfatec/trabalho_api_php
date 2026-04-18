<?php

$id = $_POST['id'];
$title = $_POST['title'];
$price = $_POST['price'];
$description = $_POST['description'];
$category = $_POST['category'];
$image = $_POST['image'];

// Validação básica
if (empty($id) || !is_numeric($id)) {
    echo "ID inválido";
    exit;
}

$urlAPI = "https://fakestoreapi.com/products/$id";

$dados = [
    "title" => $title,
    "price" => (float)$price,
    "description" => $description,
    "category" => $category,
    "image" => $image
];

$curl = curl_init($urlAPI);

curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($dados));
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($curl);

$dadosRetornados = json_decode($response, true);

if (curl_errno($curl)) {
    echo "Erro: " . curl_error($curl);
} else {
    echo "Produto atualizado com sucesso!<br><br>";

    echo "ID: " . $dadosRetornados['id'] . "<br>";
    echo "Título: " . $dadosRetornados['title'] . "<br>";
    echo "Preço: " . $dadosRetornados['price'] . "<br>";
    echo "Descrição: " . $dadosRetornados['description'] . "<br>";
    echo "Categoria: " . $dadosRetornados['category'] . "<br>";
}

curl_close($curl);

echo "<br><a href='index.php'>Voltar</a>";
?>