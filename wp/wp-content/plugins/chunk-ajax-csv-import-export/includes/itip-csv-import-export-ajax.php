<?php
if ( ! defined('ABSPATH') ) exit;

if ( ! class_exists('Itip_CSV_Ajax') ) :

    class Itip_CSV_Ajax {

        public function __construct() {

            add_action('wp_ajax_itip_csv_import',[$this, 'import']);
            add_action('wp_ajax_itip_csv_export',[$this, 'export']);
            add_action('wp_ajax_itip_csv_download',[$this, 'download']);
        }

        public function import() {

            check_ajax_referer('itip_csv_nonce','nonce');

            $importer = new Itip_CSV_Importer();

            // first request - file download
            if ( isset( $_FILES['file'] ) ) {

                $file_path = $importer->handle_upload( $_FILES['file'] );

                if ( ! file_exists( $file_path ) )
                    wp_send_json_error( $file_path );

                $total = $importer->count_rows( $file_path );

                set_transient('itip_csv_import_state', [
                    'file' => $file_path,
                    'offset' => 0,
                    'total' => $total
                ], 3600);

                wp_send_json_success([
                    'total' => $total
                ]);
            }

            // next chunks
            $state = get_transient('itip_csv_import_state');

            if ( ! $state )
                wp_send_json_error('Import state not found');

            $result = $importer->process(
                $state['file'],
                intval( $_POST['offset'] )
            );

            wp_send_json_success( $result );
        }

        public function export() {

            check_ajax_referer('itip_csv_nonce','nonce');

            $exporter = new Itip_CSV_Exporter();
            $offset = intval( $_POST['offset'] );

            $processed = $exporter->process( $offset );

            set_transient('itip_csv_export_file', $exporter->get_file(),3600);

            wp_send_json_success([
                'processed' => $processed,
                'done' => ($processed < 2)
            ]);
            // if done true - data has been finished
        }

        public function download() {

            check_ajax_referer('itip_csv_nonce','nonce');

            $file = get_transient('itip_csv_export_file');

            if ( ! $file || ! file_exists( $file ) )
                wp_die('File not found');

            header('Content-Type:text/csv');
            header('Content-Disposition:attachment; filename='.basename( $file ) );
            readfile( $file );
            exit;
        }
    }


endif;
