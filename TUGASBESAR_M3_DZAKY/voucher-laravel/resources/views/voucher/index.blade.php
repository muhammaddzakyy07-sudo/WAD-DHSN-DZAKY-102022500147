<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voucher & Promo</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="admin-header">
        <h1>Voucher & Promo</h1>
    </header>

    <main>

        <p>Daftar voucher yang tersedia</p>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <p style="color: green; text-align: center;">
                {{ session('success') }}
            </p>
        @endif

        {{-- Pesan error --}}
        @if ($errors->any())
            <div style="color: red; text-align: center;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <h2>Tambah Voucher</h2>

        {{-- Form tambah voucher --}}
        <form action="{{ url('/voucher') }}" method="POST" class="voucher-form">
            @csrf

            <div>
                <label>Nama Voucher</label>
                <input
                    type="text"
                    name="nama_voucher"
                    value="{{ old('nama_voucher') }}"
                    required
                >
            </div>

            <div>
                <label>Kode Voucher</label>
                <input
                    type="text"
                    name="kode_voucher"
                    value="{{ old('kode_voucher') }}"
                    required
                >
            </div>

            <div>
                <label>Jenis Diskon</label>
                <select name="jenis_diskon" required>
                    <option value="">Pilih Jenis Diskon</option>

                    <option value="Persen" {{ old('jenis_diskon') == 'Persen' ? 'selected' : '' }}>
                        Persen
                    </option>

                    <option value="Nominal" {{ old('jenis_diskon') == 'Nominal' ? 'selected' : '' }}>
                        Nominal
                    </option>
                </select>
            </div>

            <div>
                <label>Nilai Diskon</label>
                <input
                    type="text"
                    name="nilai_diskon"
                    value="{{ old('nilai_diskon') }}"
                    required
                >
            </div>

            <div>
                <label>Minimal Belanja</label>
                <input
                    type="number"
                    name="minimal_belanja"
                    value="{{ old('minimal_belanja') }}"
                    required
                >
            </div>

            <button type="submit">Tambah Voucher</button>
        </form>

        <hr>

        <h2>Daftar Voucher</h2>

        {{-- Tabel daftar voucher --}}
        <div class="voucher-table">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Voucher</th>
                        <th>Kode Voucher</th>
                        <th>Jenis Diskon</th>
                        <th>Nilai Diskon</th>
                        <th>Minimal Belanja</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($vouchers as $voucher)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $voucher->nama_voucher }}</td>
                            <td>{{ $voucher->kode_voucher }}</td>
                            <td>{{ $voucher->jenis_diskon }}</td>
                            <td>{{ $voucher->nilai_diskon }}</td>
                            <td>{{ $voucher->minimal_belanja }}</td>

                            <td>
                                {{-- Tombol edit --}}
                                <a
                                    href="{{ url('/voucher/' . $voucher->id . '/edit') }}"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>

                                {{-- Tombol hapus --}}
                                <form
                                    action="{{ url('/voucher/' . $voucher->id) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus voucher ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">Belum ada voucher.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
```