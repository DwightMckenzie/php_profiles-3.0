<?php
	declare(strict_types=1);

	require_once 'classes/Config.php';
	require_once 'classes/Account.php';
	require_once 'classes/Constants.php';
	require_once 'classes/FormSanitizer.php';
	require_once 'classes/Session.php';

	Session::startSession();

	$pg_title    = 'Login';
	$pg_class    = 'login';
	$pg_desc     = 'Login or sign up here';
	$pg_keywords = 'login, signin, create account';

	// Already logged in? Send them to their area.
	if (Session::isLoggedIn()) {
		$dest = Session::get('role') === 'admin' ? 'admin.php' : 'user.php';
		header("Location: $dest");
		exit;
	}

	$account = new Account($conn);
	$csrfError = null;

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {

		// Check the CSRF token before touching credentials
		if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
			// $csrfError = 'Your form expired. Please try again.';

			$csrfError = Constants::$csrfError;

		} else {

			$ut = $_POST['submit'] ?? '';

			switch ($ut) {
				case 'user':
					$un = FormSanitizer::sanitizeFormUsername($_POST['username'] ?? '');
					$pw = $_POST['password'] ?? '';   // do not sanitize passwords

					// Assumes userLogin() returns the user's row (with 'id') or false
					$user = $account->userLogin($un, $pw);

					if ($user) {

						Session::login($user['id'], $user['role']);

						// Session::login($user['id'], 'user');
						header('Location: user.php');
						exit;
					}
					break;

				case 'admin':
					$un  = FormSanitizer::sanitizeFormUsername($_POST['admin-username'] ?? '');
					$pw  = $_POST['admin-password'] ?? '';
					$pin = FormSanitizer::sanitizeFormPin($_POST['pin'] ?? '');

					// Assumes adminLogin() returns the admin's row (with 'id') or false
					$admin = $account->adminLogin($un, $pw, $pin);

					if ($admin) {

						Session::login($admin['id'], $admin['role']);

						// Session::login($admin['id'], 'admin');
						header('Location: admin.php');
						exit;
					}
					break;
				default:
					// Unknown submit value: do nothing and re-show the form
					break;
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
					<div class="row">
						<div class="col-xs-4">
							<a href="#" class="active" id="user-form-link">User</a>
						</div>
						<div class="col-xs-4">
							<a href="#" id="admin-form-link">Admin</a>
						</div>
						<div class="col-xs-4">
							<a href="#" id="register-form-link">Register</a>
						</div>
					</div>
					<hr>
				</div>
				<div class="panel-body">
					<div class="row">
						<div class="col-lg-12">
							<!--
							<php echo $account->getErrorBS(Constants::$loginFailed); ?>
							<php echo $account->getErrorBS(Constants::$fieldEmpty); ?>-->
							<?php if ($csrfError): ?>
								<div class="alert alert-danger"><?= htmlspecialchars($csrfError) ?></div>
							<?php endif; ?>					
							<?php if ($msg = Session::getFlash('success')): ?>
								<div class="alert alert-success alert-dismissible" role="alert">
									<button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
									<?= Session::e($msg) ?>
								</div>
							<?php endif; ?>
							<?php if ($msg = Session::getFlash('error')): ?>
								<div class="alert alert-danger alert-dismissible" role="alert">
									<button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
									<?= Session::e($msg) ?>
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
								<!-- <div class="form-group">
									<div class="row">
										<div class="col-lg-12">
											<div class="text-center">
												<a href="#" class="forgot-password">Forgot Password?</a>
											</div>
										</div>
									</div>
								</div> -->
							</form>
							<!-- admin form -->
							<form id="admin-form" method="post" role="form" style="display: none;">
								
								<input type="hidden" name="csrf" value="<?= Session::csrfToken() ?>">
								
								<div class="form-group">
									<input type="text" name="admin-username" tabindex="1" class="form-control" placeholder="Username" value="">
								</div>
								<div class="form-group">
									<input type="password" name="admin-password" tabindex="2" class="form-control" placeholder="Password" autocomplete="">
								</div>
								<div class="form-group">
									<input type="text" name="pin" tabindex="3" class="form-control " placeholder="PIN" value="">
								</div>
								<!-- <div class="form-group text-center">
									<input type="checkbox" tabindex="3" class="" name="remember" id="remember">
									<label for="remember"> Remember Me</label>
								</div> -->
								<div class="form-group">
									<div class="row">
										<div class="col-sm-6 col-md-offset-5">
											<!-- <input type="submit" name="login-submit" id="login-submit" tabindex="4" class="form-control btn btn-login" value="Log In"> -->
											<!-- <input type="submit" name="adminsubmit" name="submit" id="adminsubmit" tabindex="4" class="form-control btn btn-default btn-xs" value="Log In"> -->
											<button type="submit" id="adminsubmit" tabindex="4" class="btn btn-sm btn-primary" name="submit" value="admin">Log in</button>
										</div>
									</div>
								</div>
								<!-- <div class="form-group">
									<div class="row">
										<div class="col-lg-12">
											<div class="text-center">
												<a href="" tabindex="5" class="forgot-password">Forgot Password?</a>
											</div>
										</div>
									</div>
								</div> -->
							</form>
							<!-- register form -->
							<form id="register-form" method="post" role="form" action="handlers/register.php" style="display: none;">
								
								<input type="hidden" name="csrf" value="<?= Session::csrfToken() ?>">

								<div class="row">
										<div class="col-md-6">
												<div class="form-group">
														<label for="regFirstname">Firstname:</label>
														<input type="text" class="form-control" id="regFirstname" name="firstname" value="" placeholder="Firstname" />
												</div>
										</div>
										<div class="col-md-6">
												<div class="form-group">
														<label for="regLastname">Lastname:</label>
														<input type="text" class="form-control" id="regLastname" name="lastname" value="" placeholder="Lastname" />
												</div>
										</div>
								</div>
								<div class="row">    
										<div class="col-md-6">
												<div class="form-group">
														<label for="regEmail">Email:</label>
														<input type="email" class="form-control" id="regEmail" name="email" value="" placeholder="Email" />
												</div>
										</div>
										<div class="col-md-6">
												<div class="form-group">
														<label for="regUsername">Username:</label>
														<input type="text" class="form-control" id="regUsername" name="username" value="" placeholder="Username" />
												</div>
										</div>
								</div>
								<div class="row">
										<div class="col-md-6">
												<div class="form-group">
														<label for="regPassword1">Password:</label>
														<input type="password" class="form-control" id="regPassword1" name="password1" value="" placeholder="Password" autocomplete="password"/>
												</div>
										</div>
										<div class="col-md-6">
												<div class="form-group">
														<label for="regPassword2">Confirm Password:</label>
														<input type="password" class="form-control" id="regPassword2" name="password2" value="" placeholder="Confirm password" autocomplete="confirm password"/>
												</div>
										</div>
								</div>
								<div class="row">
									<div class="form-group">
										<div class="col-sm-6 col-md-offset-5">
											<!-- <input type="submit" name="register-submit" id="register-submit" tabindex="4" class="form-control btn btn-register" value="Register Now"> -->
											<!-- <input type="submit" name="submit" id="register-submit" tabindex="4" class="form-control btn btn-default btn-xs" value="Register Now"> -->
											<!-- <button type="submit" name="submit" id="registersubmit" tabindex="4" class="btn btn-sm btn-primary" value="register">Register</button> -->
											<button type="submit" class="btn btn-sm btn-primary" tabindex="4">Register</button>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div><!-- end .container -->


<?php require_once "includes/footer.php"; ?>
<script type="text/javascript" src="assets/js/loginSelection.js"></script>