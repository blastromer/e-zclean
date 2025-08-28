@extends('templates.website_nav')

@section('title', "Home | E-Z Clean")

@section('content')



<div id="homepage-bg" style="min-height: 100vh; background-size: cover; align-content: center;">
    <div class="container py-4" style="justify-items: center;">
        <h3 class="text-white homepage-text my-4">Book Your Cleaning Today</h3>
        <img src="https://e-zclean4u.com/wp-content/uploads/2020/04/image.png" id="santizeImg" class="w-100" style="max-width: 30em;">
        <h5 class="text-white homepage-text mt-4 mb-1"><span class="fw-bold" style="color: #5fe884; -webkit-text-stroke-width: 0.5px;
  -webkit-text-stroke-color: black;">eco-friendly</span> home cleaning services</h5>
            <h5 class="text-white homepage-text mb-4">...we clean so you don’t have to! ™</h5>
            <h4 class="text-white homepage-text mb-1">NOW SERVING METRO NYC, NJ, AND CT</h4>
            <h4 class="text-white homepage-text mb-3">PLACE ORDER</h4>
            <img src="https://e-zclean4u.com/wp-content/themes/Divi-child/images/arrow_down1.gif" style="width: 2em;" class="mx-1">
            <img src="https://e-zclean4u.com/wp-content/themes/Divi-child/images/arrow_down1.gif" style="width: 2em;" class="mx-1">
            <img src="https://e-zclean4u.com/wp-content/themes/Divi-child/images/arrow_down1.gif" style="width: 2em;" class="mx-1">
            
            <div class="dropdown-center my-2">
                <button class="btn btn-lg btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Select Your Location
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item cursor-pointer" onclick="selectArea('NJ');" data-bs-toggle="modal" data-bs-target="#serviceableAreasNJModal">New Jersey</a></li>
                    <li><a class="dropdown-item cursor-pointer" onclick="selectArea('NY');" data-bs-toggle="modal" data-bs-target="#serviceableAreasNYModal">New York</a></li>
                    <li><a class="dropdown-item cursor-pointer" onclick="selectArea('CT');" data-bs-toggle="modal" data-bs-target="#serviceableAreasCTModal">Connecticut</a></li>
                    <li><a class="dropdown-item cursor-pointer" data-bs-toggle="modal" data-bs-target="#areaNotServiceableModal">My Location is Not Listed</a></li>
                </ul>
            </div>
            <img src="https://e-zclean4u.com/wp-content/themes/Divi-child/images/arrow_up1.gif" style="width: 2em;" class="mx-1">
            <img src="https://e-zclean4u.com/wp-content/themes/Divi-child/images/arrow_up1.gif" style="width: 2em;" class="mx-1">
            <img src="https://e-zclean4u.com/wp-content/themes/Divi-child/images/arrow_up1.gif" style="width: 2em;" class="mx-1">
            
            <p class="my-5 pt-3"><small><span class="text-white homepage-text">How to book cleaning?</span> &nbsp;&nbsp;<a class="btn btn-sm btn-warning" href="#" data-bs-toggle="modal" data-bs-target="#howToBookCleaningModal">Watch Video</a></small></p>
        </div>
    </div>
    
    {{-- Watch How to Book Cleaning Modal --}}
    <div class="modal fade" id="howToBookCleaningModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-0" style="background-color: transparent;">
                {{-- <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div> --}}
                <div class="modal-body p-0">
                    <iframe class="w-100 p-0" height="500" src="https://www.youtube.com/embed/qm_fJgiUdVQ?si=jd7r3knmUVO5x3S1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                {{-- <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div> --}}
            </div>
        </div>
    </div>
    {{-- End of How to Book Cleaning Modal --}}  
    
    
    {{-- Area not serviceable modal --}}
    <div class="modal fade" id="areaNotServiceableModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                {{-- <div class="modal-header">
                    
                </div> --}}
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <div class="text-center">
                        <p class="mb-4 fw-bold">We Are Growing Fast.</p>
                        <p>If we are not currently serving your area, contact us and we might be able to open at your area sooner.</p>
                        <p>Phone: (888) 220-6577</p>
                        <p>Text Messages: (201) 886-2515</p>
                        <p>Email: <a href="#">info@e-zclean4u.com</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End of area not serviceable modal --}}
    
    {{-- Serviceable modal (New York) --}}
    <div class="modal fade" id="serviceableAreasNYModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                {{-- <div class="modal-header">
                    
                </div> --}}
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <div class="text-center">
                        <p class="mb-4 fw-bold">For New York, We Currently Service:</p>
                        <p class="mb-1">Manhattan</p>
                        <p class="mb-1">Brooklyn</p>
                        <p class="mb-1">Bronx</p>
                        <p class="mb-1">Nassau County</p>
                        <p class="mb-1">Putnam County</p>
                        <p class="mb-1">Queens</p>
                        <p class="mb-1">Westchester County</p>
                        <p>Yonkers</p>
                        <div class="mt-4 mb-2">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                            <button class="btn btn-success" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#serviceableAreaZipCodeModal" onclick="focusZipCodeInput();">Proceed →</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End of Serviceable modal (New Jersey) --}}
    
    
    {{-- Serviceable modal (New York) --}}
    <div class="modal fade" id="serviceableAreasNJModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                {{-- <div class="modal-header">
                    
                </div> --}}
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <div class="text-center">
                        <p class="mb-4 fw-bold">For New Jersey, We Currently Service:</p>
                        <p class="mb-1">Bergen County</p>
                        <p class="mb-1">Bergen County</p>
                        <p class="mb-1">Essex County</p>
                        <p class="mb-1">Hudson County</p>
                        <p class="mb-1">Passaic County</p>
                        <p>Union County</p>
                        <div class="mt-4 mb-2">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                            <button class="btn btn-success" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#serviceableAreaZipCodeModal" onclick="focusZipCodeInput();">Proceed →</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End of Serviceable modal (New York) --}}
    
    
    {{-- Serviceable modal (New York) --}}
    <div class="modal fade" id="serviceableAreasCTModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                {{-- <div class="modal-header">
                    
                </div> --}}
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <div class="text-center">
                        <p class="mb-4 fw-bold">For Connecticut, We Currently Service:</p>
                        <p class="mb-1">Fairfield County</p>
                        <p>New Haven County</p>
                        <div class="mt-4 mb-2">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                            <button class="btn btn-success" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#serviceableAreaZipCodeModal" onclick="focusZipCodeInput();">Proceed →</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End of Serviceable modal (New York) --}}
    
    
    
    {{-- Serviceable Area Zip Code Modal --}}
    <div class="modal fade" id="serviceableAreaZipCodeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                {{-- <div class="modal-header">
                    
                </div> --}}
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <form action="/func/validateZipCode" method="post">
                        @csrf
                        <div class="text-center">
                            <p class="mb-2 fw-bold">What is the Service Location Zip Code?</p>
                            <p class="mb-4"><small>Please enter valid 5-digit zip code</small></p>
                            
                            <div class="mb-3">
                                <input type="number" class="form-control" id="serviceAreaZipCode" placeholder="Enter 5-digit zip code" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                type = "number"
                                maxlength="5" name="chosenAreaZipCode" required>
                            </div>
                            <p class="mb-4 display-none" id="outOfCoverageText"><small class="red-me">Sorry, we don't cover your area at this time. Please check back with us periodically as we expand our service areas. Thank you.</small></p>
                            <input type="hidden" name="chosenArea" id="chosenArea">
                            <div class="mt-4 mb-2">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-toggle="modal" data-bs-target="#serviceableAreasNewYorkModal">Back</button>
                                <button type="button" class="btn btn-success" onclick="fetchAreaData();">Next →</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- End of Serviceable Area Zip Code Modal --}}
    
    
    {{-- Coupon Code Modal --}}
    <div class="modal fade" id="couponCodeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                {{-- <div class="modal-header">
                    
                </div> --}}
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <form action="/func/validateZipCode" method="post">
                        @csrf
                        <div class="text-center">
                            <p class="mb-4 fw-bold">If you have a coupon, insert it here</p>
                            {{-- <p class="mb-4"><small>Please enter valid 5-digit zip code</small></p> --}}
                            
                            <div class="mb-3">
                                {{-- <input type="number" class="form-control" id="serviceAreaZipCode" placeholder="Enter 5-digit zip code" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                type = "number"
                                maxlength="5" name="chosenAreaZipCode" required> --}}
                                <input type="text" class="form-control" id="enteredCouponCode" placeholder="Enter coupon code" type="text" name="enteredCouponCode" required>
                            </div>
                            <p class="mb-2 display-none" id="invalidCouponText"><small class="red-me">Coupon code is invalid.</small></p>
                            <p class="mb-4"><small>Coupon codes are case sensitive so best to copy and paste.<br>Don't worry, the coupon code is not used until an order on this website has been placed.</small></p>
                            <div class="mt-4">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#serviceableAreaZipCodeModal">Back</button>
                                <button type="button" class="btn btn-success" onclick="validateCouponCode();">Next →</button>
                            </div>
                            <hr>
                            <div class="d-grid gap-2">
                                <a class="btn btn-sm btn-outline-success" href="#">I don't have a coupon code but would like to buy one</a>
                                <button type="button" class="btn btn-sm btn-outline-dark" onclick="proceedToBookingNoCoupon();">Just show me your pricing, I may use a code later</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- End of Coupon Code Modal --}}
    
    {{-- Submit valid coupon code form --}}
    <form action="/book-service" method="post" id="submitValidCouponFormSubmit">
        @csrf
        <input type="hidden" name="couponCodeSubmit" id="couponCodeSubmit">
        <input type="hidden" name="serviceAreaSubmit" id="serviceAreaSubmit">
        <input type="hidden" name="zipCodeSubmit" id="zipCodeSubmit">
    </form>
    {{-- End of valid coupon code form --}}
    
    {{-- Submit form NO COUPON --}}
    <form action="/book-service" method="post" id="proceedToBookingBookingNoCoupon">
        @csrf
        <input type="hidden" name="couponCodeSubmit" id="couponCodeSubmitNoCoupon">
        <input type="hidden" name="serviceAreaSubmit" id="serviceAreaSubmitNoCoupon">
        <input type="hidden" name="zipCodeSubmit" id="zipCodeSubmitNoCoupon">
    </form>
    {{-- End of Submit form NO COUPON --}}
    
