<?php
// Koneksi ke Database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_voucher";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
$halaman = strtok($_SERVER['REQUEST_URI'], '?');

// Proses Hapus Data (Delete)
if (isset($_GET['hapus'])) {
    $idVoucher = filter_input(INPUT_GET, 'hapus', FILTER_VALIDATE_INT);

    if (!$idVoucher || $idVoucher < 1) {
        exit("ID voucher tidak valid.");
    }

    $stmtDelete = $conn->prepare("DELETE FROM voucher WHERE id = ?");
    $stmtDelete->bind_param("i", $idVoucher);
    $stmtDelete->execute();
    $stmtDelete->close();

    header("Location: " . $halaman);
    exit;
}

// Mengambil data voucher yang ingin diedit
$voucherEdit = null;

if (isset($_GET['edit'])) {
    $idEdit = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if (!$idEdit || $idEdit < 1) {
        exit("ID voucher tidak valid.");
    }

    $stmtEdit = $conn->prepare("SELECT * FROM voucher WHERE id = ?");
    $stmtEdit->bind_param("i", $idEdit);
    $stmtEdit->execute();

    $hasilEdit = $stmtEdit->get_result();
    $voucherEdit = $hasilEdit->fetch_assoc();
    $stmtEdit->close();

    if (!$voucherEdit) {
        exit("Voucher tidak ditemukan.");
    }
}

/*
 * - Jenis Persen menerima input seperti 20 atau 20%.
 */
function normalisasiAngkaDiskon($nilai, $jenisDiskon) {
    $nilai = trim((string)$nilai);

    if ($jenisDiskon === 'Persen') {
        $nilai = str_replace('%', '', $nilai);
    }

    return trim($nilai);
}

// Proses Update Voucher
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_voucher'])) {
    $idVoucher      = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    $namaVoucher    = trim($_POST['Voucher-Name'] ?? '');
    $kodeVoucher    = trim($_POST['Voucher_Code'] ?? '');
    $jenisDiskon    = $_POST['jenis_diskon'] ?? '';
    $nilaiDiskon    = normalisasiAngkaDiskon($_POST['nilai_diskon'] ?? '', $jenisDiskon);
    $minimalBelanja = trim($_POST['minimalbelanja'] ?? '');

    if ($idVoucher === false || $idVoucher === null || $idVoucher < 1) {
        exit("ID voucher tidak valid.");
    }

    if ($namaVoucher === '' || $kodeVoucher === '') {
        exit("Nama voucher dan kode voucher wajib diisi.");
    }

    if (!in_array($jenisDiskon, ['Persen', 'Nominal'], true)) {
        exit("Jenis diskon tidak valid.");
    }

    if (
        $nilaiDiskon === '' ||
        $minimalBelanja === '' ||
        !is_numeric($nilaiDiskon) ||
        !is_numeric($minimalBelanja)
    ) {
        exit("Nilai diskon dan minimal belanja harus berupa angka. Untuk diskon persen, boleh masukkan contoh 20%.");
    }

    if ((float)$nilaiDiskon < 0 || (float)$minimalBelanja < 0) {
        exit("Nilai diskon dan minimal belanja tidak boleh negatif.");
    }

    if ($jenisDiskon === 'Persen' && (float)$nilaiDiskon > 100) {
        exit("Diskon persen maksimal 100%. Jika potongan berupa uang, pilih Nominal.");
    }

    $stmtUpdate = $conn->prepare(
        "UPDATE voucher
         SET nama_voucher = ?,
             kode_voucher = ?,
             jenis_diskon = ?,
             nilai_diskon = ?,
             minimal_belanja = ?
         WHERE id = ?"
    );

    if (!$stmtUpdate) {
        exit("Gagal menyiapkan pembaruan voucher.");
    }

    $stmtUpdate->bind_param(
        "sssssi",
        $namaVoucher,
        $kodeVoucher,
        $jenisDiskon,
        $nilaiDiskon,
        $minimalBelanja,
        $idVoucher
    );

    if ($stmtUpdate->execute()) {
        $stmtUpdate->close();
        header("Location: " . $halaman);
        exit;
    }

    $stmtUpdate->close();
    exit("Gagal memperbarui voucher. Silakan periksa kembali data.");
}

// Proses saat tombol Tambah Voucher diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['update_voucher'])) {
    $namaVoucher    = trim($_POST['Voucher-Name'] ?? '');
    $kodeVoucher    = trim($_POST['Voucher_Code'] ?? '');
    $jenisDiskon    = $_POST['jenis_diskon'] ?? '';
    $nilaiDiskon    = normalisasiAngkaDiskon($_POST['nilai_diskon'] ?? '', $jenisDiskon);
    $minimalBelanja = trim($_POST['minimalbelanja'] ?? '');

    if ($namaVoucher === '' || $kodeVoucher === '') {
        exit("Peringatan: Nama Voucher atau Kode Voucher kosong!");
    }

    if (!in_array($jenisDiskon, ['Persen', 'Nominal'], true)) {
        exit("Jenis diskon tidak valid.");
    }

    if (
        $nilaiDiskon === '' ||
        $minimalBelanja === '' ||
        !is_numeric($nilaiDiskon) ||
        !is_numeric($minimalBelanja)
    ) {
        exit("Nilai diskon dan minimal belanja harus berupa angka. Untuk diskon persen, boleh masukkan contoh 20%.");
    }

    if ((float)$nilaiDiskon < 0 || (float)$minimalBelanja < 0) {
        exit("Nilai diskon dan minimal belanja tidak boleh negatif.");
    }

    if ($jenisDiskon === 'Persen' && (float)$nilaiDiskon > 100) {
        exit("Diskon persen maksimal 100%. Jika potongan berupa uang, pilih Nominal.");
    }

    $stmt = $conn->prepare(
        "INSERT INTO voucher
        (nama_voucher, kode_voucher, jenis_diskon, nilai_diskon, minimal_belanja)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $namaVoucher,
        $kodeVoucher,
        $jenisDiskon,
        $nilaiDiskon,
        $minimalBelanja
    );

    if ($stmt->execute()) {
        $stmt->close();
    } else {
        $pesanError = $stmt->error;
        $stmt->close();
        exit("Error Database: " . htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8'));
    }

    header("Location: " . $halaman);
    exit;
}

