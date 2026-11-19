<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Voucher</title>
</head>
<body>

    <h1>Edit Voucher</h1>
    <p>Ubah informasi voucher di bawah ini.</p>

    <form action="{{ url('/voucher/' . $voucher->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Voucher</label><br>
            <input
                type="text"
                name="nama_voucher"
                value="{{ old('nama_voucher', $voucher->nama_voucher) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Kode Voucher</label><br>
            <input
                type="text"
                name="kode_voucher"
                value="{{ old('kode_voucher', $voucher->kode_voucher) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Jenis Diskon</label><br>
            <select name="jenis_diskon" required>
                <option value="Persen"
                    {{ old('jenis_diskon', $voucher->jenis_diskon) == 'Persen' ? 'selected' : '' }}>
                    Persen
                </option>

                <option value="Nominal"
                    {{ old('jenis_diskon', $voucher->jenis_diskon) == 'Nominal' ? 'selected' : '' }}>
                    Nominal
                </option>
            </select>
        </div>

        <br>

        <div>
            <label>Nilai Diskon</label><br>
            <input
                type="text"
                name="nilai_diskon"
                value="{{ old('nilai_diskon', $voucher->nilai_diskon) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Minimal Belanja</label><br>
            <input
                type="number"
                name="minimal_belanja"
                value="{{ old('minimal_belanja', $voucher->minimal_belanja) }}"
                required
            >
        </div>

        <br>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ url('/') }}">Kembali</a>
    </form>

</body>
</html>