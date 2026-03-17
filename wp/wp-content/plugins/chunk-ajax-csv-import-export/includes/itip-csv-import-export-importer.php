<?php
if ( ! defined('ABSPATH') ) exit;

if ( ! class_exists('Itip_CSV_Importer') ) :
    class Itip_CSV_Importer {

        private $chunk = 2; // strings qty to read from file
        private $upload_dir;

        public function __construct() {

            $upload = wp_upload_dir();
            $this->upload_dir = trailingslashit( $upload['basedir'] ) . 'itip-csv-imports/';

            if ( ! file_exists($this->upload_dir) ) {
                wp_mkdir_p($this->upload_dir);
            }
        }

        public function handle_upload( $file ) {

            if ( ! $file || $file['error'] !== 0 )
                return 'File upload error';

//            $content = file_get_contents( $file['tmp_name'] );
//
//            if ( ! mb_check_encoding($content, 'UTF-8') )
//                return 'File must be UTF-8';

            $filename = sanitize_file_name('import-' . time() . '.csv');
            $destination = $this->upload_dir . $filename;

            if ( ! move_uploaded_file($file['tmp_name'], $destination) )
                return 'Cannot move uploaded file';

            $handle = fopen( $destination, 'r' );
            $headers = fgetcsv($handle);
            fclose( $handle );

            if ( $headers !== ['title', 'slug', 'content'] )
                return 'Invalid headers';

            return $destination;
        }

        public function process( $file, $offset ) {

            if ( ! file_exists( $file ) )
                return ['processed' => 0, 'done' => true];

            $handle = fopen( $file, 'r' );

            if ( ! $handle )
                return ['processed' => 0, 'done' => true];

            // Skip headers first line
            fgetcsv( $handle );

            $current_line = 0;
            $processed = 0;

            while ( ( $row = fgetcsv( $handle ) ) !== false ) {

                if ( $current_line < $offset ) {
                    $current_line++;
                    continue;
                }

                if ( $processed >= $this->chunk ) break;

                if ( count( $row ) !== 3 ) {
                    $current_line++;
                    continue;
                }

                $title = sanitize_text_field( $row[0] );
                $slug = sanitize_title( $row[1] );
                $content = wp_kses_post( $row[2] );

                $existing = get_page_by_path($slug, OBJECT, 'post');

                $data = [
                    'post_title' => $title,
                    'post_name' => $slug,
                    'post_content' => $content,
                    'post_status' => 'publish',
                    'post_type' => 'post'
                ];

                if ( $existing ) {
                    $data['ID'] = $existing->ID;
                    wp_update_post( $data );
                } else {
                    wp_insert_post( $data );
                }

                $processed++;
                $current_line++;
            }

            $done = feof( $handle );
            fclose( $handle );

            return [
                'processed' => $processed,
                'done' => $done
            ];
        }

        public function count_rows( $file ) {

            $count = 0;
            $handle = fopen( $file, 'r' );

            fgetcsv( $handle ); // skip headers

            while ( fgetcsv( $handle ) !== false ) {
                $count++;
            }

            fclose( $handle );

            return $count;
        }
    }

endif;
