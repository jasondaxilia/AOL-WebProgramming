<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ZeroHunger</title>
    <link rel="icon" href="{{ asset('img/MangkokPanas.png') }}" type="">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

</head>

<body id="home">
    <nav class="navbar navbar-expand-lg fixed-top site-navbar px-lg-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#home">
                <img src="{{ asset('img/Logo.png') }}" alt="LogoZeroHunger">
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
                <ul class="navbar-nav align-items-lg-center gap-2 py-3 py-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#artikel">News</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#aboutus">About Us</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-donate-cta" href="#donate">
                            <i class="fa-solid fa-heart me-1"></i> Donate!
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div id="scroll-progress" aria-hidden="true"></div>

    <div>
        @yield('container')
    </div>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4 align-items-start justify-content-between">
                <div class="col-lg-5">
                    <img src="{{ asset('img/LogoPutih.png') }}" alt="ZeroHunger" width="210px" class="mb-3">
                    <p class="footer-tagline mb-0">
                        Together we can build a world without hunger — empowering communities with nutritious food and sustainable agriculture aligned with SDG 2.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="footer-heading">Navigation</div>
                    <ul class="footer-links">
                        <li><a href="#home"><i class="fa-solid fa-angle-right fa-xs"></i> Home</a></li>
                        <li><a href="#donate"><i class="fa-solid fa-angle-right fa-xs"></i> Donate!</a></li>
                        <li><a href="#artikel"><i class="fa-solid fa-angle-right fa-xs"></i> News &amp; Articles</a></li>
                        <li><a href="#aboutus"><i class="fa-solid fa-angle-right fa-xs"></i> About Us</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="footer-heading">Connect With Us</div>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a href="https://www.facebook.com/" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Facebook">
                            <img src="{{ asset('img/facebookLogo.png') }}" alt="Facebook">
                        </a>
                        <a href="https://www.x.com/" target="_blank" rel="noopener" class="footer-social-btn" aria-label="X (Twitter)">
                            <img src="{{ asset('img/twitterLogo.png') }}" alt="X">
                        </a>
                        <a href="https://www.instagram.com/" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Instagram">
                            <img src="{{ asset('img/instagramLogo.png') }}" alt="Instagram">
                        </a>
                        <a href="https://www.youtube.com/" target="_blank" rel="noopener" class="footer-social-btn" aria-label="YouTube">
                            <img src="{{ asset('img/youtubeLogo.png') }}" alt="YouTube">
                        </a>
                    </div>
                    <p class="small mb-0" style="color: rgba(255, 255, 255, 0.85);">
                        100% of every donation goes directly to help communities in need.
                    </p>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span>© 2024 ZeroHunger. All Rights Reserved.</span>
                <span><i class="fa-solid fa-heart me-1"></i> SDG 2: Zero Hunger</span>
            </div>
        </div>
    </footer>

    <button id="back-to-top" type="button" aria-label="Back to top" title="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
