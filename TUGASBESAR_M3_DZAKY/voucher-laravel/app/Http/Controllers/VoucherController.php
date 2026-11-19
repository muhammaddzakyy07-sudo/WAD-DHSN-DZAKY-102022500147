<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voucher;

class VoucherController extends Controller
{
    // Menampilkan semua voucher
    public function index()
    {
        $vouchers = Voucher::orderBy('id', 'desc')->get();

        return view('voucher.index', compact('vouchers'));
    }

    // Menambahkan voucher
    public function store(Request $request)
    {
        // Menghapus tanda % jika jenis diskon adalah Persen
        $nilaiDiskon = str_replace('%', '', trim($request->nilai_diskon));

        // Menyiapkan data voucher
        $data = [
            'nama_voucher' => $request->nama_voucher,
            'kode_voucher' => $request->kode_voucher,
            'jenis_diskon' => $request->jenis_diskon,
            'nilai_diskon' => $nilaiDiskon,
            'minimal_belanja' => $request->minimal_belanja,
        ];

        // Validasi data voucher
        $validated = validator($data, [
            'nama_voucher' => 'required|string|max:100',
            'kode_voucher' => 'required|string|max:50',
            'jenis_diskon' => 'required|in:Persen,Nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'minimal_belanja' => 'required|numeric|min:0',
        ])->validate();

        // Diskon persen tidak boleh lebih dari 100
        if (
            $validated['jenis_diskon'] == 'Persen' &&
            $validated['nilai_diskon'] > 100
        ) {
            return back()
                ->withErrors([
                    'nilai_diskon' => 'Diskon persen maksimal 100%.'
                ])
                ->withInput();
        }

        // Menyimpan voucher ke database
        Voucher::create($validated);

        return redirect('/')
            ->with('success', 'Voucher berhasil ditambahkan!');
    }

    // Mengedit voucher
public function edit($id)
{
    // Mengambil data voucher berdasarkan ID
    $voucher = Voucher::findOrFail($id);

    // Menampilkan halaman edit voucher
    return view('voucher.edit', compact('voucher'));
}

   // Memperbarui voucher
public function update(Request $request, $id)
{
    // Menghapus tanda % jika jenis diskon adalah Persen
    $nilaiDiskon = str_replace('%', '', trim($request->nilai_diskon));

    // Menyiapkan data voucher
    $data = [
        'nama_voucher' => $request->nama_voucher,
        'kode_voucher' => $request->kode_voucher,
        'jenis_diskon' => $request->jenis_diskon,
        'nilai_diskon' => $nilaiDiskon,
        'minimal_belanja' => $request->minimal_belanja,
    ];

    // Validasi data
    $validated = validator($data, [
        'nama_voucher' => 'required|string|max:100',
        'kode_voucher' => 'required|string|max:50',
        'jenis_diskon' => 'required|in:Persen,Nominal',
        'nilai_diskon' => 'required|numeric|min:0',
        'minimal_belanja' => 'required|numeric|min:0',
    ])->validate();

    // Diskon persen maksimal 100
    if (
        $validated['jenis_diskon'] == 'Persen' &&
        $validated['nilai_diskon'] > 100
    ) {
        return back()
            ->withErrors([
                'nilai_diskon' => 'Diskon persen maksimal 100%.'
            ])
            ->withInput();
    }

    // Mencari voucher berdasarkan ID
    $voucher = Voucher::findOrFail($id);

    // Menyimpan perubahan
    $voucher->update($validated);

    return redirect('/')
        ->with('success', 'Voucher berhasil diperbarui!');
}

    // Menghapus voucher
    public function destroy($id)
    {
        // Mencari voucher berdasarkan ID
        $voucher = Voucher::findOrFail($id);

        // Menghapus voucher dari database
        $voucher->delete();

        return redirect('/')
            ->with('success', 'Voucher berhasil dihapus!');
    }
}