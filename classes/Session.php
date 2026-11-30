<?php

/**
 * Session helper class: all session functions in one place.
 *
 * Usage notes:
 * - Call Session::startSession() once near the top of each page, or let
 *   set()/get() start it automatically.
 * - Verify the user's password BEFORE calling Session::login().
 */
class Session {

    /** Inactivity limit in seconds (30 minutes). */
    private const TIMEOUT_SECONDS = 1800;

    /**
     * Start a session if one is not already active.
     * Sets secure cookie parameters before session_start().
     *
     * @param array $options  Optional overrides for session_set_cookie_params()
     */
    public static function startSession(array $options = []) {
        if (session_status() === PHP_SESSION_NONE) {
            $cookie = array_merge([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
            ], $options);

            session_name('profiles_sess'); // help seperate sessions
            
            session_set_cookie_params($cookie);
            session_start();
        }
    }

    /**
     * Check whether a session is currently active.
     *
     * @return bool
     */
    public static function sessionStatus() {
        return session_status() === PHP_SESSION_ACTIVE;
    }

    /**
     * Set a session variable.
     *
     * @param string $key
     * @param mixed  $value
     */
    public static function set($key, $value) {
        self::startSession();
        $_SESSION[$key] = $value;
    }

    /**
     * Get a session variable.
     *
     * @param string $key
     * @return mixed|null
     */
    public static function get($key) {
        self::startSession();
        return $_SESSION[$key] ?? null;
    }

    /**
     * Check whether a session variable exists.
     *
     * @param string $key
     * @return bool
     */
    public static function has($key) {
        self::startSession();
        return isset($_SESSION[$key]);
    }

    /**
     * Remove a session variable.
     *
     * @param string $key
     */
    public static function remove($key) {
        self::startSession();
        unset($_SESSION[$key]);
    }

    /**
     * Log a user in. Regenerates the session ID to prevent session fixation.
     *
     * @param int|string $userId
     * @param string     $role   e.g. 'user', 'admin'
     */
    public static function login($userId, $role = 'user') {
        self::startSession();
        session_regenerate_id(true);

        $_SESSION = [];
        $_SESSION['logged_in']     = true;
        $_SESSION['user_id']       = $userId;
        $_SESSION['role']          = $role;
        $_SESSION['login_time']    = time();
        $_SESSION['last_activity'] = time();
        $_SESSION['csrf_token']    = bin2hex(random_bytes(32));
    }

    /**
     * Change the current user's role. Regenerates the session ID.
     *
     * @param string $role
     */
    public static function setRole($role) {
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['role'] = $role;
    }

    /**
     * Check whether the user is logged in and not timed out.
     * Updates last_activity on each successful check.
     *
     * @return bool
     */
    public static function isLoggedIn() {
        self::startSession();

        if (empty($_SESSION['logged_in'])) {
            return false;
        }

        $last = $_SESSION['last_activity'] ?? 0;
        if (time() - $last > self::TIMEOUT_SECONDS) {
            self::endSession();
            return false;
        }

        $_SESSION['last_activity'] = time();
        return true;
    }

    /**
     * Redirect to the login page if the user is not logged in.
     *
     * @param string $loginPage
     */
    // public static function requireLogin($loginPage = 'login.php') {
    public static function requireLogin($loginPage = 'confirmation.php?action=must-login') {
        if (!self::isLoggedIn()) {
            self::redirect($loginPage);
        }
    }

    /**
     * Require the user to have one of the given roles.
     * Redirects to login if not logged in, or to $forbiddenPage if the role does not match.
     *
     * @param string|array $roles
     * @param string       $forbiddenPage
     */
    // public static function requireRole($roles, $forbiddenPage = 'forbidden.php') {
    public static function requireRole($roles, $forbiddenPage = 'confirmation.php?action=forbidden') {
        self::requireLogin();

        if (!in_array(self::get('role'), (array) $roles, true)) {
            self::redirect($forbiddenPage);
        }
    }

    /**
     * Return the CSRF token for the current session, creating it if needed.
     * Include it as a hidden field in every form.
     *
     * @return string
     */
    public static function csrfToken() {
        self::startSession();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Verify a submitted CSRF token.
     *
     * @param string|null $token
     * @return bool
     */
    public static function verifyCsrf($token) {
        $stored = self::get('csrf_token');

        if (empty($stored) || empty($token)) {
            return false;
        }
        
        return hash_equals($stored, $token);
    }

    /**
     * Store a one-time message that survives a redirect.
     *
     * @param string $key      e.g. 'success', 'error'
     * @param string $message
     */
    public static function flash($key, $message) {
        self::startSession();
        $_SESSION['flash'][$key] = $message;
    }

    /**
     * Read and clear a flash message.
     *
     * @param string $key
     * @return string|null
     */
    public static function getFlash($key) {
        self::startSession();

        if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }

    /**
     * End the session on the server without touching the browser cookie
     * or redirecting. Used internally for timeouts.
     */
    private static function endSession() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }
    }

    /**
     * Log out: clear server data, delete the session cookie, and redirect.
     *
     * @param string $redirect
     */
    public static function destroySession($redirect = 'confirmation.php?action=logout') {
        self::startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires'  => time() - 42000,
                    'path'     => $params['path'],
                    'domain'   => $params['domain'],
                    'secure'   => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();
        self::redirect($redirect);
    }

    /**
     * Redirect and stop execution.
     *
     * @param string $url
     */
    private static function redirect($url) {
        header("Location: $url");
        exit;
    }

}

/*
 * Examples ============================================
 *
 * Login page (after verifying the password):
 *   Session::login($user['id'], $user['role']);
 *   header("Location: dashboard.php");
 *   exit;
 *
 * Protected page:
 *   Session::requireLogin();
 *
 * Admin-only page:
 *   Session::requireRole('admin');
 *
 * Form with CSRF protection:
 *   <input type="hidden" name="csrf" value="<?= Session::csrfToken() ?>">
 *   // On submit:
 *   if (!Session::verifyCsrf($_POST['csrf'] ?? null)) { die('Invalid request'); }
 *
 * Flash message across a redirect:
 *   Session::flash('success', 'Profile saved!');
 *   header("Location: profile.php");
 *   // On profile.php:
 *   echo Session::getFlash('success');
 *
 * Logout:
 *   Session::destroySession();
 */
?>