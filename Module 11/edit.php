<?php


include_once("connection.php");
$id=$_GET["id"];
$sql="select * from user where id=:id";
$sqlQuery=$conn->prepare($sql);
$sqlQuery->bindParam(':id',$id);
$sqlQuery->execute();
$data=$sqlQuery->fetch();

if(!$data){
    die("User not found . <a href -'dashboard.php</a>'");
}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODULE 9 </title>
</head>
<body>

    <h2>edit user</h2>
    
<form method="post" action="Update.php">
    <input type ="hidden" name="id" value="<?-$data["id"]?>">

    
    <input type="text" id="username" name="username">
    <input type="password" id="password" name="password">
    <input type="submit" name="submit" value="submit">
    <a href="dashboard.php">dashboard</a>

</form>

</body>
</html>



?>