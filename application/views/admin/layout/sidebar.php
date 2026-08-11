<?php $active_nav = isset($active) ? $active : 'dashboard'; ?>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon-wrap">
            <i class="fa-solid fa-soap"></i>
        </div>
        <div>
            <div class="brand-name">Komans Admin</div>
            <div class="brand-sub">Laundry Backend Portal</div>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Main Navigation</div>

        <a href="<?= site_url('admin/dashboard'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'dashboard') ? 'active' : ''; ?>">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </div>
        </a>

        <a href="<?= site_url('admin/orders'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'orders') ? 'active' : ''; ?>">
                <i class="fa-solid fa-basket-shopping"></i>
                <span>Manage Orders</span>
            </div>
        </a>

        <a href="<?= site_url('admin/customers'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'customers') ? 'active' : ''; ?>">
                <i class="fa-solid fa-users"></i>
                <span>Customer Roster</span>
            </div>
        </a>

        <div class="menu-label">Catalog & Services</div>

        <a href="<?= site_url('admin/categories'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'categories') ? 'active' : ''; ?>">
                <i class="fa-solid fa-layer-group"></i>
                <span>Categories</span>
            </div>
        </a>

        <a href="<?= site_url('admin/products'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'products') ? 'active' : ''; ?>">
                <i class="fa-solid fa-shirt"></i>
                <span>Services & Pricing</span>
            </div>
        </a>

        <div class="menu-label">Promotions & Content</div>

        <a href="<?= site_url('admin/coupons'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'coupons') ? 'active' : ''; ?>">
                <i class="fa-solid fa-ticket"></i>
                <span>Discount Coupons</span>
            </div>
        </a>

        <a href="<?= site_url('admin/sliders'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'sliders') ? 'active' : ''; ?>">
                <i class="fa-solid fa-images"></i>
                <span>Home Sliders</span>
            </div>
        </a>

        <div class="menu-label">System & Settings</div>

        <a href="<?= site_url('admin/smtp'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'smtp') ? 'active' : ''; ?>">
                <i class="fa-solid fa-paper-plane"></i>
                <span>SMTP Mailer</span>
            </div>
        </a>

        <a href="<?= site_url('admin/settings'); ?>" class="nav-item">
            <div class="nav-link <?= ($active_nav === 'settings') ? 'active' : ''; ?>">
                <i class="fa-solid fa-sliders"></i>
                <span>App Settings</span>
            </div>
        </a>
    </div>

    <div class="sidebar-user">
        <img src="<?= $this->session->userdata('admin_avatar') ? $this->session->userdata('admin_avatar') : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80'; ?>" alt="Admin Avatar" class="user-avatar">
        <div class="user-info">
            <div class="user-name"><?= $this->session->userdata('admin_name') ? $this->session->userdata('admin_name') : 'Administrator'; ?></div>
            <div class="user-role">Super Admin</div>
        </div>
        <a href="<?= site_url('admin/logout'); ?>" class="btn-logout" title="Sign Out">
            <i class="fa-solid fa-right-from-bracket"></i>
        </a>
    </div>
</aside>

<div class="main-wrapper">
    <header class="top-navbar">
        <div class="page-title"><?= isset($title) ? $title : 'Dashboard'; ?></div>
        <div class="top-actions">
            <a href="<?= site_url('db_setup'); ?>" class="quick-btn" title="Re-run Database Installer" onclick="return confirm('Re-run database initialization & seed default data?');">
                <i class="fa-solid fa-database"></i> Reset / Seed DB
            </a>
            <a href="<?= site_url('api/settings'); ?>" target="_blank" class="quick-btn">
                <i class="fa-solid fa-code"></i> Live REST API
            </a>
        </div>
    </header>

    <main class="content-area">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="toast-container">
                <div class="toast-msg toast-success">
                    <i class="fa-solid fa-circle-check" style="font-size:18px;"></i>
                    <?= $this->session->flashdata('success'); ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="toast-container">
                <div class="toast-msg toast-error">
                    <i class="fa-solid fa-circle-exclamation" style="font-size:18px;"></i>
                    <?= $this->session->flashdata('error'); ?>
                </div>
            </div>
        <?php endif; ?>