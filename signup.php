<?php
  declare(strict_types=1);

  $pg_title    = 'Sign up';
  $pg_class    = 'signup';
  $pg_desc     = 'Create an account';
  $pg_keywords = 'sign up, register, create account';

  require_once 'classes/Config.php';
  require_once 'classes/Constants.php';
  require_once 'classes/Session.php';

  Session::startSession();

  // Already logged in? Send them to their area.
  if (Session::isLoggedIn()) {
      header('Location: ' . (Session::get('role') === 'admin' ? 'admin.php' : 'user.php'));
      exit;
  }

  require_once 'includes/header.php';
?>


<div class="container">
  <div class="row">
    <div class="col-md-6 col-md-offset-3">
      <div class="panel panel-login">
        <div class="panel-heading">
          <h3 class="panel-title text-center">Create an account</h3>
        </div>
        <div class="panel-body">

          <?php if ($msg = Session::getFlash('error')): ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
              <?= e($msg) ?>
            </div>
          <?php endif; ?>

          <form method="post" role="form" action="handlers/register.php">
            <input type="hidden" name="csrf" value="<?= e(Session::csrfToken()) ?>">

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <input type="text" class="form-control" name="firstname" placeholder="Firstname">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <input type="text" class="form-control" name="lastname" placeholder="Lastname">
                </div>
              </div>
            </div>
            <div class="form-group">
              <input type="email" class="form-control" name="email" placeholder="Email">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="username" placeholder="Username" autocomplete="off">
            </div>
            <div class="form-group">
              <input type="password" class="form-control" name="password1" placeholder="Password" autocomplete="new-password">
            </div>
            <div class="form-group">
              <input type="password" class="form-control" name="password2" placeholder="Confirm password" autocomplete="new-password">
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-sm btn-primary">Register</button>
            </div>
          </form>

          <p class="text-center" style="margin-top: 15px;">
            Create an account? <a href="login.php">Log in</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once "includes/footer.php"; ?>