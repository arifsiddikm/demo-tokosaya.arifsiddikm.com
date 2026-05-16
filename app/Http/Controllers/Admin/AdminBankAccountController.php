<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class AdminBankAccountController extends Controller
{
    public function index()
    {
        $banks = BankAccount::orderBy('sort_order')->get();
        return view('admin.bank_accounts.index', compact('banks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name'      => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name'   => 'required|string|max:100',
            'sort_order'     => 'integer|min:0',
        ]);

        BankAccount::create($request->only(['bank_name','account_number','account_name','sort_order']) + ['is_active' => true]);
        return response()->json(['success' => true, 'message' => 'Rekening berhasil ditambahkan!']);
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $request->validate([
            'bank_name'      => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name'   => 'required|string|max:100',
            'is_active'      => 'boolean',
            'sort_order'     => 'integer|min:0',
        ]);

        $bankAccount->update($request->only(['bank_name','account_number','account_name','is_active','sort_order']));
        return response()->json(['success' => true, 'message' => 'Rekening berhasil diperbarui!']);
    }

    public function destroy(BankAccount $bankAccount)
    {
        $bankAccount->delete();
        return response()->json(['success' => true, 'message' => 'Rekening dihapus.']);
    }

    public function toggleActive(BankAccount $bankAccount)
    {
        $bankAccount->update(['is_active' => !$bankAccount->is_active]);
        return response()->json(['success' => true, 'is_active' => $bankAccount->fresh()->is_active]);
    }
}
