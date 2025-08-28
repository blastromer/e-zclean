{{-- {{ dd(get_defined_vars()) }} --}}

@extends('templates.website_nav')

@section('title', "Book Service | E-Z Clean")

@section('content')

<div style="background: url({{asset('img/book_service_bg.jpg')}});
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-position: center;
  background-size: cover;
  height: 120vh;">
<div class="container" style="min-height: 80vh;">
    
    @if (!isset($isCouponBundle) && isset($getCouponCode))
    {{-- NO BUNDLE COUPON --}}
    <div class="modal fade" id="couponDescriptionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-body">
                    <h4 class="text-center">${{$getCouponCode->coupon_value}} Credit Towards {{$getCouponConfiguration->number_of_bedrooms_covered}} Bedrooms, {{$getCouponConfiguration->service_type_name}}</h4>
                </div>
            </div>
        </div>
    </div>
    {{-- END OF NO BUNDLE COUPON --}}
    @endif
    
    @if (isset($getCouponCode))
    {{-- THIS COUPON CODE REQUIRES MODAL --}}
    <div class="modal fade" id="couponRequiresModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" style="z-index: 1111;">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-body">
                    <h4 class="text-center">This coupon code requires selection of {{$getCouponCode->service_type}} type</h4>
                </div>
            </div>
        </div>
    </div>
    {{-- END OF THIS COUPON CODE REQUIRES MODAL --}}
    @endif
    
    
    {{-- COUPON CODE DOESN'T WORK MODAL --}}
    <div class="modal fade" id="couponCodeDoesntWorkModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" style="z-index: 1111;">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body">
<p class="text-end mb-0" ><i class="fa-solid fa-circle-xmark" style="color: gray; cursor: pointer;" data-bs-dismiss="modal"></i></p>
                    <h4 class="text-center fw-bold">Information</h4>
                    <hr>

                    <p class="mb-4 fw-bold">If you encountered an issue applying a Groupon/Living Social coupon code then it's probably related to inserting their Groupon Order Number:</p>
                    
                    <p class="mb-4 fw-bold">Example: LG-SNGX-T6C9-B36G-4J33 - THIS IS WRONG NUMBER</p>
                    
                    <p class="mb-4 fw-bold">The code you want to use is the Redemption Code:</p>
                    
                    <p class="mb-4 fw-bold">Example: 280TVEiJ9h0828 - THIS IS CORRECT FORMAT AND IS CASE SENSITIVE
                        If after inserting correct code there is still an issue then check you have the correct number of bedrooms and cleaning type that match to your coupon code. If the problem still persists then send us a text message to 201 886 2515 for assistance.</p>

    
                    </div>
                </div>
            </div>
        </div>
        {{-- END OF COUPON CODE DOESN'T WORK MODAL --}}
        
        @if (isset($isCouponBundle))
        {{-- WITH BUNDLE COUPON --}}
        <div class="modal fade" id="couponDescriptionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-body">
                        <h4 class="text-center">${{$getCouponCode->coupon_value}} Credit Towards Studio, {{$getCouponConfiguration->number_of_bedrooms_covered}} Bedrooms, Deep Clean With Clean Inside Kitchen Cabinets, Deep Clean Inside Standard Size Oven, Deep Clean Inside Standard Size Refrigerator</h4>
                    </div>
                </div>
            </div>
        </div>
        {{-- END OF WITH BUNDLE COUPON --}}       
        @endif
        
        
        
        {{-- BOOK SERVICE MODAL --}}
        <div class="modal fade" id="bookServiceModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content" style="background: rgba(0,0,0,0.6); margin-top: 8em;">
                    <div class="modal-body" style="background: transparent;">
                        {{-- <div class="mb-3" style="text-align: end;">
                            <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                        </div> --}}
                        <div class="row px-4 pt-4">
                            <div class="col-lg-8 col-lg-8 col-md-12">
                                <h3 class="text-white mb-0" style="text-align: end;">...we clean so you don't have to! ®</h3>
                                
                            </div>
                            <div class="col-lg-4 col-md-4 col-md-12" style="justify-items: end;" id="chosenAreaText">
                                <p class="text-white d-none">{{strtoupper($serviceAreaName)}}</p>
                            </div>
                        </div>
                        <div class="row p-4">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                {{-- @if (isset($getCouponCode))
                                <div class="alert alert-success mb-4" role="alert">
                                    Congratulations! Your coupon may be used for <b>1 or 2 Bedrooms</b> and <b>Deep Clean</b>.
                                </div>
                                @endif --}}
                                <div class="row mb-3">
                                    <p class="text-white"><small>(All home cleanings include kitchen, bathrooms, bedrooms, living areas, except finished basements, of your home.)</small></p>
                                    <p class="mb-3 text-white">Select cleaning type, bedrooms, and bathrooms to see your home cleaning price.</p>
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        <p class=" text-white"><i class="fa-solid fa-bed"></i> Bedrooms<span class="red-me">*</span></p>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="btn-group w-100">
                                            <a href="#" class="bedroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bedroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBedroomSelection(1);" id="bedrooms1BR">1</a>
                                            <a href="#" class="bedroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bedroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBedroomSelection(2);" id="bedrooms2BR">2</a>
                                            <a href="#" class="bedroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bedroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBedroomSelection(3);" id="bedrooms3BR">3</a>
                                            <a href="#" class="bedroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bedroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBedroomSelection(4);" id="bedrooms4BR">4</a>
                                            <a href="#" class="bedroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bedroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBedroomSelection(5);" id="bedrooms5BR">5</a>
                                            <a href="#" class="bedroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bedroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBedroomSelection(6);" id="bedrooms6BR">6</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        <p class=" text-white"><i class="fa-solid fa-bath"></i> Bathrooms<span class="red-me">*</span></p>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="btn-group w-100">
                                            <a href="#" class="bathroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bathroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBathroomSelection(1);">1</a>
                                            <a href="#" class="bathroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bathroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBathroomSelection(2);">2</a>
                                            <a href="#" class="bathroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bathroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBathroomSelection(3);">3</a>
                                            <a href="#" class="bathroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bathroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBathroomSelection(4);">4</a>
                                            <a href="#" class="bathroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bathroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBathroomSelection(5);">5</a>
                                            <a href="#" class="bathroom-choice-number choice-btn btn btn-outline-dark px-3" onclick="$('.bathroom-choice-number').removeClass('active'); $(this).addClass('active'); updateBathroomSelection(6);">6</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        <p class=" text-white"><i class="fa-solid fa-hand-sparkles"></i> Type of Cleaning<span class="red-me">*</span></p>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="btn-group w-100">
                                            @foreach ($serviceTypes as $indiv_serviceType)
                                            <a href="#" class="cleaning-type-choice choice-btn btn btn-outline-dark px-3" @if ($indiv_serviceType->service_type_name == 'Keep it Clean') style="pointer-events: none; color: lightgray;" @endif  onclick="$('.cleaning-type-choice').removeClass('active'); $(this).addClass('active'); updateServiceTypeSelection('{{$indiv_serviceType->service_type_name}}');" data-bs-toggle="tooltip" data-bs-placement="top"
                                                data-bs-custom-class="custom-tooltip"
                                                data-bs-title="{{$indiv_serviceType->service_type_description}}" id="serviceType{{$loop->iteration}}X">{{strtoupper($indiv_serviceType->service_type_name)}}</a>
                                                @endforeach
                                                {{-- @dd($indiv_serviceType->service_type_name) --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                            <p class=" text-white"><i class="fa-solid fa-hand-sparkles"></i> Specific Cleaning Types<span class="red-me">*</span></p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                            <div class="btn-group w-100">
                                                {{-- <a href="#" class="specific-cleaning-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.specific-cleaning-type-choice').removeClass('active'); $(this).addClass('active'); updateSpecificCleaningType('NONE');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="For those without any special scenario" style="align-content: center;" id="specificCleaningTypeNone">NONE</a> --}}
                                                <a href="#" class="specific-cleaning-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('#specificCleaningTypeNone').removeClass('active'); $(this).toggleClass('active'); updateSpecificCleaningType('MOVING CLEAN'); updateServiceTypeSelection('Deep Clean');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                                                data-bs-title="A one-time deep clean of your entire home." style="align-content: center;">MOVING CLEAN</a>
                                                <a href="#" class="specific-cleaning-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('#specificCleaningTypeNone').removeClass('active'); $(this).toggleClass('active'); updateSpecificCleaningType('POST-RENOVATION CLEAN'); updateServiceTypeSelection('Deep Clean');" data-bs-toggle="tooltip" data-bs-placement="top"
                                                data-bs-custom-class="custom-tooltip" data-bs-title="For homes that have had recent construction or post-renovation work. Additional time and charges apply, see next page." style="align-content: center;">POST-RENOVATION CLEAN</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                            <p class=" text-white"><i class="fa-solid fa-hand-sparkles"></i> Specific Cleaning Type<span class="red-me">*</span></p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                            <div class="btn-group w-100">
                                                <button type="button" class="sanitize-service-choice choice-btn sanitize-yes-button btn btn-outline-dark px-3 greenify-button blueify sanitize-service-on pe-none" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="For homes requiring sanitizing after Deep Clean. Additional time and charges apply." style="align-content: center;" id="specificCleaningTypeNone" onclick="$('.sanitize-service-choice').removeClass('active'); $(this).hide(); $('.sanitize-service-off').show(); {{-- $(this).addClass('active'); --}} toggleSanitizeService('Yes', '{{$sanitizeService->bedroom_1_price}}', {{$sanitizeService->bedroom_1_hours}});">SANITIZE SERVICE?</button>
                                                <button style="display: none;" type="button" class="sanitize-service-choice sanitize-no-button choice-btn btn btn-outline-dark px-3 greenify-button sanitize-service-off greenify-revert-button" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="For homes requiring sanitizing after Deep Clean. Additional time and charges apply." style="align-content: center;" id="specificCleaningTypeNone" onclick="$('.sanitize-service-choice').removeClass('active'); $(this).addClass('greenify'); $(this).hide(); $('.sanitize-service-on').show(); {{-- $(this).addClass('active'); --}} toggleSanitizeService('No', '{{$sanitizeService->bedroom_1_price}}', {{$sanitizeService->bedroom_1_hours}});">SANITIZE SERVICE?</button>
                                                {{-- <button type="button" class="sanitize-service-choice choice-btn btn btn-outline-dark px-3" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                                                data-bs-title="I don't need to have my home sanitized" style="align-content: center;" onclick="$('.sanitize-service-choice').removeClass('active'); $(this).addClass('active'); toggleSanitizeService('No', '{{$sanitizeService->bedroom_1_price}}');">No</button> --}}
                                            </div>
                                            {{-- <a href="javascript:location.reload();" onclick="return confirm('Are you sure you want to reset your preferences?');" class="btn btn-light text-white w-100 mt-4" style="background-color: #81d8d0;">Reset</a> --}}
                                            <a href="javascript:location.reload();" class="btn btn-light text-white w-100 mt-4" style="background-color: #81d8d0;">Reset</a>
                                        </div>
                                        <p class="text-white mt-4 d-none">Select the above field to check the addons?</p>
                                    </div>
                                    
                                    
                                    
                                    {{-- <div class="row mb-3">
                                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                            
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                            <div class="card mb-2">
                                                <div class="card-body" style="background: transparent;">
                                                    <button id="addOnsButton" type="button" class="choice-btn btn btn-dark w-100 disabled" data-bs-toggle="modal" data-bs-target="#addOnsModal" data-bs-dismiss="modal"><i class="fa-solid fa-circle-plus"></i><i class="fa-solid fa-circle-minus"></i> Add Ons</button>
                                                    <div class="card" style="border-top: 0; border-top-right-radius: 0; border-top-left-radius: 0;">
                                                        <div id="addOnsList" class="card-body pt-0">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                    
                                    
                                    
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                    
                                    {{-- <div class="card" style="background: transparent;">
                                        <div class="card-body" style="background: transparent;"> --}}
                                            
                                            @if(isset($couponCode))
                                            
                                            <div id="defaultPricingDetails">
                                                <p class="text-white text-center">Regular Price: <del id="withCouponRegularPriceDefault">$0.00</del></p>
                                                <h4 class="text-white text-center">Your Price:</h4>
                                                <h3 class="fw-bold text-white text-center" id="totalPriceDefault">$0.00</h3>
                                            </div>
                                            
                                            <div id="promoCodeSelectApplyCouponDiv" style="display: none;">
                                                <p class="text-white text-center">Regular Price: <del id="withCouponRegularPrice">$0.00</del></p>
                                                <h4 class="text-white text-center">Your Price:</h4>
                                                <h3 class="fw-bold text-white text-center" id="totalPrice">$0.00</h3>
                                                <div id="couponAppliedDiv" class="mt-4" style="display: none;">
                                                    <h4 class="text-white text-center">Coupon Applied</h4>
                                                    <h3 class="fw-bold text-white text-center" id="couponAppliedValue">${{$getCouponCode->coupon_value}}</h3>
                                                    <p class="text-center"><a href="#" class="text-white">[Remove]</a></p>
                                                </div>
                                                <div id="totalPriceDiv" class="mt-4" style="display: none;">
                                                    <h4 class="text-white text-center">Total</h4>
                                                    <h3 class="fw-bold text-white text-center" id="totalPriceCoupon">$0.00</h3>
                                                </div>
                                                
                                                
                                                
                                                <div>
                                                    <div id="selectApplyCouponDiv">
                                                        <p class="fw-bold red-me text-center mt-5">SELECT APPLY COUPON</p>
                                                        <div class="object mt-2 text-center">
                                                            <img src="{{asset('img/arrowdown_red.png')}}" style="width: 5em;">
                                                        </div>
                                                        
                                                        <style>
                                                            .object {
                                                                -webkit-animation: action 1s infinite  alternate;
                                                                animation: action 1s infinite  alternate;
                                                            }
                                                            
                                                            @-webkit-keyframes action {
                                                                0% { transform: translateY(0); }
                                                                100% { transform: translateY(-10px); }
                                                            }
                                                            
                                                            @keyframes action {
                                                                0% { transform: translateY(0); }
                                                                100% { transform: translateY(-10px); }
                                                            }
                                                        </style>
                                                        <div class="text-center mb-5">
                                                            <button id="applyCouponBtn" type="button" class="btn btn-info" onclick="$('#totalPriceDiv').show(); $('#couponAppliedDiv').show(); $('#selectApplyCouponDiv').hide(); $('.coupon-qualifer-select-message').fadeOut();">Apply coupon</button>
                                                        </div>
                                                    </div>
                                                </div>  
                                            </div>
                                            
                                            @else
                                            <p class="text-white text-center">Regular Price: <del id="withoutCouponRegularPrice">$0.00</del></p>
                                            <h4 class="text-white text-center">Your Price:</h4>
                                            <h3 class="fw-bold text-white text-center" id="totalPrice">$0.00</h3>
                                            @endif
                                            <div class="card mt-4 mb-3 mx-4" style="background: transparent; border: solid 1px white; box-shadow: 0 0 30px rgba(255, 255, 255, 0.5);">
                                                <div class="card-body py-4 px-4" style="background: transparent;">
                                                    @if(!isset($couponCode))
                                                    {{-- <h5 class="form-label red-me text-center mb-4" style="color: red;">HAVE A COUPON?<br>INSERT IT HERE</h5> --}}
                                                    <h4 class="form-label red-me text-center mb-4">HAVE A COUPON,<br>INSERT IT HERE</h4>
                                                    @else
                                                    <h4 class="form-label red-me text-center mb-4">HAVE A COUPON,<br>INSERT IT HERE</h4>
                                                    @endif
                                                    <div>
                                                        <input type="text" class="form-control  @if(isset($couponCode)) {{-- disabled pe-none --}} @endif " id="enteredCouponCode" placeholder="Please enter promo code"
                                                        name="enteredCouponCode" @if(isset($couponCode)) value="{{$couponCode}}" style="background-color: #f8f9fa; pointer-events: none;" readonly @endif>
                                                        
                                                        {{--
                                                        @if (isset($getCouponCode))
                                                        <p class="mb-1 mt-2 fw-bold green-me"><small>Coupon Value: ${{$getCouponCode->coupon_value}}</small></p> 
                                                        @endif
                                                        @if(isset($couponCode)) <p class="mb-2"><small><a href="#">Remove Coupon</a></small></p> @endif
                                                        @if(isset($couponCode)) <p class="mb-0"><small><a href="#">Coupon Code doesn't work?</a></small></p> @endif
                                                        --}}
                                                        <p class="text-white text-center mb-0 mt-3"><small>ONE CODE PER ORDER</small></p>
                                                    </div> 
                                                </div>
                                            </div>
                                            <div class="text-center">
                                                <a href="#" onclick="openCouponCodeDoesntWorkModal();"><p>Coupon code doesn't work?</p></a>
                                                
                                                <script>
                                                    function openCouponCodeDoesntWorkModal () {
                                                        $('#couponCodeDoesntWorkModal').modal('show');
                                                        // setTimeout(function() {
                                                        //     $('#couponCodeDoesntWorkModal').modal('hide');
                                                        // }, 3000);
                                                    }
                                                </script>
                                                
                                                @if (isset($getCouponCode))
                                                @if ($getCouponConfiguration->number_of_bedrooms_covered == '[1,2]')
                                                <h5 class="red-me mb-4 coupon-qualifer-select-message">Please select 1 or 2  bedrooms configuration that matches to your coupon so 'Apply coupon' button appears</h5>
                                                @elseif ($getCouponConfiguration->number_of_bedrooms_covered == '[3,4,5,6]')
                                                <h5 class="red-me mb-4 coupon-qualifer-select-message">Please select configuration that matches to your coupon so 'Apply coupon' button appears</h5>
                                                @endif
                                                
                                                <style>
                                                    .coupon-qualifer-select-message {
                                                        animation: color-change 2s infinite;
                                                    }
                                                    
                                                    @keyframes color-change {
                                                        0% { color: red; }
                                                        50% { color: yellow; }
                                                        100% { color: red; }
                                                    }
                                                </style>
                                                @endif
                                                
                                                <a tabindex="0" role="button" class="btn btn-info" onclick="appendThings();" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-content="Please select bedrooms, bathrooms, and cleaning type first" id="addOnsBtn">View Addons</a>
                                                <div class="mt-2">
                                                    <img class="object" src="{{asset('img/arrowdown_red.png')}}" style="width: 5em;">
                                                    <p class="text-white mt-2 fw-bold">Scroll down</p>
                                                </div>
                                            </div>
                                            
                                            
                                            {{-- </div>
                                        </div> --}}
                                        {{-- <div class="text-center">
                                            <a href="/" onclick="return confirm('Are you sure you want to leave the Service Booking page?');" class="btn btn-warning btn-sm mt-4">← Exit Service Booking Page</a>
                                        </div> --}}
                                    </div>
                                </div>
                                <script>
                                    function appendThings () {
                                        
                                        if (triConditionsMet == 'true') {
                                            $('#estimationDivContents').appendTo('#estimationDiv');
                                            $('#checkoutDivContents').appendTo('#checkoutDiv');
                                            
                                            $('#addOnsWindow').fadeIn();
                                            $('#subtotalWindow').fadeIn();
                                        }
                                    }
                                </script>
                                {{-- ADD ONS DIV THING --}}
                                <div class="row container mx-auto">
                                    <div class="col-lg-8" id="appendAddOnsHere">
                                        
                                        <div class="row" hiddenthismuna id="addOnsWindow" style="display: none;">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h5 class="mb-4">Add Ons?</h5>
                                                        <div class="add-ons-content">
                                                            <div class="row add-ons-row">
                                                                @foreach ($addOns as $indiv_addOn)
                                                                <div class="col-lg-4 col-md-4 col-sm-12 col-12 mb-4">
                                                                    <div id="addOn{{$indiv_addOn->id}}" class="card w-100 add-on-card" onclick='toggleTheAddOn({{ $indiv_addOn->id }}, {{ $indiv_addOn->bedroom_1_price ?? 0 }}, @json($indiv_addOn->add_on_name), {{ $indiv_addOn->bedroom_1_hours ?? 0 }})'>
                                                                        <div class="row g-0">
                                                                            <div class="col-md-4">
                                                                                <img src="{{asset($indiv_addOn->add_on_icon)}}" class="img-fluid rounded-start pt-3 ps-2" alt="...">
                                                                            </div>
                                                                            <div class="col-md-8">
                                                                                <div class="card-body">
                                                                                    <h6>{{$indiv_addOn->add_on_name}}</h6>
                                                                                    <p class="card-text"><small>${{$indiv_addOn->bedroom_1_price}}</small></p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @endforeach
                                                                
                                                                {{-- <hr> --}}
                                                                <div style="text-align: right; display: none;">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close" data-bs-toggle="modal" data-bs-target="#bookServiceModal">Close</button>
                                                                    {{-- <button type="button" class="btn btn-success" data-bs-dismiss="modal" aria-label="Close" data-bs-toggle="modal" data-bs-target="#bookServiceModal">Apply</button> --}}
                                                                </div>
                                                                
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                        </div>
                                        
                                        <div id="estimationDiv">
                                            
                                        </div>
                                        
                                        
                                    </div>
                                    <div class="col-lg-4" style="background-color: white; border-radius: 0.5em;">
                                        
                                        <div class="mt-4" hiddenthismuna2 id="subtotalWindow" style="display: none;">
                                            <div class="card">
                                                <div class="card-body p-0">
                                                    <div class="card" style="border-radius: 0 !important;">
                                                        <div class="card-header d-flex" style="background-color: #f2f2f2; border-radius: 0 !important;">
                                                            <p class="mb-0">Sub-total</p>
                                                            <p class="mb-0 ms-auto" id="breakdownSubtotal">$</p>
                                                        </div>
                                                    </div>
                                                    <div class="card" style="border-radius: 0 !important;">
                                                        <div class="card-header d-flex" style="background-color: white; border-radius: 0 !important;">
                                                            <p class="mb-0">Add Ons</p>
                                                            <p class="mb-0 ms-auto" id="breakdownAddOns">----</p>
                                                        </div>
                                                    </div>
                                                    <div class="card" style="border-radius: 0 !important;">
                                                        <div class="card-header d-flex" style="background-color: #f2f2f2; border-radius: 0 !important;">
                                                            <p class="mb-0">Tax</p>
                                                            <p class="mb-0 ms-auto" id="breakdownTax">----</p>
                                                        </div>
                                                    </div>
                                                    <div class="card" style="border-radius: 0 !important;">
                                                        <div class="card-header d-flex" style="background-color: #81d8d0; border-radius: 0 !important;">
                                                            <p class="mb-0">Total</p>
                                                            <p class="mb-0 ms-auto" id="breakdownTotal">$</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <p class="red-me mt-5 text-center">Don't forget to insert your zip code and select next page once you have made all your selections</p>

                                            <div class="object mt-2 text-center">
                                                            <img src="{{asset('img/arrowdown_red.png')}}" style="width: 3em;">
                                                        </div>

                                        </div>
                                        
                                        <div id="checkoutDiv">
                                            
                                        </div>
                                        
                                        
                                    </div>
                                </div>
                                {{-- END OF ADD ONS DIV THING --}}
                                <div id="">
                                    <div class="row container mx-auto mt-5">
                                        <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                                    <div class="row">
                                                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                                    <p class="estimation-text text-white text-center"><small>Estimated number of labor hours</small></p>
                                                                </div>
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                                    <input type="text" class="form-control" id="estimatedNumberOfLaborHours" value="" readonly style="justify-items: center; pointer-events: none; background-color: #f0f0f0;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                                    <p class="estimation-text text-white text-center"><small>Proposed number of Service Pros</small></p>
                                                                </div>
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                                    <input type="text" class="form-control" id="estimatedNumberServicePros" value="" readonly style="justify-items: center; pointer-events: none; background-color: #f0f0f0;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                                    <p class="estimation-text text-white text-center"><small>Estimated number of duration-hours</small></p>
                                                                </div>
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                                    <input type="text" class="form-control" id="estimatedNumberDurationHours" value="" readonly style="justify-items: center; pointer-events: none; background-color: #f0f0f0;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                                    
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-12 col-12 text-center mt-3">
                                                    <p><small><a href="/pages/labor-hours" target="_blank">Labor hours: What you need to know</a></small></p>
                                                    <p style="color: darkorange;"><small>The cleaning time listed above is an <u>estimate</u>. Your cleaning may take more or less time than estimated. For more information, click the link below.</small></p>                     
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                            <div id="">
                                                <div class="mb-3 text-center">
                                                    <label class="form-label fw-bold text-white">Your Zip Code</label>
                                                    <input type="number" style="background-color: #f8f9fa; width: 80%;" class="mx-auto form-control disabled pe-none" id="serviceAreaZipCode" placeholder="Enter 5-digit zip code" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    type = "number"
                                                    maxlength="5" @if (isset($zipCode)) value="{{$zipCode}}" @endif name="enteredCouponCode" required>
                                                    <p class="mb-0 mt-2"><small><a href="/" onclick="return confirm('Are you sure you want to return from the beginning to change your zip code?');">Change Zip Code</a></small></p>
                                                </div>
                                                <form class="text-center" action="/checkout" method="post">
                                                    @csrf
                                                    <input type="hidden" name="bookServiceType" id="bookServiceType">
                                                    <input type="hidden" name="bookNumberOfBedrooms" id="bookNumberOfBedrooms">
                                                    <input type="hidden" name="bookNumberOfBathrooms" id="bookNumberOfBathrooms">
                                                    <input type="hidden" name="bookSpecificCleaningType" id="bookSpecificCleaningType">
                                                    <input type="hidden" name="bookSanitizeService" id="bookSanitizeService">
                                                    <input type="hidden" name="zipCode" id="zipCode" value="{{$zipCode}}">
                                                    <input type="hidden" name="serviceArea" id="serviceArea" value="{{$serviceArea}}">
                                                    <input type="hidden" name="bookCouponCode" id="bookCouponCode" @if(isset($getCouponCode)) value="{{$getCouponCode->coupon_code}}" @else value="NONE" @endif >
                                                    <div id="addOnsArray">
                                                        
                                                    </div>
                                                    
                                                    <button class="btn btn-info mb-3 disabled pe-none">Next Page</button>
                                                </form>
                                                <hr>
                                                <div class="text-center">
                                                    <p><a href="/pages/services" target="_blank"><small>What's included in our service?</small></a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                <hr style="border-color: white;">
                                <div class="text-center">
                                    <p class="text-white"><small>(All home cleanings include kitchen, bathrooms, bedrooms, living areas, except finished basements, of your home.)</small></p>
                                </div>
                            </div>
                            {{-- <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div> --}}
                        </div>
                    </div>
                </div>
                {{-- END OF BOOK SERVICE MODAL --}}
                
            </div>
        </div>
        
        @if (isset($getCouponCode))
        {{-- <script type="text/javascript">
            $(window).on('load', function() {
            $('#couponDescriptionModal').modal('show');
            setTimeout(function() {
            $('#bookServiceModal').modal('show');
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
            $('#couponDescriptionModal').modal('hide');
            }, 3000);
            
            });
        </script> --}}
        
        <script type="text/javascript">
            $(window).on('load', function() {
                $('#bookServiceModal').modal('show');
                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
            });
        </script>
        @endif
        
        @if (!isset($getCouponCode))
        <script type="text/javascript">
            $(window).on('load', function() {
                $('#bookServiceModal').modal('show');
            });
        </script>
        @endif
        
        <script type="text/javascript">
            var numberOfBedrooms = 0 ;
            var numberOfBathrooms = 0;
            var serviceType = '';
            var specificCleaningType = '';
            // Base subtotal (service price + sanitize, BEFORE add-ons)
var baseSubtotal = 0;

function updateBreakdownSubtotal() {
  var val = (Math.round(baseSubtotal * 100) / 100).toFixed(2);
  document.getElementById('breakdownSubtotal').innerText = '$' + val;
  $('#totalPriceCoupon').text($('#breakdownSubtotal').text());
}
            function updateServiceTypeSelection (serviceTypeSelectionSelected) {
                serviceType = serviceTypeSelectionSelected;
                // console.log('veno');
                if (serviceType == 'Get it Clean') {
                    // alert('Get it clean clicked');
                    $('.specific-cleaning-type-choice').removeClass('active');
                }
                console.log(serviceType);
                if (serviceType != '' && numberOfBedrooms > 0 && numberOfBathrooms > 0) {
                    updateServiceBookingPricing(serviceType, numberOfBedrooms, numberOfBathrooms);
                }
            }
            function updateBedroomSelection (numberOfBedroomsSelected) {
                numberOfBedrooms = numberOfBedroomsSelected; 
                if (serviceType != '' && numberOfBedrooms > 0 && numberOfBathrooms > 0) {
                    updateServiceBookingPricing(serviceType, numberOfBedrooms, numberOfBathrooms);
                }
            }
            function updateBathroomSelection (numberOfBathroomsSelected) {
                numberOfBathrooms = numberOfBathroomsSelected;
                if (serviceType != '' && numberOfBedrooms > 0 && numberOfBathrooms > 0) {
                    updateServiceBookingPricing(serviceType, numberOfBedrooms, numberOfBathrooms);
                }
            }
            function updateSpecificCleaningType (specificCleaningTypeSelected) {
                specificCleaningType = specificCleaningTypeSelected;
                
                if (specificCleaningType != 'NONE') {
                    serviceType = 'Deep Clean';
                    $('.cleaning-type-choice').removeClass('active');
                    $('#serviceType1X').addClass('active');
                    // $('#serviceType2X').addClass('disabled');
                    // $('#serviceType3X').addClass('disabled');
                    // $('#serviceType2X').addClass('disabled-button');
                    // $('#serviceType3X').addClass('disabled-button');
                    // console.log(specificCleaningType);
                    console.log('MERON OH '+specificCleaningType);
                    
                    if (specificCleaningType == 'POST-RENOVATION CLEAN') {
                        if (document.getElementById('bookSpecificCleaningType').value == 'MOVING CLEAN') {
                            document.getElementById('bookSpecificCleaningType').value = 'POST-RENOVATION CLEAN AND MOVING CLEAN';
                        }
                        else {
                            document.getElementById('bookSpecificCleaningType').value = 'POST-RENOVATION CLEAN';
                        }
                    }
                    
                    if (specificCleaningType == 'MOVING CLEAN') {
                        if (document.getElementById('bookSpecificCleaningType').value == 'POST-RENOVATION CLEAN') {
                            document.getElementById('bookSpecificCleaningType').value = 'POST-RENOVATION CLEAN AND MOVING CLEAN';
                        }
                        else {
                            document.getElementById('bookSpecificCleaningType').value = 'MOVING CLEAN';
                        }
                    }
                    
                    // document.getElementById('bookSpecificCleaningType').value = specificCleaningType;
                    
                }
                else {
                    console.log('NONE OH '+specificCleaningType);
                    serviceType = '';
                    $('.cleaning-type-choice').removeClass('active');
                    $('.cleaning-type-choice').removeClass('disabled');
                    document.getElementById('bookSpecificCleaningType').value = specificCleaningType;
                }
                
                if (serviceType != '' && numberOfBedrooms > 0 && numberOfBathrooms > 0) {
                    updateServiceBookingPricing(serviceType, numberOfBedrooms, numberOfBathrooms);
                }
            }
            var triConditionsMet = 'false';
            function updateServiceBookingPricing (serviceType, numberOfBedrooms, numberOfBathrooms) {
    // console.log('Bedrooms: '+serviceType)
    // console.log('Bedrooms: '+numberOfBedrooms);
    // console.log('Bathrooms: '+numberOfBathrooms);
    
    console.log('prerequisites completed');
    
    @if(isset($couponCode))
    const bedroomsArray = {{$getCouponConfiguration->number_of_bedrooms_covered}};
    console.log('the service type is '+serviceType);
    if (serviceType == "{{$getCouponCode->service_type}}") {
        var couponValue = "{{$getCouponCode->coupon_value}}";
        $('#promoCodeSelectApplyCouponDiv').show();
        $('#defaultPricingDetails').hide();
        
        if ($("#couponAppliedDiv").is(":visible") == false) {
            $('#selectApplyCouponDiv').show();
        }
        $('.coupon-qualifer-select-message').hide();
    }
    else {
        // alert("This coupon code requires selection of {{$getCouponCode->service_type}} type");
        $('#couponRequiresModal').modal('show');
        setTimeout(function() {
            $('#couponRequiresModal').modal('hide');
        }, 3000);
        $('#selectApplyCouponDiv').hide();
        $('.coupon-qualifer-select-message').show();
        $('#couponAppliedDiv').hide();
        $('#totalPriceDiv').hide();

        // ⬇️ Unapply coupon and rebuild breakdown from parts
        if (typeof setCouponApplied === 'function') { setCouponApplied(false); } else { $('#totalPriceCoupon').text('$0.00'); }
        updateBreakdownSubtotal();
        updateBreakdownTotalFromParts();
    }
    console.log('Do coupon stuff here');
    
    if (bedroomsArray.includes(numberOfBedrooms)) {
        console.log('Pasok. Number of bedrooms are '+numberOfBedrooms);
    }
    else {
        // alert("Please select {{$getCouponConfiguration->number_of_bedrooms_covered}} bedrooms configuration that matches to your coupon so 'Apply coupon' button appears");
        // alert('Number of bedrooms incorrect for coupon');
        $('.coupon-qualifer-select-message').show();
        $('#selectApplyCouponDiv').hide();
        $('#couponAppliedDiv').hide();
        $('#totalPriceDiv').hide();

        // ⬇️ Unapply coupon and rebuild breakdown from parts
        if (typeof setCouponApplied === 'function') { setCouponApplied(false); } else { $('#totalPriceCoupon').text('$0.00'); }
        updateBreakdownSubtotal();
        updateBreakdownTotalFromParts();
    }
    
    @endif
    $('.sanitize-service-choice').removeClass('pe-none');
    document.getElementById('bookServiceType').value = serviceType;
    document.getElementById('bookNumberOfBedrooms').value = numberOfBedrooms;
    document.getElementById('bookNumberOfBathrooms').value = numberOfBathrooms;
    
    // THIS MEANS BEDROOM BATHROOM SERVICE TYPE HAVE ALREADY BEEN SELECTED
    triConditionsMet = 'true';
    // END OF THIS MEANS BEDROOM BATHROOM SERVICE TYPE HAVE ALREADY BEEN SELECTED
    if (triConditionsMet == 'true') {
        $('#estimationDivContents').appendTo('#estimationDiv');
        $('#checkoutDivContents').appendTo('#checkoutDiv');
        
        $('#addOnsWindow').fadeIn();
        $('#subtotalWindow').fadeIn();
        
        $('#addOnsBtn').hide();
    }
    
    
    $('#addOnsButton').removeClass('disabled');
    
    
    $.ajax({
        url:"/func/fetchServicePriceAjax",
        method:'GET',
        data:{serviceType:serviceType, numberOfBedrooms:numberOfBedrooms, numberOfBathrooms:numberOfBathrooms},
        success:function(data) {
  console.log(data.success);

  // Update the header total(s)
  if ($sanitizeServiceIsOn == 'true') {
    const header = (parseFloat(data.success) + 30).toFixed(2);
    document.getElementById('totalPrice').innerText = '$' + header;
    setTextIfExists('totalPriceDefault', '$' + header);
  } else {
    document.getElementById('totalPrice').innerText = '$' + data.success;
    setTextIfExists('totalPriceDefault', '$' + data.success);
  }

  // --- BASE SUBTOTAL (before add-ons) ---
  const svcPrice = parseFloat(data.success) || 0;
  baseSubtotal = ($sanitizeServiceIsOn == 'true') ? (svcPrice + 30) : svcPrice;

  // Update the breakdown window
  updateBreakdownSubtotal();        // writes #breakdownSubtotal from baseSubtotal
  updateBreakdownTotalFromParts();  // subtotal + addOns + tax → #breakdownTotal

  // Labor, providers, duration (unchanged)
  document.getElementById('estimatedNumberOfLaborHours').value   = data.numberOfHours;
  document.getElementById('estimatedNumberDurationHours').value  = (data.numberOfHours / data.numberOfProviders);
  document.getElementById('estimatedNumberServicePros').value    = data.numberOfProviders;

  // Reference “regular” labels (coupon or not, guard via helper)
  const baseForRegular = ($sanitizeServiceIsOn == 'true') ? (parseInt(data.success) + 30) : parseFloat(data.success);
  const regularText = '$' + (baseForRegular * 1.2).toFixed(2);
  setTextIfExists('withoutCouponRegularPrice', regularText);
  setTextIfExists('withCouponRegularPrice',    regularText);
  setTextIfExists('withCouponRegularPriceDefault', regularText);

  // Coupon math only if actually applied; otherwise mirror header subtotal from breakdown subtotal
  if ($('#couponAppliedDiv').is(':visible')) {
    recalcCouponFromBreakdown();
  } else {
    setTextIfExists('totalPriceCoupon', $('#breakdownSubtotal').text());
  }

  $('#addOnsBtn').removeClass('filter-opacity');
}

    });

    
    // if ($sanitizeServiceIsOn == 'true' || $sanitizeServiceIsOn == 'false') {
    //     // $('.sanitize-service-choice').click();
    //     if ($sanitizeServiceIsOn == 'true') {
    //         $('.sanitize-no-button').click();
    //         $('.sanitize--button').click();
    //     }
    // }
    
}


        </script>
        
        @if (isset($getCouponCodeREMOVEFORNOW))
        <script>
            $(window).on('load', function() {
                @if ($getCouponCode->service_type == 'Deep Clean') 
                $('#serviceType1X').click();
                @endif
                @if ($getCouponCode->service_type == 'Get it Clean') 
                $('#serviceType2X').click();
                @endif
                @if ($getCouponCode->service_type == 'Keep it Clean') 
                $('#serviceType3X').click();
                @endif
                
                @if ($couponCodeMaxBedroom === 1) 
                $('#bedrooms1BR').click();
                @endif
                @if ($couponCodeMaxBedroom === 2) 
                $('#bedrooms2BR').click();
                @endif
                @if ($couponCodeMaxBedroom === 3) 
                $('#bedrooms3BR').click();
                @endif
                @if ($couponCodeMaxBedroom === 4) 
                $('#bedrooms4BR').click();
                @endif
                @if ($couponCodeMaxBedroom === 5) 
                $('#bedrooms5BR').click();
                @endif
                @if ($couponCodeMaxBedroom === 6) 
                $('#bedrooms6BR').click();
                @endif
                
            });
        </script>
        @endif
        
        <script>
            // $(window).on('load', function() {
            //     $('#specificCleaningTypeNone').click();
            // });
        </script>
        
        <script>
            $toggler = 'abc';
            $sanitizeServiceIsOn = 'false';
            function toggleSanitizeService(choice, sanitizePrice, addOnHours) {
  document.getElementById('bookSanitizeService').value = choice;

  let theTotalPrice    = parseFloat(document.getElementById('totalPrice').innerText.replace('$','')) || 0;
  const theSanitizePrice = parseFloat(sanitizePrice) || 0;

  if (choice === 'Yes') {
    theTotalPrice += theSanitizePrice;
    toggler = 'xyz';

    // hours +
    let hrs = parseFloat(document.getElementById('estimatedNumberOfLaborHours').value) || 0;
    document.getElementById('estimatedNumberOfLaborHours').value  = (hrs + parseFloat(addOnHours)).toFixed(1);
    document.getElementById('estimatedNumberDurationHours').value = (hrs + parseFloat(addOnHours)).toFixed(1);

    $sanitizeServiceIsOn = 'true';
    baseSubtotal = (parseFloat(baseSubtotal) || 0) + theSanitizePrice;

  } else if (choice === 'No' && toggler === 'xyz') {
    theTotalPrice -= theSanitizePrice;

    // hours -
    let hrs = parseFloat(document.getElementById('estimatedNumberOfLaborHours').value) || 0;
    document.getElementById('estimatedNumberOfLaborHours').value  = (hrs - parseFloat(addOnHours)).toFixed(1);
    document.getElementById('estimatedNumberDurationHours').value = (hrs - parseFloat(addOnHours)).toFixed(1);

    $sanitizeServiceIsOn = 'false';
    baseSubtotal = (parseFloat(baseSubtotal) || 0) - theSanitizePrice;
  }

  // Header totals
  document.getElementById('totalPrice').innerText = '$' + theTotalPrice.toFixed(2);
  // ⚠️ May not exist in no-coupon layout — use the helper you added:
  setTextIfExists('totalPriceDefault', '$' + theTotalPrice.toFixed(2));

  // Reference “regular” labels (either may not exist depending on layout)
  const reg = (theTotalPrice * 1.2).toFixed(2);
  setTextIfExists('withoutCouponRegularPrice', '$' + reg);
  setTextIfExists('withCouponRegularPrice',    '$' + reg);
  setTextIfExists('withCouponRegularPriceDefault', '$' + reg);

  // Rebuild the breakdown window
  updateBreakdownSubtotal();        // from baseSubtotal (no add-ons)
  updateBreakdownTotalFromParts();  // subtotal + addOns + tax → #breakdownTotal

  // If coupon is actually applied, recompute discounted breakdown;
  // otherwise mirror header subtotal from breakdown subtotal safely
  if ($('#couponAppliedDiv').is(':visible')) {
    recalcCouponFromBreakdown();
  } else {
    setTextIfExists('totalPriceCoupon', $('#breakdownSubtotal').text());
  }
}



        </script>
        
        <style>
            .btn-info {
                background-color: #81d8d0 !important;
                color: white !important;
            }
            .choice-btn {
                /* color: white;
                border-color: white; */
                background-color: white;
                border-color: lightgray;
            }
            .choice.btn.active {
                border-color: lightgray;
            }
            .choice-btn:hover {
                background-color: #81d8d0 !important;
                color: white !important;
            }
            .active {
                background-color: #81d8d0 !important;
                color: white !important;
            }
            .fa-solid {
                width: 1.2em;
                text-align: center;
                /* padding-right: 1em; */
            }
            @media only screen and (max-width:480px) {
                #chosenAreaText {
                    justify-items: start !important;
                }
                .estimation-text {
                    text-align: center;
                }
            }
        </style>
        
        
        {{-- Add-ons Modal --}}
        <div class="modal fade" id="addOnsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    {{-- <div class="modal-header">
                        
                    </div> --}}
                    <div class="modal-body">
                        {{-- <div class="mb-3" style="text-align: end;">
                            <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                        </div> --}}
                        <h5>Select or deselect add-ons</h5>
                        <hr>
                        {{-- <div class="add-ons-content">
                            <div class="row">
                                @foreach ($addOns as $indiv_addOn)
                                <div class="col-lg-3 col-md-4 col-sm-12 col-12 mb-4">
                                    <div id="addOn{{$indiv_addOn->id}}" class="card mb-3 w-100 add-on-card" onclick="toggleTheAddOn('{{$indiv_addOn->id}}', '{{$indiv_addOn->bedroom_1_price}}', '{{$indiv_addOn->add_on_name}}', '{{ $indiv_addOn->bedroom_1_hours}}'); includeThisAddOn('{{$indiv_addOn->add_on_name}}', {{$indiv_addOn->bedroom_1_price}});">
                                        <div class="row g-0">
                                            <div class="col-md-4">
                                                <img src="https://cdn-icons-png.freepik.com/512/8572/8572035.png" class="img-fluid rounded-start" alt="...">
                                            </div>
                                            <div class="col-md-8">
                                                <div class="card-body">
                                                    <h6 class="fw-bold">{{$indiv_addOn->add_on_name}}</h6>
                                                    <p class="card-text"><small>${{$indiv_addOn->bedroom_1_price}}</small></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                
                                <hr>
                                <div style="text-align: right;">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close" data-bs-toggle="modal" data-bs-target="#bookServiceModal">Close</button>
                                </div>
                                
                                
                            </div>
                        </div> --}}
                        
                    </div>
                </div>
            </div>
        </div>
        {{-- End of Add-ons Modal --}}
        
        <style>
            .greenify {
                background-color: #81d8d0 !important;
                color: white !important;
            }
            .greenify-button:hover {
                background-color: green; !important;
                color: white !important;
            }
            .blueify {
                background-color: green;
                color: white !important;
            }
            
            .blueify:hover {
                background-color: #81d8d0 !important;
                color: white !important;
            }
            .greenify-revert-button:hover {
                background-color: green;
                color: white !important;
            }
            .greenify-revert-button {
                background-color: #81d8d0 !important;
                color: white !important;
            }
            
            .disabled-button {
                background-color: lightgray !important;
                color:gray !important;
                pointer-events: none;
            }
            .selected-add-on {
                cursor: pointer;
                transition: 0.3s;
                /* color: white !important; */
                color: black;
                background-color: #81d8d0;
                /* border: solid 2px black !important; */
            }
            .add-on-card {
                cursor: pointer;
                transition: 0.2s;
                border: solid 2px lightgray;
            }
            .add-on-card:hover {
                background-color:#81d8d0;
                /* color: white !important; */
                transition: 0.2s;
                cursor: pointer;
            }
            .filter-opacity {
                filter: opacity(0.6);
                cursor: default !important;
            }
            .add-ons-row {
    display: flex;
    flex-wrap: wrap;
}

.add-ons-row > .col-lg-4 {
    display: flex;
}

.add-on-card {
    display: flex;
    flex-direction: column;
    height: 100%;
}
        </style>
        
        <script>
            document.addEventListener('click', function () {
                setTimeout(() => {
                    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                    tooltipTriggerList.forEach(function (el) {
                        const tooltip = bootstrap.Tooltip.getInstance(el);
                        if (tooltip) {
                            tooltip.hide();
                        }
                    });
                }, 100); // wait 100ms to let alert() run first
            });
        </script>
        
<script>
  // --- helpers for the Add Ons breakdown ---
  var addOnsTotal = 0;

  function formatMoney(n) {
    return '$' + Number(n).toFixed(2);
  }

  function ensureBreakdownListContainer() {
    // Insert a list container *right after* the "Add Ons" row
    var addOnsRowCard = $('#breakdownAddOns').closest('.card');
    if ($('#breakdownAddOnsList').length === 0 && addOnsRowCard.length) {
      $('<div id="breakdownAddOnsList" class="px-3 pb-3"></div>').insertAfter(addOnsRowCard);
    }
  }
</script>



<script>
function toggleTheAddOn(addOnId, addOnPrice, addOnName, addOnHours) {
  ensureBreakdownListContainer();

  var price = parseFloat(addOnPrice) || 0;
  var hours = parseFloat(addOnHours) || 0;

  var $card = $('#addOn' + addOnId);
  var wasSelected = $card.hasClass('selected-add-on');

  if (wasSelected) {
    // Unselect
    $card.removeClass('selected-add-on');

    // Remove UI/hidden inputs + breakdown row
    $('#addOnListedItem' + addOnId).remove();
    $('#addOnInput'      + addOnId).remove();
    $('#breakdownAddOnsItem' + addOnId).remove();

    // Totals / hours
    addOnsTotal = Math.max(0, addOnsTotal - price);
    var est = parseFloat($('#estimatedNumberOfLaborHours').val()) || 0;
    $('#estimatedNumberOfLaborHours').val((est - hours).toFixed(1));

  } else {
    // Select
    $card.addClass('selected-add-on');

    // Lists / hidden inputs
    $("#addOnsList").append(
      $("<p class='mb-0 mt-2' id='addOnListedItem" + addOnId + "'>").text(addOnName + ' | $' + price.toFixed(2))
    );
    $("#addOnsArray").append(
      $("<input id='addOnInput" + addOnId + "' type='hidden' name='addOns[]' value='" + addOnId + "'/>")
    );

    // Breakdown “Add Ons” list
    $("#breakdownAddOnsList").append(
      "<div id='breakdownAddOnsItem" + addOnId + "' class='d-flex justify-content-between py-2 border-top'>" +
        "<span>" + addOnName + "</span>" +
        "<span>$" + price.toFixed(2) + "</span>" +
      "</div>"
    );

    // Totals / hours
    addOnsTotal += price;
    var est = parseFloat($('#estimatedNumberOfLaborHours').val()) || 0;
    $('#estimatedNumberOfLaborHours').val((est + hours).toFixed(1));
  }

  // Providers / duration
  var hoursNow  = parseFloat($('#estimatedNumberOfLaborHours').val()) || 0;
  var providers = Math.max(1, Math.ceil(hoursNow / 4));
  $('#estimatedNumberServicePros').val(providers);
  $('#estimatedNumberDurationHours').val((hoursNow / providers).toFixed(1));

  // Update Add-Ons subtotal and TOTAL (from parts)
  $('#breakdownAddOns').text('$' + addOnsTotal.toFixed(2));
  // Do NOT touch #breakdownSubtotal here (base-only)
  updateBreakdownTotalFromParts(); // subtotal + addOnsTotal + tax → #breakdownTotal

  // Keep coupon total neutral until user actually applies coupon
  if (!$('#couponAppliedDiv').is(':visible')) {
    $('#totalPriceCoupon').text('$0.00');
  }
  

  // Do NOT call recalcCouponFromBreakdown() here — Apply button will handle it.
  // Do NOT write to #totalPrice or #totalPriceDefault here.
}


</script>

            <script>
                function includeThisAddOn (addOnName, addOnPrice) {
                console.log('hellow');
                console.log(addOnName);
                console.log(addOnPrice);
            }
            </script>

<script>

// Put this once near your other helpers (global gate)
var COUPON_APPLIED = false;
function setCouponApplied(on) {
  COUPON_APPLIED = !!on;
  if (!COUPON_APPLIED) $('#totalPriceCoupon').text('$0.00');
}


function recalcCouponFromBreakdown() {
  // Read parts
  const sub = parseFloat(($('#breakdownSubtotal').text() || '').toString().replace('$','')) || 0;
  const tax = parseFloat(($('#breakdownTax').text()      || '').toString().replace('$','')) || 0;
  const addons = parseFloat(addOnsTotal || 0);

  // Pre-coupon totals
  let discountedSub   = sub;
  let discountedTotal = sub + addons + tax;

  // Only discount if coupon is actually applied (use global gate)
  @if (isset($getCouponCode))
  if (COUPON_APPLIED) {
    const couponValue = parseFloat({{ $getCouponCode->coupon_value }}) || 0;
    discountedSub   = Math.max(0, sub - couponValue);
    discountedTotal = discountedSub + addons + tax; // (sub - coupon) + addons + tax
    $('#totalPriceCoupon').text('$' + discountedTotal.toFixed(2));
  } else {
    // Keep coupon total neutral until Apply is clicked
    $('#totalPriceCoupon').text('$0.00');
  }
  @endif

  // Write back breakdown numbers
  $('#breakdownSubtotal').text('$' + discountedSub.toFixed(2));
  $('#breakdownTotal').text('$' + discountedTotal.toFixed(2));

  $('#totalPriceCoupon').text($('#breakdownSubtotal').text());
}




// $('#applyCouponBtn').on('click', function () {
//   // your existing show/hide
//   $('#selectApplyCouponDiv').hide();
//   $('#couponAppliedDiv').show();

//   // keep breakdown pre-coupon total in sync
//   $('#breakdownTotal').text($('#totalPrice').text());

//   // now compute discounted subtotal + total
//   recalcCouponFromBreakdown();
// });

// $('#applyCouponBtn').off('click').on('click', function () {
//   $('#selectApplyCouponDiv').hide();
//   $('#couponAppliedDiv').show();

//   // Recompute from parts so add-ons stay included
//   recalcCouponFromBreakdown();
// });


$('#applyCouponBtn').off('click').on('click', function () {
  $('#selectApplyCouponDiv').hide();
  $('#couponAppliedDiv').show();
  setCouponApplied(true);
  recalcCouponFromBreakdown();
});

function unapplyCouponAndReset() {
  $('#couponAppliedDiv').hide();
  $('#selectApplyCouponDiv').show();
  setCouponApplied(false);          // sets COUPON_APPLIED=false and #totalPriceCoupon -> $0.00
  updateBreakdownSubtotal();        // rebuilds #breakdownSubtotal from baseSubtotal
  updateBreakdownTotalFromParts();  // subtotal + addOnsTotal + tax -> #breakdownTotal
}

function updateBreakdownTotalFromParts() {
  // subtotal is the base (optionally coupon-adjusted) and should NOT include add-ons
  var sub = parseFloat(($('#breakdownSubtotal').text() || '').toString().replace('$','')) || 0;
  var tax = parseFloat(($('#breakdownTax').text()      || '').toString().replace('$','')) || 0;

  // addOnsTotal is maintained by the add-on toggles
  var total = sub + addOnsTotal + tax;
  $('#breakdownTotal').text('$' + total.toFixed(2));
}

function setTextIfExists(id, value) {
  var el = document.getElementById(id);
  if (el) el.innerText = value;
}
</script>
            
            @endsection
            
            