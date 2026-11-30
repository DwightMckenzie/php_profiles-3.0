<?php
	class Account {

		private $conn;
		private $errorArray = array();
		private $noticeArray = array();

		public function __construct($conn) {
			$this->conn = $conn;
		}
				
		// Verify a password against either a modern hash or a legacy md5 hash
		private function checkPassword($plain, $stored) {
				if (strpos($stored, '$2y$') === 0 || strpos($stored, '$argon2') === 0) {
						return password_verify($plain, $stored);
				}
				return hash_equals($stored, md5($plain));
		}

		// If the stored hash is legacy md5, replace it with a modern hash now
		private function upgradePasswordIfLegacy($userId, $plain, $stored) {
				if (strpos($stored, '$2y$') !== 0 && strpos($stored, '$argon2') !== 0) {
						$upd = $this->conn->prepare("UPDATE users SET password = :pw WHERE id = :id");
						$upd->execute([
								':pw' => password_hash($plain, PASSWORD_DEFAULT),
								':id' => $userId,
						]);
				}
		}

		// login for regular user. Returns the user row on success, false on failure.
		public function userLogin($un, $pw) {
				if (empty($un) || empty($pw)) {
						$this->errorArray[] = Constants::$fieldEmpty;
						return false;
				}

				$query = $this->conn->prepare(
						"SELECT id, username, password, role FROM users WHERE username = :un LIMIT 1"
				);
				$query->bindValue(':un', $un);
				$query->execute();
				$user = $query->fetch(PDO::FETCH_ASSOC);

				if ($user && $this->checkPassword($pw, $user['password'])) {
						$this->upgradePasswordIfLegacy($user['id'], $pw, $user['password']);
						unset($user['password']);
						return $user;
				}

				$this->errorArray[] = Constants::$loginFailed;
				return false;
		}

		// login for admin user. Returns the user row on success, false on failure.
		public function adminLogin($un, $pw, $pin) {
				if (empty($un) || empty($pw) || empty($pin)) {
						$this->errorArray[] = Constants::$fieldEmpty;
						return false;
				}

				// $query = $this->conn->prepare(
				//     "SELECT id, username, password, admincode FROM users
				//     WHERE username = :un AND admincode = :pin LIMIT 1"
				// );

				$query = $this->conn->prepare(
						"SELECT id, username, password, admincode, role FROM users
						WHERE username = :un AND admincode = :pin AND role = 'admin' LIMIT 1"
				);


				$query->bindValue(':un', $un);
				$query->bindValue(':pin', $pin);
				$query->execute();
				$admin = $query->fetch(PDO::FETCH_ASSOC);

				if ($admin && $this->checkPassword($pw, $admin['password'])) {
						$this->upgradePasswordIfLegacy($admin['id'], $pw, $admin['password']);
						unset($admin['password'], $admin['admincode']);
						return $admin;
				}

				$this->errorArray[] = Constants::$loginFailed;
				return false;
		}

		// Creates a user row. Returns the new id. Throws PDOException on failure.
		public function createUser(array $data, string $role = 'user') {
				$stmt = $this->conn->prepare(
						"INSERT INTO users (firstname, lastname, email, username, password, role)
						VALUES (:fn, :ln, :em, :un, :pw, :role)"
				);
				$stmt->execute([
						':fn'   => $data['firstname'],
						':ln'   => $data['lastname'],
						':em'   => $data['email'],
						':un'   => $data['username'],
						':pw'   => password_hash($data['password'], PASSWORD_DEFAULT),
						':role' => $role,
				]);
				return (int) $this->conn->lastInsertId();
		}

				// for bootstrap notices
		public function getErrorBS($error) {
			if(in_array($error, $this->errorArray)) {
				return '<div class="alert alert-warning" role="alert">' . $error . '</div>';
			}
		}

	}

?>
