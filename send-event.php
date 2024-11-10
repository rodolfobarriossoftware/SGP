<?php
require 'vendor/autoload.php';

$options = array(
    'cluster' => 'us2',
    'useTLS' => true
);
$pusher = new Pusher\Pusher(
    '552b38853a6abd38d646',
    '4ba765f8d4fb7f28daf8',
    '1893543',
    $options
);

$data['message'] = 'Hello World!';
$pusher->trigger('my-channel', 'my-event', $data);
?>