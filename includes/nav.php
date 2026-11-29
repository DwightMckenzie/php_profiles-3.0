<?php

  require_once "classes/Session.php";

  // Session::startSession();

  // check session status 
  $status = Session::sessionStatus();

  // var_dump( $sessionStatus );
  
  // $toggleLogout = $sessionStatus == false ? 'style="display:none;"' : 'style="display:none;';
  $toggleLogin = $status == 'false' ? 'block' : 'none';
  $toggleLogout = $status == 'false' ? 'none' : 'block';
  
  // var_dump($toggleLogout);

?>

  <div class="container">

    <nav class="navbar navbar-default navbar-right">
      <div class="container">
        <ul class="nav navbar-nav">
          <li><a href="#">Link <span class="sr-only">(current)</span></a></li>
          <!-- <li><a href="register.php" target="_self">Register</a></li> -->
          <li style="display:<?php echo $toggleLogin; ?>;">
            <a href="login.php" target="_self">Login</a>
          </li>
          <li style="display:<?php echo $toggleLogout; ?>;">
            <a href="logout.php">Log Out</a>
          </li>
        </ul>
      </div>
    </nav>

  </div><!-- end .container -->