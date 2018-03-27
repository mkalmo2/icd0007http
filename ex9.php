<?php

require_once 'lib/tpl.php';

$cmd = param('cmd') ? param('cmd') : 'form';

$data = [];

if ($cmd === 'form') {
    $data['$path'] = 'tpl/form.html';
} else {
    throw new Exception('invalid command');
}

print render_template('tpl/main.html', $data);




function param($key) {
    if (isset($_GET[$key])) {
        return $_GET[$key];
    } else if (isset($_POST[$key])) {
        return $_POST[$key];
    } else {
        return '';
    }
}

