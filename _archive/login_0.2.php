<?php
	$pg_title    = 'Login';
$pg_class    = 'login';
$pg_desc     = 'Login or sign up here';
$pg_keywords = 'login, signin, create account';

require_once 'classes/Config.php';
require_once 'classes/Account.php';
require_once 'classes/Constants.php';
require_once 'classes/FormSanitizer.php';
require_once 'classes/Session.php';

Session::startSession();

// Already logged in? Send them to their area.
if (Session::isLoggedIn()) {
    $dest = Session::get('role') === 'admin' ? 'admin.php' : 'user.php';
    header("Location: $dest");
    exit;
}

$account   = new Account($conn);
$csrfError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check the CSRF token before touching credentials
    if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
        $csrfError = 'Your form expired. Please try again.';
    } else {

        $ut = $_POST['submit'] ?? '';

        switch ($ut) {
            case 'user':
                $un = FormSanitizer::sanitizeFormUsername($_POST['username'] ?? '');
                $pw = $_POST['password'] ?? '';   // do not sanitize passwords

                // Assumes userLogin() returns the user's row (with 'id') or false
                $user = $account->userLogin($un, $pw);

                if ($user) {
                    Session::login($user['id'], 'user');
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
                    Session::login($admin['id'], 'admin');
                    header('Location: admin.php');
                    exit;
                }
                break;

            case 'register':
                // TODO: registration logic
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
								<?php echo $account->getErrorBS(Constants::$loginFailed); ?>
								<?php echo $account->getErrorBS(Constants::$fieldEmpty); ?>
								<!-- user form -->
								<form id="user-form" method="post" role="form" style="display: block;">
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
												<button type="submit" name="submit" class="btn btn-sm btn-primary" autocomplete="off" value="user">Log in</button>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<div class="col-lg-12">
												<div class="text-center">
													<a href="#" class="forgot-password">Forgot Password?</a>
												</div>
											</div>
										</div>
									</div>
								</form>
								<!-- admin form -->
								<form id="admin-form" method="post" role="form" style="display: none;">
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
												<button type="submit" name="submit" id="adminsubmit" tabindex="4" class="btn btn-sm btn-primary" value="admin">Log in</button>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<div class="col-lg-12">
												<div class="text-center">
													<a href="" tabindex="5" class="forgot-password">Forgot Password?</a>
												</div>
											</div>
										</div>
									</div>
								</form>
								<!-- register form -->
								<form id="register-form" method="post" role="form" style="display: none;">
									<div class="form-group">
										<input type="text" name="regname" id="registername" tabindex="1" class="form-control" placeholder="Username" value="">
									</div>
									<div class="form-group">
										<input type="email" name="regemail" id="registeremail" tabindex="1" class="form-control" placeholder="Email" value="">
									</div>
									<!-- <div class="form-group">
										<input type="password" name="regpassword" id="registerpassword" tabindex="2" class="form-control" placeholder="Password" autocomplete="">
									</div>
									<div class="form-group">
										<input type="password" name="confirm-password" id="confirm-password" tabindex="2" class="form-control" placeholder="Confirm Password" autocomplete="">
									</div> -->
									<div class="form-group">
										<div class="row">
											<div class="col-sm-6 col-md-offset-5">
												<!-- <input type="submit" name="register-submit" id="register-submit" tabindex="4" class="form-control btn btn-register" value="Register Now"> -->
												<!-- <input type="submit" name="submit" id="register-submit" tabindex="4" class="form-control btn btn-default btn-xs" value="Register Now"> -->
												<button type="submit" name="submit" id="registersubmit" tabindex="4" class="btn btn-sm btn-primary" value="register">Register</button>
											</div>
										</div>
									</div>
									<p>You will recieve a temporary password for a user account via email. This can be changed later</p>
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