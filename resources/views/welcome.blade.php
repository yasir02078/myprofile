
@if(session('success'))
<div class="alert alert-success">  {{ session('success') }}</div> @endif

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Start your development with Meyawo landing page.">
    <link rel="icon" type="image/png" href="{{ asset('logos/ame.png') }}">
    <meta name="author" content="Devcrud">
    <title>CV</title>
    <!-- font icons -->
    <link rel="stylesheet" href="assets/vendors/themify-icons/css/themify-icons.css">
    <!-- Bootstrap + Meyawo main styles -->
    <link rel="stylesheet" href="assets/css/meyawo.css">
</head>

<body data-spy="scroll" data-target=".navbar" data-offset="40" id="home">

    <!-- Page Navbar -->
    <nav class="custom-navbar" data-spy="affix" data-offset-top="20">
        <div class="container">
         <a href="{{ route('records.index') }}">  <img src="{{ asset('logos/ame.png') }}"  alt="AME Logo" width="50" height="50" class='rounded-circle' class="me-2"/></a>
      <h3>YM</h3>
            <ul class="nav">
               
                <li class="item">
                    <a class="link" href="#about">About</a>
                </li>
                 <li class="item">
                    <a class="link" href="#service">Qualification</a>
                </li>
                <li class="item">
                    <a class="link" href="#portfolio">Trainings</a>
                </li>
                

                <li class="item">
                    <a class="link" href="#contact">Contact</a>
                </li>
                
            </ul>
            <a href="javascript:void(0)" id="nav-toggle" class="hamburger hamburger--elastic">
                <div class="hamburger-box">
                    <div class="hamburger-inner"></div>
                </div>
            </a>
        </div>
    </nav><!-- End of Page Navbar -->

    <!-- page header -->
    <header id="home" class="header">
        <div class="overlay"></div>
        <div class="header-content container">
            <h1 class="header-title">
                <span class="up">HI!</span>
                <span class="down">I am Yasir Munir</span>
            </h1>
            <p class="header-subtitle">Aircraft Engineer</p>

            
        </div>
    </header><!-- end of page header -->

    <!-- about section -->
    <section class="section pt-0" id="about">
        <!-- container -->
        <div class="container text-center">
            <!-- about wrapper -->
            <div class="about">
                <div class="about-img-holder">
                    <img src="assets/imgs/man.png" class="about-img"
                        alt="Download free bootstrap 4 landing page, free boootstrap 4 templates, Download free bootstrap 4.1 landing page, free boootstrap 4.1.1 templates, meyawo Landing page">
                </div>
                <div class="about-caption">
                    <p class="section-subtitle">Who Am I ?</p>
                    <h2 class="section-title mb-3">About Me</h2>
                    <p>
                        I am an experienced Aircraft Engineer (B2) with extensive hands-on expertise in maintaining, troubleshooting, and certifying commercial aircraft, including A320, ATR, and A310 Instruments. I have also completed the theoretical element of B777 and am in the process of obtaining B1 basic qualifications.
                        <br>Throughout my career, I have worked across various domains of aviation maintenance — from line maintenance, planning, and production coordination to practical instruction on ATR and A320 aircraft. I have a proven track record of ensuring aircraft serviceability, safety, and regulatory compliance, even under challenging operational conditions.
                   <br> I am passionate about aviation engineering and continuously strive to enhance my technical skills while contributing to the safety and efficiency of airline operations. My experience reflects a balance of practical expertise, technical knowledge, and leadership in high-pressure environments.
                    </p>
                    <button class="btn-rounded btn btn-outline-primary mt-4">Download CV</button>
                </div>
            </div><!-- end of about wrapper -->
        </div><!-- end of container -->
    </section> <!-- end of about section -->

    <!-- service section -->
    <section class="section" id="service">
        <div class="container text-center">
            
            <h6 class="section-title mb-6">My Qualification</h6>
            <!-- row -->
            <div class="row justify-content-center">
                <div class="col-sm-12 col-lg-4">
                    <div class="service-card">
                        <div class="body">
                            <img src="assets/imgs/a320.png"
                                alt="img" height="60" width="60"
                                class="icon">
                            <h6 class="title">A320</h6>
                            <p class="subtitle">Certifying avionics , Using NAVx , doing Line Duties</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-lg-4">
                    <div class="service-card">
                        <div class="body">
                            <img src="assets/imgs/b777.png" height="60" width="60"
                                alt="Download free bootstrap 4 landing page, free boootstrap 4 templates, Download free bootstrap 4.1 landing page, free boootstrap 4.1.1 templates, meyawo Landing page"
                                class="icon">
                            <h6 class="title">B777</h6>
                            <p class="subtitle">Line Maintenance , Avionics</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-lg-4">
                    <div class="service-card">
                        <div class="body">
                            <img src="assets/imgs/a320.png" height="60" width="60"
                                alt="atr logo"
                                class="icon">
                            <h6 class="title">ATR</h6>
                            <p class="subtitle">ATR 42 / 72 and using NAVx  , have 8 years line experience.</p>
                        </div>
                    </div>
                </div>
                
            </div><!-- end of row -->
        </div>
    </section><!-- end of service section -->

    <!-- portfolio section -->
    <section class="section" id="portfolio">
        <div class="container text-center">
            <p class="section-subtitle">What I Did ?</p>
            <h6 class="section-title mb-6">My Trainings</h6>
            <!-- row -->
            <div class="row">
                <div class="col-md-4">
                    <a href="#" class="portfolio-card">
                        <img src="assets/imgs/a320.png" class="portfolio-card-img"
                            alt="aircraft logo">
                        <span class="portfolio-card-overlay">
                            <span class="portfolio-card-caption">
                                <h4>Basic</h5>
                                    <p class="font-weight-normal">Electrical</p>
                                    <p class="font-weight-normal">Instruments</p>
                                    <p class="font-weight-normal">COM/NAV/RADAR</p>
                            </span>
                        </span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="portfolio-card">
                        <img class="portfolio-card-img" src="assets/imgs/b777.png" class="img-responsive rounded"
                            alt="logo">
                        <span class="portfolio-card-overlay">
                            <span class="portfolio-card-caption">
                                <h4>TYPE Trainings</h5>
                                    <p class="font-weight-normal">A310 instruments / AFS</p>
                                    <p class="font-weight-normal">A320/321 Avionics / CFM 56</p>
                                    <p class="font-weight-normal">ATR 42/72 Avionics / PW2700</p>
                                    <p class="font-weight-normal">B777 Avionics/ GE</p>
                            </span>
                        </span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="portfolio-card">
                        <img class="portfolio-card-img" src="assets/imgs/b777.png" class="img-responsive rounded"
                            alt="atr logo">
                        <span class="portfolio-card-overlay">
                            <span class="portfolio-card-caption">
                                <h4>Safety </h5>
                                    <p class="font-weight-normal">CDCCL</p>
                                    <p class="font-weight-normal">SMS</p>
                                    <p class="font-weight-normal">AVIATION LEGISLATION</p>
                                    <p class="font-weight-normal">FIRE FIGHTING</p>
                                    <p class="font-weight-normal">EWIS</p>
                            </span>
                        </span>
                    </a>
                </div>
            </div><!-- end of row -->
        </div><!-- end of container -->
    </section> <!-- end of portfolio section -->


    <!-- section -->
    <section class="section-sm bg-primary">
        <!-- container -->
        <div class="container text-center text-sm-left">
            <!-- row -->
            <div class="row align-items-center">
                <div class="col-sm offset-md-1 mb-4 mb-md-0">
                    <h6 class="title text-light">Want to work with me?</h6>
                    <p class="m-0 text-light">Always feel Free to Contact & Hire me</p>
                </div>
                <div class="col-sm offset-sm-2 offset-md-3">
                    <button class="btn btn-lg my-font btn-light rounded">Hire Me</button>
                    <h1 class="section-subtitle text-light">aml02078@gmail.com</h1>
                    <h3 class="section-subtitle text-light">0092-341-2185083</h3>
                </div>
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </section> <!-- end of section -->

   

 

    <!-- contact section -->
    <section class="section" id="contact">
        <div class="container text-center">
            <p class="section-subtitle">How can you communicate?</p>
            <h6 class="section-title mb-5">Contact Me</h6>
            <!-- contact form -->
         
            <form action="{{ route('jobs.store') }}" method="POST" class="contact-form col-md-10 col-lg-8 m-auto">
                @csrf 
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <input type="text" name="name" value="{{ old('name') }}" size="50" class="form-control" placeholder="Your Name" >
                     @if($errors->has('name'))
        <div class="invalid-feedback">
            {{ $errors->first('name') }}
        </div>
    @endif
                    </div>
                    <div class="form-group col-sm-6">
                        <input type="email" name="email" class="form-control" placeholder="Enter Email" requried>
                    </div>
                     @if($errors->has('name'))
        <div class="invalid-feedback">
            {{ $errors->first('email') }}
        </div>
    @endif
                    <div class="form-group col-sm-12">
                        <textarea name="comment" id="comment" rows="6" class="form-control"
                            placeholder="Write Something"></textarea>
                    </div>
                    <div class="invalid-feedback">{{ $errors->first('comment') ?? '' }}</div>
                    <div class="form-group col-sm-12 mt-3">
                        <input type="submit" value="Send Message" class="btn btn-outline-primary rounded">
                    </div>
                </div>
            </form><!-- end of contact form -->
        </div><!-- end of container -->
    </section><!-- end of contact section -->

    <!-- footer -->
    <div class="container">
        <footer class="footer">
            <p class="mb-0">Copyright
                <script>document.write(new Date().getFullYear())</script> &copy; 
            </p>
            <div class="social-links text-right m-auto ml-sm-auto">
                <a href="javascript:void(0)" class="link"><i class="ti-facebook"></i></a>
                <a href="javascript:void(0)" class="link"><i class="ti-twitter-alt"></i></a>
                <a href="javascript:void(0)" class="link"><i class="ti-google"></i></a>
                <a href="javascript:void(0)" class="link"><i class="ti-pinterest-alt"></i></a>
                <a href="javascript:void(0)" class="link"><i class="ti-instagram"></i></a>
                <a href="javascript:void(0)" class="link"><i class="ti-rss"></i></a>
            </div>
        </footer>
    </div> <!-- end of page footer -->

    <!-- core  -->
    <script src="assets/vendors/jquery/jquery-3.4.1.js"></script>
    <script src="assets/vendors/bootstrap/bootstrap.bundle.js"></script>

    <!-- bootstrap 3 affix -->
    <script src="assets/vendors/bootstrap/bootstrap.affix.js"></script>

    <!-- Meyawo js -->
    <script src="assets/js/meyawo.js"></script>

</body>

</html>