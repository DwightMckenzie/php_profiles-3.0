<?php

  /**
   * all useable session fucntions in a single class
   * to help organize 
   * 
   */
  class Session {
    // public $conn, $sqlData;
    
    /**
     * start a session if non active
     *
     */
    public static function startSession() {
      if (session_status() === PHP_SESSION_NONE) {
        session_start();
      }
    }


    /**
     * check session echo result 
     *
     * @return string = disabled, false, true
     */
    public static function sessionStatus() {

      $status = session_status();

      if ($status === PHP_SESSION_NONE) {
        // echo "No active session.\n";
        return 'false';
      } else {
        return 'true';
      }


      // 
      // if ($status === PHP_SESSION_DISABLED) {
      //   // echo "Sessions are disabled.\n";
      //   return 'false';
      // } elseif ($status === PHP_SESSION_NONE) {
      //   // echo "No active session.\n";
      //   return 'false';
      // } else {
      //   // echo "Active session found.\n";
      //   return 'true';
      // }

    }



    /**
     * set a session variable
     * 
     * @param string $key = session label
     * @param string $value = session value
     * 
     */
    public static function set($key, $value) {
      $_SESSION[$key] = $value;
    }


    /**
     * get a session variable
     * 
     * @param string $key = session label
     * 
     */
    public static function get($key) {
      return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
    }


    /**
     * see if user is logged in
     * 
     * @param bool $value = pass true or false
     * 
     */
    public static function userLoggedIn($value) {
      if(!isset($value)) {
        header("Location: login.php");
        exit();
      }
      
      return $value;

    }


    /** ???
     * Check if a session variable exists
     * 
     * @param string #key = username
     * 
     */
    public static function has($key) {
      return isset($_SESSION[$key]);
    }


    /** ???
     * Remove a session variables
     * 
     * @param string $key = current session
     * 
     * if $this->has string username 
     *  
     */
    public static function remove($key) {
      if ($self::has($key)) {
        unset($_SESSION[$key]);
      }
    }


    /**
     * destroy a whole session
     * 
     */
    public static function destroySession() {
      // if (session_status() === PHP_SESSION_ACTIVE) {

        // step 1
        session_unset(); 


        // step 2
        // If session uses cookies, remove the session cookie from the browser
        if (ini_get("session.use_cookies")) {
          $params = session_get_cookie_params();
          // Set cookie expiration in the past to delete it
          setcookie(
            session_name(),     // Cookie name
            '',                 // Empty value
            time() - 42000,     // Expire in the past
            $params["path"],    // Path
            $params["domain"],  // Domain
            $params["secure"],  // Secure flag
            $params["httponly"] // HttpOnly flag
          );
        }


        // echo '<script>
        // // Clear browser session storage
        // sessionStorage.clear();
        // console.log("Session storage cleared.");
        // </script>';

        // // exit();
        // }

        // echo '<script>
        //     sessionStorage.clear();
        //     localStorage.clear();
        //     window.location.href = "index.php";
        //   </script>';
        // exit;


        // Step 3
        session_destroy();


        // Step 4
        // header("Location: confirmation.php?action=account-logout");
        header("Location: confirmation.php?action=logout");

    }

  }


  // Examples of usage: ====================
  // Create new Object = Start, session
  // $session = new Session();
  // $session->startSession();

  // Set session variables = pass key, value
  // $session->set('username', 'JohnDoe');
  // $session->set('role', 'admin');

  // Retrieve session variables = Render to page
  // echo 'Username: ' . $session->get('username') . '<br>';
  // echo 'Role: ' . $session->get('role') . '<br>';

  // Remove a session variable
  // $session->remove('role');

  // Destroy the session
  // $session->destroySession();
?>