<?php
  /**
   * get the user variables
   * 
   */

	class User {
		/**
		 * return primary user variables
		 * 
		 * selected by username
		 * 
		 * @param string $conn = database connection
		 * @param string $username = current user username
		 * 
		 *  
		 */
		// version 1 = shows all data in response, dose not limit
		// public static function userVariables($conn, $un) {			
		// 	$sql = "SELECT * FROM users
    //         	WHERE username=:un";
		// 	$query = $conn->prepare($sql);
		// 	$query->bindValue(":un", $un);
		// 	$query->execute();
		// 	$sqlData = $query->fetch(PDO::FETCH_ASSOC);
		// 	return $sqlData;
		// }

		// version 2 = need to reduce annd limit the response data 
		public static function userVariables($conn, $un) {
			$sql = "SELECT id, username, firstname, lastname, email, role,
										avatar, jumbotron, entry_date
							FROM users
							WHERE username = :un
							LIMIT 1";
			$query = $conn->prepare($sql);
			$query->bindValue(':un', $un);
			$query->execute();

			return $query->fetch(PDO::FETCH_ASSOC);
		}

		// /**
		//  * return user meta variables
		//  * 
		//  * selected by user id provided from userVariables
		//  * 
		//  * @param string $conn = database connection
		//  * @param string $user_id = current user primary id 
		//  * 
		//  */
		// public static function userMetaVariables($conn, $user_id) {
		// 	$sql = "SELECT * FROM user_meta
    //         	WHERE user_id=:user_id";
		// 	$query = $conn->prepare($sql);
		// 	$query->bindValue(":user_id", $user_id);
		// 	$query->execute();

		// 	// $sqlData = $query->fetchAll(PDO::FETCH_ASSOC);

		// 	$data = [];

		// 	if ($query) {
		// 		while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
		// 			$data[] = $row; // Add each user to the array
		// 		}
		// 	}

		// 	// return $row;
		// 	// return $sqlData;
		// 	return $data;
		// }

	}

?>