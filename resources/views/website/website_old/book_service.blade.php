@extends('templates.website_nav')

@section('title', "Book Service | E-Z Clean")

@section('content')

<div class="container" style="min-height: 80vh;">
    
    {{-- BOOK SERVICE MODAL --}}
    <div class="modal fade" id="bookServiceModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-body">
                    {{-- <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div> --}}
                    <div class="row px-4 pt-4">
                        <div class="col-lg-8 col-lg-8 col-md-12">
                            <h3>...we clean so you don't have to!™</h3>
                            <p class="mb-4">Select cleaning type, bedrooms, and bathrooms to see your home cleaning price.</p>
                        </div>
                        <div class="col-lg-4 col-md-4 col-md-12" style="justify-items: end;" id="chosenAreaText">
                            <p>{{strtoupper($serviceAreaName)}}</p>
                        </div>
                    </div>
                    <div class="row p-4">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                            @if (isset($getCouponCode))
                            <div class="alert alert-success mb-4" role="alert">
                                Congratulations! Your coupon may be used for <b>1 or 2 Bedrooms</b> and <b>Deep Clean</b>.
                            </div>
                            @endif
                            <div class="row mb-3">
                                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                    <p class="fw-bold"><i class="fa-solid fa-bed"></i> Bedrooms<span class="red-me">*</span></p>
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
                                    <p class="fw-bold"><i class="fa-solid fa-bath"></i> Bathrooms<span class="red-me">*</span></p>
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
                                    <p class="fw-bold"><i class="fa-solid fa-hand-sparkles"></i> Type of Cleaning<span class="red-me">*</span></p>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                    <div class="btn-group w-100">
                                        @foreach ($serviceTypes as $indiv_serviceType)
                                        <a href="#" class="cleaning-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.cleaning-type-choice').removeClass('active'); $(this).addClass('active'); updateServiceTypeSelection('{{$indiv_serviceType->service_type_name}}');" data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-custom-class="custom-tooltip"
                                            data-bs-title="{{$indiv_serviceType->service_type_description}}" id="serviceType{{$loop->iteration}}X">{{strtoupper($indiv_serviceType->service_type_name)}}</a>
                                            @endforeach
                                            {{-- @dd($indiv_serviceType->service_type_name) --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        <p class="fw-bold"><i class="fa-solid fa-box-open"></i> Specific Cleaning Types<span class="red-me">*</span></p>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="btn-group w-100">
                                            <a href="#" class="specific-cleaning-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.specific-cleaning-type-choice').removeClass('active'); $(this).addClass('active'); updateSpecificCleaningType('NONE');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="For those without any special scenario" style="align-content: center;" id="specificCleaningTypeNone">NONE</a>
                                            <a href="#" class="specific-cleaning-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('#specificCleaningTypeNone').removeClass('active'); $(this).addClass('active'); updateSpecificCleaningType('MOVING CLEAN'); updateServiceTypeSelection('Deep Clean');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                                            data-bs-title="For those who are moving in" style="align-content: center;">MOVING CLEAN</a>
                                            <a href="#" class="specific-cleaning-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('#specificCleaningTypeNone').removeClass('active'); $(this).addClass('active'); updateSpecificCleaningType('POST-RENOVATION CLEAN'); updateServiceTypeSelection('Deep Clean');" data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-custom-class="custom-tooltip" data-bs-title="For those who have just had a renovation" style="align-content: center;">POST-RENOVATION CLEAN</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        <p class="fw-bold"><i class="fa-solid fa-hand-sparkles"></i> Sanitize Service?<span class="red-me">*</span></p>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="btn-group w-100">
                                            <button type="button" class="sanitize-service-choice choice-btn btn btn-outline-dark px-3" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="I would like to have my home sanitized" style="align-content: center;" id="specificCleaningTypeNone" onclick="$('.sanitize-service-choice').removeClass('active'); $(this).addClass('active'); toggleSanitizeService('Yes', '{{$sanitizeService->bedroom_1_price}}', {{$sanitizeService->bedroom_1_hours}});">Yes</button>
                                            <button type="button" class="sanitize-service-choice choice-btn btn btn-outline-dark px-3" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                                            data-bs-title="I don't need to have my home sanitized" style="align-content: center;" onclick="$('.sanitize-service-choice').removeClass('active'); $(this).addClass('active'); toggleSanitizeService('No', '{{$sanitizeService->bedroom_1_price}}');">No</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="card mb-2">
                                            <div class="card-body">
                                                <button id="addOnsButton" type="button" class="choice-btn btn btn-dark w-100 disabled" data-bs-toggle="modal" data-bs-target="#addOnsModal" data-bs-dismiss="modal"><i class="fa-solid fa-circle-plus"></i><i class="fa-solid fa-circle-minus"></i> Add Ons</button>
                                                <div class="card" style="border-top: 0; border-top-right-radius: 0; border-top-left-radius: 0;">
                                                    <div id="addOnsList" class="card-body pt-0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="row">
                                            <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                                <p class="estimation-text"><small>Estimated number of labor hours</small></p>
                                            </div>
                                            <div class="col-lg-4 col-md-2 col-sm-12 col-12">
                                                <input type="text" class="form-control" id="estimatedNumberOfLaborHours" value="" readonly style="justify-items: center; pointer-events: none; background-color: #f0f0f0;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="row">
                                            <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                                <p class="estimation-text"><small>Proposed number of Service Pros</small></p>
                                            </div>
                                            <div class="col-lg-4 col-md-2 col-sm-12 col-12">
                                                <input type="text" class="form-control" id="estimatedNumberServicePros" value="" readonly style="justify-items: center; pointer-events: none; background-color: #f0f0f0;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="row">
                                            <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                                <p class="estimation-text"><small>Estimated number of duration-hours</small></p>
                                            </div>
                                            <div class="col-lg-4 col-md-2 col-sm-12 col-12">
                                                <input type="text" class="form-control" id="estimatedNumberDurationHours" value="" readonly style="justify-items: center; pointer-events: none; background-color: #f0f0f0;">
                                            </div>
                                        </div>
                                        <a href="javascript:location.reload();" onclick="return confirm('Are you sure you want to reset your preferences?');" class="btn btn-light w-100 mt-4"><i class="fa-solid fa-circle-xmark"></i> Reset</a>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                        
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                                        <p><small><i>The cleaning time listed above is an <u>estimate</u>. Your cleaning may take more or less time than estimated. For more information, click the link below.</i></small></p>
                                        <p><small><a href="#">Labor hours: What you need to know</a></small></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                
                                <div class="card">
                                    <div class="card-body">
                                        <p>Regular: $0.00</p>
                                        <h5>Your Price:</h5>
                                        <h5 class="fw-bold" id="totalPrice">$0.00</h5>
                                        <div class="card mt-4 mb-3">
                                            <div class="card-body">
                                                @if(!isset($couponCode))
                                                <label class="form-label fw-bold">HAVE A COUPON? INSERT IT HERE</label>
                                                @else
                                                <label class="form-label fw-bold">COUPON CODE ENTERED</label>
                                                @endif
                                                <div>
                                                    <input type="text" class="form-control  @if(isset($couponCode)) disabled pe-none @endif " id="enteredCouponCode" placeholder="Please enter promo code"
                                                    name="enteredCouponCode" @if(isset($couponCode)) value="{{$couponCode}}" style="background-color: #f8f9fa;" @endif>
                                                    @if (isset($getCouponCode))
                                                    <p class="mb-1 mt-2 fw-bold green-me"><small>Coupon Value: ${{$getCouponCode->coupon_value}}</small></p> 
                                                    @endif
                                                    @if(isset($couponCode)) <p class="mb-2"><small><a href="#">Remove Coupon</a></small></p> @endif
                                                    @if(isset($couponCode)) <p class="mb-0"><small><a href="#">Coupon Code doesn't work?</a></small></p> @endif
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <div class="my-3">
                                            <label class="form-label fw-bold">Your Zip Code</label>
                                            <input type="number" style="background-color: #f8f9fa;" class="form-control disabled pe-none" id="serviceAreaZipCode" placeholder="Enter 5-digit zip code" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                            type = "number"
                                            maxlength="5" @if (isset($zipCode)) value="{{$zipCode}}" @endif name="enteredCouponCode" required>
                                            <p class="mb-0 mt-2"><small><a href="/" onclick="return confirm('Are you sure you want to return from the beginning to change your zip code?');">Change Zip Code</a></small></p>
                                        </div>
                                        <form action="/checkout" method="post">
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
                                            <button class="btn btn-success mb-3">Next Page</button>
                                        </form>
                                        <hr>
                                        <p><a href="#">What's included in our service?</a></p>
                                    </div>
                                </div>
                                <div style="text-align: start;">
                                    <a href="/" onclick="return confirm('Are you sure you want to leave the Service Booking page?');" class="btn btn-warning btn-sm mt-4">← Exit Service Booking Page</a>
                                </div>
                            </div>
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
    
    <script type="text/javascript">
        $(window).on('load', function() {
            $('#bookServiceModal').modal('show');
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
        });
    </script>
    
    <script type="text/javascript">
        var numberOfBedrooms = 0 ;
        var numberOfBathrooms = 0;
        var serviceType = '';
        var specificCleaningType = '';
        function updateServiceTypeSelection (serviceTypeSelectionSelected) {
            serviceType = serviceTypeSelectionSelected;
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
                $('#serviceType2X').addClass('disabled');
                $('#serviceType3X').addClass('disabled');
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
        function updateServiceBookingPricing (serviceType, numberOfBedrooms, numberOfBathrooms) {
            // console.log('Bedrooms: '+serviceType)
            // console.log('Bedrooms: '+numberOfBedrooms);
            // console.log('Bathrooms: '+numberOfBathrooms);
            
            document.getElementById('bookServiceType').value = serviceType;
            document.getElementById('bookNumberOfBedrooms').value = numberOfBedrooms;
            document.getElementById('bookNumberOfBathrooms').value = numberOfBathrooms;
            
            $('#addOnsButton').removeClass('disabled');
            
            
            $.ajax({
                url:"/func/fetchServicePriceAjax",
                method:'GET',
                data:{serviceType:serviceType, numberOfBedrooms:numberOfBedrooms, numberOfBathrooms:numberOfBathrooms},
                success:function(data)
                {
                    console.log(data.success);
                    document.getElementById('totalPrice').innerText = '$'+data.success;
                    document.getElementById('estimatedNumberOfLaborHours').value = data.numberOfHours;
                    document.getElementById('estimatedNumberDurationHours').value = data.numberOfHours;
                    document.getElementById('estimatedNumberServicePros').value = data.numberOfProviders;

                    


                }
            })
            
        }
    </script>
    
    @if (isset($getCouponCode))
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
        function toggleSanitizeService(choice, sanitizePrice, addOnHours) {
            document.getElementById('bookSanitizeService').value = choice;
            if (choice == 'Yes') {
                document.getElementById('totalPrice')
                var theTotalPrice = parseInt(document.getElementById('totalPrice').innerText.substring(1));
                var theSanitizePrice = parseInt(sanitizePrice);
                var theUpdatedTotalPrice = theTotalPrice + theSanitizePrice;
                document.getElementById('totalPrice').innerText = '$'+theUpdatedTotalPrice+'.00';
                toggler = 'xyz';

                var estimatedNumberOfLaborHours = parseFloat(document.getElementById('estimatedNumberOfLaborHours').value);
                console.log(estimatedNumberOfLaborHours);
                document.getElementById('estimatedNumberOfLaborHours').value = estimatedNumberOfLaborHours + parseFloat(addOnHours);
                document.getElementById('estimatedNumberDurationHours').value = estimatedNumberOfLaborHours + parseFloat(addOnHours);
            }
            if (choice == 'No' && toggler == 'xyz') {
                document.getElementById('totalPrice')
                var theTotalPrice = parseInt(document.getElementById('totalPrice').innerText.substring(1));
                var theSanitizePrice = parseInt(sanitizePrice);
                var theUpdatedTotalPrice = theTotalPrice - theSanitizePrice;
                document.getElementById('totalPrice').innerText = '$'+theUpdatedTotalPrice+'.00';
            }
        }
    </script>
    
    <style>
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
                    <div class="add-ons-content">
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
                                {{-- <button type="button" class="btn btn-success" data-bs-dismiss="modal" aria-label="Close" data-bs-toggle="modal" data-bs-target="#bookServiceModal">Apply</button> --}}
                            </div>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End of Add-ons Modal --}}
    
    <style>
        .selected-add-on {
            cursor: pointer;
            transition: 0.3s;
            color: white !important;
            background-color: #81d8d0;
            border: solid 2px black !important;
        }
        .add-on-card {
            cursor: pointer;
            transition: 0.2s;
            border: solid 2px lightgray;
        }
        .add-on-card:hover {
            background-color:#81d8d0;
            color: white !important;
            transition: 0.2s;
            cursor: pointer;
        }
    </style>
    
    <script>
        function toggleTheAddOn (addOnId, addOnPrice, addOnName, addOnHours) {
            if ($('#addOn'+addOnId).hasClass('selected-add-on')) {
                $('#addOn'+addOnId).removeClass('selected-add-on');
                document.getElementById('totalPrice')
                var theTotalPrice = parseInt(document.getElementById('totalPrice').innerText.substring(1));
                var theAddOnPrice = parseInt(addOnPrice);
                var theUpdatedTotalPrice = theTotalPrice - theAddOnPrice;
                document.getElementById('totalPrice').innerText = '$'+theUpdatedTotalPrice+'.00';
                
                $('#addOnListedItem'+addOnId).remove();
                $('#addOnInput'+addOnId).remove();
            }
            else {
                $('#addOn'+addOnId).addClass('selected-add-on');
                document.getElementById('totalPrice')
                var theTotalPrice = parseInt(document.getElementById('totalPrice').innerText.substring(1));
                var theAddOnPrice = parseInt(addOnPrice);
                var theUpdatedTotalPrice = theTotalPrice + theAddOnPrice;
                document.getElementById('totalPrice').innerText = '$'+theUpdatedTotalPrice+'.00';
                
                $("#addOnsList").append($("<p class='mb-0 mt-2' id='addOnListedItem"+addOnId+"'>").text(addOnName+' | $'+addOnPrice));
                    $("#addOnsArray").append($("<input id='addOnInput"+addOnId+"' type='hidden' name='addOns[]' value='"+addOnId+"'/>"));
                    
                    
                    // console.log( + parseInt(addOnPrice));
                    // document.getElementById('totalPrice').innerText = parseInt(document.getElementById('totalPrice').innerText) + parseInt(addOnId);
                }
                
                var estimatedNumberOfLaborHours = parseFloat(document.getElementById('estimatedNumberOfLaborHours').value);
                console.log(estimatedNumberOfLaborHours);
                document.getElementById('estimatedNumberOfLaborHours').value = estimatedNumberOfLaborHours + parseFloat(addOnHours);
                document.getElementById('estimatedNumberDurationHours').value = estimatedNumberOfLaborHours + parseFloat(addOnHours);
            }
            function includeThisAddOn (addOnName, addOnPrice) {
                console.log('hellow');
                console.log(addOnName);
                console.log(addOnPrice);
            }
            
        </script>
        
        @endsection
        
        