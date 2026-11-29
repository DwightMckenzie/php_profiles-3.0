<?php
  declare(strict_types=1);

  require_once __DIR__ . '/../classes/Config.php';
  require_once __DIR__ . '/../classes/Constants.php';
  require_once __DIR__ . '/../classes/Session.php';
  require_once __DIR__ . '/../classes/ImageUpload.php';

  Session::requireLogin();

  function back(string $message, string $type = 'success'): void {
    Session::flash($type, $message);
    header('Location: ../' . (Session::get('role') === 'admin' ? 'admin.php' : 'user.php'));
    exit;
  }

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back(Constants::$invalidRequest, 'error');
  }
  if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
    back(Constants::$csrfError, 'error');
  }

  $me      = (int) Session::get('user_id');
  $isAdmin = Session::get('role') === 'admin';

  // Admins may edit any profile; users only their own
  $target = ($isAdmin && isset($_POST['id'])) ? (int) $_POST['id'] : $me;

  // Whitelist of what can be changed
  $kinds = [
    'avatar' => [
      'column'  => 'avatar',
      'dir'     => __DIR__ . '/../uploads/avatars',
      'message' => Constants::$avatarUpdated,
    ],
    'jumbotron' => [
      'column'  => 'jumbotron',
      'dir'     => __DIR__ . '/../uploads/jumbotrons',
      'message' => Constants::$headerImageUpdated,
    ],
  ];

  $kind = $_POST['kind'] ?? '';
  if (!isset($kinds[$kind])) {
    back(Constants::$unknownAction, 'error');
  }
  $cfg = $kinds[$kind];

  try {
    $newFile = ImageUpload::save($_FILES['image'] ?? [], $cfg['dir']);
  } catch (RuntimeException $e) {
    back($e->getMessage(), 'error');
  }

  // Read the old filename so it can be deleted after the update
  $read = $conn->prepare("SELECT {$cfg['column']} FROM users WHERE id = :id");
  $read->execute([':id' => $target]);
  $oldFile = $read->fetchColumn();

  $write = $conn->prepare("UPDATE users SET {$cfg['column']} = :f WHERE id = :id");
  $write->execute([':f' => $newFile, ':id' => $target]);

  if ($oldFile) {
    $old = $cfg['dir'] . '/' . basename((string) $oldFile);
    if (is_file($old)) {
      unlink($old);
    }
  }

  back($cfg['message']);