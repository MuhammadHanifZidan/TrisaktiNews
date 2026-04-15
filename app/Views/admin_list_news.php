<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<table class="news-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($newses as $news): ?>
        <tr>
            <td><span class="news-id"><?= $news['id'] ?></span></td>

            <td>
                <?php if (!empty($news['image'])): ?>
                    <img src="<?= base_url('uploads/' . $news['image']) ?>" class="news-thumb">
                <?php else: ?>
                    <span class="news-no-image">No Image</span>
                <?php endif; ?>
            </td>

            <td>
                <p class="news-title-text"><?= esc($news['title']) ?></p>
                <span class="news-date"><?= $news['created_at'] ?></span>
            </td>

            <td>
                <?php if ($news['status'] === 'published'): ?>
                    <span class="badge-published"><?= $news['status'] ?></span>
                <?php else: ?>
                    <span class="badge-draft"><?= $news['status'] ?></span>
                <?php endif; ?>
            </td>

            <td style="white-space: nowrap;">
                <a href="<?= base_url('admin/news/' . $news['id'] . '/preview') ?>"
                   class="action-btn action-btn-preview" target="_blank">Preview</a>
                <a href="<?= base_url('admin/news/' . $news['id'] . '/edit') ?>"
                   class="action-btn action-btn-edit">Edit</a>
                <a href="#"
                   data-href="<?= base_url('admin/news/' . $news['id'] . '/delete') ?>"
                   onclick="confirmToDelete(this); return false;"
                   class="action-btn action-btn-delete">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Confirm Delete Modal -->
<div id="confirm-dialog" class="adm-modal-overlay">
    <div class="adm-modal">
        <div class="adm-modal-header">
            <h3>⚠ Konfirmasi Hapus</h3>
        </div>
        <div class="adm-modal-body">
            <p>Data berita ini akan dihapus secara permanen dan tidak bisa dipulihkan. Lanjutkan?</p>
        </div>
        <div class="adm-modal-footer">
            <button onclick="closeModal()" style="
                background: transparent;
                color: #888;
                border: 1.5px solid #ddd;
                border-radius: 20px;
                padding: 8px 20px;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                font-family: 'Poppins', sans-serif;
            ">Batal</button>
            <a href="#" id="delete-button" class="action-btn action-btn-delete" style="padding: 8px 20px;">
                Ya, Hapus
            </a>
        </div>
    </div>
</div>

<script>
function confirmToDelete(el) {
    document.getElementById("delete-button").setAttribute("href", el.dataset.href);
    document.getElementById("confirm-dialog").classList.add("show");
}

function closeModal() {
    document.getElementById("confirm-dialog").classList.remove("show");
}

// Close on overlay click
document.getElementById("confirm-dialog").addEventListener("click", function(e) {
    if (e.target === this) closeModal();
});
</script>

<?= $this->endSection() ?>