<?php
  $pg_title = 'Home Page';
  $pg_class = 'home';
  $pg_desc = 'land here for the moment';
  $pg_keywords = 'login, signin, create account';


  // require_once "classes/User.php";
  require_once 'classes/Session.php';

  // Session::startSession();

  Session::isLoggedIn();





  // require_once 'includes/config.php';
  // require_once ('/login.php');
  // include ('session.php');
  // $error = "";
  
  // $user = User::userVariables($conn, Session::get('userLoggedIn'));

  // if($user) {
  //   echo 'false';
  // } else {
  //   echo 'false';

  //   header("Loaction: ../index.php");

  // }

  require_once 'includes/header.php';
  require_once 'includes/nav.php';

?>

<div class="container">
  <?php 
  
    echo Session::sessionStatus();
    
  ?> 

  <div class="page-header">
		<h1>Welcome to profiles
		<h2>Sample app showing different profile levels.</h2>
	</div>
</div><!-- end .container -->

<?php require_once 'includes/footer.php' ?>