<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<div class="edit-hero-wrapper">

    <div class="edit-hero-header">
        <h2>Create News <span class="admin-badge">Admin</span></h2>
        <p class="subtitle-page">Tulis dan publikasikan berita baru ke halaman utama.</p>
    </div>

    <div class="edit-hero-body">

        <form action="<?= base_url('/admin/news/new') ?>" method="post" enctype="multipart/form-data">

            <span class="section-label">Konten Berita</span>

            <div class="form-group">
                <label for="title">Judul Berita</label>
                <input type="text" name="title" placeholder="Masukkan judul berita..." required>
            </div>

            <div class="form-group mt-3">
                <label for="content">Isi Berita</label>
                <textarea name="content" rows="10" placeholder="Tulis isi berita yang menarik..."></textarea>
            </div>

            <hr class="edit-divider">
            <span class="section-label">Media</span>

            <div class="form-group">
                <label for="image">Gambar Thumbnail</label>
                <input type="file" name="image">
                <p class="hint">Format yang didukung: JPG, PNG, WEBP. Maks. 2MB.</p>
            </div>

            <div class="edit-hero-footer" style="margin: 32px -40px -36px; border-radius: 0 0 16px 16px;">
                <a href="<?= base_url('admin/news') ?>" class="btn-back">← Kembali ke Dashboard</a>
                <div style="display:flex; gap:10px;">
                    <button type="submit" name="status" value="draft" style="
                        background: transparent;
                        color: rgba(255,255,255,0.6);
                        border: 1px solid rgba(255,255,255,0.2);
                        border-radius: 22px;
                        padding: 12px 24px;
                        font-size: 12px;
                        font-weight: 600;
                        text-transform: uppercase;
                        cursor: pointer;
                        font-family: 'Poppins', sans-serif;
                        transition: all .2s;
                    ">Simpan Draft</button>
                    <button type="submit" name="status" value="published" class="btn-save">Publish</button>
                </div>
            </div>

        </form>

    </div>

</div>

<script>
document.querySelector("form").addEventListener("submit", function(e) {
    console.log("SUBMIT KE TRIGGER");
});
</script>

<?= $this->endSection() ?>