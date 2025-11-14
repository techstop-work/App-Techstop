<?php

return [
    'asset_url' => null,
    'app_url' => null,
    'middleware_group' => 'web',
    'manifest_path' => null,
    'back_button_cache' => false,
    'render_on_redirect' => false,
    'legacy_model_binding' => false,
    'inject_assets' => true,
    'navigate' => [
        'show_progress_bar' => true,
        'progress_bar_color' => '#2299dd',
    ],
    'inject_morph_markers' => true,
    'pagination_theme' => 'tailwind',
    'temporary_file_upload' => [
        'disk' => null,
        'rules' => null,
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        'max_upload_time' => 5,
    ],
    'feature_policy' => [
        'enable_lazy_loading' => true,
        'enable_spawning_browser_tests' => true,
    ],
    'minify' => env('APP_ENV') === 'production',
];