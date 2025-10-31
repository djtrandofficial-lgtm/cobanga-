<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header('Location: ../index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="rw">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>COBANGA</title>
  <link rel="stylesheet" href="sty.css">
</head>
<body>
  <style>
    h2{
    color: white;
}

  </style>
  <aside class="sidebar"> 
    <img src="co.png" alt="" style="width: 3em; height: 3em; display: block; margin: 0 auto 10px auto;">
    <h2>COBANGA</h2>
    <ul>
      <li><a href="home.php"><svg fill="#ffffff" height="1.3em" width="2em" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 472.615 472.615" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M380.378,135.911V42.623h-52.747v50.604l-91.323-73.896L0,210.546l12.089,14.872l47.204-38.185v266.052h115.039V291.378 h123.955v161.906h115.036V187.232l47.203,38.185l12.089-14.872L380.378,135.911z M264.492,182.084h-56.367v-56.367h56.367V182.084 z"></path> </g> </g> </g></svg> Home</a></li>
      <li><a href="./content.php">📃 About Content</a></li>
      <li><a href="./doc.php">📃 Courses Content</a></li>
      <li><a href="./team.php">📃 Team Content</a></li>
     <li><a href="./add.php">📃 Add Number Student</a></li>
     <li><a href="./perfomance.php">📃 Add Perfomance Student</a></li>

      <li><a href="register.php"><svg viewBox="0 0 24 24" height="1.3em" width="1.3em" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="12" cy="12" r="1" stroke="#fafafa" stroke-width="2"></circle> <path d="M18.2265 11.3805C18.3552 11.634 18.4195 11.7607 18.4195 12C18.4195 12.2393 18.3552 12.366 18.2265 12.6195C17.6001 13.8533 15.812 16.5 12 16.5C8.18799 16.5 6.39992 13.8533 5.77348 12.6195C5.64481 12.366 5.58048 12.2393 5.58048 12C5.58048 11.7607 5.64481 11.634 5.77348 11.3805C6.39992 10.1467 8.18799 7.5 12 7.5C15.812 7.5 17.6001 10.1467 18.2265 11.3805Z" stroke="#fafafa" stroke-width="2"></path> <path d="M17 4H17.2C18.9913 4 19.887 4 20.4435 4.5565C21 5.11299 21 6.00866 21 7.8V8M17 20H17.2C18.9913 20 19.887 20 20.4435 19.4435C21 18.887 21 17.9913 21 16.2V16M7 4H6.8C5.00866 4 4.11299 4 3.5565 4.5565C3 5.11299 3 6.00866 3 7.8V8M7 20H6.8C5.00866 20 4.11299 20 3.5565 19.4435C3 18.887 3 17.9913 3 16.2V16" stroke="#fafafa" stroke-width="2" stroke-linecap="round"></path> </g></svg>Register Students</a></li>

      <li><a href="view.php"><svg viewBox="0 0 24 24" height="1.3em" width="1.3em" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="12" cy="12" r="1" stroke="#fafafa" stroke-width="2"></circle> <path d="M18.2265 11.3805C18.3552 11.634 18.4195 11.7607 18.4195 12C18.4195 12.2393 18.3552 12.366 18.2265 12.6195C17.6001 13.8533 15.812 16.5 12 16.5C8.18799 16.5 6.39992 13.8533 5.77348 12.6195C5.64481 12.366 5.58048 12.2393 5.58048 12C5.58048 11.7607 5.64481 11.634 5.77348 11.3805C6.39992 10.1467 8.18799 7.5 12 7.5C15.812 7.5 17.6001 10.1467 18.2265 11.3805Z" stroke="#fafafa" stroke-width="2"></path> <path d="M17 4H17.2C18.9913 4 19.887 4 20.4435 4.5565C21 5.11299 21 6.00866 21 7.8V8M17 20H17.2C18.9913 20 19.887 20 20.4435 19.4435C21 18.887 21 17.9913 21 16.2V16M7 4H6.8C5.00866 4 4.11299 4 3.5565 4.5565C3 5.11299 3 6.00866 3 7.8V8M7 20H6.8C5.00866 20 4.11299 20 3.5565 19.4435C3 18.887 3 17.9913 3 16.2V16" stroke="#fafafa" stroke-width="2" stroke-linecap="round"></path> </g></svg> View Registed</a></li>
      <li><a href="latest.php">📰 Latest Content</a></li>
      <li><a href="admin.php"><svg fill="#ffffff" height="1.3em" width="1.3em" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" enable-background="new 0 0 512 512" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M448,362.7l-117.3-21.3C320,320,320,310.7,320,298.7c10.7-10.7,32-21.3,32-32c10.7-32,10.7-53.3,10.7-53.3 c5.5-8,21.3-21.3,21.3-42.7s-21.3-42.7-21.3-53.3C362.7,32,319.2,0,256,0c-60.5,0-106.7,32-106.7,117.3c0,10.7-21.3,32-21.3,53.3 s15.2,35.4,21.3,42.7c0,0,0,21.3,10.7,53.3c0,10.7,21.3,21.3,32,32c0,10.7,0,21.3-10.7,42.7L64,362.7C21.3,373.3,0,448,0,512h512 C512,448,490.7,373.3,448,362.7z"></path> </g></svg> Admin</a></li>
      <li><a href="../index.php" onclick="return confirm('Log Out?');"><svg viewBox="0 0 24 24" fill="none" height="1.3em" width="1.3em" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M14 20H6C4.89543 20 4 19.1046 4 18L4 6C4 4.89543 4.89543 4 6 4H14M10 12H21M21 12L18 15M21 12L18 9" stroke="#f5f5f5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg> Logout</a></li>
    </ul>
  </aside>

  
  <main class="main-content">
    <header>
      <h1>About Content</h1>
    
   
    </header>

    <section class="card"  style="background-color: #094594; color: white;">
  <div style="overflow-x:auto; width:100%;">
      <?php
      $conn = mysqli_connect("localhost", "root" , "", "cobanga_db");
      if (!$conn){
          die("Connection failed: " . mysqli_connect_error());
      }
      // Handle delete request
      if (isset($_GET['delete_id'])) {
          $delete_id = intval($_GET['delete_id']);
          $delete_sql = "DELETE FROM register WHERE id=$delete_id";
          mysqli_query($conn, $delete_sql);

          // Re-number IDs to be sequential
          $reset_sql = "SET @num := 0";
          mysqli_query($conn, $reset_sql);
          $update_sql = "UPDATE register SET id = (@num := @num + 1) ORDER BY id";
          mysqli_query($conn, $update_sql);

          // Reset auto-increment to max id + 1
          $max_id_result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM register");
          $max_id_row = mysqli_fetch_assoc($max_id_result);
          $next_id = $max_id_row['max_id'] + 1;
          mysqli_query($conn, "ALTER TABLE register AUTO_INCREMENT = $next_id");
      }
      ?>

<?php

      if (isset($_GET['delete_id'])) {
          $delete_id = intval($_GET['delete_id']);
          $delete_sql = "DELETE FROM staff  WHERE id=$delete_id";
          mysqli_query($conn, $delete_sql);
      }

?>

      <table class="responsive-table" style="width:100%; border-collapse:collapse; text-align:left;">
        <thead>
          <tr>
            <th>Id</th>
            <th>Head  Master</th>
            <th>Dos</th>
            <th>Burser</th>
            <th>Prefee'</th>
            <th>Action</th>
          
          </tr>
        </thead>
        <tbody>

<?php
  $conn =  mysqli_connect("localhost","root","", "cobanga_db"); 
  
  $selectquery = " select * from staff";
    $query = mysqli_query($conn, $selectquery); 
    $nums = mysqli_num_rows($query);
    while($res = mysqli_fetch_array($query)){
      ?>
      <?php
      $count = 1;
      echo "<tr>"
        . "<td data-label='Id'>" .$count. "</td>"
        . "<td data-label='head'>" . $res["head"]. "</td>"
        . "<td data-label='direct'>" . $res["direct"]. "</td>"
        . "<td data-label='burser'>" . $res["burser"]. "</td>"
        . "<td data-label='displine'>" . $res["displine"]. "</td>"
        . "<td data-label='Action'>
          
                <a href='organization.php? delete_id=" . $res["id"] . "' onclick=\"return confirm('Are you sure you want to delete this record?');\" style='color: red; text-decoration: none; font-weight: bold;'>Delete</a></td>

          </td>"
        . "</tr>";
        $count++;
      ?>
      <?php
    }

?>

        </tbody>
      </table>
    </div>


    </section>
      <h1>Team Content</h1>




        <section class="card"  style="background-color: #094594; color: white;">
  <div style="overflow-x:auto; width:100%;">
      <?php
      $conn = mysqli_connect("localhost", "root" , "", "cobanga_db");
      if (!$conn){
          die("Connection failed: " . mysqli_connect_error());
      }
      // Handle delete request
      if (isset($_GET['delete_id'])) {
          $delete_id = intval($_GET['delete_id']);
          $delete_sql = "DELETE FROM register WHERE id=$delete_id";
          mysqli_query($conn, $delete_sql);

          // Re-number IDs to be sequential
          $reset_sql = "SET @num := 0";
          mysqli_query($conn, $reset_sql);
          $update_sql = "UPDATE register SET id = (@num := @num + 1) ORDER BY id";
          mysqli_query($conn, $update_sql);

          // Reset auto-increment to max id + 1
          $max_id_result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM register");
          $max_id_row = mysqli_fetch_assoc($max_id_result);
          $next_id = $max_id_row['max_id'] + 1;
          mysqli_query($conn, "ALTER TABLE register AUTO_INCREMENT = $next_id");
      }
      ?>

<?php

      if (isset($_GET['dele'])) {
          $dele = intval($_GET['dele']);
          $delete_sql = "DELETE FROM animation  WHERE id=$dele";
          mysqli_query($conn, $delete_sql);
      }

?>

      <table class="responsive-table" style="width:100%; border-collapse:collapse; text-align:left;">
        <thead>
          <tr>
            <th>Id</th>
            <th>Animater1</th>
            <th>Animater2</th>
            <th>Animatricer1</th>
            <th>Animatricer2</th>
            <th>Action</th>
          
          </tr>
        </thead>
        <tbody>

<?php
  $conn =  mysqli_connect("localhost","root","", "cobanga_db"); 
  
  $selectquery = " select * from animation";
    $query = mysqli_query($conn, $selectquery); 
    $nums = mysqli_num_rows($query);
    while($res = mysqli_fetch_array($query)){
      ?>
      <?php
      $count = 1;
      echo "<tr>"
        . "<td data-label='Id'>" .$count. "</td>"
        . "<td data-label='animate1'>" . $res["animate1"]. "</td>"
        . "<td data-label='animate2'>" . $res["animate2"]. "</td>"
        . "<td data-label='metro1'>" . $res["metro1"]. "</td>"
        . "<td data-label='metro2'>" . $res["metro2"]. "</td>"
        . "<td data-label='Action'>
          
                <a href='organization.php? dele=" . $res["id"] . "' onclick=\"return confirm('Are you sure you want to delete this record?');\" style='color: red; text-decoration: none; font-weight: bold;'>Delete</a></td>

          </td>"
        . "</tr>";
        $count++;
      ?>
      <?php
    }

?>

        </tbody>
      </table>
    </div>


    </section>

    <h4>Copy Right All rights reserved &copy; 2025</h4>

  </main>










  
  <script src="script.js"></script>
</body>
</html>
