<?php
$conn = new mysqli("localhost", "root", "root", "opdracht9");

if ($conn->connect_error) {
  die("Connectie mislukt: " . $conn->connect_error);
}




if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM klant WHERE username='$username' AND password='$password'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    echo "Ingelogd!";
  } else {
    echo "Foute gegevens!";
  }
}
?>

<h2>Aanmelden</h2>
<form method="POST">
  <input type="text" name="username">
  <input type="password" name="password">
  <button type="submit">Aanmelden</button>
</form>