<?php
/*
Plugin Name: ITIP CSV Post Import Export
Description: Import and Export posts via CSV using AJAX chunks.
Version: 1.0
Author: Andrey
*/

if ( ! defined('ABSPATH') ) exit;

define('ITIP_CSV_IMPORT_EXPORT_PATH', plugin_dir_path(__FILE__));
define('ITIP_CSV_IMPORT_EXPORT_URL', plugin_dir_url(__FILE__));

require_once ITIP_CSV_IMPORT_EXPORT_PATH . 'includes/itip-csv-import-export-main.php';

Itip_CSV_Import_Export_Main::init();