// Ambil data dari database untuk ditampilkan di bagian Daftar Voucher
$result = $conn->query("SELECT * FROM voucher ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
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

        .btn-edit {
            background-color: #007bff;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            margin-top: 10px;
            margin-right: 8px;
        }

        .btn-edit:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body class="admin-page">
    <header class="admin-header">
        <h1><?php echo $voucherEdit ? 'Edit Voucher' : 'Tambah Voucher Baru'; ?></h1>
    </header>

    <main class="voucher-form">
        <form method="post" action="<?php echo htmlspecialchars($halaman, ENT_QUOTES, 'UTF-8'); ?>">
            <?php if ($voucherEdit): ?>
                <input type="hidden" name="id" value="<?php echo (int)$voucherEdit['id']; ?>">
            <?php endif; ?>

            <div>
                <label for="voucher-name">Nama Voucher</label>
                <input
                    type="text"
                    id="voucher-name"
                    name="Voucher-Name"
                    value="<?php echo htmlspecialchars($voucherEdit['nama_voucher'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div>
                <label for="voucher-code">Kode Voucher</label>
                <input
                    type="text"
                    id="voucher-code"
                    name="Voucher_Code"
                    value="<?php echo htmlspecialchars($voucherEdit['kode_voucher'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div>
                <p>Jenis Diskon</p>
                <div class="diskon-type">
                    <input
                        type="radio"
                        id="persen"
                        name="jenis_diskon"
                        value="Persen"
                        <?php echo (($voucherEdit['jenis_diskon'] ?? '') === 'Persen') ? 'checked' : ''; ?>
                        required
                    >
                    <label for="persen">Persen</label>

                    <input
                        type="radio"
                        id="nominal"
                        name="jenis_diskon"
                        value="Nominal"
                        <?php echo (($voucherEdit['jenis_diskon'] ?? '') === 'Nominal') ? 'checked' : ''; ?>
                    >
                    <label for="nominal">Nominal</label>
                </div>
            </div>

            <div>
                <label for="nilai-diskon">Nilai Diskon</label>
                <input
                    type="text"
                    id="nilai-diskon"
                    name="nilai_diskon"
                    value="<?php
                        $nilaiTampil = (string)($voucherEdit['nilai_diskon'] ?? '');
                        if ($voucherEdit && ($voucherEdit['jenis_diskon'] ?? '') === 'Persen' && $nilaiTampil !== '') {
                            $nilaiTampil .= '%';
                        }
                        echo htmlspecialchars($nilaiTampil, ENT_QUOTES, 'UTF-8');
                    ?>"
                    placeholder="Contoh: 20% atau 20000"
                    required
                >
            </div>

            <div>
                <label for="minimal-belanja">Minimal Belanja</label>
                <input
                    type="text"
                    id="minimal-belanja"
                    name="minimalbelanja"
                    value="<?php echo htmlspecialchars((string)($voucherEdit['minimal_belanja'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="Contoh: 200000"
                    required
                >
            </div>

            <?php if ($voucherEdit): ?>
                <button type="submit" name="update_voucher" value="1">Simpan Perubahan</button>
                <a href="<?php echo htmlspecialchars($halaman, ENT_QUOTES, 'UTF-8'); ?>">Batal Edit</a>
            <?php else: ?>
                <button type="submit" name="tambah_voucher" value="1">Tambah voucher</button>
            <?php endif; ?>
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
                        <h3 style="margin: 0 0 10px 0; color: #333;">
                            <?php echo htmlspecialchars($v['nama_voucher'], ENT_QUOTES, 'UTF-8'); ?>
                        </h3>

                        <p style="margin: 5px 0;">
                            <strong>Kode:</strong>
                            <?php echo htmlspecialchars($v['kode_voucher'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p style="margin: 5px 0;">
                            <strong>Jenis Diskon:</strong>
                            <?php echo htmlspecialchars($v['jenis_diskon'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p style="margin: 5px 0;">
                            <strong>Nilai Diskon:</strong>
                            <?php
                                echo htmlspecialchars((string)$v['nilai_diskon'], ENT_QUOTES, 'UTF-8');
                                if ($v['jenis_diskon'] === 'Persen') {
                                    echo '%';
                                }
                            ?>
                        </p>

                        <p style="margin: 5px 0;">
                            <strong>Minimal Belanja:</strong>
                            <?php echo htmlspecialchars((string)$v['minimal_belanja'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <a href="?edit=<?php echo (int)$v['id']; ?>" class="btn-edit">Edit Voucher</a>

                        <a href="?hapus=<?php echo (int)$v['id']; ?>"
                           class="btn-delete"
                           onclick="return confirm('Yakin ingin menghapus voucher ini?');">
                            Hapus Voucher
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>
</body>
</html>
