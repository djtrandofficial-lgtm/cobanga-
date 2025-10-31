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
<link rel="stylesheet" href="../css/form.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->

  <title>COBANGA</title>
  <link rel="stylesheet" href="sty.css">
</head>
<body>
    <style>
    h2{
      color: white;
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .card {
      flex: 1 1 30%;
      background: #fff;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-header {
      color: #fff;
      padding: 20px;
      font-size: 30px;
      text-align: right;
    }

    .card-body {
      padding: 10px 20px;
      background: #f9f9f9;
    }

    .blue { background: #135fd1; }
    .green { background: #37a10d; }
    .orange { background: #e9a23e; }
    .red { background: #44b410; }
    .light-orange { background: #ebaa3a; }

    .card-body h3 {
      margin: 0;
      font-size: 18px;
      color: #555;
    }

    .card-body a {
      display: inline-block;
      margin-top: 5px;
      color: #1465ce;
      text-decoration: none;
      font-size: 14px;
    }

    .card-body a:hover {
      text-decoration: underline;
    }

    
  </style>

  <!-- Sidebar -->
   <aside class="sidebar"> 
    <img src="co.png" alt="" style="width: 3em; height: 3em; display: block; margin: 0 auto 10px auto;">
    <h2>COBANGA</h2>
    <ul>
      <li><a href="home.php"><svg fill="#ffffff" height="1.3em" width="2em" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 472.615 472.615" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M380.378,135.911V42.623h-52.747v50.604l-91.323-73.896L0,210.546l12.089,14.872l47.204-38.185v266.052h115.039V291.378 h123.955v161.906h115.036V187.232l47.203,38.185l12.089-14.872L380.378,135.911z M264.492,182.084h-56.367v-56.367h56.367V182.084 z"></path> </g> </g> </g></svg> Home</a></li>
      <li><a href="./content.php">📃 About Content</a></li>
      <li><a href="./doc.php">📃 Courses Content</a></li>
     <li><a href="./team.php">📃 Team Content</a></li>
     <li><a href="./perfomance.php">📃 Add Perfomance Student</a></li>
   
     <li><a href="./add.php">📃 Add Number Student</a></li>

      <li><a href="register.php"><svg viewBox="0 0 24 24" height="1.3em" width="1.3em" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="12" cy="12" r="1" stroke="#fafafa" stroke-width="2"></circle> <path d="M18.2265 11.3805C18.3552 11.634 18.4195 11.7607 18.4195 12C18.4195 12.2393 18.3552 12.366 18.2265 12.6195C17.6001 13.8533 15.812 16.5 12 16.5C8.18799 16.5 6.39992 13.8533 5.77348 12.6195C5.64481 12.366 5.58048 12.2393 5.58048 12C5.58048 11.7607 5.64481 11.634 5.77348 11.3805C6.39992 10.1467 8.18799 7.5 12 7.5C15.812 7.5 17.6001 10.1467 18.2265 11.3805Z" stroke="#fafafa" stroke-width="2"></path> <path d="M17 4H17.2C18.9913 4 19.887 4 20.4435 4.5565C21 5.11299 21 6.00866 21 7.8V8M17 20H17.2C18.9913 20 19.887 20 20.4435 19.4435C21 18.887 21 17.9913 21 16.2V16M7 4H6.8C5.00866 4 4.11299 4 3.5565 4.5565C3 5.11299 3 6.00866 3 7.8V8M7 20H6.8C5.00866 20 4.11299 20 3.5565 19.4435C3 18.887 3 17.9913 3 16.2V16" stroke="#fafafa" stroke-width="2" stroke-linecap="round"></path> </g></svg>  Register Students</a></li>
      <li><a href="view.php"><svg viewBox="0 0 24 24" height="1.3em" width="1.3em" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="12" cy="12" r="1" stroke="#fafafa" stroke-width="2"></circle> <path d="M18.2265 11.3805C18.3552 11.634 18.4195 11.7607 18.4195 12C18.4195 12.2393 18.3552 12.366 18.2265 12.6195C17.6001 13.8533 15.812 16.5 12 16.5C8.18799 16.5 6.39992 13.8533 5.77348 12.6195C5.64481 12.366 5.58048 12.2393 5.58048 12C5.58048 11.7607 5.64481 11.634 5.77348 11.3805C6.39992 10.1467 8.18799 7.5 12 7.5C15.812 7.5 17.6001 10.1467 18.2265 11.3805Z" stroke="#fafafa" stroke-width="2"></path> <path d="M17 4H17.2C18.9913 4 19.887 4 20.4435 4.5565C21 5.11299 21 6.00866 21 7.8V8M17 20H17.2C18.9913 20 19.887 20 20.4435 19.4435C21 18.887 21 17.9913 21 16.2V16M7 4H6.8C5.00866 4 4.11299 4 3.5565 4.5565C3 5.11299 3 6.00866 3 7.8V8M7 20H6.8C5.00866 20 4.11299 20 3.5565 19.4435C3 18.887 3 17.9913 3 16.2V16" stroke="#fafafa" stroke-width="2" stroke-linecap="round"></path> </g></svg>View Register</a></li>
      
      <li><a href="latest.php">📰 Latest Content</a></li>
      <li><a href="admin.php"><svg fill="#ffffff" height="1.3em" width="1.3em" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" enable-background="new 0 0 512 512" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M448,362.7l-117.3-21.3C320,320,320,310.7,320,298.7c10.7-10.7,32-21.3,32-32c10.7-32,10.7-53.3,10.7-53.3 c5.5-8,21.3-21.3,21.3-42.7s-21.3-42.7-21.3-53.3C362.7,32,319.2,0,256,0c-60.5,0-106.7,32-106.7,117.3c0,10.7-21.3,32-21.3,53.3 s15.2,35.4,21.3,42.7c0,0,0,21.3,10.7,53.3c0,10.7,21.3,21.3,32,32c0,10.7,0,21.3-10.7,42.7L64,362.7C21.3,373.3,0,448,0,512h512 C512,448,490.7,373.3,448,362.7z"></path> </g></svg> Admin</a></li>
      <li><a href="../logout.php" onclick="return confirm('Log Out?');"><svg viewBox="0 0 24 24" fill="none" height="1.3em" width="1.3em" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M14 20H6C4.89543 20 4 19.1046 4 18L4 6C4 4.89543 4.89543 4 6 4H14M10 12H21M21 12L18 15M21 12L18 9" stroke="#f5f5f5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>Logout</a></li>
    </ul>
  </aside>

  <!-- Content Area -->
  <main class="main-content">


    <section class="card">
    

    <form action="" method="POST">
    <center>  <h3>Registration Students </h3></center>
      <div class="login_option">
        <!-- Google button -->
      
      </div>
      <!-- Login option separator -->
      <p class="separator">
      </p>
      <div class="input_box">
        <label for="email">Student Name</label>
        <input type="Username" id="Username" name="username"  placeholder="Enter User Name" required />
      </div>
      <!-- Email input box -->
      <div class="input_box">
        <label for="email">Class Level  </label>
        <input type="text" id="leve" name="leve" placeholder="Enter Year Level " required />
      </div>
  <!-- Email input box -->
      <div class="input_box">
        <label for="text">Parent Name </label>
        <input type="text" id="parent" name="parent" placeholder="Enter Parent Name " required />
      </div>


      <!-- Paswwrod input box -->
      <div class="input_box">
        <div class="password_title">
          <label for="password"> Parent Phone Number</label>
          
        </div>
        <input 
  type="number" 
  id="phone" 
  name="phone" 
  placeholder="Enter your Phone Number" 
  required 
  oninput="checkLength(this)"
/>

<script>
function checkLength(input) {
  const value = input.value.replace(/[^0-9]/g, '');
  if (value.length > 10) {
    input.value = value.slice(0, 10); // ikuraho ibirenze 10
  } else {
    input.value = value;
  }
}
</script>

      </div>
       <div class="input_box">
        <div class="password_title">
          <label for="student Adress">Student Adress</label>
          
        </div>
        <input type="text" id="adress" name="adress" placeholder="Enter your Adress" required />
      </div>
       <!-- Login button -->
      <button type="submit" name="submit">Submit</button>
    </form>
<?php
$conn = mysqli_connect("localhost", "root", "", "cobanga_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $parent = $_POST['parent'];
    $phone = $_POST['phone'];
    $leve = $_POST['leve'];
    $adress = $_POST['adress'];

    // Check for duplicates
    $check = mysqli_query($conn, "SELECT * FROM register WHERE username='$username' OR phone='$phone' OR parent='$parent' OR adress='$adress'");

    if (mysqli_num_rows($check) > 0) {
        echo "<span style='color:red;'>Register already exists</span>";
    } else {
        // 👇 Sobanura amazina ya columns neza hano
        $insert = mysqli_query($conn, "INSERT INTO register (username, leve, phone, parent, adress)
                                       VALUES ('$username', '$leve', '$phone', '$parent', '$adress')");
        if ($insert) {
            echo "<span style='color:green;'>Registration Successful</span>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

  </div>

 

 


    </section>
  

    <h4>Copy Right All rights reserved &copy; 2025</h4>
  </main>

  <!-- <script src="script.js"></script> -->
</body>
</html>
