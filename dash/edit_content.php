<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header('Location: ../index.php');
    exit();
}

$conn = mysqli_connect('localhost', 'root', '', 'cobanga_db');
if (!$conn) {
    die('DB connection failed: ' . mysqli_connect_error());
}

if (!isset($_GET['id'])) {
    header('Location: latest.php');
    exit();
}
$id = intval($_GET['id']);

// Load current row
$rowRes = mysqli_query($conn, "SELECT * FROM content WHERE id=$id");
if (!$rowRes || mysqli_num_rows($rowRes) === 0) {
    header('Location: latest.php');
    exit();
}
$row = mysqli_fetch_assoc($rowRes);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text1 = mysqli_real_escape_string($conn, $_POST['text1'] ?? '');
    $text2 = mysqli_real_escape_string($conn, $_POST['text2'] ?? '');

    // Prepare uploads folder at project root
    $projectRoot = dirname(__DIR__); // dash/.. => project root
    $uploadsDir = $projectRoot . '/uploads';
    if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0777, true);

    $image1_path = $row['image1'];
    $image2_path = $row['image2'];

    // Helper to handle upload validation and move
    function handleUpload($fileField, $uploadsDir) {
        if (!isset($_FILES[$fileField]) || $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) return null;
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        $type = mime_content_type($_FILES[$fileField]['tmp_name']);
        if (!in_array($type, $allowed)) return ['error' => 'Invalid file type.'];
        if ($_FILES[$fileField]['size'] > $maxSize) return ['error' => 'File too large.'];
        $ext = pathinfo($_FILES[$fileField]['name'], PATHINFO_EXTENSION);
        $newName = uniqid() . '.' . $ext;
        $destRel = 'uploads/' . $newName; // path to store in DB (relative to project root)
        $destAbs = $uploadsDir . '/' . $newName;
        if (!move_uploaded_file($_FILES[$fileField]['tmp_name'], $destAbs)) return ['error' => 'Failed to move uploaded file.'];
        return ['path' => $destRel];
    }

    // image1
    $res1 = handleUpload('image1', $uploadsDir);
    if (is_array($res1) && isset($res1['error'])) {
        $errors[] = 'Image1: ' . $res1['error'];
    } elseif (is_array($res1) && isset($res1['path'])) {
        // delete old file if exists
        if (!empty($image1_path)) {
            $old = $projectRoot . '/' . ltrim($image1_path, '/');
            if (file_exists($old)) @unlink($old);
        }
        $image1_path = $res1['path'];

    }

    // image2
    $res2 = handleUpload('image2', $uploadsDir);
    if (is_array($res2) && isset($res2['error'])) {
        $errors[] = 'Image2: ' . $res2['error'];
    } elseif (is_array($res2) && isset($res2['path'])) {
        
        if (!empty($image2_path)) {
            $old = $projectRoot . '/' . ltrim($image2_path, '/');
            if (file_exists($old)) @unlink($old);
        }
        $image2_path = $res2['path'];
    }

    if (empty($errors)) {
        $uImage1 = mysqli_real_escape_string($conn, $image1_path);
        $uImage2 = mysqli_real_escape_string($conn, $image2_path);
        $update = "UPDATE content SET image1='$uImage1', image2='$uImage2', text1='$text1', text2='$text2' WHERE id=$id";
        if (mysqli_query($conn, $update)) {
            $success = true;
            header('Location: latest.php');
            exit();
        } else {
            $errors[] = 'DB error: ' . mysqli_error($conn);
        }
    }
}

?>
<!DOCTYPE html>
<html lang="rw">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>COBANGA</title>
  <!-- <link rel="stylesheet" href="style.css"> -->
  <link rel="stylesheet" href="sty.css">

    <style>
    h2{
    color: white;
}

  </style>
