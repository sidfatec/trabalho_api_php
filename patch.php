<?php

$id = $_POST['id'] ?? null;
$title = $_POST['title'] ?? null;
$price = $_POST['price'] ?? null;
$description = $_POST['description'] ?? null;
$category = $_POST['category'] ?? null;
$image = $_POST['image'] ?? null;

// Validação
if (empty($id) || !is_numeric($id)) {
    echo "ID inválido.";
    echo "<br><a href='index.php'>Voltar</a>";
    exit;
}

$urlAPI = "https://fakestoreapi.com/products/$id";

$dadosParaEnvio = [];

// Só adiciona se existir
if (!empty($title)) {
    $dadosParaEnvio['title'] = $title;
}
if (!empty($price)) {
    $dadosParaEnvio['price'] = (float)$price;
}
if (!empty($description)) {
    $dadosParaEnvio['description'] = $description;
}
if (!empty($category)) {
    $dadosParaEnvio['category'] = $category;
}
if (!empty($image)) {
    $dadosParaEnvio['image'] = $image;
}

// Se nada foi enviado
if (empty($dadosParaEnvio)) {
    echo "Nenhum dado para atualizar.";
    echo "<br><a href='index.php'>Voltar</a>";
    exit;
}

$curl = curl_init($urlAPI);

curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PATCH");
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($dadosParaEnvio));
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($curl);

$dadosRetornados = json_decode($response, true);

if (curl_errno($curl)) {
    echo "Erro: " . curl_error($curl);
} else {
    echo "Produto atualizado parcialmente!<br><br>";

    echo "ID: " . $dadosRetornados['id'] . "<br>";
    echo "Título: " . $dadosRetornados['title'] . "<br>";
    echo "Preço: " . $dadosRetornados['price'] . "<br>";
}

curl_close($curl);

echo "<br><a href='index.php'>Voltar</a>";
?>