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

function isOwner(PDO $conn, int $postId, int $me): bool {
  $stmt = $conn->prepare("SELECT COUNT(*) FROM posts WHERE id = :id AND author_id = :me");
  $stmt->execute([':id' => $postId, ':me' => $me]);
  return (int) $stmt->fetchColumn() === 1;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  back(Constants::$invalidRequest, 'error');
}
if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
  back(Constants::$csrfError, 'error');
}

$me     = (int) Session::get('user_id');
$action = $_POST['action'] ?? '';
$postId = (int) ($_POST['post_id'] ?? 0);

switch ($action) {

  case 'create':
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');

    if ($title === '' || $body === '') {
      back(Constants::$fieldEmpty, 'error');
    }
    if (mb_strlen($title) > 150) {
      back(Constants::$postTitleLength, 'error');
    }

    // Always the logged-in user's own profile
    $stmt = $conn->prepare(
      "INSERT INTO posts (user_id, author_id, title, body)
          VALUES (:me, :me2, :title, :body)"
    );
    $stmt->execute([':me' => $me, ':me2' => $me, ':title' => $title, ':body' => $body]);

    back(Constants::$postCreated);

  case 'update':
    if (!isOwner($conn, $postId, $me)) {
      back(Constants::$notAllowed, 'error');
    }

    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');

    if ($title === '' || $body === '') {
      back(Constants::$fieldEmpty, 'error');
    }
    if (mb_strlen($title) > 150) {
      back(Constants::$postTitleLength, 'error');
    }

    $stmt = $conn->prepare("UPDATE posts SET title = :t, body = :b WHERE id = :id");
    $stmt->execute([':t' => $title, ':b' => $body, ':id' => $postId]);

    back(Constants::$postUpdated);

  case 'visibility':
    if (!isOwner($conn, $postId, $me)) {
      back(Constants::$notAllowed, 'error');
    }

    // The form sends the new value, so repeating the request is safe
    $visible = ($_POST['visible'] ?? '') === '1' ? 1 : 0;

    $stmt = $conn->prepare("UPDATE posts SET visible = :v WHERE id = :id");
    $stmt->execute([':v' => $visible, ':id' => $postId]);

    back($visible ? Constants::$postShown : Constants::$postHidden);

  case 'delete':
    if (!isOwner($conn, $postId, $me)) {
      back(Constants::$notAllowed, 'error');
    }

    $stmt = $conn->prepare("DELETE FROM posts WHERE id = :id");
    $stmt->execute([':id' => $postId]);

    back(Constants::$postDeleted);

  default:
    back(Constants::$unknownAction, 'error');
}
