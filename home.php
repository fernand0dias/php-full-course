<?php
session_start();
?>

<?php
echo "<br>" . $_SESSION["username"] . "<br>";
echo $_SESSION["password"] . "<br>";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <a href="index.php">This goes to Index</a>

</body>

</html>