<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Koneksi database
    |--------------------------------------------------------------------------
    | Set ke null untuk memakai koneksi default aplikasi. Isi dengan nama
    | koneksi bila tabel role/permission berada di database terpisah.
    */
    'connection' => env('MOE_ACCESS_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Guard default
    |--------------------------------------------------------------------------
    | Role & permission di-scope per guard (mendukung multi-portal web/api).
    | Nilai ini dipakai bila guard tidak disebut eksplisit saat membuat atau
    | memeriksa role/permission.
    */
    'default_guard' => env('MOE_ACCESS_GUARD', 'web'),

    /*
    |--------------------------------------------------------------------------
    | Model
    |--------------------------------------------------------------------------
    | Implementasi model Role & Permission. Boleh di-override dengan subclass
    | aplikasi selama mengimplementasikan kontrak masing-masing.
    */
    'models' => [
        'role' => \Moe\Access\Models\Role::class,
        'permission' => \Moe\Access\Models\Permission::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Super admin
    |--------------------------------------------------------------------------
    | Bila diisi nama role (mis. 'super-admin'), pemilik role tersebut lolos
    | SEMUA pemeriksaan permission tanpa perlu permission eksplisit. Set null
    | untuk menonaktifkan perilaku bypass.
    */
    'super_admin_role' => env('MOE_ACCESS_SUPER_ADMIN'),

    /*
    |--------------------------------------------------------------------------
    | Integrasi Gate
    |--------------------------------------------------------------------------
    | Bila true, setiap permission otomatis dapat diperiksa lewat Gate bawaan
    | Laravel: $user->can('posts.edit'), @can('posts.edit'), dan Policy.
    */
    'register_gate' => (bool) env('MOE_ACCESS_REGISTER_GATE', true),

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    | Peta permission di-cache agar pemeriksaan tidak memukul database setiap
    | request. Cache otomatis di-flush saat role/permission berubah.
    */
    'cache' => [
        'enabled' => (bool) env('MOE_ACCESS_CACHE', true),
        'key' => env('MOE_ACCESS_CACHE_KEY', 'moe.access.permissions'),
        'ttl_seconds' => (int) env('MOE_ACCESS_CACHE_TTL', 60 * 60 * 24),
        'store' => env('MOE_ACCESS_CACHE_STORE'),
    ],

];
