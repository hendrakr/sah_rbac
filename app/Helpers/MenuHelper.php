<?php

namespace App\Helpers;

class MenuHelper
{
    public static function sidebar()
    {
        $u = auth()->user();

        return [

            [
                'title' => 'Dashboard',
                'icon'  => 'mdi mdi-view-dashboard-outline',
                'route' => 'backend.dashboard',
                'show'  => true,
                'children' => []
            ],

            // ==================================
            // DATA MASTER (Admin Only)
            // ==================================
            [
                'title' => 'Data Master',
                'icon'  => 'mdi mdi-database-cog',
                'show'  => (
                    $u->can('user.view') || 
                    $u->can('role.view') || 
                    $u->can('permission.view')
                ),
                'children' => [
                    [
                        'title' => 'Pengguna',
                        'route' => 'backend.users.index',
                        'show'  => $u->can('user.view'),
                    ],
                    [
                        'title' => 'Role',
                        'route' => 'backend.roles.index',
                        'show'  => $u->can('role.view'),
                    ],
                    [
                        'title' => 'Permission',
                        'route' => 'backend.permissions.index',
                        'show'  => $u->can('permission.view'),
                    ],
                    
                ]
            ],

            // ==================================
            // DATA PUBLIKASI (Admin Only)
            // ==================================

            // ==================================
            // DATA KATEGORI BERITA 
            // ==================================
            [
                'title' => 'Publikasi',
                'icon'  => 'mdi mdi-file',
                'show'  => (
                    $u->can('kategori_berita.view')
                ),
                'children' => [
                    [
                        'title' => 'Kategori Berita',
                        'route' => 'backend.kategori_berita.index',
                        'show'  => $u->can('kategori_berita.view'),
                    ],
                    [
                        'title' => 'Berita',
                        'route' => 'backend.berita.index',
                        'show'  => $u->can('berita.view'),
                    ],
                    [
                        'title' => 'JDIH',
                        'route' => 'backend.jdih.index',
                        'show'  => $u->can('jdih.view'),
                    ],
                ]
            ],


            // ==================================
            // DATA SPASIAL
            // ==================================
            [
                'title' => 'Data Spasial',
                'icon'  => 'mdi mdi-map',
                'route' => 'backend.data.index',
                'show'  => $u->can('data.view'),
                'children' => []
            ],

            [
                'title' => 'Metadata',
                'icon'  => 'mdi mdi-file-document',
                'route' => 'backend.metadata.index',
                'show'  => $u->can('metadata.view'),
                'children' => []
            ],

            // ==================================
            // VERIFIKASI
            // ==================================
            [
                'title' => 'Verifikasi Data',
                'icon'  => 'mdi mdi-check-decagram',
                'route' => 'backend.verify.index',
                'show'  => $u->can('data.verify') || $u->can('metadata.verify'),
                'children' => []
            ],

            // ==================================
            // VALIDASI
            // ==================================
            [
                'title' => 'Validasi Data',
                'icon'  => 'mdi mdi-clipboard-check',
                'route' => 'backend.validate.index',
                'show'  => $u->can('data.validate') || $u->can('metadata.validate'),
                'children' => []
            ],


            // ==================================
            // MONITORING
            // ==================================
            [
                'title' => 'Monitoring',
                'icon'  => 'mdi mdi-chart-line',
                'route' => 'backend.monitoring.index',
                'show'  => $u->can('data.monitor') || $u->can('metadata.monitor'),
                'children' => []
            ],
        ];
    }
}
