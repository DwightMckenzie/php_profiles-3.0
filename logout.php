<?php
  /**
   * end the current user session
   */
  require_once "classes/Session.php";

  Session::startSession();

  Session::destroySession();
  
?>
