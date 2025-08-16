<!DOCTYPE html>
<html class="no-js" lang="">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title><?php echo $pageTitle; ?></title>
        <meta name="description" content="Welcome to KNUST Management System">
        <meta name="author" content="CHARRLES OWUSU ASARE>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Place favicon.ico in the root directory -->

        <link rel="stylesheet" href="css/normalize.css">
        <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="fonts/stylesheet.css">
        <link rel="stylesheet" href="css/main.css">
        <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    </head>
    <body>
        <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->

        <!-- Add your site or application content here -->
       <header class="container header_area fix" style="background-color: #E6C200; position: relative; height: 80px;">  
    <div class="logo" style="float: left; margin-left: 20px;">
        <img src="img/knust.png" alt="KNUST Logo" style="width: 75px; height: auto;">
    </div>

    <div class="top-text" style="text-align: center; line-height: 80px; font-size: 26px; font-weight: 700; color: white;">
        Welcome to KNUST 
    </div>

    <!-- Time & Date -->
    <div id="datetime" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); text-align: right; font-weight: 500; line-height: 1.4; color: white;">
        <div id="time"></div>
        <div id="date"></div>
    </div>
</header>

<script>
    function updateDateTime() {
        const now = new Date();

        // Format Time (e.g., 14:35:22)
        const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
        document.getElementById('time').innerText = `Time: ${now.toLocaleTimeString('en-GB', timeOptions)}`;

        // Format Date with Day (e.g., Saturday, 16th August, 2025)
        const day = now.getDate();
        const daySuffix = (d) => {
            if (d > 3 && d < 21) return 'th';
            switch (d % 10) {
                case 1: return 'st';
                case 2: return 'nd';
                case 3: return 'rd';
                default: return 'th';
            }
        };
        const weekday = now.toLocaleString('default', { weekday: 'long' });
        const month = now.toLocaleString('default', { month: 'long' });
        const year = now.getFullYear();
        document.getElementById('date').innerText = `Date: ${weekday}, ${day}${daySuffix(day)} ${month}, ${year}`;
    }

    setInterval(updateDateTime, 1000); // Update every second
    updateDateTime(); // Initial call
</script>


            
                  
        
                </div>
            </div>
        </header>
        <div class="maincontent container fix">
            <div id="stickerside" style="background-color: #002366"> <!-- Changed color to deep blue -->
        <div class="sidebar fix" style="background-color:  #004d00"> <!-- Reduced Yellow -->



                        <ul style="margin-right: 20px;">
                            <li><span class="spcl"><i class="fa fa-server" aria-hidden="true"></i> Administrator</span></li>
                                <ul>
                                    <li><a href="index.php"><i class="fa fa-sign-in" aria-hidden="true"></i> Login</a></li>
                                </ul>
                            
                            <li><span class="spcl"><i class="fa fa-male" aria-hidden="true"></i> Faculty Area</span></li>
                                <ul>
                                    <li><a href="facultylogin.php"><i class="fa fa-sign-in" aria-hidden="true"></i> Login</a></li>
                                    <li><a href="fct_single_profile.php"><i class="fa fa-user" aria-hidden="true"></i> Profile</a></li>
                                    <li><a href="class_att.php"><i class="fa fa-database" aria-hidden="true"></i> Class Attendance</a></li>
                                </ul>
                            
                            <li><span class="spcl"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Student Area</span></li>
                                <ul>
                                    <li><a href="st_login.php"><i class="fa fa-sign-in" aria-hidden="true"></i> Login</a></li>
                                    <li><a href="st_reg.php"><i class="fa fa-user-plus" aria-hidden="true"></i> Register</a></li>
                                    <li><a href="st_profile.php"><i class="fa fa-user" aria-hidden="true"></i> Profile</a></li>
                                    <li><a href="#"><i class="fa fa-outdent" aria-hidden="true"></i> Result</a></li>
                                </ul>
                            
                        
                        </ul>
                    
                    </div>
                </div>
                <div class="content fix">
