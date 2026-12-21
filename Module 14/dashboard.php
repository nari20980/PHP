<?php
include_once("connection.php");

if(!isset($_SESSION['username'])){
 header('Location:login.php');
 exit;
}

$sql="select * from user ";
$getuser=$conn->prepare($sql);
$getuser->execute();
$users=$getuser->fetchAll();
?>

<?php include('header.php');?>

<nav class="navbar navbar-dark bg-dark p-3">
    <a href= "dashboard.php" class="navbar-brand">Welcome, <?php $_SESSION['username'];?></a>
    <a href="logout.php" class="text-white">LOGOUT
</nav>

<div class="contanier-fluid">
    <div class="row">
        <div class="col-m-2 bg-light">
        <ul class="nav flex-column">
            <li>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
            </li>
            <li>
                <a href="index.php" class="nav-link">Add user</a>
            </li>

        </ul>
        </div>
   
         <div class="col-md-10 p-3">
        <h2>Users</h2>

            <table>
                <tr>
                    <th>id</th>
                    <th>username</th>
                    <th>password</th>


                </tr>
                <?php foreach($users as $user){?>
                    <tr>
                    <td><?php $user['id']?> </td>
                    <td><?php $user['username']?>. </td>;
                    
                        <td>
                            <a class="btn btn-primary" href="edit.php?id=<?php echo $user['id'];?> ">Update </a>;
                            <a class="btn btn-danger" href="delete.php?id=<?php echo $user['id'];?>"onclick="return confirm('delete this user ?')">Delete</a>;
                        </td>
                    </tr>
                <?php } ?>
                    
                


                



            </table>
            <br>
            <a href="index.php">add users</a>

            </div>
            </div>
            <?php include('header.php');?>


    


