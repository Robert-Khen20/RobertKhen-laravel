<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Gym Template">
    <meta name="keywords" content="Gym, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>RK GYM | Bmi-Calculator</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:300,400,500,600,700&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="../../../robert_khen/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="../../../robert_khen/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="../../../robert_khen/css/flaticon.css" type="text/css">
    <link rel="stylesheet" href="../../../robert_khen/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="../../../robert_khen/css/barfiller.css" type="text/css">
    <link rel="stylesheet" href="../../../robert_khen/css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="../../../robert_khen/css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="../../../robert_khen/css/style.css" type="text/css">
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Offcanvas Menu Section Begin -->
    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="canvas-close">
            <i class="fa fa-close"></i>
        </div>
        <div class="canvas-search search-switch">
            <i class="fa fa-search"></i>
        </div>
        <nav class="canvas-menu mobile-menu">
            <ul>
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('class-details') }}">Classes</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="{{ route('team') }}">Our Team</a></li>
                <li><a href="#">Pages</a>
                    <ul class="dropdown">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('class-timetable') }}">Classes timetable</a></li>
                        <li><a href="{{ route('bmi-calculator') }}">Bmi calculate</a></li>
                        <li><a href="{{ route('team') }}">Our Team</a></li>
                        <<li><a href="{{ route('gallery') }}">Gallery</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
        <div id="mobile-menu-wrap"></div>
        <div class="canvas-social">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-youtube-play"></i></a>
            <a href="#"><i class="fa fa-instagram"></i></a>
        </div>
    </div>
    <!-- Offcanvas Menu Section End -->

    <!-- Header Section Begin -->
    <header class="header-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3">
                    <div class="logo">
                        <a href="{{ route('dashboard') }}">
                            <img src="../../../robert_khen/img/bg.png" alt="">
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="nav-menu">
                        <ul>
                            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('class-details') }}">Classes</a></li>
                            <li><a href="{{ route('services') }}">Services</a></li>
                            <li><a href="{{ route('team') }}">Our Team</a></li>
                            <li class="active"><a href="#">Pages</a>
                                <ul class="dropdown">
                                    <li><a href="{{ route ('about') }}">About us</a></li>
                                    <li><a href="{{ route('class-timetable') }}">Classes timetable</a></li>
                                    <li><a href="{{ route('bmi-calculator') }}">Bmi calculate</a></li>
                                    <li><a href="{{ route('team') }}">Our team</a></li>
                                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                                </ul>
                            </li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        <div class="logout-container">
                            <li><a href="" class="btn" onclick="event.preventDefault();
                                       document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }} " method="POST">
                                @csrf
                                </form>
                            </li>
                        </div>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-3">
                    <div class="top-option">
                        <div class="to-search search-switch">
                            <i class="fa fa-search"></i>
                        </div>
                        <div class="to-social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-youtube-play"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="canvas-open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>
    <!-- Header End -->

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg" data-setbg="../../../robert_khen/img/breadcrumb-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb-text">
                        <h2>BMI calculator</h2>
                        <div class="bt-option">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <a href="#">Pages</a>
                            <span>BMI calculator</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- BMI Calculator Section Begin -->
    <section class="bmi-calculator-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="section-title chart-title">
                        <span>check your body</span>
                        <h2>BMI CALCULATOR CHART</h2>
                    </div>
                    <div class="chart-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Bmi</th>
                                    <th>WEIGHT STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="point">Below 18.5</td>
                                    <td>Underweight</td>
                                </tr>
                                <tr>
                                    <td class="point">18.5 - 24.9</td>
                                    <td>Healthy</td>
                                </tr>
                                <tr>
                                    <td class="point">25.0 - 29.9</td>
                                    <td>Overweight</td>
                                </tr>
                                <tr>
                                    <td class="point">30.0 - and Above</td>
                                    <td>Obese</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="section-title chart-calculate-title">
                        <span>check your body</span>
                        <h2>CALCULATE YOUR BMI</h2>
                    </div>
                    <div class="chart-calculate-form">
                        <p>Body Mass Index (BMI) is a simple calculation using a person’s height and weight to estimate body fat and 
                            assess overall health. Use our BMI calculator to find out if you're within a healthy range and get 
                            personalized fitness guidance.</p>
                        <form id="bmiForm" action="#">
                            <div class="row">
                                <div class="col-sm-6">
                                    <input type="text" id="height" placeholder="Height / cm">
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" id="weight" placeholder="Weight / kg">
                                </div>

                                <div class="col-sm-6">
                                    <input type="text" id="age" placeholder="Age">
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" id="sex" placeholder="Sex">
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit">Calculate</button>
                                </div>
                            </div>
                        </form>
                        <div id="result" style="margin-top: 20px; font-size: 18px; color:white; font-weight: bold; "></a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- BMI Calculator Section End -->

    <!-- Get In Touch Section Begin -->
    <div class="gettouch-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="gt-text">
                        <i class="fa fa-map-marker"></i>
                        <p>Banahaw, Valencia, Alegria<br/> Cebu City</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gt-text">
                        <i class="fa fa-mobile"></i>
                        <ul>
                            <li>09198450024</li>
                            
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gt-text email">
                        <i class="fa fa-envelope"></i>
                        <p>yangkinrobertkhen9@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Get In Touch Section End -->

    <!-- Footer Section Begin -->
    <section class="footer-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="fs-about">
                        <div class="fa-logo">
                            <a href="#"><img src="../../../robert_khen/img/bg.png" alt=""></a>
                        </div>
                        <p>"Push your limits and transform your life—your strongest self starts here at RK Gym!</p>
                        <div class="fa-social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-youtube-play"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa  fa-envelope-o"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="fs-widget">
                        <h4>Useful links</h4>
                        <ul>
                            <li><a href="#">About</a></li>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Classes</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="fs-widget">
                        <h4>Support</h4>
                        <ul>
                            <li><a href="#">Login</a></li>
                            <li><a href="#">My account</a></li>
                            <li><a href="#">Subscribe</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="fs-widget">
                        <h4>Tips & Guides</h4>
                        <div class="fw-recent">
                            <h6><a href="#">Physical fitness may help prevent depression, anxiety</a></h6>
                            <ul>
                                <li>3 min read</li>
                                <li>20 Comment</li>
                            </ul>
                        </div>
                        <div class="fw-recent">
                            <h6><a href="#">Fitness: The best exercise to lose belly fat and tone up...</a></h6>
                            <ul>
                                <li>3 min read</li>
                                <li>20 Comment</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="copyright-text">
                        <p>Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer Section End -->

    <!-- Search model Begin -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form class="search-model-form">
                <input type="text" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search model end -->
     <script>
    document.getElementById("bmiForm").addEventListener("submit", function (e) {
        e.preventDefault(); // prevent form submission

        // Get input values
        const height = parseFloat(document.getElementById("height").value);
        const weight = parseFloat(document.getElementById("weight").value);

        // Validate inputs
        if (isNaN(height) || isNaN(weight) || height <= 0 || weight <= 0) {
            document.getElementById("result").innerText = "Please enter valid height and weight.";
            return;
        }

        // Calculate BMI
        const bmi = weight / ((height / 100) ** 2);
        const bmiRounded = bmi.toFixed(2);

        // Output result
        document.getElementById("result").innerText = `Your BMI is ${bmiRounded}`;
    });
    
</script>

    <!-- Js Plugins -->
    <script src="../../../robert_khen/js/jquery-3.3.1.min.js"></script>
    <script src="../../../robert_khen/js/bootstrap.min.js"></script>
    <script src="../../../robert_khen/js/jquery.magnific-popup.min.js"></script>
    <script src="../../../robert_khen/js/masonry.pkgd.min.js"></script>
    <script src="../../../robert_khen/js/jquery.barfiller.js"></script>
    <script src="../../../robert_khen/js/jquery.slicknav.js"></script>
    <script src="../../../robert_khen/js/owl.carousel.min.js"></script>
    <script src="../../../robert_khen/js/main.js"></script>



</body>

</html>