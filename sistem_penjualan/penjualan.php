<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

 $pelanggan_result = $conn->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
 $produk_result = $conn->query("SELECT * FROM produk ORDER BY nama_produk ASC");

if (isset($_POST['beli'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_produk_array = $_POST['id_produk'] ?? [];
    $jumlah_array = $_POST['jumlah'] ?? [];
    $tanggal_penjualan = date('Y-m-d');
    
    if (empty($id_produk_array) || !array_filter($id_produk_array)) {
        // $error = "Pilih setidaknya satu produk.";
    } else {
        $total_harga_semua = 0;
        $produk_details = array();
        
        foreach ($id_produk_array as $key => $id_produk) {
            if (!empty($id_produk) && !empty($jumlah_array[$key])) {
                $produk_query = $conn->prepare("SELECT * FROM produk WHERE id_produk = ?");
                $produk_query->bind_param("i", $id_produk);
                $produk_query->execute();
                $produk_data = $produk_query->get_result()->fetch_assoc();
                
                $jumlah = $jumlah_array[$key];
                $subtotal = $produk_data['harga'] * $jumlah;
                $total_harga_semua += $subtotal;
                
                $produk_details[] = array(
                    'id_produk' => $id_produk,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal
                );
            }
        }
        
        $stmt = $conn->prepare("INSERT INTO penjualan (id_pelanggan, tanggal_penjualan, total_harga) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $id_pelanggan, $tanggal_penjualan, $total_harga_semua);
        
        if ($stmt->execute()) {
            $id_penjualan_baru = $stmt->insert_id;
            
            $stmt_detail = $conn->prepare("INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah, subtotal) VALUES (?, ?, ?, ?)");
            
            foreach ($produk_details as $detail) {
                $stmt_detail->bind_param("iiid", $id_penjualan_baru, $detail['id_produk'], $detail['jumlah'], $detail['subtotal']);
                $stmt_detail->execute();
            }
            
            header("Location: struk.php?id=$id_penjualan_baru");
            exit;
        } else {
            $error = "Gagal memproses pembelian: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembelian Produk</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .container { max-width: 900px; margin: 20px auto; padding: 20px; background-color: #fff; border: 1px solid #ddd; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        h1, h2 { color: #0056b3; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group select, .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .form-group-inline { display: flex; gap: 10px; align-items: end; }
        .form-group-inline .form-group { flex-grow: 1; margin-bottom: 0; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; white-space: nowrap; }
        .btn:hover { background-color: #0056b3; }
        .btn-success { background-color: #28a745; }
        .btn-success:hover { background-color: #218838; }
        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #c82333; }
        .btn-add { background-color: #17a2b8; }
        .btn-add:hover { background-color: #138496; }
        .error { color: red; margin-bottom: 15px; padding: 10px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; }
        .total-section { margin-top: 20px; padding: 15px; background-color: #e9ecef; border-radius: 5px; font-weight: bold; text-align: right; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        td input[type="number"] { width: 80px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .product-selector { border: 1px solid #ddd; padding: 15px; border-radius: 5px; background-color: #f8f9fa; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pembelian Produk</h1>
        <p><a href="index.php">Kembali ke Menu</a></p>
        
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form action="penjualan.php" method="post" id="purchaseForm">
            <div class="form-group">
                <label for="id_pelanggan">Pilih Pelanggan</label>
                <select name="id_pelanggan" id="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php 
                    $pelanggan_result->data_seek(0);
                    while ($pelanggan = $pelanggan_result->fetch_assoc()): 
                    ?>
                        <option value="<?php echo $pelanggan['id_pelanggan']; ?>"><?php echo htmlspecialchars($pelanggan['nama_pelanggan']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <h2>Pilih Produk</h2>
            <div class="product-selector">
                <div class="form-group-inline">
                    <div class="form-group">
                        <label for="selector_id_produk">Produk</label>
                        <select name="selector_id_produk" id="selector_id_produk" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php 
                            $produk_result->data_seek(0);
                            while ($produk = $produk_result->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $produk['id_produk']; ?>" data-harga="<?php echo $produk['harga']; ?>"><?php echo htmlspecialchars($produk['nama_produk']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group" style="max-width: 150px;">
                        <label for="selector_jumlah">Jumlah</label>
                        <input type="number" name="selector_jumlah" id="selector_jumlah" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-add" onclick="addToCart()">Tambah ke Keranjang</button>
                    </div>
                </div>
            </div>
            
            <h2>Daftar Pembelian</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th class="text-right">Harga</th>
                        <th>Jumlah</th>
                        <th class="text-right">Subtotal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="cart_table_body">
                </tbody>
            </table>
            
            <div class="total-section">
                Total: <span id="total_harga">Rp 0</span>
            </div>
            
            <!-- <div id="hidden_inputs_container"></div> -->
            
            <button type="submit" name="beli" class="btn btn-success">Beli</button>
        </form>
    </div>

    <script>
        let cart = {};
        const productData = {};

        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('selector_id_produk');
            for (const option of select.options) {
                if (option.value) {
                    productData[option.value] = {
                        nama: option.textContent,
                        harga: parseInt(option.dataset.harga)
                    };
                }
            }
        });

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function updateTotal() {
            let total = 0;
            for (const id in cart) {
                total += cart[id].harga * cart[id].jumlah;
            }
            document.getElementById('total_harga').textContent = `Rp ${formatNumber(total)}`;
        }

        function renderCart() {
            const tableBody = document.getElementById('cart_table_body');
            tableBody.innerHTML = '';

            for (const id in cart) {
                const item = cart[id];
                const subtotal = item.harga * item.jumlah;

                const row = document.createElement('tr');
                row.id = `cart_item_${id}`;
                row.innerHTML = `
                    <td>${item.nama}</td>
                    <td class="text-right">Rp ${formatNumber(item.harga)}</td>
                    <td>
                        <input type="number" min="1" value="${item.jumlah}" onchange="updateQuantity('${id}', this.value)">
                    </td>
                    <td class="text-right">Rp ${formatNumber(subtotal)}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger" onclick="removeFromCart('${id}')">Hapus</button>
                    </td>
                `;
                tableBody.appendChild(row);
            }
            updateTotal();
        }

        function addToCart() {
            const productId = document.getElementById('selector_id_produk').value;
            const quantity = parseInt(document.getElementById('selector_jumlah').value);

            if (!productId) {
                alert('Silakan pilih produk.');
                return;
            }
            if (!quantity || quantity < 1) {
                alert('Jumlah harus lebih dari 0.');
                return;
            }

            const product = productData[productId];

            if (cart[productId]) {
                cart[productId].jumlah += quantity;
            } else {
                cart[productId] = {
                    nama: product.nama,
                    harga: product.harga,
                    jumlah: quantity
                };
            }

            document.getElementById('selector_id_produk').value = '';
            document.getElementById('selector_jumlah').value = '1';
            
            renderCart();
        }

        function removeFromCart(productId) {
            delete cart[productId];
            renderCart();
        }

        function updateQuantity(productId, newQuantity) {
            const quantity = parseInt(newQuantity);
            if (quantity > 0) {
                cart[productId].jumlah = quantity;
            } else {
                removeFromCart(productId);
                return;
            }
            renderCart();
        }

        document.getElementById('purchaseForm').addEventListener('submit', function(event) {
            const hiddenContainer = document.getElementById('hidden_inputs_container');
            hiddenContainer.innerHTML = '';

            let isEmpty = true;
            for (const id in cart) {
                isEmpty = false;
                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = 'id_produk[]';
                inputId.value = id;
                hiddenContainer.appendChild(inputId);

                const inputJumlah = document.createElement('input');
                inputJumlah.type = 'hidden';
                inputJumlah.name = 'jumlah[]';
                inputJumlah.value = cart[id].jumlah;
                hiddenContainer.appendChild(inputJumlah);
            }

            if (isEmpty) {
                event.preventDefault();
                alert('Keranjang belanja masih kosong. Silakan tambahkan produk terlebih dahulu.');
            }
        });
    </script>
</body>
</html>