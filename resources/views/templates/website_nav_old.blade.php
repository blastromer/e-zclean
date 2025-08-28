<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/4fcf03ca95.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="w-100" style="height: 2em; background-color: #81d8d0;">
        <div class="container d-flex">
            <div class="me-auto">
                <a class="top-nav-menu va-middle me-2 text-white" href="#"><i class="fa-solid fa-phone"></i> Toll-free: (888) 220-6577</a>
            </div>
            <div class="ms-auto">
                <a class="top-nav-menu va-middle me-3 text-white" href="#"><i class="fa-solid fa-door-open"></i> Register / Login</a>
                <a class="top-nav-menu va-middle text-white" href="#"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg">
        <div class="{{-- container-fluid --}} container">
            <a class="navbar-brand" href="/">
                <img src="https://e-zclean4u.com/wp-content/uploads/2016/11/e-z-clean-logo-saved-in-smaller-file.png" style="width: 11.5em;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="#">Home</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="#">About</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="#">Services</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="#">FAQ</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="#">Services</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="#">Contact</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="#">Special Offers</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="#">Cleaning Professional Application</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @yield('content')
    
    <footer>
        <div class="footer pb-2" style="background-color: black;">
            <nav class="nav flex-column container py-4">
                <div class="row mx-auto container">
                    <div class="col-lg-4">                  
                        <a class="nav-link footer-link fw-bold" href="/"><img src="https://e-zclean4u.com/wp-content/uploads/2016/11/e-z-clean-logo-saved-in-smaller-file.png" style="width: 15em;" alt="logo"></a> 
                        <a class="nav-link footer-link" style="pointer-events: none;">&copy;2025 E-Z Clean. All rights reserved.</a>
                        <div class="mt-3">
                        <i style="font-size: 2em;" class="fa-brands text-white fa-youtube ms-3 me-3"></i><i style="font-size: 2em;" class="fa-brands text-white fa-facebook me-3"></i><i style="font-size: 2em;" class="fa-brands text-white fa-square-x-twitter"></i>
                    </div>
                    </div>
                    <div class="col-lg-4">
                        <a class="nav-link footer-link" href="#">Home</a>    
                        <a class="nav-link footer-link" href="#">COVID-19</a>        
                        <a class="nav-link footer-link" href="#">General Questions</a>
                        <a class="nav-link footer-link" href="#">Policies/Terms of Service</a>
                        <a class="nav-link footer-link" href="#">Privacy Policy</a>
                        <a class="nav-link footer-link" href="#">Reschedule Form</a>
                        <a class="nav-link footer-link" href="#">Suggested Products</a>
                        <a class="nav-link footer-link" href="#">Sitemap</a>                   
                    </div>      
                    <div class="col-lg-4">      
                        <a class="nav-link footer-link" href="#">Blog</a>
                        <a class="nav-link footer-link" href="#">Coupons</a>
                        <a class="nav-link footer-link" href="#">Easy Steps for Placing Order for Cleaning Service</a>
                        <a class="nav-link footer-link" href="#">FAQ</a>
                        <a class="nav-link footer-link" href="#">Reschedule Form</a>    
                        <a class="nav-link footer-link" href="#">Services</a>                 
                    </div>       
                </div>
            </nav>
        </div>


{{--         
            <form action="/uploadZipCodes" method="post" enctype="multipart/form-data">
                @csrf
        <div class="mb-3">
            <label for="zipCodeUpload" class="form-label">Upload Zip Code File</label>
            <input type="file" class="form-control" id="zipCodeUpload" name="zipCodeUpload">
          </div>
          <button type="submit">Submit</button>
        </form> --}}

    </footer>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
    
    
    <style>
        .va-middle {
            vertical-align: middle;
        }
        .nav-item {
            transition: 0.3s;
            border-bottom: solid 1px transparent;
        }
        .nav-item:hover {
            transition: 0.3s;
            border-bottom: solid 1px black;
        }
        .footer-link {
            text-decoration: none !important;
            color: white !important;
        }
        .footer-link:hover {
            text-decoration: none !important;
            color:  #81d8d0 !important;
        }
        .top-nav-menu {
            text-decoration: none !important;
            transition: 0.3s;
        }
        .top-nav-menu:hover {
            color: #383838 !important;
            transition: 0.3s;
        }
        .cursor-pointer {
            cursor: pointer;
        }
        .red-me {
            color: red;
        }
        .green-me {
            color: green;
        }
        .pe-none {
            pointer-events: none !important;
        }
    </style>
    
</body>

</html>