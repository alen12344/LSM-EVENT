@extends('layouts.admin')
@section('title', 'Tambah Event')
@section('content')

<div class="page-header">
    <div>
        <h2 style="font-size:1.3rem;font-weight:700">Tambah Event Baru</h2>
        <p class="text-muted" style="font-size:.85rem">Isi detail event dengan lengkap</p>
    </div>
    <a href="{{ route('admin.events.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="grid" style="grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start">
    <div>
        <div class="glass-panel">
            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" id="create-form">
                @csrf
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-heading mr-2" style="color:var(--primary2)"></i>Judul Event *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="Contoh: Workshop UI/UX Design 2025">
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-align-left mr-2" style="color:var(--primary2)"></i>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="6" placeholder="Jelaskan tentang event ini, materi yang akan dipelajari, benefitnya, dll...">{{ old('description') }}</textarea>
                </div>
                <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-tag mr-2" style="color:var(--accent)"></i>Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}" min="0" id="price-field">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-image mr-2" style="color:var(--primary2)"></i>Poster / Banner</label>
                        <input type="file" name="poster" class="form-control" accept="image/*" id="poster-input" onchange="previewImg(this)">
                    </div>
                </div>

                <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem">
                    <label class="glass-panel" style="padding:1rem;display:flex;align-items:center;gap:.75rem;cursor:pointer;border-radius:10px">
                        <input type="hidden" name="is_free" value="0">
                        <input type="checkbox" name="is_free" id="is_free" value="1" {{ old('is_free') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--accent)">
                        <div>
                            <div style="font-weight:600;font-size:.9rem"><i class="fas fa-gift" style="color:var(--accent);margin-right:.4rem"></i>Event Gratis</div>
                            <div style="font-size:.78rem;color:var(--muted)">Harga akan diabaikan</div>
                        </div>
                    </label>
                    <label class="glass-panel" style="padding:1rem;display:flex;align-items:center;gap:.75rem;cursor:pointer;border-radius:10px">
                        <input type="hidden" name="instagram_required" value="0">
                        <input type="checkbox" name="instagram_required" id="instagram_required" value="1" {{ old('instagram_required') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--rose)">
                        <div>
                            <div style="font-weight:600;font-size:.9rem"><i class="fab fa-instagram" style="color:var(--rose);margin-right:.4rem"></i>Wajib Follow IG</div>
                            <div style="font-size:.78rem;color:var(--muted)">Untuk event gratis</div>
                        </div>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" id="save-btn">
                    <i class="fas fa-save"></i> Simpan Event
                </button>
            </form>
        </div>
    </div>

    {{-- Preview Panel --}}
    <div style="position:sticky;top:90px">
        <div class="glass-panel" style="padding:1.2rem">
            <h4 style="font-size:.85rem;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);margin-bottom:1rem">Preview Poster</h4>
            <div id="poster-preview" style="width:100%;aspect-ratio:1;background:var(--glass);border-radius:10px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;overflow:hidden">
                <div style="text-align:center;color:var(--muted)">
                    <i class="fas fa-image" style="font-size:2.5rem;display:block;margin-bottom:.5rem"></i>
                    <span style="font-size:.8rem">Upload gambar poster</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
function previewImg(input) {
    if(input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('poster-preview');
            preview.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
document.getElementById('create-form').addEventListener('submit', function() {
    const btn = document.getElementById('save-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    btn.disabled = true;
});
</script>
@endsection
