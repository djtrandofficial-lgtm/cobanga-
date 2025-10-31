<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>COBANGA WEBSITE</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5"  style="color: #2376f2" >
            <h2 class="m-0 text-primary" style="color: #2376f2; "><i class=""> <img src="./img/cobanga_logo.png" alt="" style="height: 1.8em; width: 1.8em; "></i><b class="coba">COBANGA</b></h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.php" class="nav-item nav-link active">Home</a>
                <a href="about.php" class="nav-item nav-link">About</a>
                <a href="courses.php" class="nav-item nav-link">Courses</a>
                 <a href="./one/reso.php" class="nav-item nav-link">Resourses</a>
                <a href="team.php" class="nav-item nav-link">Our Team</a>
                <a href="contact.php" class="nav-item nav-link">Contact</a>
            </div>
            <a href="./form.php" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Join Now<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <?php
                // Enable error reporting for debugging
                error_reporting(E_ALL);
                ini_set('display_errors', 1);
                
                // Default image path
                $carousel_image = 'img/carousel-1.jpg';
                
                try {
                    // Connect to database with error handling
                    $conn = mysqli_connect('localhost', 'root', '', 'cobanga_db');
                    if (!$conn) {
                        error_log("Database connection failed: " . mysqli_connect_error());
                        throw new Exception("Database connection failed");
                    }
                    
                    // Debug database connection
                    error_log("Database connected successfully for carousel image");
                    
                    // Get the latest image from content table with proper error handling
                    $sql = "SELECT id, image1 FROM content WHERE image1 IS NOT NULL AND TRIM(image1) != '' ORDER BY id DESC LIMIT 1";
                    $result = mysqli_query($conn, $sql);
                    
                    if (!$result) {
                        error_log("Query failed: " . mysqli_error($conn));
                        throw new Exception("Failed to query carousel image");
                    }
                    
                    // Debug query execution
                    error_log("Carousel image query executed successfully");
                    
                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);
                        error_log("Found carousel image row with ID: " . $row['id']);
                        
                        if (!empty($row['image1'])) {
                            $db_image = trim($row['image1']);
                            
                            // Try multiple path variations
                            $possible_paths = [
                                ['path' => __DIR__ . '/' . $db_image, 'url' => $db_image],
                                ['path' => __DIR__ . '/uploads/' . basename($db_image), 'url' => 'uploads/' . basename($db_image)],
                                ['path' => __DIR__ . '/' . basename($db_image), 'url' => basename($db_image)]
                            ];
                            
                            foreach ($possible_paths as $path_info) {
                                if (file_exists($path_info['path'])) {
                                    $carousel_image = $path_info['url'];
                                    error_log("Found carousel image at: " . $path_info['path']);
                                    echo "<!-- Found carousel image at: " . $path_info['url'] . " -->";
                                    break;
                                }
                            }
                            
                            if ($carousel_image === 'img/carousel-1.jpg') {
                                error_log("Could not find carousel image file: " . $db_image);
                                echo "<!-- Could not find carousel image file: " . $db_image . " -->";
                            }
                        } else {
                            error_log("Empty image1 value in database");
                            echo "<!-- Empty image1 value in database -->";
                        }
                    } else {
                        error_log("No carousel images found in database");
                        echo "<!-- No carousel images found in database -->";
                    }
                    
                    mysqli_close($conn);
                    
                } catch (Exception $e) {
                    error_log("Error loading carousel image: " . $e->getMessage());
                    echo "<!-- Error loading carousel image: " . $e->getMessage() . " -->";
                }
                ?>
                <img class="img-fluid" 
                     src="<?php echo htmlspecialchars($carousel_image, ENT_QUOTES); ?>" 
                     alt="Carousel image" 
                     style="width: 100%; height: 100%; object-fit: cover;"
                     onerror="this.src='img/carousel-1.jpg'' ">

                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Get Needed knowledge</h5>
                                <h1 class="display-3 text-white animated slideInDown">College Baptiste De Ngarama(COBANGA)</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Welcome to COBANGA School we are providing skills and knowledge on our students becouse  it's our goal more</p>
                                <a href="./readmore.php" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a>
                                <a href="./form.php" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="img/carousel-2.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Get Needed knowledge</h5>
                                <h1 class="display-3 text-white animated slideInDown">College Baptiste De Ngarama(COBANGA)</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Welcome in COBANGA School we are providing skills and knowledge on our students becouse  tha's our goal more</p>
                                <a href="./readmore.php" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a>
                                <a href="./form.php" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Join Now</a>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-graduation-cap text-primary mb-4"></i>
                            <!-- <h5 class="mb-3">Software Development</h5>
                            <p>is that it gives you the ability to create solutions to real-world problems using technology.</p> -->

                                     <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM about_content");
    while($row = mysqli_fetch_array($content)) {
        echo "<h3>" . $row['head_text1'] . "</h3>";
        echo "<p>" . $row['title1'] . "</p>";
    }
    ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-globe text-primary mb-4"></i>
                            <!-- <h5 class="mb-3">Tourism</h5>
                            <p>is that it allows you to explore different cultures and places while building a global career.</p> -->
                                                             <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM about_content");
    while($row = mysqli_fetch_array($content)) {
        echo "<h3>" . $row['head_text2'] . "</h3>";
        echo "<p>" . $row['title2'] . "</p>";
    }
    ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-home text-primary mb-4"></i>
                                                           <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM about_content");
    while($row = mysqli_fetch_array($content)) {
        echo "<h3>" . $row['head_text3'] . "</h3>";
        echo "<p>" . $row['title3'] . "</p>";
    }
    ?>
                            <!-- <h5 class="mb-3">Acounting</h5>
                           <p>is that it helps you understand and manage money effectively.</p> -->
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                            <!-- <h5 class="mb-3">O'level</h5>
                            <p>is that it builds a strong foundation of knowledge and skills for your future education and career</p> -->

                                                               <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM about_content");
    while($row = mysqli_fetch_array($content)) {
        echo "<h3>" . $row['head_text4'] . "</h3>";
        echo "<p>" . $row['title4'] . "</p>";
    }
    ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                   <?php
                        // Enable error reporting for debugging
                        error_reporting(E_ALL);
                        ini_set('display_errors', 1);
                        
                        // Set default image
                        $image_about = 'img/about.jpg';
                        
                        // Connect to database with error handling
                        $conn = mysqli_connect('localhost', 'root', '', 'cobanga_db');
                        if (!$conn) {
                            error_log("Database connection failed: " . mysqli_connect_error());
                        } else {
                            // Debug database connection
                            error_log("Database connected successfully");
                            
                            // Get the latest uploaded image from content table
                            $sql = "SELECT id, image2 FROM content ORDER BY id DESC LIMIT 1";
                            $result = mysqli_query($conn, $sql);
                            
                            if (!$result) {
                                error_log("Query failed: " . mysqli_error($conn));
                            } else {
                                // Debug query results
                                error_log("Query executed successfully");
                                
                                if (mysqli_num_rows($result) > 0) {
                                    $row = mysqli_fetch_assoc($result);
                                    error_log("Found row with ID: " . $row['id'] . " and image2: " . $row['image2']);
                                    
                                    if (!empty($row['image2'])) {
                                        $db_image = trim($row['image2']);
                                        
                                        // Try multiple path combinations
                                        $possible_paths = [
                                            $db_image,
                                            'uploads/' . basename($db_image),
                                            '../uploads/' . basename($db_image),
                                            'dash/uploads/' . basename($db_image),
                                            basename($db_image)
                                        ];
                                        
                                        error_log("Checking paths for image: " . $db_image);
                                        foreach ($possible_paths as $path) {
                                            $full_path = __DIR__ . '/' . $path;
                                            error_log("Checking path: " . $full_path);
                                            
                                            if (file_exists($full_path)) {
                                                $image_about = $path;
                                                error_log("Found image at: " . $full_path);
                                                break;
                                            }
                                        }
                                    } else {
                                        error_log("image2 field is empty in the database");
                                    }
                                } else {
                                    error_log("No rows found in content table");
                                }
                            }
                            mysqli_close($conn);
                        }
                        
                        error_log("Final image path selected: " . $image_about);
                        ?>
                        <img class="img-fluid position-absolute w-100 h-100" 
                             src="<?php echo htmlspecialchars($image_about, ENT_QUOTES); ?>" 
                             alt="About image" 
                             style="object-fit: cover;"
                             onerror="this.src='img/about.jpg'">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                    <h1 class="mb-4">Welcome to  Cobanga</h1>
                    <p class="mb-4">Welcome to our school, we are happy to see you and get to know you. You with your children are invited to
                                                  come. your children are blessed of being taught by professional teachers so that the students can succeed. </p>
                    <p class="mb-4">We have departments such as Software Development, Tourism, Accounting, and O’Level.</p>
                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>For the  win</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Discpline</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Skills and knowledge</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Hardworking and Smartness</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Having Purpose in life</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>To get Values</p>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="./readmore.php">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Categories Start -->
    <div class="container-xxl py-5 category">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Categories</h6>
                <h1 class="mb-5">Courses Categories</h1>
            </div>
            <div class="row g-3">
                <div class="col-lg-7 col-md-6">
                    <div class="row g-3">
                        <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="img/cat-1.jpg" alt="">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">Tourism</h5>
                                    <small class="text-primary">10 Courses</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="img/cat-2.jpg" alt="">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">Software Development</h5>
                                    <small class="text-primary">16 Courses</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="img/cat-3.jpg" alt="">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">Accounting</h5>
                                    <small class="text-primary">12 Courses</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                    <a class="position-relative d-block h-100 overflow-hidden" href="">
                        <img class="img-fluid position-absolute w-100 h-100" src="img/cat-4.jpg" alt="" style="object-fit: cover;">
                        <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin:  1px;">
                            <h5 class="m-0">O'Level</h5>
                            <small class="text-primary">13  Courses</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Categories Start -->


    <!-- Courses Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
                <h1 class="mb-5">Popular Courses</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="img/acc.jpg" alt="">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="readmore.php" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="./form.php" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                                                <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM courses_fees ");
    while($row = mysqli_fetch_array($content)) {
        echo "<h3>"."Frw" . $row['accfees'] . "</h3>";
      
    }
    ?>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Accounting & investment Course for Beginners</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>N.Moise</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>24 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>30 Students</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="img/course-2.jpg" alt="">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="readmore.php" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="./form.php" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                                                <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM courses_fees ");
    while($row = mysqli_fetch_array($content)) {
        echo "<h3>"."Frw" . $row['sodfees'] . "</h3>";
      
    }
    ?>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Software Development & Web Development Course for Beginners</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>T.Erick</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>24 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>33 Students</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            

                            <img class="img-fluid" src="img/cat-3.jpg" alt="">


                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="readmore.php" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="./form.php" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                                                <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM courses_fees ");
    while($row = mysqli_fetch_array($content)) {
        echo "<h3>"."Frw" . $row['torfees'] . "</h3>";
      
    }
    ?>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Tourism & Course for Beginners, Discover the world through travel</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>N.Modeste</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>24 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>30 Students</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Instructors</h6>
                <h1 class="mb-5">Expert Instructors</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img/team-1.jpg" alt="">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <!-- <h5 class="mb-0">NTEZIRYAYO Herman</h5> -->

                            <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM staff");
    while($row = mysqli_fetch_array($content)) {
        echo "<h5>" . $row['head'] . "</h5>";
    
    }
    ?>
    
                            


                            <small>Head Master</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img/team-2.jpg" alt="">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <!-- <h5 class="mb-0">Mbarushimana Randourd</h5> -->
                      <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM staff");
    while($row = mysqli_fetch_array($content)) {
        echo "<h5>" . $row['direct'] . "</h5>";
    
    }
    ?>

                            <small>Director of study</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img/team-3.jpg" alt="">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <!-- <h5 class="mb-0">Ndangurura Moise</h5> -->
                     <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM staff");
    while($row = mysqli_fetch_array($content)) {
        echo "<h5>" . $row['burser'] . "</h5>";
    
    }
    ?>



                            <small>Accountant</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img/team-4.jpg" alt="">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <!-- <h5 class="mb-0">an known</h5> -->

                     <?php
                        
        $con=mysqli_connect("localhost","root","","cobanga_db");

    $content = mysqli_query($con, "SELECT * FROM staff");
    while($row = mysqli_fetch_array($content)) {
        echo "<h5>" . $row['displine'] . "</h5>";
    
    }
    ?>



                            <small>Director Of Discpline</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Testimonial Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">Testimonial</h6>
                <h1 class="mb-5">Our Students Say!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="img/testimonial-1.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">Kwizera Bertrand</h5>
                    <p>Profession</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">My name is kwizera bertrand from study  L5 SOD and i am responsible for representing my fellow students at school and helping them(students) to solve  problems they may have </p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="img/testimonial-2.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">Umuhire valant</h5>
                    <p>Profession</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">My name is Umuhire Valant  from study L5 SOD and i am responsible for representing my fellow students at school and helping them(students) to solve the problems they may have</p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="img/testimonial-3.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">Kaliza Belinda</h5>
                    <p>Profession</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">My name is Kaliza Belinda from study  S2A and i am responsible for representing my fellow students at school and helping them(students) to solve the problems they may have</p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="img/testimonial-4.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">Munyamaliza Elissa</h5>
                    <p>Profession</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">My name is Munyamariza Elissa from study  L5 Sod and i am responsible for representing my fellow students at school and helping  them(students) to solve the problems they may have</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
        

     <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Quick Link</h4>
                    <a class="btn btn-link" href="">About Us</a>
                    <a class="btn btn-link" href="">Contact Us</a>
                    <a class="btn btn-link" href="">Privacy Policy</a>
                    <a class="btn btn-link" href="">Terms & Condition</a>
                    <a class="btn btn-link" href="">FAQs & Help</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Gatsibo_Ngarama</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+250 784046244</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>collegebaptistedengarama<br>@gmail.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/watch?v=QmXOCrDETGw"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/watch?v=QmXOCrDETGw"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/watch?v=QmXOCrDETGw"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/watch?v=QmXOCrDETGw"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Gallery</h4>
                    <div class="row g-2 pt-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-1.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Newsletter</h4>
                    <p>Share your thoughts or idea here.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <a href="./SignUp.php"><button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">cobanga@</a>, All Right Reserved.

                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                        Designed By <a class="border-bottom" href="#">Kwizera Bertrand $ Umuhire Valante</a><br><br>
                        Distributed By <a class="border-bottom" href="#">Head Teacher</a>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="">Home</a>
                            <a href="">Cookies</a>
                            <a href="">Help</a>
                            <a href="">FQAs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



<script>
window.addEventListener('mouseover', initLandbot, { once: true });
window.addEventListener('touchstart', initLandbot, { once: true });
var myLandbot;
function initLandbot() {
  if (!myLandbot) {
    var s = document.createElement('script');
    s.type = "module"
    s.async = true;
    s.addEventListener('load', function() {
      var myLandbot = new Landbot.Livechat({
        configUrl: 'https://storage.googleapis.com/landbot.online/v3/H-3136699-WMPTMOT3FVA3858Y/index.json',
      });
    });
    s.src = 'https://cdn.landbot.io/landbot-3/landbot-3.0.0.mjs';
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
  }
}
</script>



    <!-- Footer End -->


    <!-- Back to Top -->

    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top" ><i class="bi bi-arrow-up"></i></a>



    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>