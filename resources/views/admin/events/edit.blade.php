@extends('layouts.admin')
@section('title', 'Edit Event')
@section('content')

<div class="page-header">
    <div>
        <h2 style="font-size:1.3rem;font-weight:700">Edit Event</h2>
        <p class="text-muted" style="font-size:.85rem">{{ $event->title }}</p>
    </div>
    <div style="display:flex;gap:.75rem">
        <a href="{{ route('events.show', $event->id) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> Preview</a>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="grid" style="grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start">
    <div>
        <div class="glass-panel">
            <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" id="edit-form">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-heading mr-2" style="color:var(--primary2)"></i>Judul Event *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $event->title) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-align-left mr-2" style="color:var(--primary2)"></i>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="6">{{ old('description', $event->description) }}</textarea>
                </div>
                <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-tag mr-2" style="color:var(--accent)"></i>Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', (int)$event->price) }}" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-image mr-2" style="color:var(--primary2)"></i>Poster Baru <span class="text-muted" style="font-size:.78rem">(kosongkan untuk tetap)</span></label>
                        <input type="file" name="poster" class="form-control" accept="image/*" onchange="previewImg(this)">
                    </div>
                </div>
                <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem">
                    <label class="glass-panel" style="padding:1rem;display:flex;align-items:center;gap:.75rem;cursor:pointer;border-radius:10px">
                        <input type="hidden" name="is_free" value="0">
                        <input type="checkbox" name="is_free" id="is_free" value="1" {{ old('is_free', $event->is_free) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--accent)">
                        <div>
                            <div style="font-weight:600;font-size:.9rem"><i class="fas fa-gift" style="color:var(--accent);margin-right:.4rem"></i>Event Gratis</div>
                            <div style="font-size:.78rem;color:var(--muted)">Harga diabaikan</div>
                        </div>
                    </label>
                    <label class="glass-panel" style="padding:1rem;display:flex;align-items:center;gap:.75rem;cursor:pointer;border-radius:10px">
                        <input type="hidden" name="instagram_required" value="0">
                        <input type="checkbox" name="instagram_required" id="instagram_required" value="1" {{ old('instagram_required', $event->instagram_required) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--rose)">
                        <div>
                            <div style="font-weight:600;font-size:.9rem"><i class="fab fa-instagram" style="color:var(--rose);margin-right:.4rem"></i>Wajib Follow IG</div>
                            <div style="font-size:.78rem;color:var(--muted)">Untuk event gratis</div>
                        </div>
                    </label>
                </div>
                <div style="display:flex;gap:.75rem">
                    <button type="submit" class="btn btn-primary" id="save-btn"><i class="fas fa-save"></i> Update Event</button>
                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Hapus event ini secara permanen?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                    </form>
                </div>
            </form>
        </div>
    </div>

    <div style="position:sticky;top:90px">
        <div class="glass-panel" style="padding:1.2rem">
            <h4 style="font-size:.85rem;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);margin-bottom:1rem">Poster Saat Ini</h4>
            <div id="poster-preview" style="width:100%;aspect-ratio:1;border-radius:10px;overflow:hidden;border:1px solid var(--border)">
                @if($event->poster_path)
                    <img src="{{ asset('storage/' . $event->poster_path) }}" style="width:100%;height:100%;object-fit:cover" id="poster-img">
                @else
                    <div style="width:100%;height:100%;background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--muted);flex-direction:column;gap:.5rem">
                        <i class="fas fa-image" style="font-size:2.5rem"></i>
                        <span style="font-size:.8rem">Belum ada poster</span>
                    </div>
                @endif
            </div>
        </div>
        <div class="glass-panel mt-4" style="padding:1.2rem">
            <h4 style="font-size:.85rem;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);margin-bottom:.75rem">Info Event</h4>
            <div style="font-size:.85rem;display:grid;grid-template-columns:auto 1fr;gap:.4rem .75rem">
                <span class="text-muted">Registrasi:</span>
                <span style="font-weight:600">{{ \App\Models\Registration::where('event_id',$event->id)->count() }}</span>
                <span class="text-muted">Dibuat:</span>
                <span>{{ $event->created_at->format('d M Y') }}</span>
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
document.getElementById('edit-form').addEventListener('submit', function() {
    const btn = document.getElementById('save-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    btn.disabled = true;
});
</script>
@endsection
