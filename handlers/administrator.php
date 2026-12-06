<?php


    declare(strict_types=1);

    require_once __DIR__ . "/../classes/Config.php";
    require_once __DIR__ . "/../classes/Constants.php";
    require_once __DIR__ . "/../classes/Session.php";

    // Redirects non-admins before any output
    Session::requireRole('admin');

    function back($message, $type = 'success') {
        Session::flash($type, $message);
        header('Location: ../admin.php');
        exit;
    }

    /**
     * Returns the submitted value trimmed, or null if nothing was submitted.
     * A null return means "leave the existing database value alone".
     */
    function postValue(string $key): ?string {
        if (!isset($_POST[$key])) {
            return null;
        }
        $value = trim((string) $_POST[$key]);
        return $value === '' ? null : $value;
    }

    /**
     * Builds an UPDATE statement from only the fields that have a value.
     * Column names come from the whitelist, never from user input.
     */
    function buildUpdate(string $table, array $fields, array $allowed, int $id): ?array {
        $sets   = [];
        $params = [':id' => $id];

        foreach ($fields as $column => $value) {
            if ($value === null || !in_array($column, $allowed, true)) {
                continue;
            }
            $sets[]             = "$column = :$column";
            $params[":$column"] = $value;
        }

        if (empty($sets)) {
            return null;
        }

        $sql = "UPDATE $table SET " . implode(', ', $sets) . " WHERE id = :id";
        return [$sql, $params];
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        back(Constants::$invalidRequest, 'error');
    }

    if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
        back(Constants::$csrfError, 'error');
    }

    $action = postValue('action') ?? '';
    $id     = (int) ($_POST['id'] ?? 0);
    $me     = (int) Session::get('user_id');

    // Role from the form is accepted only if it is a known value
    $role = in_array($_POST['role'] ?? '', ['user', 'admin'], true) ? $_POST['role'] : null;

    switch ($action) {
        case 'updateAdmin':   // the logged-in admin editing their own row
        case 'updateProf':    // admin editing any user's row
            if ($action === 'updateAdmin') {
                $id = $me;
            }

            // Stop an admin from demoting their own account
            if ($id === $me && $role !== null && $role !== 'admin') {
                back(Constants::$cannotDemoteSelf, 'error');
            }

            $profileFields = [
                'firstname' => postValue('firstname'),
                'lastname'  => postValue('lastname'),
                'email'     => postValue('email'),
                'username'  => postValue('username'),
            ];

            $update = buildUpdate(
                'users',
                $profileFields,
                ['firstname', 'lastname', 'email', 'username'],
                $id
            );

            if ($update !== null) {
                [$sql, $params] = $update;
                $stmt = $conn->prepare($sql);
                $stmt->execute($params);
            }

            if ($role !== null) {
                $stmt = $conn->prepare("UPDATE users SET role = :role WHERE id = :id");
                $stmt->execute([':role' => $role, ':id' => $id]);
            }

            // Password: only change if a new one was typed
            $password = postValue('password1');
            if ($password !== null) {
                $stmt = $conn->prepare("UPDATE users SET password = :pw WHERE id = :id");
                $stmt->execute([
                    ':pw' => password_hash($password, PASSWORD_DEFAULT),
                    ':id' => $id,
                ]);
            }

            // Admin PIN: only change if a new one was typed
            $admincode = postValue('admincode');
            if ($admincode !== null) {
                $stmt = $conn->prepare("UPDATE users SET admincode = :pin WHERE id = :id");
                $stmt->execute([':pin' => $admincode, ':id' => $id]);
            }

            back($action === 'updateAdmin' ? Constants::$adminUpdated : Constants::$profileUpdated);

        case 'saveProf':      // add a new user
            if (postValue('password1') === null) {
                back(Constants::$fieldEmpty, 'error');
            }
            if ($_POST['password1'] !== ($_POST['password2'] ?? null)) {
                back(Constants::$passwordsDontMatch, 'error');
            }

            try {
                $stmt = $conn->prepare(
                    "INSERT INTO users (firstname, lastname, email, username, password, role, admincode, entry_date)
                    VALUES (:fn, :ln, :em, :un, :pw, :role, :pin, NOW())"
                );
                $stmt->execute([
                    ':fn'   => trim($_POST['firstname'] ?? ''),
                    ':ln'   => trim($_POST['lastname'] ?? ''),
                    ':em'   => trim($_POST['email'] ?? ''),
                    ':un'   => trim($_POST['username'] ?? ''),
                    ':pw'   => password_hash(trim($_POST['password1']), PASSWORD_DEFAULT),
                    ':role' => $role ?? 'user',
                    ':pin'  => trim($_POST['admincode'] ?? ''),
                ]);
            } catch (PDOException $e) {
                error_log('saveProf failed: ' . $e->getMessage());
                back('Could not add user: ' . $e->getMessage(), 'error');  // temporary, for debugging
            }

            back(Constants::$profileSaved);

        case 'deleteProf':
            if ($id === $me) {
                back(Constants::$cannotDeleteSelf, 'error');
            }

            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $id]);

            back(Constants::$profileDeleted);

        default:
            back(Constants::$unknownAction, 'error');
    }


    // declare(strict_types=1);

    // require_once __DIR__ . "/../classes/Config.php";
    // require_once __DIR__ . "/../classes/Constants.php";
    // require_once __DIR__ . "/../classes/Session.php";

    // // Redirects non-admins before any output
    // Session::requireRole('admin');

    // function back($message, $type = 'success') {
    //     Session::flash($type, $message);
    //     header('Location: ../admin.php');
    //     exit;
    // }

    // function field($key) {
    //     return trim($_POST[$key] ?? '');
    // }

    // if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    //     back(Constants::$invalidRequest, 'error');
    // }

    // if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
    //     back(Constants::$csrfError, 'error');
    // }

    // $action = field('action');
    // $id     = (int) ($_POST['id'] ?? 0);
    // $me     = (int) Session::get('user_id');

    // // Role from the form is accepted only if it is a known value
    // $role = in_array($_POST['role'] ?? '', ['user', 'admin'], true) ? $_POST['role'] : null;

    // switch ($action) {
    //     case 'updateAdmin':   // the logged-in admin editing their own row
    //     case 'updateProf':    // admin editing any user's row
    //         if ($action === 'updateAdmin') {
    //             $id = $me;
    //         }

    //         // Stop an admin from demoting their own account
    //         if ($id === $me && $role !== null && $role !== 'admin') {
    //             back(Constants::$cannotDemoteSelf, 'error');
    //         }

    //         $stmt = $conn->prepare(
    //             "UPDATE users
    //             SET firstname=:fn, lastname=:ln, email=:em, username=:un
    //             WHERE id=:id"
    //         );
    //         $stmt->execute([
    //             ':fn' => field('firstname'),
    //             ':ln' => field('lastname'),
    //             ':em' => field('email'),
    //             ':un' => field('username'),
    //             ':id' => $id,
    //         ]);

    //         if ($role !== null) {
    //             $stmt = $conn->prepare("UPDATE users SET role=:role WHERE id=:id");
    //             $stmt->execute([':role' => $role, ':id' => $id]);
    //         }

    //         // Change the password or PIN only if a new one was typed
    //         if (field('password1') !== '') {
    //             $stmt = $conn->prepare("UPDATE users SET password=:pw WHERE id=:id");
    //             $stmt->execute([
    //                 ':pw' => password_hash(field('password1'), PASSWORD_DEFAULT),
    //                 ':id' => $id,
    //             ]);
    //         }
    //         if (field('admincode') !== '') {
    //             $stmt = $conn->prepare("UPDATE users SET admincode = :pin WHERE id = :id");
    //             $stmt->execute([':pin' => field('admincode'), ':id' => $id]);
    //         }

    //         back($action === 'updateAdmin' ? Constants::$adminUpdated : Constants::$profileUpdated);

    //     case 'saveProf':      // add a new user
    //        if (field('password1') === '') {
    //             back(Constants::$fieldEmpty, 'error');
    //         }
    //         if (field('password1') !== field('password2')) {
    //             back(Constants::$passwordsDontMatch, 'error');
    //         }

    //         try {
    //             $stmt = $conn->prepare(
    //                 "INSERT INTO users (firstname, lastname, email, username, password, role, admincode, entry_date)
    //                 VALUES (:fn, :ln, :em, :un, :pw, :role, :pin, NOW())"
    //             );
    //             $stmt->execute([
    //                 ':fn'   => field('firstname'),
    //                 ':ln'   => field('lastname'),
    //                 ':em'   => field('email'),
    //                 ':un'   => field('username'),
    //                 ':pw'   => password_hash(field('password1'), PASSWORD_DEFAULT),
    //                 ':role' => $role ?? 'user',
    //                 ':pin'  => field('admincode'),
    //             ]);
    //         } catch (PDOException $e) {
    //             error_log('saveProf failed: ' . $e->getMessage());
    //             back('Could not add user: ' . $e->getMessage(), 'error');  // temporary, for debugging
    //         }

    //         back(Constants::$profileSaved);

    //     case 'deleteProf':
    //         if ($id === $me) {
    //             back(Constants::$cannotDeleteSelf, 'error');
    //         }

    //         $stmt = $conn->prepare("DELETE FROM users WHERE id=:id");
    //         $stmt->execute([':id' => $id]);

    //         back(Constants::$profileDeleted);

    //     default:
    //         back(Constants::$unknownAction, 'error');
    // }