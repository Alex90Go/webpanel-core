<?php
/**
 * webpanel-core — front controller.
 * Boots the autoloader, config, session and routes the request.
 */

define('WEBPANEL_ROOT', dirname(__FILE__));

require WEBPANEL_ROOT . '/lib/Autoload.php';
require WEBPANEL_ROOT . '/config/config.php';

$session = Session::start();
$auth    = new Auth($session);

$module = isset($_GET['module']) ? $_GET['module'] : 'dashboard';
$module = preg_replace('/[^a-z0-9_]/', '', $module);

if (!$auth->isAuthenticated() && $module !== 'login') {
    $auth->redirect('login');
}

$panel = new Panel($auth);
echo $panel->render($module);