</head>
<body>
  <!-- Sidebar -->
  <aside class="sidebar"> 
    <img src="co.png" alt="" style="width: 3em; height: 3em; display: block; margin: 0 auto 10px auto;">
    <h2>COBANGA</h2>
    <ul>
      <li><a href="home.php"><svg fill="#ffffff" height="1.3em" width="2em" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 472.615 472.615" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M380.378,135.911V42.623h-52.747v50.604l-91.323-73.896L0,210.546l12.089,14.872l47.204-38.185v266.052h115.039V291.378 h123.955v161.906h115.036V187.232l47.203,38.185l12.089-14.872L380.378,135.911z M264.492,182.084h-56.367v-56.367h56.367V182.084 z"></path> </g> </g> </g></svg> Home</a></li>
   <li><a href="./content.php">📃 About Content</a></li>
      <li><a href="./doc.php">📃 Courses Content</a></li>
     <li><a href="./team.php">📃 Team Content</a></li>
      <li><a href="register.php"><svg viewBox="0 0 24 24" height="1.3em" width="1.3em" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="12" cy="12" r="1" stroke="#fafafa" stroke-width="2"></circle> <path d="M18.2265 11.3805C18.3552 11.634 18.4195 11.7607 18.4195 12C18.4195 12.2393 18.3552 12.366 18.2265 12.6195C17.6001 13.8533 15.812 16.5 12 16.5C8.18799 16.5 6.39992 13.8533 5.77348 12.6195C5.64481 12.366 5.58048 12.2393 5.58048 12C5.58048 11.7607 5.64481 11.634 5.77348 11.3805C6.39992 10.1467 8.18799 7.5 12 7.5C15.812 7.5 17.6001 10.1467 18.2265 11.3805Z" stroke="#fafafa" stroke-width="2"></path> <path d="M17 4H17.2C18.9913 4 19.887 4 20.4435 4.5565C21 5.11299 21 6.00866 21 7.8V8M17 20H17.2C18.9913 20 19.887 20 20.4435 19.4435C21 18.887 21 17.9913 21 16.2V16M7 4H6.8C5.00866 4 4.11299 4 3.5565 4.5565C3 5.11299 3 6.00866 3 7.8V8M7 20H6.8C5.00866 20 4.11299 20 3.5565 19.4435C3 18.887 3 17.9913 3 16.2V16" stroke="#fafafa" stroke-width="2" stroke-linecap="round"></path> </g></svg>Register Students</a></li>
     
      <li><a href="view.php"><svg viewBox="0 0 24 24" height="1.3em" width="1.3em" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="12" cy="12" r="1" stroke="#fafafa" stroke-width="2"></circle> <path d="M18.2265 11.3805C18.3552 11.634 18.4195 11.7607 18.4195 12C18.4195 12.2393 18.3552 12.366 18.2265 12.6195C17.6001 13.8533 15.812 16.5 12 16.5C8.18799 16.5 6.39992 13.8533 5.77348 12.6195C5.64481 12.366 5.58048 12.2393 5.58048 12C5.58048 11.7607 5.64481 11.634 5.77348 11.3805C6.39992 10.1467 8.18799 7.5 12 7.5C15.812 7.5 17.6001 10.1467 18.2265 11.3805Z" stroke="#fafafa" stroke-width="2"></path> <path d="M17 4H17.2C18.9913 4 19.887 4 20.4435 4.5565C21 5.11299 21 6.00866 21 7.8V8M17 20H17.2C18.9913 20 19.887 20 20.4435 19.4435C21 18.887 21 17.9913 21 16.2V16M7 4H6.8C5.00866 4 4.11299 4 3.5565 4.5565C3 5.11299 3 6.00866 3 7.8V8M7 20H6.8C5.00866 20 4.11299 20 3.5565 19.4435C3 18.887 3 17.9913 3 16.2V16" stroke="#fafafa" stroke-width="2" stroke-linecap="round"></path> </g></svg> View Registed</a></li>
      <li><a href="latest.php">📰 Latest Content</a></li>
      <li><a href="admin.php"><svg fill="#ffffff" height="1.3em" width="1.3em" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" enable-background="new 0 0 512 512" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M448,362.7l-117.3-21.3C320,320,320,310.7,320,298.7c10.7-10.7,32-21.3,32-32c10.7-32,10.7-53.3,10.7-53.3 c5.5-8,21.3-21.3,21.3-42.7s-21.3-42.7-21.3-53.3C362.7,32,319.2,0,256,0c-60.5,0-106.7,32-106.7,117.3c0,10.7-21.3,32-21.3,53.3 s15.2,35.4,21.3,42.7c0,0,0,21.3,10.7,53.3c0,10.7,21.3,21.3,32,32c0,10.7,0,21.3-10.7,42.7L64,362.7C21.3,373.3,0,448,0,512h512 C512,448,490.7,373.3,448,362.7z"></path> </g></svg> Admin</a></li>
      <li><a href="../index.php" onclick="return confirm('Log Out?');"><svg viewBox="0 0 24 24" fill="none" height="1.3em" width="1.3em" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M14 20H6C4.89543 20 4 19.1046 4 18L4 6C4 4.89543 4.89543 4 6 4H14M10 12H21M21 12L18 15M21 12L18 9" stroke="#f5f5f5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg> Logout</a></li>
    </ul>
  </aside>

  <!-- Content Area -->
    <main class="main-content" >
            <section class="card"  style="background-color: #094594; color: white;">
    <h1>Edit Content  <?php echo $row['id']; ?></h1>
    <?php if (!empty($errors)): ?>
      <div style="color:red;"><ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <div>
        <label>Image 1</label><br>
        <?php if (!empty($row['image1']) && file_exists(dirname(__DIR__).'/'.ltrim($row['image1'], '/'))): ?>
          <img class="preview" src="<?php echo htmlspecialchars('../'.$row['image1']); ?>" alt=""  style= "height: auto; width: 20%;">
        <?php endif; ?>
        <br><br>
        <input type="file" name="image1" accept="image/*" >
      </div>

      <div>
        <label>Image 2</label><br>
        <?php if (!empty($row['image2']) && file_exists(dirname(__DIR__).'/'.ltrim($row['image2'], '/'))): ?>
          <img class="preview" src="<?php echo htmlspecialchars('../'.$row['image2']); ?>" alt=""   style= "height: auto; width: 20%;">
        <?php endif; ?>
        <br><br>
        <input type="file" name="image2" accept="image/*">
      </div>

      <div>
        <label>Text 1</label>
        <input type="text" name="text1" value="<?php echo htmlspecialchars($row['text1']); ?>" style="width:100%;">
      </div>

      <div>
        <label>Text 2</label>
        <input type="text" name="text2" value="<?php echo htmlspecialchars($row['text2']); ?>" style="width:100%;">
      </div>

      <div style="margin-top:10px;">
        <button type="submit">Save</button>
        <a href="latest.php" style="margin-left:10px;">Cancel</a>
      </div>
    </form>
    <h4>Copy Right All rights reserved &copy; 2025</h4>
        </section>
  </main>

  <script src="script.js"></script>
</body>
</html>







