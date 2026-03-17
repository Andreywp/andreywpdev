<?php
if ( ! defined('ABSPATH') ) exit;

if ( ! class_exists('Itip_CSV_Exporter') ) :

    class Itip_CSV_Exporter {

        private $chunk = 2;
        private $file;

        public function __construct() {

            $upload = wp_upload_dir();
            $dir = trailingslashit($upload['basedir']) . 'itip-csv-exports/';

            if ( ! file_exists( $dir ) ) {
                wp_mkdir_p( $dir );
            }

            // try use existing export file
            $existing = get_transient('itip_csv_export_file');

            if ( $existing && file_exists( $existing ) ) {

                $this->file = $existing;

            } else {

                $this->file = $dir . sanitize_file_name('exports-' . date('Y-m-d-H-i-s') . '.csv');

            }
        }

        public function get_file()
        {
            return $this->file;
        }

        public function process( $offset = 0 )
        {

            // write - first call   append - next calls
            $handle_mode = $offset === 0 ? 'w' : 'a';

            $handle = fopen( $this->file, $handle_mode );

            if ( ! $handle ) {
                return 0;
            }

            // write header first time
            if ( $offset === 0 ) {

                fputcsv( $handle, ['title','slug','content'] );

            }

            $posts = get_posts([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => $this->chunk,
                'offset'         => $offset,
                'orderby'        => 'ID',
                'order'          => 'ASC'
            ]);

            if ( empty( $posts ) ) {

                fclose( $handle );
                return 0;

            }

            foreach ( $posts as $post ) {

                fputcsv( $handle, [
                    $post->post_title,
                    $post->post_name,
                    $post->post_content
                ]);

            }

            fclose( $handle );

            return count( $posts );
        }

    }

endif;