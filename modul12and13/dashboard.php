<?php
include_once("connection.php");
if(!isset($_SESSION['username'])){
    header('location:login.php');
    exit;
}
$sql="select * from users";
$getusers=$conn->prepare($sql);
$getusers->execute();
$users=$getusers->fetchAll();
?>

<?php include_once("header.php");?>

<nav class="navbar navbar-dark bg-dark p-3">
    <a href="dashboard.php" class="navbar-brand">welcome,<?php $_SESSION['username']; ?></a>
    <a href="logout.php"class="text-white">log out</a>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-m-2 bg-light">
        <ul class="nav flex-colum">
            <li>
                <a href="dashboard.php" class="nav-link">dashboard</a>
            </li>
            <li>
                <a href="dashboard.php" class="nav-link">dashboard</a>
            </li>
        </ul>
        </div>
    </div>    
</div>






<h2>users<h2>
    <table>
        <tr>
            <th>id<th>
                <th>username<th>
                    <th>password<th>
            
           
        </tr>
       <?php 
        foreach($users as $users){
            echo"<tr>";
            echo"<td>".$users["id"]."</td>";
            echo"<td>".$users["username"]."</td>";
            echo"<td>".$users["password"]."</td>";
            echo"</tr>";
        }

       ?>     




    </table>
<br>
<a href="index.html">add users</a>
    
</body>
</html>