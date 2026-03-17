<?php

if ( ! defined('ABSPATH') ) exit;

if ( ! class_exists('Itip_CSV_Admin') ) :
    class Itip_CSV_Admin {

        public function __construct() {
            add_action('admin_menu', [$this, 'menu']);
            add_action('admin_enqueue_scripts', [$this, 'scripts']);
        }

        public function menu() {

            add_menu_page(
                'CSV Import',
                'CSV Import',
                'manage_options',
                'itip-csv-import',
                [$this, 'import_page']
            );

            add_submenu_page(
                'itip-csv-import',
                'CSV Export',
                'CSV Export',
                'manage_options',
                'itip-csv-export',
                [$this, 'export_page']
            );
        }

        public function scripts($hook) {



            // if (strpos($hook, 'toplevel_page_itip-csv-import') === false) return;

            if (
                $hook !== 'toplevel_page_itip-csv-import' &&
                $hook !== 'csv-import_page_itip-csv-export'
            ) {
                return;
            }

            wp_enqueue_script('jquery');
            wp_enqueue_script('jquery-ui-progressbar');
            wp_enqueue_style('wp-jquery-ui-dialog');

//            wp_enqueue_script(
//                'itip-csv-admin-js',
//                ITIP_CSV_IMPORT_EXPORT_URL . 'assets/admin.js',
//                ['jquery','jquery-ui-progressbar'],
//                '1.0',
//                true
//            );

            // no cache
            wp_enqueue_script(
                'itip-csv-admin-js',
                ITIP_CSV_IMPORT_EXPORT_URL . 'assets/admin.js',
                ['jquery','jquery-ui-progressbar'],
                time(),
                true
            );

            wp_localize_script('itip-csv-admin-js','ItipCSVAjax',[
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('itip_csv_nonce')
            ]);
        }

        public function import_page() {
            require_once ITIP_CSV_IMPORT_EXPORT_PATH . 'templates/import-page.php';
        }

        public function export_page() {
            require_once ITIP_CSV_IMPORT_EXPORT_PATH . 'templates/export-page.php';
        }

    }

endif;