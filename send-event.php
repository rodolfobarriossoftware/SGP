<?php
require 'vendor/autoload.php';

$options = array(
    'cluster' => 'us2',  // Asegúrate de que el cluster sea el correcto
    'useTLS' => true
);

$pusher = new Pusher\Pusher(
    '7a531cbaf07da80a512d',  // Tu clave de app
    '65858b6bbc65f4fcd9b0',  // Tu clave secreta
    'us2',                    // Tu id de app
    $options
);

$data['message'] = 'Hello World!';
$pusher->trigger('my-channel', 'my-event', $data);
?>
