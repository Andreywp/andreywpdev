<?php if ( ! defined('ABSPATH') ) exit; ?>
<div class="wrap">
    <h1>CSV Export</h1>
    <input type="hidden" id="total-posts" value="<?php echo wp_count_posts()->publish; ?>">
    <button id="start-export" class="button button-primary">Start Export</button>
    <div id="progressbar" style="margin-top: 20px;"></div>
    <div id="download-area" style="margin-top: 20px;"></div>
    <style>
        #progressbar .ui-progressbar-value {
            background: orange;
            width: 400px;
            height: 20px;
        }
        #progressbar {
            width: 400px;
            height: 20px;
            border: 3px solid green;
        }
    </style>
    </style>
</div>
