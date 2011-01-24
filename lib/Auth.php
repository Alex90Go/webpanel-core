<?php
/**
 * Authentication: sessions + per-user salted hashes.
 * Legacy: md5(salt+pw) — kept for the 2011 rows.
 */
class Auth {
    private $session;
    private $user = null;

    public function __construct($session) {
        $this->session = $session;
        $this->user = $this->current();
    }

    public function current() {
        return isset($this->session['user_id'])
            ? User::find($this->session['user_id'])
            : null;
    }

    public function user() {
        return $this->user;
    }

    public function isAuthenticated() {
        return $this->user !== null;
    }

    public function attempt($login, $password) {
        $user = User::byLogin($login);
        if ($user && $this->verify($user, $password)) {
            $this->login($user);
            return true;
        }
        return false;
    }

    public function login($user) {
        $this->session->regenerate();
        $this->session['user_id'] = $user->id;
        $this->user = $user;
    }

    public function logout() {
        $this->session->destroy();
        $this->user = null;
    }

    public function verify($user, $password) {
        return hash_equals(
            md5($user->salt . $password),
            $user->password_hash
        );
    }

    public function redirect($module) {
        header('Location: ?module=' . urlencode($module));
        exit;
    }
}
