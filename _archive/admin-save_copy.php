<?php
    declare(strict_types=1);

    require_once __DIR__ . "/../classes/Config.php";
    require_once __DIR__ . "/../classes/Session.php";

    // Redirects non-admins before any output
    Session::requireRole('admin');

    function back($message, $type = 'success') {
        Session::flash($type, $message);
        header('Location: ../admin.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        back('Invalid request.', 'error');
    }
 
    if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
        back('Your form expired. Please try again.', 'error');
    }

    $action = $_POST['action'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);

    switch ($action) {
        case 'updateAdmin':
            $stmt = $conn->prepare(
                "UPDATE users
                SET firstname = :fn, lastname = :ln, email = :em, username = :un
                WHERE id = :id"
            );
            $stmt->execute([
                ':fn' => trim($_POST['firstname'] ?? ''),
                ':ln' => trim($_POST['lastname'] ?? ''),
                ':em' => trim($_POST['email'] ?? ''),
                ':un' => trim($_POST['username'] ?? ''),
                ':id' => $id,
            ]);

            // Only change the password or PIN if a new one was typed
            if (!empty($_POST['password'])) {
                $stmt = $conn->prepare("UPDATE users SET password = :pw WHERE id = :id");
                $stmt->execute([
                    ':pw' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                    ':id' => $id,
                ]);
            }
            if (!empty($_POST['admincode'])) {
                $stmt = $conn->prepare("UPDATE users SET admincode = :pin WHERE id = :id");
                $stmt->execute([':pin' => $_POST['admincode'], ':id' => $id]);
            }

            back('Administrator updated.');

        case 'deleteProf':
            if ($id === (int) Session::get('user_id')) {
                back('You cannot delete your own account.', 'error');
            }
            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $id]);
            back('Profile deleted.');

        default:
            back('Unknown action.', 'error');
    }