<?php
//Koneksi ke Database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_voucher"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

//Proses Hapus Data (Delete) jika ada parameter ?hapus=id di URL
if (isset($_GET['hapus'])) {
    $idVoucher = $_GET['hapus'];
    
    $stmtDelete = $conn->prepare("DELETE FROM voucher WHERE id = ?");
    $stmtDelete->bind_param("i", $idVoucher);
    $stmtDelete->execute();
    $stmtDelete->close();

    // Redirect kembali ke halaman utama setelah dihapus
    header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

//Proses saat tombol Tambah voucher diklik 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaVoucher    = $_POST['Voucher-Name'] ?? '';
    $kodeVoucher    = $_POST['Voucher_Code'] ?? '';   
    $jenisDiskon    = $_POST['jenis_diskon'] ?? '';   
    $nilaiDiskon    = $_POST['nilai_diskon'] ?? '';   
    $minimalBelanja = $_POST['minimalbelanja'] ?? '';

    if (!empty($namaVoucher) && !empty($kodeVoucher)) {
        $stmt = $conn->prepare("INSERT INTO voucher (nama_voucher, kode_voucher, jenis_diskon, nilai_diskon, minimal_belanja) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $namaVoucher, $kodeVoucher, $jenisDiskon, $nilaiDiskon, $minimalBelanja);
        
        if ($stmt->execute()) {
            $stmt->close();
        } else {
            echo "Error Database: " . $stmt->error;
            exit();
        }
    } else {
        echo "Peringatan: Voucher Name atau Voucher Code kosong!";
        exit();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

//Ambil data dari database untuk ditampilkan di bagian "Daftar Voucher"
$result = $conn->query("SELECT * FROM voucher ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Voucher</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .voucher-card {
            background: #fff;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: relative;
        }
        /* Style tambahan untuk tombol hapus */
        .btn-delete {
            background-color: #ff4d4d;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            margin-top: 10px;
        }
        .btn-delete:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body class="admin-page">
    
    <header class="admin-header">
        <h1>Create New Voucher</h1>
    </header>

    <main class="voucher-form">
        <form method="post" action="">
            <div>
                <label for="voucher-name">Voucher Name</label>
                <input type="text" id="voucher-name" name="Voucher-Name" required>
            </div>
             
            <div>
                <label for="voucher-code">Voucher Code</label>
                <input type="text" id="voucher-code" name="Voucher_Code" required>
            </div>
            
            <div>
                <p>Jenis Diskon</p>
                <div class="diskon-type">
                    <input type="radio" id="persen" name="jenis_diskon" value="Persen" required>
                    <label for="persen">Persen</label>
                
                    <input type="radio" id="nominal" name="jenis_diskon" value="Nominal">
                    <label for="nominal">Nominal</label>
                </div>
            </div>
              
            <div>
                <label for="nilai-diskon">Nilai Diskon</label>
                <input type="text" id="nilai-diskon" name="nilai_diskon" required>
            </div>
               
            <div>
                <label for="minimal-belanja">Minimal Belanja</label>
                <input type="text" id="minimal-belanja" name="minimalbelanja" required>
            </div>
               
            <button type="submit">Tambah voucher</button>
        </form>
    </main>

    <section class="daftar-voucher">
        <h2>Daftar Voucher</h2>

        <div style="margin-top: 20px;">
            <?php if ($result->num_rows === 0): ?>
                <p>Belum ada voucher yang ditambahkan.</p>
            <?php else: ?>
                <?php while ($v = $result->fetch_assoc()): ?>
                    <div class="voucher-card">
                        <h3 style="margin: 0 0 10px 0; color: #333;"><?php echo htmlspecialchars($v['nama_voucher']); ?></h3>
                        <p style="margin: 5px 0;"><strong>Kode:</strong> <?php echo htmlspecialchars($v['kode_voucher']); ?></p>
                        <p style="margin: 5px 0;"><strong>Jenis Diskon:</strong> <?php echo htmlspecialchars($v['jenis_diskon']); ?></p>
                        <p style="margin: 5px 0;"><strong>Nilai Diskon:</strong> <?php echo htmlspecialchars($v['nilai_diskon']); ?></p>
                        <p style="margin: 5px 0;"><strong>Minimal Belanja:</strong> <?php echo htmlspecialchars($v['minimal_belanja']); ?></p>
                        
                        <!-- Tombol Hapus dengan konfirmasi JavaScript sederhana -->
                        <a href="?hapus=<?php echo $v['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus voucher ini?');">Hapus Voucher</a>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>

</body>
</html>