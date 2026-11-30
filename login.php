<?php
	declare(strict_types=1);

	require_once 'classes/Config.php';
	require_once 'classes/Account.php';
	require_once 'classes/Constants.php';
	require_once 'classes/FormSanitizer.php';
	require_once 'classes/Session.php';
	require_once 'handlers/helpers.php';
	
	Session::startSession();
	
	$pg_title    = 'Login';
	$pg_class    = 'login';
	$pg_desc     = 'Login or sign up here';
	$pg_keywords = 'login, signin, create account';
	// $jumbotronText = 'Welcome there';
	
	
	// Already logged in? Send them to their area.
	if (Session::isLoggedIn()) {
		header('Location: ' . (Session::get('role') === 'admin' ? 'admin.php' : 'user.php'));
		exit;
	}

	$account   = new Account($conn);
	$csrfError = null;

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {

		if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
			$csrfError = Constants::$csrfError;
		} else {
			$un = FormSanitizer::sanitizeFormUsername($_POST['username'] ?? '');
			$pw = $_POST['password'] ?? '';   // never sanitize passwords

			// Returns the user row on success, false on failure
			$user = $account->userLogin($un, $pw);

			if ($user) {
				Session::login($user['id'], $user['role']);
				header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'user.php'));
				exit;
			}
		}

	}

	require_once 'includes/header.php';

?>
	
<div class="container">	
	<div class="row">
		<div class="col-md-6 col-md-offset-3">
			<div class="panel panel-login">
				<div class="panel-heading">
					<h3 class="panel-title text-center">Login</h3>
				</div>
				<div class="panel-body">
					<div class="row">
						<div class="col-lg-12">
							
							<?php echo $account->getErrorBS(Constants::$loginFailed); ?>
							<?php echo $account->getErrorBS(Constants::$fieldEmpty); ?>
							<?php if ($csrfError): ?>
								<div class="alert alert-danger"><?= htmlspecialchars($csrfError) ?></div>
							<?php endif; ?>					
							<?php if ($msg = Session::getFlash('success')): ?>
								<div class="alert alert-success" role="alert">
									<button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
									<?= e($msg) ?>
								</div>
							<?php endif; ?>
							<?php if ($msg = Session::getFlash('error')): ?>
								<div class="alert alert-danger" role="alert">
									<button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
									<?= e($msg) ?>
								</div>
							<?php endif; ?>
					
							<!-- user form -->
							<form id="user-form" method="post" role="form" style="display: block;">
								
								<input type="hidden" name="csrf" value="<?= Session::csrfToken(); ?>">
							
								<div class="form-group">
									<input type="text" class="form-control" name="username" placeholder="Username" value="" autocomplete="off">
								</div>
								<div class="form-group">
									<input type="password" class="form-control" name="password" placeholder="Password" autocomplete="off">
								</div>
								<!-- <div class="form-group text-center">
									<input type="checkbox" tabindex="3" class="" name="remember" id="remember">
									<label for="remember"> Remember Me</label>
								</div> -->
								<div class="form-group">
									<div class="row">
										<div class="col-sm-6 col-md-offset-5">
											<!-- <input type="submit" name="login-submit" id="login-submit" tabindex="4" class="form-control btn btn-login" value="Log In"> -->
											<!-- <input type="submit" name="usersubmit" name="submit" id="usersubmit" tabindex="4" class="form-control btn btn-default btn-xs" value="Log in"> -->
											<button type="submit" class="btn btn-sm btn-primary" name="submit" value="user">Log in</button>
										</div>
									</div>
								</div>
							</form>
							<p class="text-center" style="margin-top: 15px;">
								Already have an account? <a href="signup.php">Sign Up</a>
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div><!-- end .container -->

<?php require_once "includes/footer.php"; ?>
<script type="text/javascript" src="assets/js/loginSelection.js"></script>