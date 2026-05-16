@extends('layouts.admin')
@section('title', 'Manajemen Ulasan')
@section('content')
<div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6 shadow-sm">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <select name="status" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Pending</option>
            <option value="approved" {{ request('status')==='approved'?'selected':'' }}>Disetujui</option>
            <option value="rejected" {{ request('status')==='rejected'?'selected':'' }}>Ditolak</option>
        </select>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="table-wrap rounded-none border-0">
        <table>
            <thead><tr><th>Pengulas</th><th>Produk</th><th>Rating</th><th>Komentar</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($reviews as $review)
            <tr>
                <td>
                    <p class="font-semibold text-sm">{{ $review->reviewer_name }}</p>
                    <p class="text-xs text-gray-400">{{ $review->reviewer_email }}</p>
                </td>
                <td class="text-sm">{{ $review->product->name ?? '-' }}</td>
                <td>
                    <div class="flex gap-0.5">
                        @for($i=1;$i<=5;$i++)<svg class="w-3.5 h-3.5 {{ $i<=$review->rating?'text-yellow-400':'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                    </div>
                </td>
                <td class="text-sm max-w-xs truncate">{{ Str::limit($review->comment, 60) }}</td>
                <td>
                    @php $bc=match($review->status){'approved'=>'badge-green','rejected'=>'badge-red',default=>'badge-yellow'}; @endphp
                    <span class="{{ $bc }}">{{ ucfirst($review->status) }}</span>
                </td>
                <td class="text-xs text-gray-500">{{ $review->created_at->format('d M Y') }}</td>
                <td>
                    <div class="flex gap-2">
                        @if($review->status === 'pending')
                        <button onclick="actionReview('approve', {{ $review->id }})" class="btn-primary py-1.5 px-3 text-xs">Setuju</button>
                        <button onclick="actionReview('reject', {{ $review->id }})" class="btn-danger py-1.5 px-3 text-xs">Tolak</button>
                        @endif
                        <button onclick="confirmDelete('{{ route('admin.reviews.destroy', $review->id) }}')" class="btn-outline py-1.5 px-3 text-xs text-red-500 border-red-200">Hapus</button>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-10 text-gray-400">Tidak ada ulasan</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4">{{ $reviews->links() }}</div>
</div>
@endsection
@push('scripts')
<script>
function actionReview(action, id) {
    const label = action === 'approve' ? 'Setujui' : 'Tolak';
    Swal.fire({ title: label + ' ulasan ini?', icon:'question', showCancelButton:true,
        confirmButtonColor: action==='approve'?'#16a34a':'#dc2626', confirmButtonText: 'Ya, '+label })
    .then(result => {
        if (!result.isConfirmed) return;
        fetch('/admin/reviews/'+id+'/'+action, { method:'POST', headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'} })
        .then(r=>r.json()).then(data => {
            if (data.success) { Swal.fire({ toast:true, position:'top-end', icon:'success', title:data.message, showConfirmButton:false, timer:1500 }); setTimeout(()=>location.reload(),1500); }
        });
    });
}
</script>
@endpush
