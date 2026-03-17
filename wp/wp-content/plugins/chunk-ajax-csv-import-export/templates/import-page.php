<?php if ( ! defined('ABSPATH') ) exit; ?>
<div class="wrap">
    <h1>CSV Import</h1>

    <input type="file" id="csv-file" accept=".csv" />
    <button id="start-import" class="button button-primary">
        Start Import
    </button>

    <div id="progressbar" style="margin-top: 20px;"></div>
    <div id="import-message" style="margin-top: 15px;"></div>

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
</div>
