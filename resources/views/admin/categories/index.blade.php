@extends('admin.layout')

@section('title', 'Kelola Kategori Kost')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
    <!-- Form Tambah Kategori Baru -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">+ Tambah Kategori</h2>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label" for="name">Nama Kategori <span style="color: #e11d48;">*</span></label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Cth: Kost Pasutri Eksklusif" required>
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label" for="icon">Ikon Emoji</label>
                <input type="text" name="icon" id="icon" class="form-control" placeholder="Cth: 🏢 atau ⭐" value="🏠">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label" for="description">Deskripsi Singkat</label>
                <textarea name="description" id="description" class="form-control" rows="3" placeholder="Jelaskan karakteristik hunian kategori ini..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Simpan Kategori Baru
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title">Daftar Kategori Tersedia</h2>
                <p style="font-size: 13px; color: #64748b; margin: 4px 0 0;">Kategori digunakan untuk mempermudah pencari menemukan hunian yang sesuai.</p>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">Ikon</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Kost</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <td style="font-size: 22px; text-align: center;">{{ $cat->icon ?? '🏠' }}</td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a;">{{ $cat->name }}</div>
                                <div style="font-size: 12px; color: #64748b;">{{ $cat->description }}</div>
                            </td>
                            <td>
                                <code style="font-size: 12px; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">{{ $cat->slug }}</code>
                            </td>
                            <td>
                                <span style="font-weight: 700; color: #2563eb; background: #eff6ff; padding: 2px 8px; border-radius: 9999px; font-size: 12px;">
                                    {{ $cat->kosts_count }} Unit
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <!-- Trigger Edit Modal / Inline Prompt -->
                                    <button type="button" onclick="editCategory({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->icon ?? '🏠') }}', '{{ addslashes($cat->description ?? '') }}')" 
                                            class="btn btn-outline btn-sm" style="padding: 4px 8px; font-size: 12px;">
                                        ✏️ Edit
                                    </button>

                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $cat->name }}? Kost di bawah kategori ini tidak akan terhapus.');" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; padding: 4px 8px; cursor: pointer; border-radius: 8px; font-size: 12px;">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #94a3b8; padding: 24px;">Belum ada kategori kost.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="modalEditCategory" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #ffffff; width: 100%; max-width: 480px; border-radius: 16px; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 17px; font-weight: 800; margin: 0;">Edit Kategori</h3>
            <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #94a3b8;">×</button>
        </div>

        <form id="formEditCategory" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" for="edit_name">Nama Kategori</label>
                <input type="text" name="name" id="edit_name" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" for="edit_icon">Ikon</label>
                <input type="text" name="icon" id="edit_icon" class="form-control">
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label" for="edit_description">Deskripsi</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEditModal()" class="btn btn-outline btn-sm">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCategory(id, name, icon, desc) {
    const modal = document.getElementById('modalEditCategory');
    const form = document.getElementById('formEditCategory');
    form.action = "{{ url('/admin/kategori') }}/" + id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_icon').value = icon;
    document.getElementById('edit_description').value = desc;
    modal.style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('modalEditCategory').style.display = 'none';
}
</script>
@endsection
