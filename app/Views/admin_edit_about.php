<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<?php /** @var array $about */ ?>

<div class="edit-hero-wrapper">

    <!-- Header -->
    <div class="edit-hero-header">
        <h2>Edit Halaman About <span class="admin-badge">Admin</span></h2>
        <p class="subtitle-page">Ubah judul, subjudul, dan isi konten yang tampil di halaman About.</p>
    </div>

    <!-- Body -->
    <div class="edit-hero-body">

        <?php if (session()->has('success')): ?>
            <div class="alert-success">&#10003; <?= session('success') ?></div>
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

        <form action="<?= base_url('admin/about/update') ?>" method="POST">
            <?= csrf_field() ?>

            <!-- ── Teks Heading ───────────────────────────────── -->
            <span class="section-label">Teks Heading</span>

            <div class="form-group">
                <label for="subtitle">Subtitle</label>
                <input type="text" id="subtitle" name="subtitle"
                    value="<?= esc(old('subtitle', $about['subtitle'] ?? '')) ?>"
                    placeholder="cth. Who We Are">
                <?php if (isset(session('errors')['subtitle'])): ?>
                    <p class="field-error"><?= session('errors')['subtitle'] ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group mt-3">
                <label for="title">Judul Utama</label>
                <input type="text" id="title" name="title"
                    value="<?= esc(old('title', $about['title'] ?? '')) ?>"
                    placeholder="cth. About Us">
                <?php if (isset(session('errors')['title'])): ?>
                    <p class="field-error"><?= session('errors')['title'] ?></p>
                <?php endif; ?>
            </div>

            <hr class="edit-divider">

            <!-- ── Konten Utama ───────────────────────────────── -->
            <span class="section-label">Konten Halaman</span>

            <div class="form-group">
                <label for="content">Isi Konten (HTML diperbolehkan)</label>
                <textarea id="content" name="content" class="about-textarea"
                    placeholder="Tulis konten halaman About..."><?= old('content', $about['content'] ?? '') ?></textarea>
                <p class="hint">Kamu bisa menggunakan tag HTML seperti &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;, dll.</p>
                <?php if (isset(session('errors')['content'])): ?>
                    <p class="field-error"><?= session('errors')['content'] ?></p>
                <?php endif; ?>
            </div>

            <!-- ── Footer / Actions ──────────────────────────── -->
            <div class="edit-hero-footer" style="margin: 32px -40px -36px; border-radius: 0 0 16px 16px;">
                <a href="<?= base_url('admin/news') ?>" class="btn-back">&#8592; Kembali ke Dashboard</a>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>

        </form>

    </div><!-- /.edit-hero-body -->

</div><!-- /.edit-hero-wrapper -->

<?= $this->endSection() ?>