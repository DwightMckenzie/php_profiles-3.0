<?php
	declare(strict_types=1);

	// required
	require_once "classes/Config.php";
	require_once "classes/User.php";
	require_once "classes/Session.php";
	require_once 'handlers/helpers.php';

	// is the user logged in
	// Session::userLoggedIn(Session::get('userLoggedIn'));

	// page info
	$pg_title = 'Profile';
	$pg_class = 'profile';
	$pg_desc = 'View the user profile in Style';
	$pg_keywords = 'User, profile';
	// $jumbotronText = 'Welcome there';

	if($_SERVER['REQUEST_METHOD'] == 'GET') {
		
		//$user_id = $_GET['user_id'];
		$userName = $_GET['username'];

		if (isset($userName)) {
				
				$user = User::userVariables($conn, $userName);    

				/**
				 * all users for
				 * 
				 */
				// $sql = "SELECT * FROM users
				//         WHERE user_role='user'";
				$sql = "SELECT * FROM users";
				$stmt = $conn->query($sql);            
				$otherUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

			// echo $oUsers;
	
			// header('Location: profile.php');
	
		} else {
			echo 'user not found';
		}
	}

	require_once "includes/header.php";

?>

<div class="container">
	<div class="row">
		<div class="col-md-12">
			<header id="header">


				<?php if (!empty($profile['jumbotron'])): ?>
					<div class="profile-jumbotron" style="background-image:url('uploads/jumbotrons/<?= e($profile['jumbotron']) ?>')"></div>
				<?php endif; ?>

				<!--
				<div class="slider">
					<div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
						<!-- Wrapper for slides --
						<div class="carousel-inner" role="listbox">
								<div class="item active">
										<img src="https://placehold.co/1200x400">
								</div>
								<div class="item">
										<img src="https://placehold.co/1200x400">
										<!-- <img src="http://placehold.it/1200x400/20BFA9/ffffff&text=CLEAN %26 SMART"> --
								</div>
						</div>
						<!-- Controls --
						<a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
								<span class="fa fa-angle-left" aria-hidden="true"></span>
								<span class="sr-only">Previous</span>
						</a>
						<a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
								<span class="fa fa-angle-right" aria-hidden="true"></span>
								<span class="sr-only">Next</span>
						</a>
					</div>
				</div><!--slider-->

				<nav class="navbar navbar-default">
					<!-- Brand and toggle get grouped for better mobile display -->
					<div class="navbar-header">
							<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mainNav">
									<span class="sr-only">Toggle navigation</span>
									<span class="icon-bar"></span>
									<span class="icon-bar"></span>
									<span class="icon-bar"></span>
							</button>
							<!-- <a class="navbar-brand" href="#"><img class="img-responsive" src="https://placehold.co/160x160"></a> -->

							<img class="profile-avatar" src="uploads/avatars/<?= e($profile['avatar'] ?? 'default.png') ?>" alt="Profile picture">

							<span class="site-name"><b><?php echo $user['username']; ?></b></span>
							<!-- <span class="site-description">worpress theme developer</span> -->
							<!-- <button type="button" class="btn btn-default btn-xs" id="logout"><a href="logout.php">Log Out</a></button> -->
							<!-- <button type="button" class="btn btn-default btn-xs"><a href="user_admin.php">User Admin</a></button> -->
					</div>
					<!-- Collect the nav links, forms, and other content for toggling -->
					<div class="collapse navbar-collapse" id="mainNav" >
							<ul class="nav navbar-nav navbar-right">
									<!-- <li><a href="#"><i class="fa fa-home"></i> HOME</a></li> -->
									<li><a href="index.php">Welcome</a></li>
									<li><a href="#">Link</a></li>
									<li><a href="login.php">Login</a></li>
							</ul>
							<!--
							<ul class="nav  navbar-nav navbar-right">
									<li><a href="#"><i class="fa fa-facebook"></i></a></li>
									<li><a href="#"><i class="fa fa-twitter"></i></a></li>
									<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									<!-- <li style="display:<php echo $toggleLogout; ?>;">
											<a href="logout.php">Log Out</a>
									</li> --
							</ul>-->
					</div><!-- /.navbar-collapse -->
				</nav>
			</header><!--/#HEADER-->
		</div>
	</div>
	<!-- content -->
	<div class="row">
		<div class="col-md-9">
			<strong>First Name:</strong> <?php echo $user["firstname"]; ?></i><br>
			<strong>Last Name:</strong> <?php echo $user["lastname"]; ?></i><br>
			<strong>Email:</strong> <?php echo $user["email"]; ?></i><br>
			<!-- <b id="">Username: <i><php echo $username; ?></i></b><br> -->
			<!-- <b id="">Password: <i><php echo $user_password; ?></i></b> -->

			<div class="row">
					<?php
					
						$stmt = $conn->prepare(
							"SELECT p.id, p.title, p.body, p.created_at, p.author_id, u.username AS author
							WHERE p.user_id = :uid
							FROM posts p JOIN users u ON u.id = p.author_id
							ORDER BY p.created_at DESC"
						);

						$stmt->execute([':uid' => $profileId]);
					
					
						echo $stmt;

					?>





			</div>




		</div>
		<div class="col-md-3">
			<h4>Other Users</h4>
			<ul>
			<?php
				foreach ($otherUsers as $otherUser) {
			?>    
					<li><a href="profile.php?username=<?php echo $otherUser['username']; ?>"><?php echo $otherUser['username']; ?></a></li>
			<?php
				}
			?>
			</ul>
		</div>
	</div>

</div><!-- end .container -->