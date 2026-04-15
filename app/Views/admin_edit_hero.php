<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<?php /** @var array $hero */ ?>

<div class="edit-hero-wrapper">

    <div class="edit-hero-header">
        <h2>Edit Hero Section <span class="admin-badge">Admin</span></h2>
        <p class="subtitle-page">Ubah teks dan konten yang tampil di banner utama halaman depan.</p>
    </div>

    <div class="edit-hero-body">

        <?php if (session()->has('success')): ?>
            <div class="alert-success">✓ <?= session('success') ?></div>
        <?php endif; ?>

        <?php if (session()->has('errors')): ?>
            <div class="alert-danger">
                <strong>Periksa kembali isian berikut:</strong>
                <ul style="margin: 6px 0 0 16px; padding: 0;">
                    <?php foreach (session('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/hero/update') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <span class="section-label">Teks Banner</span>

            <div class="form-group">
                <label for="subtitle">Subtitle</label>
                <input type="text" id="subtitle" name="subtitle"
                    value="<?= esc(old('subtitle', $hero['subtitle'])) ?>"
                    placeholder="cth. Hello Students">
                <?php if (isset(session('errors')['subtitle'])): ?>
                    <p class="field-error"><?= session('errors')['subtitle'] ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group mt-3">
                <label for="title">Judul Utama</label>
                <input type="text" id="title" name="title"
                    value="<?= esc(old('title', $hero['title'])) ?>"
                    placeholder="cth. Welcome to Portal Berita">
                <?php if (isset(session('errors')['title'])): ?>
                    <p class="field-error"><?= session('errors')['title'] ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group mt-3">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description"
                    placeholder="Tulis deskripsi singkat..."><?= esc(old('description', $hero['description'])) ?></textarea>
                <?php if (isset(session('errors')['description'])): ?>
                    <p class="field-error"><?= session('errors')['description'] ?></p>
                <?php endif; ?>
            </div>

            <hr class="edit-divider">
            <span class="section-label">Tombol CTA</span>

            <div class="form-group">
                <label for="button_text">Teks Tombol</label>
                <input type="text" id="button_text" name="button_text"
                    value="<?= esc(old('button_text', $hero['button_text'])) ?>"
                    placeholder="cth. Lihat Berita">
                <?php if (isset(session('errors')['button_text'])): ?>
                    <p class="field-error"><?= session('errors')['button_text'] ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group mt-3">
                <label for="button_url">URL Tombol</label>
                <input type="text" id="button_url" name="button_url"
                    value="<?= esc(old('button_url', $hero['button_url'])) ?>"
                    placeholder="cth. /news">
                <p class="hint">Boleh pakai URL relatif (/news) atau absolut (https://...).</p>
                <?php if (isset(session('errors')['button_url'])): ?>
                    <p class="field-error"><?= session('errors')['button_url'] ?></p>
                <?php endif; ?>
            </div>

            <hr class="edit-divider">
            <span class="section-label">Video Background</span>

            <div class="form-group">
                <label for="video">Ganti Video (opsional)</label>
                <input type="file" id="video" name="video" accept="video/mp4,video/webm">
                <p class="hint">
                    Biarkan kosong kalau tidak ingin mengganti.
                    Sekarang: <strong><?= esc($hero['video_path']) ?></strong>
                </p>
            </div>

            <div class="edit-hero-footer" style="margin: 32px -40px -36px; border-radius: 0 0 16px 16px;">
                <a href="<?= base_url('admin/news') ?>" class="btn-back">← Kembali ke Dashboard</a>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>