</script>

<script>
    
    $(function () {
        var body = $('#homepage-bg');
        var backgrounds = [
        "url({{asset('img/slider1rev.jpg')}})", 
        "url({{asset('img/slider2rev.jpg')}})"];
        var current = 0;
        
        function nextBackground() {
            // body.css(
            //     'background',
            // backgrounds[current = ++current % backgrounds.length]);
            
            body.css({
                "background": backgrounds[current = ++current % backgrounds.length], 
                "background-size" : "cover"
            }).fadeIn();
            
            setTimeout(nextBackground, 5000);
        }
        setTimeout(nextBackground, 5000);
        
        body.css({
            "background": backgrounds[0], 
            "background-size" : "cover"
        }).fadeIn();
        
    });
    
    
    function selectArea (area) {
        document.getElementById('chosenArea').value = area;
    }
    
    function focusZipCodeInput () {
        console.log('woah');
        setTimeout(function() {
            $('#serviceAreaZipCode').focus();
        }, 500);
    }
    
</script>

<script>
    function fetchAreaData() {
        
        var serviceAreaZipCode = document.getElementById('serviceAreaZipCode').value;
        var state = document.getElementById('chosenArea').value;
        
        $.ajax({
            url:"/func/validateZipCodeAjax",
            method:'GET',
            data:{serviceAreaZipCode:serviceAreaZipCode, state:state},
            success:function(data)
            {
                // alert(data.success);
                if (data.success == 'Area and Zip Code found') {
                    $('#serviceableAreaZipCodeModal').modal('toggle');
                    // alert('ok found');
                    
                    setTimeout(function() {
                        $('#couponCodeModal').modal('toggle');
                    }, 300);
                    
                    setTimeout(function() {
                        $('#enteredCouponCode').focus();
                    }, 800);
                }
                else {
                    $('#outOfCoverageText').show();
                }
                
                // $('#total_records').text(data.total_data);
            }
        })
    }
