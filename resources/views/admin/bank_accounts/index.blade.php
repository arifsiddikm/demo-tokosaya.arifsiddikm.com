@extends('layouts.admin')
@section('title', 'Kelola Rekening Bank')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:.75rem;">
    <div>
        <h2 style="font-size:1.0625rem;font-weight:800;color:#111827;">🏦 Rekening Bank Transfer</h2>
        <p style="font-size:.8rem;color:#9ca3af;margin-top:.2rem;">Kelola rekening tujuan transfer untuk pembayaran manual</p>
    </div>
    <button onclick="openAddModal()" class="btn-primary btn-sm">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        Tambah Rekening
    </button>
</div>

{{-- Bank List --}}
<div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04);">
    <div style="padding:1rem 1.5rem;border-bottom:1px solid #f8fafc;font-weight:700;font-size:.85rem;color:#374151;">
        Total {{ $banks->count() }} rekening — aktif: {{ $banks->where('is_active',true)->count() }}
    </div>
    @forelse($banks as $bank)
    <div id="bank-row-{{ $bank->id }}" style="display:flex;align-items:center;gap:1rem;padding:1rem 1.25rem;border-bottom:1px solid #f8fafc;flex-wrap:wrap;">

        {{-- Bank icon placeholder --}}
        <div style="width:2.75rem;height:2.75rem;background:{{ $bank->is_active ? '#f0fdf4' : '#f8fafc' }};border:1.5px solid {{ $bank->is_active ? '#bbf7d0' : '#e5e7eb' }};border-radius:.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.25rem;">
            🏦
        </div>

        {{-- Info --}}
        <div style="flex:1;min-width:0;">
            <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                <p style="font-weight:800;font-size:.9rem;color:#111827;">{{ $bank->bank_name }}</p>
                @if($bank->is_active)
                <span class="badge-green">Aktif</span>
                @else
                <span class="badge-gray">Nonaktif</span>
                @endif
                <span style="font-size:.72rem;color:#9ca3af;">Urutan: {{ $bank->sort_order }}</span>
            </div>
            <p style="font-size:.85rem;color:#374151;font-weight:700;margin-top:.15rem;">{{ $bank->account_number }}</p>
            <p style="font-size:.78rem;color:#6b7280;">a.n. {{ $bank->account_name }}</p>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:.5rem;align-items:center;flex-shrink:0;">
            <button onclick="toggleActive({{ $bank->id }}, this)"
                class="{{ $bank->is_active ? 'btn-danger' : 'btn-success' }} btn-sm"
                title="{{ $bank->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                {{ $bank->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
            </button>
            <button onclick="openEditModal({{ $bank->id }}, '{{ addslashes($bank->bank_name) }}', '{{ $bank->account_number }}', '{{ addslashes($bank->account_name) }}', {{ $bank->sort_order }})"
                class="btn-outline btn-sm">Edit</button>
            <button onclick="deleteBank({{ $bank->id }}, '{{ addslashes($bank->bank_name) }}')"
                style="display:inline-flex;align-items:center;justify-content:center;width:2rem;height:2rem;background:#fff;border:1.5px solid #e5e7eb;border-radius:.5rem;color:#9ca3af;cursor:pointer;transition:all .2s;font-size:.75rem;"
                onmouseover="this.style.borderColor='#ef4444';this.style.color='#ef4444'" onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#9ca3af'"
                title="Hapus">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem;color:#9ca3af;">
        <span style="font-size:2.5rem;display:block;margin-bottom:.75rem;">🏦</span>
        Belum ada rekening. Tambahkan rekening bank di atas.
    </div>
    @endforelse
</div>

