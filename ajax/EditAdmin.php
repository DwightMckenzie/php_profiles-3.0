<?php
  
  // used to test for bug in the scripts below
  // header('Content-Type: application/json');
  // echo json_encode($_POST);
  

  declare(strict_types=1);


  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  

  require_once __DIR__ . "/../classes/Config.php";


  // Get the raw POST data
  $jsonData = file_get_contents("php://input");


  // Decode the JSON data into a PHP associative array
  $updateData = json_decode($jsonData, true);


  if (!is_array($updateData)) {
    $updateData = $_POST;
  }


  if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit;
  }


  // if ($_SERVER["REQUEST_METHOD"] == "POST" ) {

  // hidden data ID
  $id = $updateData['id'];

  // get current data from database
  $sql_db = "SELECT * FROM users WHERE id='$id'";
  $res_db = $conn->query($sql_db);
  $db_item = $res_db->fetch(PDO::FETCH_ASSOC);

  /**
   * if empty use datatable values
   * else use form values
   */
  $firstname = !empty($updateData['firstname']) ? $updateData['firstname'] : $db_item['firstname'];
  $lastname = !empty($updateData['lastname']) ? $updateData['lastname'] : $db_item['lastname'];
  $email = !empty($updateData['email']) ? $updateData['email'] : $db_item['email'];
  $username = !empty($updateData['username']) ? $updateData['username'] : $db_item['username'];
  $password = !empty($updateData['password']) ? $updateData['password'] : $db_item['password'];
  $admincode = !empty($updateData['admincode']) ? $updateData['admincode'] : $db_item['admincode'];

  // sql statment
  $sql = "UPDATE users SET firstname=:firstname, lastname=:lastname, email=:email, username=:username, password=:password, admincode=:admincode WHERE id='$id'";
  $query = $conn->prepare($sql, [PDO::ATTR_CURSOR => PDO::CURSOR_FWDONLY]);
  // $query->bindValue(':id', $id, PDO::PARAM_STR);
  $query->bindValue(':firstname', $firstname, PDO::PARAM_STR);
  $query->bindValue(':lastname', $lastname, PDO::PARAM_STR);
  $query->bindValue(':email', $email, PDO::PARAM_STR);
  $query->bindValue(':username', $username, PDO::PARAM_STR);
  $query->bindValue(':password', $password, PDO::PARAM_STR);
  $query->bindValue(':admincode', $admincode, PDO::PARAM_STR);
  
  if ($query->execute()) {
    // echo "Success!";
  
    // return to ajax call
    echo json_encode($updateData);

  } else {
    
    echo "something went wrong";
  
  }

  // }

?>