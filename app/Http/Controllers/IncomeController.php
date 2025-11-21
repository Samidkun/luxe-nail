<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Category;
// Tambahkan impor model TreatmentType jika diperlukan untuk dropdown di halaman edit
use App\Models\TreatmentType;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    // ==================================================================
    // FUNGSI YANG SUDAH ADA (TIDAK DIUBAH)
    // ==================================================================

    // LIST income (Dashboard)
    public function index(Request $request)
    {
        $query = Income::query();

        // ====== FILTER ======
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->treatment) {
            $query->where('treatment_name', $request->treatment);
        }

        if ($request->status) {
            $query->where('payment_status', $request->status);
        }

        // Ambil data income terfilter
        $incomes = $query->latest()->get();

        // ====== SUMMARY DATA ======
        $totalMonthly = Income::whereMonth('created_at', now()->month)->sum('total_price');
        $totalToday   = Income::whereDate('created_at', now())->sum('total_price');
        $totalReservation = Income::count();

        return view('dashboard.income.dashboard_income', compact(
            'incomes',
            'totalMonthly',
            'totalToday',
            'totalReservation'
        ));
    }

    // STORE Income (dipanggil dari mobile)
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'treatment_type_id' => 'required|exists:treatment_types,id',
            'shape_id' => 'required|exists:categories,id',
            'color_id' => 'required|exists:categories,id',
            'finish_id' => 'required|exists:categories,id',
            'accessories_ids' => 'nullable|array',
            'accessories_ids.*' => 'exists:categories,id',
            'ai_generated_image' => 'nullable|string',
        ]);

        // Hitung total harga
        $shapePrice  = Category::find($request->shape_id)->price;
        $colorPrice  = Category::find($request->color_id)->price;
        $finishPrice = Category::find($request->finish_id)->price;

        $accessoriesPrice = 0;
        if ($request->accessories_ids) {
            $accessoriesPrice = Category::whereIn('id', $request->accessories_ids)->sum('price');
        }

        $totalPrice = $shapePrice + $colorPrice + $finishPrice + $accessoriesPrice;

        // Save income
        $income = Income::create([
            'customer_name'     => $request->customer_name,
            'customer_phone'    => $request->customer_phone,
            'treatment_type_id' => $request->treatment_type_id,
            'treatment_name'    => $request->treatment_name,
            'shape_id'          => $request->shape_id,
            'color_id'          => $request->color_id,
            'finish_id'         => $request->finish_id,
            'accessories_ids'   => $request->accessories_ids ? implode(',', $request->accessories_ids) : null,
            'ai_generated_image'=> $request->ai_generated_image,
            'total_price'       => $totalPrice,
            'payment_status'    => 'Pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Income saved successfully!',
            'data'    => $income
        ]);
    }

    // ==================================================================
    // PENAMBAHAN FUNGSI BARU UNTUK MELENGKAPI CONTROLLER (DASHBOARD WEB)
    // ==================================================================

    // SHOW Income (Menampilkan detail transaksi spesifik di Dashboard)
    public function show($id)
    {
        // Menggunakan findOrFail agar return 404 jika ID tidak ditemukan
        $income = Income::findOrFail($id);

        // Asumsi: Anda perlu membuat view 'dashboard.income.show'
        return view('dashboard.income.show', compact('income'));
    }

    // EDIT Income (Menampilkan form edit di Dashboard)
    public function edit($id)
    {
        $income = Income::findOrFail($id);

        // Kita perlu mengambil data pendukung untuk dropdown di form edit
        // (Sesuaikan dengan struktur database Anda jika ada filter berdasarkan 'type' category)
        $treatmentTypes = TreatmentType::all();
        $categories = Category::all(); // Anda mungkin perlu memfilter ini berdasarkan tipe di view nanti

        // Asumsi: Anda perlu membuat view 'dashboard.income.edit'
        return view('dashboard.income.edit', compact('income', 'treatmentTypes', 'categories'));
    }

    // UPDATE Income (Memproses update data dari form edit Dashboard)
    public function update(Request $request, $id)
    {
        $income = Income::findOrFail($id);

        // Validasi input untuk update.
        // Fokus pada update status dan data pelanggan.
        // Jika item (shape, color, dll) diubah, harga harus dihitung ulang.
        // Untuk amannya, di sini kita hanya mengizinkan update data pembayaran dan info dasar.
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'payment_status' => 'required|in:Pending,Lunas,Batal', // Sesuaikan dengan enum di database
        ]);

        $income->update([
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'payment_status' => $request->payment_status,
            // Tambahkan field lain jika diperlukan, tapi hati-hati dengan total_price
        ]);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('dashboard.income.index')->with('success', 'Data transaksi berhasil diperbarui.');
    }

    // DESTROY Income (Menghapus data transaksi dari Dashboard)
    public function destroy($id)
    {
        $income = Income::findOrFail($id);
        $income->delete();

        return redirect()->route('dashboard.income.index')->with('success', 'Data transaksi berhasil dihapus.');
    }
}