</script>

<script>
    function validateCouponCode() {
        
        var couponCode = document.getElementById('enteredCouponCode').value;
        var serviceArea = document.getElementById('chosenArea').value;
        var zipCode = document.getElementById('serviceAreaZipCode').value;
        
        $.ajax({
            url:"/func/validateCouponAjax",
            method:'GET',
            data:{couponCode:couponCode, serviceArea:serviceArea, zipCode:zipCode},
            success:function(data)
            {
                if (data.success == 'Coupon valid') {
                    document.getElementById('couponCodeSubmit').value = couponCode;
                    document.getElementById('serviceAreaSubmit').value = serviceArea;
                    document.getElementById('zipCodeSubmit').value = zipCode;
                    $('#submitValidCouponFormSubmit').submit();;
                }
                else {
                    $('#invalidCouponText').show();
                    /// alert('Coupon is not valid');
                }
            }
        })
    }
</script>

<script>
    function proceedToBookingNoCoupon () {
        var couponCode = document.getElementById('enteredCouponCode').value;
        var serviceArea = document.getElementById('chosenArea').value;
        var zipCode = document.getElementById('serviceAreaZipCode').value;
        
        document.getElementById('couponCodeSubmitNoCoupon').value = couponCode;
        document.getElementById('serviceAreaSubmitNoCoupon').value = serviceArea;
        document.getElementById('zipCodeSubmitNoCoupon').value = zipCode;
        
        $('#proceedToBookingBookingNoCoupon').submit();
        
    }
</script>

<style>
    .homepage-text {  	
        text-shadow: 2px 4px 3px rgba(0,0,0,0.3);
    }
    .dropdown-item:hover {
        background-color: #81d8d0;
        color: white;
    }
    .display-none {
        display: none;
    }
    @media only screen and (max-width:480px) {
        
    }
</style>

@endsection