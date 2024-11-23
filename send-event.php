<?php
require 'vendor/autoload.php';

$pusher = new Pusher\Pusher(
    '7a531cbaf07da80a512d', // Key de tu aplicación
    '65858b6bbc65f4fcd9b0', // Secret de tu aplicación
    '1895566', // ID de tu aplicación
    [
        'cluster' => 'us2',
        'useTLS' => true
    ]
);

return $pusher;
