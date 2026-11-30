<?php
	declare(strict_types=1);

	require_once "classes/Config.php";     // also loads helpers.php (e())
	require_once "classes/User.php";
	require_once "classes/Session.php";
	require_once "classes/Constants.php";

	$pg_title    = 'Profile';
	$pg_class    = 'profile';
	$pg_desc     = 'View the user profile in Style';
	$pg_keywords = 'User, profile';

	$userName = trim($_GET['username'] ?? '');
	$user     = $userName !== '' ? User::userVariables($conn, $userName, $avatar, $jumbortron) : false;

	if (!$user) {
			http_response_code(404);
			exit('User not found.');
	}

	// Other users for the sidebar
	$otherUsers = $conn->query("SELECT username FROM users ORDER BY username")
										->fetchAll(PDO::FETCH_ASSOC);

	// Posts on this profile
	$stmt = $conn->prepare(
			"SELECT p.id, p.title, p.body, p.created_at, u.username AS author
			FROM posts p
			JOIN users u ON u.id = p.author_id
			WHERE p.user_id = :uid AND p.visible = 1
			ORDER BY p.created_at DESC"
	);
	$stmt->execute([':uid' => (int) $user['id']]);
	$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

	require_once "includes/header.php";
?>

<div class="container">
	<div class="row">
		<div class="col-md-12">
			<header id="header">
				<div class="page-header">
					<?php if (!empty($user['jumbotron'])): ?>
						<div class="profile-jumbotron" style="background-image:url('uploads/jumbotrons/<?= e($user['jumbotron']) ?>')"></div>
					<?php endif; ?>
				</div>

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

							<img class="profile-avatar" src="uploads/avatars/<?= e($user['avatar'] ?? 'default.png') ?>" alt="Profile picture">
							<span class="site-name"><b><?= e($user['username']) ?></b></span>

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
			<div class="row">
				<div class="col-md-12">
					<strong>First Name:</strong> <?= e($user['firstname']) ?><br>
					<strong>Last Name:</strong> <?= e($user['lastname']) ?><br>
					<strong>Email:</strong> <?= e($user['email']) ?><br>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">

					<h3>Posts</h3>
					<?php if (empty($posts)): ?>
						<p>No posts yet.</p>
					<?php endif; ?>
					<?php foreach ($posts as $post): ?>
					<article class="post">
						<h4><?= e($post['title']) ?></h4>
						<p class="text-muted"><?= e($post['author']) ?> · <?= e($post['created_at']) ?></p>
						<p><?= nl2br(e($post['body'])) ?></p>
					</article>
					<?php endforeach; ?>
				
				</div>
			</div>
						
		</div>
		<div class="col-md-3">
			<h4>Other Users</h4>
			<ul>
				<?php foreach ($otherUsers as $other): ?>
					<li><a href="profile.php?username=<?= urlencode($other['username']) ?>"><?= e($other['username']) ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>

</div><!-- end .container -->