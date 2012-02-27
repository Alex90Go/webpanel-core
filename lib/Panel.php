<?php
/**
 * Module dispatcher + layout.
 */
class Panel {
    private $auth;

    public function __construct(Auth $auth) {
        $this->auth = $auth;
    }

    public function render($module) {
        $file = WEBPANEL_ROOT . '/modules/' . $module . '/index.php';
        if (!is_file($file)) {
            http_response_code(404);
            return 'module not found: ' . htmlspecialchars($module);
        }
        ob_start();
        include $file;
        $body = ob_get_clean();
        return $this->layout($module, $body);
    }

    private function layout($module, $body) {
        $u = $this->auth->user();
        return "<!doctype html><html><head><meta charset='utf-8'>"
             . "<title>webpanel</title></head><body>"
             . "<div class='top'>webpanel &mdash; {$module} "
             . "({$u->login}, <a href='?module=logout'>out</a>)</div>"
             . "<div class='content'>" . $body . "</div>"
             . "</body></html>";
    }
}
