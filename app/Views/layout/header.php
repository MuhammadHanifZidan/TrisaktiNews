<?php $session = session(); ?>

<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">

                    <!-- LOGO -->
                    <a href="<?= base_url('/') ?>" class="logo d-flex align-items-center">
                        <img src="<?= base_url('assets/images/logo.png') ?>"
                             alt="logo"
                             style="height: 40px; margin-right: 10px;">
                        <span>Trisakti</span>
                    </a>

                    <!-- MENU -->
                    <ul class="nav">
                        <li>
                            <a href="<?= base_url() ?>"
                               class="<?= (uri_string() === '' || uri_string() === '/') ? 'active' : '' ?>">
                                Home
                            </a>
                        </li>
                        <li>
    <a href="<?= base_url('news/all') ?>"
       class="<?= uri_string() === 'news/all' ? 'active' : '' ?>">
        News
    </a>
</li>
                        <li>
                            <a href="<?= base_url('about') ?>"
                               class="<?= str_starts_with(uri_string(), 'about') ? 'active' : '' ?>">
                                About
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('/#contact') ?>"
                               class="<?= str_starts_with(uri_string(), 'contact') ? 'active' : '' ?>">
                                Contact
                            </a>
                        </li>

                        <?php if ($session->get('logged_in')): ?>
                            <!-- USER SUDAH LOGIN -->
                            <li class="has-sub">
                                <a href="javascript:void(0)">
                                    <?= esc($session->get('name')) ?>
                                </a>
                                <ul class="sub-menu">
                                    <li>
                                        <a href="<?= base_url('profile') ?>"
                                           class="<?= str_starts_with(uri_string(), 'profile') ? 'active' : '' ?>">
                                            Profile
                                        </a>
                                    </li>
                                    <li><a href="<?= base_url('logout') ?>">Logout</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <!-- BELUM LOGIN -->
                            <li>
                                <a href="<?= base_url('login') ?>"
                                   class="<?= str_starts_with(uri_string(), 'login') ? 'active' : '' ?>">
                                    Login
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>

                </nav>
            </div>
        </div>
    </div>
</header>