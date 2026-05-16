@extends('layouts.admin')
@section('title', 'Manajemen Testimoni')
@section('content')
<div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6 shadow-sm">
    <form method="GET" class="flex flex-wrap gap-3">
        <select name="status" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Pending</option>
            <option value="approved" {{ request('status')==='approved'?'selected':'' }}>Disetujui</option>
            <option value="rejected" {{ request('status')==='rejected'?'selected':'' }}>Ditolak</option>
        </select>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($testimonials as $testimonial)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col gap-3">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center font-bold">{{ substr($testimonial->buyer_name,0,1) }}</div>
                <div>
                    <p class="font-semibold text-sm text-gray-800">{{ $testimonial->buyer_name }}</p>
                    <p class="text-xs text-gray-400">{{ $testimonial->created_at->format('d M Y') }}</p>
                </div>
            </div>
            @php $bc=match($testimonial->status){'approved'=>'badge-green','rejected'=>'badge-red',default=>'badge-yellow'}; @endphp
            <span class="{{ $bc }}">{{ ucfirst($testimonial->status) }}</span>
        </div>
        <div class="flex gap-0.5">
            @for($i=1;$i<=5;$i++)<svg class="w-3.5 h-3.5 {{ $i<=$testimonial->rating?'text-yellow-400':'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
        </div>
        <p class="text-sm text-gray-600 leading-relaxed flex-1">"{{ $testimonial->content }}"</p>
        <div class="flex gap-2 pt-2 border-t border-gray-50">
            @if($testimonial->status === 'pending')
            <button onclick="actionTestimonial('approve', {{ $testimonial->id }})" class="btn-primary py-1.5 px-3 text-xs flex-1 justify-center">✅ Setujui</button>
            <button onclick="actionTestimonial('reject', {{ $testimonial->id }})" class="btn-danger py-1.5 px-3 text-xs flex-1 justify-center">❌ Tolak</button>
            @endif
            <button onclick="confirmDelete('{{ route('admin.testimonials.destroy', $testimonial->id) }}')" class="btn-outline py-1.5 px-3 text-xs text-red-500 border-red-200">Hapus</button>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-gray-400">
        <span class="text-5xl block mb-3">💬</span>
        <p>Belum ada testimoni</p>
    </div>
    @endforelse
</div>
<div class="mt-6">{{ $testimonials->links() }}</div>
@endsection
@push('scripts')
<script>
function actionTestimonial(action, id) {
    Swal.fire({ title: (action==='approve'?'Setujui':'Tolak') + ' testimoni ini?', icon:'question', showCancelButton:true,
        confirmButtonColor: action==='approve'?'#16a34a':'#dc2626', confirmButtonText: action==='approve'?'Ya, Setujui':'Ya, Tolak' })
    .then(result => {
        if (!result.isConfirmed) return;
        fetch('/admin/testimonials/'+id+'/'+action, { method:'POST', headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'} })
        .then(r=>r.json()).then(data => {
            if (data.success) { Swal.fire({ toast:true, position:'top-end', icon:'success', title:data.message, showConfirmButton:false, timer:2000 }); setTimeout(()=>location.reload(),2000); }
        });
    });
}
</script>
@endpush
