<?php
/**
 * Copy to config.php and adjust. Never commit config.php.
 */
return array(
    'db' => array(
        'host'    => '127.0.0.1',
        'name'    => 'webpanel',
        'user'    => 'webpanel',
        'pass'    => 'change-me',
        'charset' => 'utf8',
    ),
    'secret'   => '32+ random chars used to sign the session',
    'base_url' => 'http://localhost/webpanel',
    'debug'    => true,
);
