<?php
	// commented here
	ini_set('display_errors', '1');
	error_reporting(E_ALL);

?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="keywords" content="" />
		<title><?php if (isset($pg_title)) { echo $pg_title; } else { echo ''; } ?> - 3.0</title>
		<meta name="description" content="<?php if (isset($pg_desc)) { echo $pg_desc; } else { echo ''; } ?>" />
		<meta name="keywords" content="<?php if (isset($pg_keywords)) { echo $pg_keywords; } else { echo ''; } ?>" />

		<!-- Latest compiled and minified CSS -->
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu" crossorigin="anonymous">

		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha256-3dkvEK0WLHRJ7/Csr0BZjAWxERc5WH7bdeUya2aXxdU= sha512-+L4yy6FRcDGbXJ9mPG8MT/3UCDzwR9gPeyFNMCtInsol++5m3bk2bXWKdZjvybmohrAsn3Ua5x8gfLnbE1YkOg==" crossorigin="anonymous">
		<link rel="stylesheet" href="./assets/styles/main.css" />
	</head>
	<!-- hello  -->
	<body class="<?= $pg_class; ?>">