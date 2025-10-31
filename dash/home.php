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
  <title>COBANGA Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- <link rel="stylesheet" href="style.css"> -->
  <link rel="stylesheet" href="sty.css">


  <style>



  
    /* Main Content */
    .main-content {
      margin-left: 250px;
      flex: 1;
      padding: 20px;
    }

    header h1 {
      text-align: center;
      color: #292929ff;
    }

    /* Cards */
    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 30px;
    }

    .card {
      flex: 1 1 30%;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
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
      padding: 15px;
      background: #f9f9f9;
    }

    .blue { background: #3a57e8; }
    .green { background: #309e05ff; }
    .orange { background: #dc8408ff; }
    .red { background: #37a10d; }
    .light-orange { background: #d09005ff; }

    h3 {
      margin: 0;
      color: #202020ff;
    }

    /* Charts Section */
    .charts {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 20px;
      margin-top: 40px;
    }

    .chart-card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    canvas {
      width: 100% !important;
      height: 300px !important;
    }

    footer {
      text-align: center;
      margin-top: 50px;
      color: #242323ff;
    }

    @media(max-width:768px){
      .main-content {
        margin-left: 0;
      }
      .sidebar {
        position: relative;
        width: 100%;
        min-height: auto;
      }
      .charts {
        grid-template-columns: 1fr;
      }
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
      <li><a href="./doc.php">📃 Courses Content </a></li>
      <li><a href="./team.php">📃 Team Content</a></li>
      <li><a href="register.php"><svg viewBox="0 0 24 24" height="1.3em" width="1.3em" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="12" cy="12" r="1" stroke="#fafafa" stroke-width="2"></circle> <path d="M18.2265 11.3805C18.3552 11.634 18.4195 11.7607 18.4195 12C18.4195 12.2393 18.3552 12.366 18.2265 12.6195C17.6001 13.8533 15.812 16.5 12 16.5C8.18799 16.5 6.39992 13.8533 5.77348 12.6195C5.64481 12.366 5.58048 12.2393 5.58048 12C5.58048 11.7607 5.64481 11.634 5.77348 11.3805C6.39992 10.1467 8.18799 7.5 12 7.5C15.812 7.5 17.6001 10.1467 18.2265 11.3805Z" stroke="#fafafa" stroke-width="2"></path> <path d="M17 4H17.2C18.9913 4 19.887 4 20.4435 4.5565C21 5.11299 21 6.00866 21 7.8V8M17 20H17.2C18.9913 20 19.887 20 20.4435 19.4435C21 18.887 21 17.9913 21 16.2V16M7 4H6.8C5.00866 4 4.11299 4 3.5565 4.5565C3 5.11299 3 6.00866 3 7.8V8M7 20H6.8C5.00866 20 4.11299 20 3.5565 19.4435C3 18.887 3 17.9913 3 16.2V16" stroke="#fafafa" stroke-width="2" stroke-linecap="round"></path> </g></svg>Register Students</a></li>
        <li><a href="./add.php">📃 Add Number Student</a></li>
     <li><a href="./perfomance.php">📃 Add Perfomance Student</a></li>

      <li><a href="view.php"><svg viewBox="0 0 24 24" height="1.3em" width="1.3em" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="12" cy="12" r="1" stroke="#fafafa" stroke-width="2"></circle> <path d="M18.2265 11.3805C18.3552 11.634 18.4195 11.7607 18.4195 12C18.4195 12.2393 18.3552 12.366 18.2265 12.6195C17.6001 13.8533 15.812 16.5 12 16.5C8.18799 16.5 6.39992 13.8533 5.77348 12.6195C5.64481 12.366 5.58048 12.2393 5.58048 12C5.58048 11.7607 5.64481 11.634 5.77348 11.3805C6.39992 10.1467 8.18799 7.5 12 7.5C15.812 7.5 17.6001 10.1467 18.2265 11.3805Z" stroke="#fafafa" stroke-width="2"></path> <path d="M17 4H17.2C18.9913 4 19.887 4 20.4435 4.5565C21 5.11299 21 6.00866 21 7.8V8M17 20H17.2C18.9913 20 19.887 20 20.4435 19.4435C21 18.887 21 17.9913 21 16.2V16M7 4H6.8C5.00866 4 4.11299 4 3.5565 4.5565C3 5.11299 3 6.00866 3 7.8V8M7 20H6.8C5.00866 20 4.11299 20 3.5565 19.4435C3 18.887 3 17.9913 3 16.2V16" stroke="#fafafa" stroke-width="2" stroke-linecap="round"></path> </g></svg> View Registed</a></li>
      <li><a href="latest.php">📃 Latest Content</a></li>
      <li><a href="admin.php"><svg fill="#ffffff" height="1.3em" width="1.3em" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" enable-background="new 0 0 512 512" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M448,362.7l-117.3-21.3C320,320,320,310.7,320,298.7c10.7-10.7,32-21.3,32-32c10.7-32,10.7-53.3,10.7-53.3 c5.5-8,21.3-21.3,21.3-42.7s-21.3-42.7-21.3-53.3C362.7,32,319.2,0,256,0c-60.5,0-106.7,32-106.7,117.3c0,10.7-21.3,32-21.3,53.3 s15.2,35.4,21.3,42.7c0,0,0,21.3,10.7,53.3c0,10.7,21.3,21.3,32,32c0,10.7,0,21.3-10.7,42.7L64,362.7C21.3,373.3,0,448,0,512h512 C512,448,490.7,373.3,448,362.7z"></path> </g></svg> Admin</a></li>
      <li><a href="../index.php" onclick="return confirm('Log Out?');"><svg viewBox="0 0 24 24" fill="none" height="1.3em" width="1.3em" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M14 20H6C4.89543 20 4 19.1046 4 18L4 6C4 4.89543 4.89543 4 6 4H14M10 12H21M21 12L18 15M21 12L18 9" stroke="#f5f5f5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg> Logout</a></li>
    </ul>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <header>
      <h1>Welcome To COBANGA Dashboard</h1>
    </header>

    <!-- Summary Cards -->
    <div class="container">
      <div class="card">
        <div class="card-header blue">
          <?php
          $con=mysqli_connect("localhost","root","","cobanga_db");
          $query=mysqli_query($con,"SELECT COUNT(*) as total FROM register");
          $row=mysqli_fetch_array($query);
          echo $row['total'];
          ?>
        </div>
        <div class="card-body"><h3>Total Registered</h3></div>
      </div>

      <div class="card">
        <div class="card-header green">4</div>
        <div class="card-body"><h3>Subjects</h3></div>
      </div>

      <div class="card">
        <div class="card-header orange">12</div>
        <div class="card-body"><h3>Total Staff</h3></div>
      </div>

      <div class="card">
        <div class="card-header red">
          <?php
          $q=mysqli_query($con,"SELECT * FROM total");
          $r=mysqli_fetch_array($q);
          echo $r['boy'];
          ?>
        </div>
        <div class="card-body"><h3>Total Boys</h3></div>
      </div>

      <div class="card">
        <div class="card-header light-orange">
          <?php
          $q2=mysqli_query($con,"SELECT * FROM total");
          $r2=mysqli_fetch_array($q2);
          echo $r2['girl'];
          ?>
        </div>
        <div class="card-body"><h3>Total Girls</h3></div>
      </div>

      <div class="card">
        <div class="card-header blue">
          <?php
          $query = mysqli_query($con, "SELECT SUM(boy + girl ) AS total_sum FROM total ");
          $row = mysqli_fetch_array($query);
          echo $row['total_sum'];
          ?>
        </div>
        <div class="card-body"><h3>Total Students</h3></div>
      </div>
    </div>

    <!-- Charts -->
    <div class="charts">
      <div class="chart-card">
        <h3>O'Level Performance (Per Term)</h3>
        <canvas id="olevelChart"></canvas>
      </div>

      <div class="chart-card">
        <h3>A'Level Performance (Per Term)</h3>
        <canvas id="alevelChart"></canvas>
      </div>

      <div class="chart-card" style="grid-column: 1 / span 2;">
        <h3>Combined Performance</h3>
        <canvas id="combinedChart"></canvas>
      </div>
    </div>

    <footer>© 2025 COBANGA. All rights reserved.</footer>
  </main>

  <!-- Charts JS -->
  <script>
    const olevelCtx = document.getElementById('olevelChart');
    new Chart(olevelCtx, {
      type: 'bar',
      data: {
        labels: ['Term 1', 'Term 2', 'Term 3'],
        datasets: [{
          label: 'O\'Level Pass %',
          data: [<?php
          $conn = mysqli_connect("localhost", "root", "", "cobanga_db");
          $query = mysqli_query($conn, "SELECT oo FROM perfomance ORDER BY id ASC LIMIT 1");
          $row = mysqli_fetch_array($query);
          echo $row['oo'];
          
          
          ?>,20 ,20 ],
          backgroundColor: ['#249e02ff','#4c8bf5','#2b44c2'],
          borderRadius: 10
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true, max: 100 } },
        plugins: { legend: { display: false } }
      }
    });

    const alevelCtx = document.getElementById('alevelChart');
    new Chart(alevelCtx, {
      type: 'bar',
      data: {
        labels: ['Term 1', 'Term 2', 'Term 3'],
        datasets: [{
          label: 'A\'Level Pass %',
          data: [<?php
          $conn = mysqli_connect("localhost", "root", "", "cobanga_db");
          $query = mysqli_query($conn, "SELECT aa FROM perfomance ORDER BY id ASC LIMIT 1");
          $row = mysqli_fetch_array($query);
          echo $row['aa'];

          
          ?>, 20,20 ],
          backgroundColor: ['#229802ff','#0f4ac7ff','#082ad4ff'],
          borderRadius: 10
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true, max: 100 } },
        plugins: { legend: { display: false } }
      }
    });

    const combinedCtx = document.getElementById('combinedChart');
    new Chart(combinedCtx, {
      type: 'line',
      data: {
        labels: ['Term 1', 'Term 2', 'Term 3'],
        datasets: [
          {
            label: 'O\'Level <?php
          $conn = mysqli_connect("localhost", "root", "", "cobanga_db");
          $query = mysqli_query($conn, "SELECT oo FROM perfomance ORDER BY id ASC LIMIT 1");
          $row = mysqli_fetch_array($query);
          echo $row['oo'];
          
          
          ?> %',
            data: [<?php
          $conn = mysqli_connect("localhost", "root", "", "cobanga_db");
          $query = mysqli_query($conn, "SELECT oo FROM perfomance ORDER BY id ASC LIMIT 1");
          $row = mysqli_fetch_array($query);
          echo $row['oo'];
          
          
          ?>, 20, 20],
            borderColor: '#2db703ff',
            borderWidth: 3,
            tension: 0.4
          },
          {
            label: 'A\'Level <?php
          $conn = mysqli_connect("localhost", "root", "", "cobanga_db");
          $query = mysqli_query($conn, "SELECT aa FROM perfomance ORDER BY id ASC LIMIT 1");
          $row = mysqli_fetch_array($query);
          echo $row['aa'];
          
          
          ?> % ',
            data: [<?php
          $conn = mysqli_connect("localhost", "root", "", "cobanga_db");
          $query = mysqli_query($conn, "SELECT aa FROM perfomance ORDER BY id ASC LIMIT 1");
          $row = mysqli_fetch_array($query);
          echo $row['aa'];
          
          
          ?>, 0, 0],
            borderColor: '#e7a60fff',
            borderWidth: 3,
            tension: 0.4
          }
        ]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true, max: 100 } },
        plugins: { legend: { position: 'top' } }
      }
    });
  </script>

</body>
</html>
