<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="dash-stats">
    <div class="dash-stat-card total">
        <p class="dash-stat-label">Total Berita</p>
        <div class="dash-stat-value"><?= $totalNews ?? 0 ?></div>
    </div>
    <div class="dash-stat-card published">
        <p class="dash-stat-label">Published</p>
        <div class="dash-stat-value"><?= $totalPublished ?? 0 ?></div>
    </div>
    <div class="dash-stat-card draft">
        <p class="dash-stat-label">Draft</p>
        <div class="dash-stat-value"><?= $totalDraft ?? 0 ?></div>
    </div>
</div>

<!-- Recent News Table -->
<div class="dash-card">
    <div class="dash-card-header">
        <h3>Berita Terbaru</h3>
        <a href="<?= base_url('admin/news') ?>">Lihat Semua →</a>
    </div>

    <table class="dash-table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($recentNews)): ?>
                <?php foreach ($recentNews as $news): ?>
                <tr>
                    <td class="news-title-text"><?= esc($news['title']) ?></td>
                    <td>
                        <?php if ($news['status'] === 'published'): ?>
                            <span class="badge-published">Published</span>
                        <?php else: ?>
                            <span class="badge-draft">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td class="news-date"><?= date('d M Y', strtotime($news['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center; color:#bbb; padding: 28px; font-size:12px;">
                        Belum ada berita.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>