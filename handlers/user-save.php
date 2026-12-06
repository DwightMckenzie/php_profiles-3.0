<?php
	declare(strict_types=1);

	require_once __DIR__ . "/../classes/Config.php";
	require_once __DIR__ . "/../classes/Session.php";

	// Redirects non-admins before any output
	Session::requireRole('user');

	function back($message, $type = 'success') {
		Session::flash($type, $message);
		header('Location: ../user.php');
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
	 * Builds a SET clause only for the fields that were submitted.
	 * Columns are whitelisted so the column names are never taken from user input.
	 */
	function buildUpdate(string $table, array $fields, array $allowed, int $id): ?array {
		$sets   = [];
		$params = [':id' => $id];

		foreach ($fields as $column => $value) {
			if ($value === null || !in_array($column, $allowed, true)) {
				continue;
			}
			$sets[]           = "$column = :$column";
			$params[":$column"] = $value;
		}

		if (empty($sets)) {
			return null; // nothing to update
		}

		$sql = "UPDATE $table SET " . implode(', ', $sets) . " WHERE id = :id";
		return [$sql, $params];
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
		case 'updateProf':
			// Profile fields: only update the ones that were actually submitted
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

			// Password: only change if a new one was typed
			$password = postValue('password');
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

			back('User updated.');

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