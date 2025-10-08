<?php
include 'config.php';

 $produk_result = $conn->query("SELECT * FROM produk ORDER BY nama_produk ASC");
 $produk_data = array();

while ($produk = $produk_result->fetch_assoc()) {
    $produk_data[$produk['id_produk']] = $produk;
}

header('Content-Type: application/json');
echo json_encode($produk_data);
?>