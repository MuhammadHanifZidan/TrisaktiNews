<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<div class="form-card" style="max-width: 960px;">

    <!-- Header -->
    <div class="form-card-header">
        <h2>Pesan Masuk <span class="admin-badge">Admin</span></h2>
        <p>Daftar pesan yang dikirim melalui halaman Contact.</p>
    </div>

    <!-- Body -->
    <div class="form-card-body" style="padding: 0;">

        <?php if (empty($contacts)): ?>
            <div style="padding: 48px; text-align: center; color: #3d5278;">
                <svg width="40" height="40" viewBox="0 0 16 16" fill="currentColor" style="opacity:.3; margin-bottom:12px; display:block; margin-left:auto; margin-right:auto;">
                    <path d="M0 2h16v10H0zm1 1v8h14V3zm2 2h10v1H3zm0 3h7v1H3z"/>
                </svg>
                <p style="color:#3d5278; font-size:13px;">Belum ada pesan masuk.</p>
            </div>
        <?php else: ?>
            <div class="contact-table-wrap">
                <table class="contact-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Subjek</th>
                            <th>Pesan</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contacts as $i => $c): ?>
                        <tr>
                            <td class="td-num"><?= $i + 1 ?></td>
                            <td class="td-name"><?= esc($c['name']) ?></td>
                            <td class="td-email"><a href="mailto:<?= esc($c['email']) ?>"><?= esc($c['email']) ?></a></td>
                            <td class="td-subject"><?= esc($c['subject']) ?></td>
                            <td class="td-message"><?= esc($c['message']) ?></td>
                            <td class="td-date"><?= isset($c['created_at']) ? date('d M Y, H:i', strtotime($c['created_at'])) : '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    </div>

</div>

<?= $this->endSection() ?>