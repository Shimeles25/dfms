<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    */

    'title' => 'DFMS',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    */

    'logo' => '<b>DFMS</b>',
    'logo_img' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Admin Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    */

    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'AdminLTE Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    */

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true, // Changed to true for a better user experience
    'layout_fixed_navbar' => true,  // Changed to true for a better user experience
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    */

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container-fluid', // Changed to fluid for full width

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    */

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    */

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items (Customized for Functionality)
    |--------------------------------------------------------------------------
    |
    | THIS IS THE SECTION WITH YOUR FUNCTIONAL MENU CONFIGURATION
    |
    */
    'menu' => [
        // Navbar items (keep these at the top):
        [
            'type' => 'navbar-search',
            'text' => 'search',
            'topnav_right' => true,
        ],
        [
            'type' => 'fullscreen-widget',
            'topnav_right' => true,
        ],

        // Sidebar items:
        [
            'type' => 'sidebar-menu-search',
            'text' => 'search',
        ],

        ['header' => 'MAIN NAVIGATION'],

        // 1. Dashboard Link (Simple Link)
        [
            'text' => 'Dashboard',
            'url'  => 'home',
            'icon' => 'fas fa-fw fa-tachometer-alt',
            'active' => ['home', 'regex:@^/$@'],
        ],

        // 2. User Management Submenu (FIXED 'active' tags for children)
        [
            'text'    => 'User Management',
            'icon'    => 'fas fa-fw fa-users',
            // PARENT FIX: Use a wildcard covering only user and role management
            'active'  => ['admin/users*', 'admin/roles*'],
            'submenu' => [
                [
                    'text' => 'Register User',
                    'url'  => 'admin/users/create',
                    'icon' => 'fas fa-user-plus',
                    'active' => ['admin/users/create'], // Only active for the create page
                ],
                [
                    'text' => 'Users List',
                    'url'  => 'admin/users',
                    'icon' => 'fas fa-users-cog',
                    'active' => ['admin/users'], // Only active for the index page
                ],
                [
                    'text' => 'User Roles',
                    'url'  => 'admin/roles',
                    'icon' => 'fas fa-user-tag',
                    'active' => ['admin/roles'], // Only active for the roles page
                ],
            ],
        ],

        // 3. Drivers Management Submenu (URLs and 'active' tags FIXED)
        [
            'text' => 'Drivers Management',
            'icon' => 'fas fa-fw fa-id-card', // Changed icon for better representation
            // PARENT FIX: Use a wildcard covering only driver-related routes
            'active' => ['admin/drivers*'],
            'submenu' => [
                [
                    'text' => 'Add Driver',
                    'url'  => 'admin/drivers/create', // Corrected URL
                    'icon' => 'fas fa-user-plus',
                    'active' => ['admin/drivers/create'], // Corrected active URL
                ],
                [
                    'text' => 'Manage Drivers',
                    'url'  => 'admin/drivers', // Corrected URL
                    'icon' => 'fas fa-list-alt', // Changed icon
                    'active' => ['admin/drivers'], // Corrected active URL
                ],
            ],
        ],

        // config/adminlte.php - snippet for 'menu' array

// 4. Vehicle Management Submenu (ADD NEW SUBMENU)
        [
            'text'    => 'Vehicle Management',
            'icon'    => 'fas fa-fw fa-car',
            'active'  => ['admin/vehicles*', 'admin/models*'], // 🌟 UPDATE: Add 'admin/models*' to keep parent active
            'submenu' => [
                [
                    'text' => 'Add Vehicle',
                    'url'  => 'admin/vehicles/create',
                    'icon' => 'fas fa-plus',
                    'active' => ['admin/vehicles/create'],
                ],
                [
                    'text' => 'Manage Vehicles',
                    'url'  => 'admin/vehicles',
                    'icon' => 'fas fa-tools',
                    'active' => ['admin/vehicles'],
                ],

                // 🌟 NEW SUBMENU ITEM: Car Models
                [
                    'text'    => 'Vehicle Models',
                    'icon'    => 'fas fa-car-side', // Example icon for models
                    'active'  => ['admin/VehicleModels*'],
                    'submenu' => [
                        [
                            'text' => 'Add Vehicle Model',
                            'url'  => 'admin/VehicleModels/create',
                            'icon' => 'fas fa-plus-circle',
                        ],
                        [
                            'text' => 'View Vehicle Models',
                            'url'  => 'admin/VehicleModels',
                            'icon' => 'fas fa-list',
                        ],
                    ],
                ],
            ],
        ],

        // 5. Simple Pages Example
        [
            'text' => 'Products',
            'url' => 'admin/products',
            'icon' => 'fas fa-fw fa-box',
            'active' => ['admin/products*'],
        ],

        ['header' => 'ACCOUNT SETTINGS'],
        [
            'text' => 'Profile',
            'url' => 'admin/settings/profile',
            'icon' => 'fas fa-fw fa-user-cog',
        ],
        [
            'text' => 'Change Password',
            'url' => 'admin/settings/password',
            'icon' => 'fas fa-fw fa-lock',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    */

    'plugins' => [
        'Datatables' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    */

    'livewire' => false,
];
