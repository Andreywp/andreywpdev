<?php
if ( ! defined('ABSPATH') ) exit;

if ( ! class_exists('Itip_CSV_Import_Export_Main') ) :
    class Itip_CSV_Import_Export_Main {

        public static function init() {

            require_once ITIP_CSV_IMPORT_EXPORT_PATH . 'includes/itip-csv-import-export-admin.php';
            require_once ITIP_CSV_IMPORT_EXPORT_PATH . 'includes/itip-csv-import-export-importer.php';
            require_once ITIP_CSV_IMPORT_EXPORT_PATH . 'includes/itip-csv-import-export-exporter.php';
            require_once ITIP_CSV_IMPORT_EXPORT_PATH . 'includes/itip-csv-import-export-ajax.php';

            new Itip_CSV_Admin();
            new Itip_CSV_Ajax();
        }

    }

endif;

