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
    <div class="w-100 navbar fixed-top" style="height: 2em; background-color: #81d8d0; align-content: center; z-index: 1100;">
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
    <nav class="navbar navbar-expand-lg mb-1 fixed-top" style="background-color: white; margin-top: 2em; z-index: 1100;">
        <div class="{{-- container-fluid --}} container">
            <a class="navbar-brand" href="/">
                <img src="https://e-zclean4u.com/wp-content/uploads/2016/11/e-z-clean-logo-saved-in-smaller-file.png" style="width: 11.5em;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="row">
                <div class="col-3">
                    
                </div>
                <div class="col-9" style="justify-items: start;">
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item me-4">
                                <a class="nav-link fw-bold" href="/">Home</a>
                            </li>
                            <li class="nav-item me-4">
                                <a class="nav-link fw-bold" href="/pages/about-us">About</a>
                            </li>
                            <li class="nav-item dropdown me-4">
                                <a class="nav-link fw-bold dropdown-toggle" href="/pages/services" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Services
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/pages/services?focus=post-renovation">Post-Renovation Clean</a></li>
                                    <li><a class="dropdown-item" href="/pages/services?focus=sanitize">Sanitize Service</a></li>
                                    <li><a class="dropdown-item" href="/pages/services?focus=deep-clean">Deep Clean</a></li>
                                    <li><a class="dropdown-item" href="/pages/services?focus=get-it-clean">Get it Clean</a></li>
                                    <li><a class="dropdown-item" href="/pages/services?focus=keep-it-clean">Keep it Clean</a></li>
                                    
                                </ul>
                            </li>
                            <li class="nav-item me-4">
                                <a class="nav-link fw-bold" href="/pages/faq">FAQ</a>
                            </li>
                            <li class="nav-item me-4">
                                <a class="nav-link fw-bold" href="/pages/reviews">Reviews</a>
                            </li>
                            <li class="nav-item me-4">
                                <a class="nav-link fw-bold" href="/pages/contact-us">Contact</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-dark" href="#">SUPPORT</a>
                            </li>
                            {{-- <li class="nav-item me-2">
                                <a class="nav-link fw-bold" href="#">Special Offers</a>
                            </li>
                            <li class="nav-item me-2">
                                <a class="nav-link fw-bold" href="#">Cleaning Professional Application</a>
                            </li> --}}
                        </ul>
                    </div>
                </div>
                <div class="col-3"></div>
                <div class="col-9" style="justify-items: start;">
                    <div class="collapse navbar-collapse" id="navbarNav2">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item me-2">
                                <a class="nav-link fw-bold me-4" href="#">Cleaning Professionals - Apply HERE</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-bold" style="color: #b52121" href="#">SPECIAL OFFERS</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>


    @yield('content')
    
    
    <footer>
        <div class="footer" style="background-color: black;">
            <div style="background-color: black; height: 2em;"></div>
            
            <div class="footer-banner container py-4 px-5" style="background-color: white; border-radius: 1em !important;">
                <div class="row">
                    <div class="col-3" style="align-content: center; text-align: start;">
                        <img src="https://e-zclean4u.com/wp-content/uploads/2016/11/e-z-clean-logo-saved-in-smaller-file.png" style="width: 12em;" alt="logo">
                    </div>
                    <div class="col-6 text-center" style="align-content: center;">
                        <h3>Cleaning your worries away!</h3>
                    </div>
                    <div class="col-3" style="align-content: center; text-align: end; display: flex; justify-content: end; align-items: center;">
                        <i style="font-size: 1.2em; align-content: center;" class="fa-brands fa-facebook ms-3 me-3 text-white rounded-icon text-center"></i><i style="font-size: 1.2em;align-content: center;" class="fa-brands fa-instagram text-white rounded-icon text-center"></i><i style="font-size: 1.2em; align-content: center;" class="fa-brands fa-youtube ms-3 me-3 text-white rounded-icon text-center"></i>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</footer>

<footer>
    <div class="footer pb-2" style="background-color: black;">
        <div class="container">
            <nav class="nav flex-column py-4">
                <div class="row mx-auto container mt-4">
                    <div class="col-lg-3">                  
                        <p class="text-white fw-bold mb-3">Contact Us</p>
                        <p class="text-white mb-2">Email: info@e-zclean4u.com</p>
                        <p class="text-white mb-2">Phone: (888) 220-6577</p>
                    </div>
                    <div class="col-lg-3">
                        


                        <p class="text-white fw-bold mb-3">Services</p>
                        <p class="text-white mb-2"><a class="footer-link" href="/pages/services?focus=post-renovation">Post-Renovation Clean</a></p>
                        <p class="text-white mb-2"><a class="footer-link" href="/pages/services?focus=sanitize">Sanitize Service</a></p>
                        <p class="text-white mb-2"><a class="footer-link" href="/pages/services?focus=deep-clean">Deep Clean</a></p>
                        <p class="text-white mb-2"><a class="footer-link" href="/pages/services?focus=get-it-clean">Get it Clean</a></p>
                        <p class="text-white mb-2"><a class="footer-link" href="/pages/services?focus=keep-it-clean">Keep it Clean</a></p>         
                    </div>      
                    <div class="col-lg-3">      
                        <p class="text-white fw-bold mb-3">Quick Links</p>
                        <p class="text-white mb-2"><a class=" footer-link" href="/pages/about-us">About Us</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="#">Cleaning Professionals</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="/contact-us">Contact Us</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="/pages/covid19-sanitize-service">Covid-19</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="/pages/faq">FAQ</a></p>                
                    </div>  
                    <div class="col-lg-3">      
                        <p class="text-white fw-bold mb-3">&nbsp;</p>
                        <p class="text-white mb-2"><a class=" footer-link" href="/pages/policies-terms-of-service">Policies / Terms of Service</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="#">Resechedule Form</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="/pages/reviews">Reviews</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="/pages/services">Services</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="#">Special Offers</a></p>
                        <p class="text-white mb-2"><a class=" footer-link" href="#">Suggested Products</a></p>                
                    </div>      
                </div>
            </nav>
            
            <div class="clearfix mt-4">
                <p class="text-white mb-2 float-start"><small>Copyright &copy; 2025 EZ Clean. All rights reserved.</small></p>
                <p class="text-white mb-2 float-end"><small>Privacy Policy &nbsp;|&nbsp; Cookie Policy &nbsp;|&nbsp; Terms of Service</small></p>
            </div>
        </div>
        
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

<script>
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
</script>
<script>
    const popover = new bootstrap.Popover('.popover-dismiss', {
        trigger: 'focus'
    })
</script>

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
    .dropdown-item:hover {
        background-color: #81d8d0 !important;
        color: white;
    }
    .rounded-icon {
        width: 40px;
        height: 40px;
        background-color: black;
        border-radius: 50%;
        
        justify-content: center; /* For horizontal centering */
        align-items: center; /* For vertical centering */
        padding: 10px; /* Space between the icon and border */
    }

</style>

</body>

</html>