{{-- Add/Edit Modal --}}
<div id="bankModal" style="display:none;position:fixed;inset:0;z-index:100;background:rgba(0,0,0,.5);backdrop-filter:blur(4px);" onclick="if(event.target===this)closeModal()">
    <div style="background:#fff;border-radius:1.25rem;padding:1.75rem;max-width:26rem;width:calc(100%-2rem);margin:5rem auto;position:relative;box-shadow:0 20px 60px rgba(0,0,0,.15);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
            <h3 id="modalTitle" style="font-size:1rem;font-weight:800;color:#111827;">Tambah Rekening</h3>
            <button onclick="closeModal()" style="background:none;border:none;cursor:pointer;color:#9ca3af;font-size:1.25rem;line-height:1;">✕</button>
        </div>
        <input type="hidden" id="editBankId">
        <div style="display:flex;flex-direction:column;gap:.875rem;">
            <div>
                <label style="display:block;font-size:.78rem;font-weight:700;color:#374151;margin-bottom:.4rem;">Nama Bank <span style="color:#ef4444;">*</span></label>
                <input type="text" id="fieldBankName" placeholder="Contoh: BCA, BRI, Mandiri, BNI, BSI...">
            </div>
            <div>
                <label style="display:block;font-size:.78rem;font-weight:700;color:#374151;margin-bottom:.4rem;">No. Rekening <span style="color:#ef4444;">*</span></label>
                <input type="text" id="fieldAccountNumber" placeholder="1234567890">
            </div>
            <div>
                <label style="display:block;font-size:.78rem;font-weight:700;color:#374151;margin-bottom:.4rem;">Atas Nama <span style="color:#ef4444;">*</span></label>
                <input type="text" id="fieldAccountName" placeholder="Nama pemilik rekening">
            </div>
            <div>
                <label style="display:block;font-size:.78rem;font-weight:700;color:#374151;margin-bottom:.4rem;">Urutan Tampil</label>
                <input type="number" id="fieldSortOrder" value="0" min="0">
            </div>
        </div>
        <div style="display:flex;gap:.75rem;margin-top:1.25rem;">
            <button onclick="saveBank()" id="saveBankBtn" class="btn-primary" style="flex:1;justify-content:center;">Simpan</button>
            <button onclick="closeModal()" class="btn-outline" style="flex:1;justify-content:center;">Batal</button>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
function openAddModal() {
    document.getElementById('editBankId').value = '';
    document.getElementById('modalTitle').textContent = 'Tambah Rekening Bank';
    document.getElementById('fieldBankName').value = '';
    document.getElementById('fieldAccountNumber').value = '';
    document.getElementById('fieldAccountName').value = '';
    document.getElementById('fieldSortOrder').value = 0;
    document.getElementById('bankModal').style.display = 'block';
}

function openEditModal(id, bankName, accNumber, accName, sortOrder) {
    document.getElementById('editBankId').value = id;
    document.getElementById('modalTitle').textContent = 'Edit Rekening';
    document.getElementById('fieldBankName').value = bankName;
    document.getElementById('fieldAccountNumber').value = accNumber;
    document.getElementById('fieldAccountName').value = accName;
    document.getElementById('fieldSortOrder').value = sortOrder;
    document.getElementById('bankModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('bankModal').style.display = 'none';
}

function saveBank() {
    const id         = document.getElementById('editBankId').value;
    const bankName   = document.getElementById('fieldBankName').value.trim();
    const accNumber  = document.getElementById('fieldAccountNumber').value.trim();
    const accName    = document.getElementById('fieldAccountName').value.trim();
    const sortOrder  = document.getElementById('fieldSortOrder').value;

    if (!bankName || !accNumber || !accName) {
        Swal.fire('Oops!', 'Nama bank, no. rekening, dan atas nama wajib diisi.', 'warning');
        return;
    }

    const btn = document.getElementById('saveBankBtn');
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    const url    = id ? `/admin/bank-accounts/${id}` : '/admin/bank-accounts';
    const method = id ? 'PUT' : 'POST';

    fetch(url, {
        method,
        headers: { 'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken,'Accept':'application/json' },
        body: JSON.stringify({ bank_name:bankName, account_number:accNumber, account_name:accName, sort_order:sortOrder })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire({ icon:'success', title:'Berhasil!', text:data.message, timer:1500, showConfirmButton:false });
            setTimeout(() => location.reload(), 1600);
        } else {
            Swal.fire('Error', data.message, 'error');
            btn.disabled = false;
            btn.textContent = 'Simpan';
        }
    });
}

function toggleActive(id, btn) {
    fetch(`/admin/bank-accounts/${id}/toggle`, {
        method:'POST', headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'}
    })
    .then(r=>r.json()).then(data => {
        if (data.success) {
            Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Status diperbarui', showConfirmButton:false, timer:1200 });
            setTimeout(() => location.reload(), 1300);
        }
    });
}

function deleteBank(id, name) {
    Swal.fire({ title:'Hapus Rekening?', text:`Hapus rekening "${name}"?`, icon:'warning', showCancelButton:true, confirmButtonColor:'#dc2626', cancelButtonColor:'#9ca3af', confirmButtonText:'Hapus', cancelButtonText:'Batal' })
    .then(r => {
        if (!r.isConfirmed) return;
        fetch(`/admin/bank-accounts/${id}`, { method:'DELETE', headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'} })
        .then(r=>r.json()).then(data => {
            if (data.success) { Swal.fire({ icon:'success', title:'Terhapus!', timer:1000, showConfirmButton:false }); setTimeout(()=>location.reload(),1100); }
        });
    });
}
</script>
@endpush
