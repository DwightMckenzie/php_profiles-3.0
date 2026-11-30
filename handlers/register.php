<?php
  declare(strict_types=1);

  require_once __DIR__ . "/../classes/Config.php";
  require_once __DIR__ . "/../classes/Constants.php";
  require_once __DIR__ . "/../classes/Session.php";
  require_once __DIR__ . "/../classes/Account.php";

  Session::startSession();

  function backToLogin($message, $type = 'error') {
    Session::flash($type, $message);
    // header('Location: ../confirmation.php?action=new-user');
    header('Location: ../login.php');
    exit;
  }

  function field($key) {
    return trim($_POST[$key] ?? '');
  }

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    backToLogin(Constants::$invalidRequest);
  }

  if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
    backToLogin(Constants::$csrfError);
  }

  $data = [
    'firstname' => field('firstname'),
    'lastname'  => field('lastname'),
    'email'     => field('email'),
    'username'  => field('username'),
    'password'  => $_POST['password1'] ?? '',
  ];
  $confirm = $_POST['password2'] ?? '';

  if ($data['username'] === '' || $data['email'] === '' || $data['password'] === '') {
      backToLogin(Constants::$fieldEmpty);
  }
  if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
      backToLogin(Constants::$emailInvalid);
  }
  if ($data['password'] !== $confirm) {
      backToLogin(Constants::$passwordsDontMatch);
  }
  if (strlen($data['password']) < 8) {
      backToLogin(Constants::$passwordLength);
  }

  try {
      $account = new Account($conn);
      $account->createUser($data, 'user');   // role is fixed here, never from the form
  } catch (PDOException $e) {
      if ($e->getCode() === '23000') {       // duplicate username or email
          backToLogin(Constants::$usernameEmailTaken);
      }
      error_log('register failed: ' . $e->getMessage());
      backToLogin(Constants::$profileSaveError);
  }

  backToLogin(Constants::$registerSuccess, 'success');