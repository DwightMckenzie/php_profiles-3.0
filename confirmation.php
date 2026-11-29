<?php
  declare(strict_types=1);
  // page info
  $pg_title = 'User Page';
  $pg_class = 'user';
  $pg_desc = 'Here is were sub user profile';
  $pg_keywords = 'user, profile';
  // $jumbotronText = 'Welcome there';

	require_once 'classes/Constants.php';

  if($_SERVER['REQUEST_METHOD'] == 'GET') {
    
    $action = $_GET['action'];
    
  }
    
  require_once 'includes/header.php';
?>

<div class="container">
  <div class="row">

    <div class="dialog-card">

      <!-- <div class="success-icon">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <polyline points="3,12.5 9.5,19 21,6" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div> -->
      <?php

        // Logout confirmed
        if ($action == 'logout') {
      ?>  
          <div class="success-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <polyline points="3,12.5 9.5,19 21,6" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h2 class="dialog-title">Success!</h2>
          <p class="dialog-text">
            <?php echo Constants::$logoutConfirmed; ?>
          </p>
          <a class="btn btn-sm btn-primary" href="index.php">OK</a>
      <?php 
        }

        // 404 redirect
        if ($action == '404') {
      ?>
          <div class="notice-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <rect x="10.5" y="3" width="3" height="12" rx="1.5" fill="#fff"/>
              <circle cx="12" cy="19.5" r="1.9" fill="#fff"/>
            </svg>
          </div>
          <h2 class="dialog-title">Sorry!</h2>
          <p class="dialog-text">
            <?php echo Constants::$notice404; ?>
          </p>
          <a class="btn btn-sm btn-primary" href="index.php">OK</a>
      <?php
        } 
        
        // must login
        if ($action == 'must-login') {
      ?>
          <div class="notice-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <rect x="10.5" y="3" width="3" height="12" rx="1.5" fill="#fff"/>
              <circle cx="12" cy="19.5" r="1.9" fill="#fff"/>
            </svg>
          </div>
          <h2 class="dialog-title">Sorry!</h2>
          <p class="dialog-text">
            <?php echo Constants::$noticeNotLoggedIn; ?>
          </p>
          <a class="btn btn-sm btn-primary" href="login.php">OK</a>
      <?php
        }

        // must login
        if ($action == 'forbidden') {
      ?>
          <div class="notice-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <rect x="10.5" y="3" width="3" height="12" rx="1.5" fill="#fff"/>
              <circle cx="12" cy="19.5" r="1.9" fill="#fff"/>
            </svg>
          </div>
          <h2 class="dialog-title">Sorry!</h2>
          <p class="dialog-text">
            <?php echo Constants::$noticeUserRoleIssue; ?>
          </p>
          <a class="btn btn-sm btn-primary" href="index.php">OK</a>
      <?php
        }

        // Logout confirmed
        if ($action == 'new-user') {
      ?>  
          <div class="success-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <polyline points="3,12.5 9.5,19 21,6" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h2 class="dialog-title">Success!</h2>
          <p class="dialog-text">
            <?php echo Constants::$registerSuccess; ?>
          </p>
          <a class="btn btn-sm btn-primary" href="index.php">OK</a>
      <?php 
        }

        // next line
      ?>

    </div>

  </div>
</div>