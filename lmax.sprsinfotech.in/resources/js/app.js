// app.js

import './bootstrap';
// Import jQuery
import $ from 'jquery';
window.$ = window.jQuery = $;

// Import Select2
/* import 'select2/dist/js/select2.full.min.js';
import 'select2/dist/css/select2.min.css';

// Init Select2
$(document).ready(function () {
    $('#genres, #countries, #actors, #directors, .subtitle-language').select2({
        width: '100%',
        placeholder: function () {
            return $(this).data('placeholder') || 'Select an option';
        },
        allowClear: true
    });
});
 */

// Import jQuery
/* import $ from 'jquery';
window.$ = window.jQuery = $;

// Import Select2 (if using via npm)
import 'select2';
import 'select2/dist/css/select2.min.css';

// Import TinyMCE if needed
// import tinymce from 'tinymce';

// Your custom JS can now use $ and select2
$(document).ready(function () {
    $('#genres, #countries, #actors, #directors, .subtitle-language').select2({
        width: '100%',
        placeholder: function () { return $(this).data('placeholder'); },
        allowClear: true
    });
});
 */