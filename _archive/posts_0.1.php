<?php
  declare(strict_types=1);

  require_once __DIR__ . '/../classes/Config.php';
  require_once __DIR__ . '/../classes/Constants.php';
  require_once __DIR__ . '/../classes/Session.php';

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
  $action  = $_POST['action'] ?? '';

  switch ($action) {

    case 'create':
      // Users post only on their own profile
      $target = $isAdmin ? (int) ($_POST['user_id'] ?? 0) : $me;

      $title = trim($_POST['title'] ?? '');
      $body  = trim($_POST['body'] ?? '');

      if ($title === '' || $body === '') {
        back(Constants::$fieldEmpty, 'error');
      }
      if (mb_strlen($title) > 150) {
        back(Constants::$postTitleLength, 'error');
      }

      $stmt = $conn->prepare(
        "INSERT INTO posts (user_id, author_id, title, body)
        VALUES (:uid, :aid, :title, :body)"
      );
      $stmt->execute([
        ':uid'   => $target,
        ':aid'   => $me,
        ':title' => $title,
        ':body'  => $body,
      ]);

      back(Constants::$postCreated);

    case 'delete':
      $postId = (int) ($_POST['post_id'] ?? 0);

      $stmt = $conn->prepare("SELECT author_id FROM posts WHERE id = :id");
      $stmt->execute([':id' => $postId]);
      $post = $stmt->fetch(PDO::FETCH_ASSOC);

      if (!$post) {
        back(Constants::$unknownAction, 'error');
      }
      // Admins can delete any post; others only their own
      if (!$isAdmin && (int) $post['author_id'] !== $me) {
        back(Constants::$notAllowed, 'error');
      }

      $stmt = $conn->prepare("DELETE FROM posts WHERE id = :id");
      $stmt->execute([':id' => $postId]);

      back(Constants::$postDeleted);

    default:
        back(Constants::$unknownAction, 'error');
  }