<?php

$id = $_POST['id'];

if (empty($id) || !is_numeric($id)) {
    echo "ID do produto é obrigatório.";
    echo "<br><a href='index.php'>Voltar</a>";
    exit;
}

$url = "https://fakestoreapi.com/products/$id";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");    
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($curl);

$dadosRetornados = json_decode($response, true);

if (curl_errno($curl)) {
    echo "Erro na requisição: " . curl_error($curl);
} else {
    echo "Produto deletado com sucesso!<br><br>";
    
    echo "ID: " . $dadosRetornados['id'] . "<br>";
    echo "Título: " . $dadosRetornados['title'] . "<br>";
}
echo "<br><a href='index.php'>Voltar</a>";


curl_close($curl);
?>