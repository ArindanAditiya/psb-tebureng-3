<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Livewire v4 Component Locations & Namespaces
    |--------------------------------------------------------------------------
    */
    'component_locations' => [
        resource_path('views/components'),
        resource_path('views/livewire'),
    ],

    'component_namespaces' => [
        'layouts' => resource_path('views/components/layouts'),
        'pages' => resource_path('views/livewire'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Component Layout & Placeholder (Livewire v4)
    |--------------------------------------------------------------------------
    */
    'component_layout' => 'layouts::app',

    'component_placeholder' => null,

    /*
    |--------------------------------------------------------------------------
    | Smart Wire Keys & Make Command Style (Livewire v4)
    |--------------------------------------------------------------------------
    */
    'smart_wire_keys' => true,

    'make_command' => [
        'type' => 'class',
    ],

    /*
    |--------------------------------------------------------------------------
    | Temporary File Uploads (WithFileUploads / FilePond)
    |--------------------------------------------------------------------------
    */
    'temporary_file_upload' => [
        'disk' => null,
        'rules' => ['image', 'max:4096'],
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],

    'navigate' => [
        'show_progress_bar' => true,
        'progress_bar_color' => '#C4A462',
    ],

];
