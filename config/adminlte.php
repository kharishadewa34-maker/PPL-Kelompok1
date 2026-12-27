<?php

return [
    'title' => 'SIM Kos',
    'demo' => false,
    'logo' => 'SIM Kos',
    'logo_img' => false,
    'sidebar_docs_url' => null,
    'color_mode_toggle' => false,
    'sidebar_theme' => 'light',
    'footer_left' => 'Sistem Informasi Manajemen Kos',
    'footer_right' => '',
    'menu' => [
        ['text' => 'Dashboard', 'route' => 'dashboard', 'active' => ['admin', 'penghuni'], 'icon' => 'bi bi-speedometer2'],
        ['text' => 'Kamar', 'route' => 'admin.rooms.index', 'active' => ['admin/kamar', 'admin/kamar/*'], 'icon' => 'bi bi-door-open', 'can' => 'view-role-menu', 'can_params' => ['admin']],
        ['text' => 'Data Penghuni', 'route' => 'admin.tenants.index', 'active' => ['admin/penghuni', 'admin/penghuni/*'], 'icon' => 'bi bi-people', 'can' => 'view-role-menu', 'can_params' => ['admin']],
        ['text' => 'Fasilitas', 'route' => 'admin.facilities.index', 'active' => ['admin/fasilitas', 'admin/fasilitas/*'], 'icon' => 'bi bi-building', 'can' => 'view-role-menu', 'can_params' => ['admin']],
        ['text' => 'Tagihan Bulanan', 'route' => 'admin.bills.index', 'active' => ['admin/tagihan'], 'icon' => 'bi bi-receipt', 'can' => 'view-role-menu', 'can_params' => ['admin']],
        ['text' => 'Verifikasi Pembayaran', 'route' => 'admin.payments.index', 'icon' => 'bi bi-credit-card', 'can' => 'view-role-menu', 'can_params' => ['admin']],
        ['text' => 'Keluhan', 'route' => 'admin.complaints.index', 'active' => ['admin/keluhan', 'admin/keluhan/*'], 'icon' => 'bi bi-chat-left-text', 'can' => 'view-role-menu', 'can_params' => ['admin']],
        ['text' => 'Laporan Kos', 'route' => 'admin.reports.index', 'icon' => 'bi bi-bar-chart', 'can' => 'view-role-menu', 'can_params' => ['admin']],
        ['text' => 'Tagihan Saya', 'route' => 'penghuni.bills.index', 'active' => ['penghuni/tagihan'], 'icon' => 'bi bi-receipt', 'can' => 'view-role-menu', 'can_params' => ['penghuni']],
        ['text' => 'Pembayaran Saya', 'route' => 'penghuni.payments.index', 'icon' => 'bi bi-credit-card', 'can' => 'view-role-menu', 'can_params' => ['penghuni']],
        ['text' => 'Keluhan Saya', 'route' => 'penghuni.complaints.index', 'active' => ['penghuni/keluhan', 'penghuni/keluhan/*'], 'icon' => 'bi bi-chat-left-text', 'can' => 'view-role-menu', 'can_params' => ['penghuni']],
    ],
];
