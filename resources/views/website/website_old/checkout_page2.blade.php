@extends('templates.website_nav')

@section('title', "Checkout | E-Z Clean")

@section('content')

<link rel="stylesheet" href="{{asset('hui-month-calendar/huicalender/css/huicalendar.css')}}" />
<script src="{{asset('hui-month-calendar/huicalender/js/huicalendar.js')}}"></script>


<div class="container" style="min-height: 100vh;">
    
    <div class="row mb-5">
        <div class="col-lg-8 col-md-8 col-sm-12 col-12" style="height: 100vh; overflow-y: scroll;">
            
            <div class="card mb-3">
                <div class="card-body">
                    <p class="mb-0">Returning customer? Click here to <a href="#">login.</a> Otherwise, please <a href="#">register an account.</a></p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body">
                    
                    <div class="mb-4">
                        <label for="customerEmailAddress" class="fw-bold mb-1">What is YOUR email address?</label>
                        <p class="mb-3"><small>Inserting this email address on future visits to our website will auto-populate certain of the below editable fields for your convenience.</small></p>
                        <input type="text" class="form-control" id="customerEmailAddress" name="customerEmailAddress">
                    </div>
                    <div class="mb-4">
                        <label for="customerEmailAddressConfirmation" class="fw-bold mb-3">Please confirm YOUR email address</label>
                        <input type="text" class="form-control" id="customerEmailAddressConfirmation" name="customerEmailAddressConfirmation">
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                            <label for="customerServiceAddress" class="fw-bold mb-3">Service Address (Google-recognized, start typing)<span class="red-me">*</span></label>
                            <input type="text" class="form-control" name="customerServiceAddress" id="customerServiceAddress" placeholder="Be sure to input Ave, Ct, Dr, Rd, St. as applicable">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                                <label class="form-check-label red-me" for="checkDefault">
                                    <i>I confirm this is my current address</i>
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                            <label for="customerApartmentNumber" class="fw-bold mb-3">Apt. Number<span class="red-me">*</span></label>
                            <input type="text" class="form-control" name="customerApartmentNumber" id="customerApartmentNumber">
                        </div>
                        
                    </div>
                    <div class="mb-4">
                        <label class="fw-bold mb-3">How do we get in?<span class="red-me">*</span></label>
                        <div class="btn-group w-100">
                            <button type="button" class="flexible-choice choice-btn btn btn-outline-dark px-3" onclick="$('.flexible-choice').removeClass('active'); $(this).addClass('active'); $('#customerHowToGetInOthersDiv').hide();">Someone is home</button>
                            <button type="button" class="flexible-choice choice-btn btn btn-outline-dark px-3" onclick="$('.flexible-choice').removeClass('active'); $(this).addClass('active'); $('#customerHowToGetInOthersDiv').hide();">Doorman</button>
                            <button type="button" class="flexible-choice choice-btn btn btn-outline-dark px-3" onclick="$('.flexible-choice').removeClass('active'); $(this).addClass('active'); $('#customerHowToGetInOthersDiv').show(); $('#customerHowToGetInOthers').focus();">Other</button>
                        </div>
                        <div class="mt-2" id="customerHowToGetInOthersDiv" style="display: none;">
                            <input type="text" class="form-control" placeholder="Please provide instructions on how do we get in" name="customerHowToGetInOthers" id="customerHowToGetInOthers">
                        </div>
                    </div>
                    {{-- <div class="mb-4">
                        <label for="customerDoorbellWorking" class="fw-bold mb-3">Does your front door bell work?</label>
                        <input type="text" class="form-control" id="customerDoorbellWorking" name="customerDoorbellWorking">
                    </div> --}}
                    <div class="mb-4">
                        <label class="fw-bold mb-3">Does your front door bell work?<span class="red-me">*</span></label>
                        <div class="btn-group w-100">
                            <button type="button" class="building-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.building-type-choice').removeClass('active'); $(this).addClass('active');">Yes</button>
                            <button type="button" class="building-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.building-type-choice').removeClass('active'); $(this).addClass('active');">No</button>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="fw-bold mb-3">What type of building do you live in?<span class="red-me">*</span></label>
                        <div class="btn-group w-100">
                            <button type="button" class="building-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.building-type-choice').removeClass('active'); $(this).addClass('active');">House</button>
                            <button type="button" class="building-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.building-type-choice').removeClass('active'); $(this).addClass('active');">Apartment</button>
                            <button type="button" class="building-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.building-type-choice').removeClass('active'); $(this).addClass('active');">Duplex</button>
                            <button type="button" class="building-type-choice choice-btn btn btn-outline-dark px-3" onclick="$('.building-type-choice').removeClass('active'); $(this).addClass('active');">Townhouse</button>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="fw-bold mb-3">Square footage of home<span class="red-me">*</span></label>
                        <select class="form-select" aria-label="Default select example">
                            <option selected>Please select area size of your home</option>
                            <option>500-1000 sq.ft.</option>
                            <option>1000-2000 sq.ft.</option>
                            <option>2000-3000 sq.ft.</option>
                            <option>3000-4000 sq.ft.</option>
                            <option>4000+ sq.ft.</option>
                          </select>
                    </div>
                    <div class="mb-4">
                        <label class="fw-bold mb-3">Any pets? Please select<span class="red-me">*</span></label>
                        <div class="btn-group w-100">
                            <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').show(); $('#customerPetType').focus();">Yes</button>
                            <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide();">No</button>
                        </div>
                        <div class="mt-2" id="customerHasPetsYesDiv" style="display: none;">
                            <input type="text" class="form-control" placeholder="What type of pets? As some of our cleaning professionals have pet allergies." name="customerPetType" id="customerPetType">
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">

                            <h6 class="fw-bold mb-4">Your Contact Details</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <label for="customerFirstName" class="fw-bold mb-3">First Name<span class="red-me">*</span></label>
                                    <input type="text" class="form-control" name="customerFirstName" id="customerFirstName">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <label for="customerLastName" class="fw-bold mb-3">Last Name<span class="red-me">*</span></label>
                                    <input type="text" class="form-control" name="customerLastName" id="customerLastName">
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <label for="customerCountry" class="fw-bold mb-3">Country<span class="red-me">*</span></label>
                                    <input type="text" class="form-control pe-none" placeholder="United States" readonly name="customerCountry" id="customerCountry" style="background-color: #f2f2f2;">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <label for="customerTownCity" class="fw-bold mb-3">Town/City<span class="red-me">*</span></label>
                                    <input type="text" class="form-control" name="customerTownCity" id="customerTownCity">
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <label for="customerState" class="fw-bold mb-3">State<span class="red-me">*</span></label>
                                    <input type="text" class="form-control" name="customerState" id="customerState">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <label for="customerZip" class="fw-bold mb-3">Zip<span class="red-me">*</span></label>
                                    <input type="text" class="form-control" name="customerZip" id="customerZip">
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <label for="customerPhone" class="fw-bold mb-3">Phone<span class="red-me">*</span></label>
                                    <input type="text" class="form-control" name="customerPhone" id="customerPhone">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <label for="customerEmailAddress" class="fw-bold mb-3">Email Address<span class="red-me">*</span></label>
                                    <input type="text" class="form-control" name="customerEmailAddress" id="customerEmailAddress">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold mb-3">Please select Phone and Contact Preferences<span class="red-me">*</span></label>
                                <div class="btn-group w-100">
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active');">Cell and Text</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active');">Cell and Email</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active');">Cell, Text, and Email</button>
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                                    <label class="form-check-label red-me" for="checkDefault">
                                        <i>I consent to receive text messges and/or emails by or on behalf of E-Z Clean. Carrier message and data rates may apply. Text STOP to quit for text messages</i>
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">

                            <div class="mb-4">
                                <h6 class="fw-bold mb-4">Please advise which of the following items you have so we can share with our service professionals.</h6>
                                <label class="fw-bold mb-3">Floor Mop<span class="red-me">*</span></label>
                                <div class="btn-group w-100">
                                    <button type="button" class="floor-mop-choice choice-btn btn btn-outline-dark px-3" onclick="$('.floor-mop-choice').removeClass('active'); $(this).addClass('active'); $('#floorMopChoicesYes').fadeIn();">Yes</button>
                                    <button type="button" class="floor-mop-choice choice-btn btn btn-outline-dark px-3" onclick="$('.floor-mop-choice').removeClass('active'); $(this).addClass('active'); $('#floorMopChoicesYes').hide();">No</button>
                                </div>
                                <div class="btn-group w-100 mt-2" id="floorMopChoicesYes" style="display: none;">
                                    <button type="button" class="floor-mop-brand choice-btn btn btn-outline-dark px-3" onclick="$('.floor-mop-brand').removeClass('active'); $(this).addClass('active');">Bona</button>
                                    <button type="button" class="floor-mop-brand choice-btn btn btn-outline-dark px-3" onclick="$('.floor-mop-brand').removeClass('active'); $(this).addClass('active');">Rubbermaid</button>
                                    <button type="button" class="floor-mop-brand choice-btn btn btn-outline-dark px-3" onclick="$('.floor-mop-brand').removeClass('active'); $(this).addClass('active');">Swiffer</button>
                                    <button type="button" class="floor-mop-brand choice-btn btn btn-outline-dark px-3" onclick="$('.floor-mop-brand').removeClass('active'); $(this).addClass('active');">Other</button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold mb-3">Vacuum<span class="red-me">*</span></label>
                                <div class="btn-group w-100">
                                    <button type="button" class="vacuum-choice choice-btn btn btn-outline-dark px-3" onclick="$('.vacuum-choice').removeClass('active'); $(this).addClass('active');">Yes</button>
                                    <button type="button" class="vacuum-choice choice-btn btn btn-outline-dark px-3" onclick="$('.vacuum-choice').removeClass('active'); $(this).addClass('active');">No</button>
                                </div>
                            </div>

                                <div class="mb-4">
                                    <label class="fw-bold mb-3">Step Stool<span class="red-me">*</span></label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="step-stool-choice choice-btn btn btn-outline-dark px-3" onclick="$('.step-stool-choice').removeClass('active'); $(this).addClass('active'); $('#noStepStoolMessage').hide();">Yes</button>
                                        <button type="button" class="step-stool-choice choice-btn btn btn-outline-dark px-3" onclick="$('.step-stool-choice').removeClass('active'); $(this).addClass('active'); $('#noStepStoolMessage').fadeIn();">No</button>
                                    </div>
                                    <p class="mb-0" id="noStepStoolMessage" style="display: none;"><small>Since you don't have a step stool, the cleaner may not be able to reach further than their outstretched arms.</small></p>
                                </div>

                                <div class="mb-4">
                                    <label class="fw-bold mb-3">Heavy-duty Bathroom Cleaner<span class="red-me">*</span></label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="bathroom-cleaner-choice choice-btn btn btn-outline-dark px-3" onclick="$('.bathroom-cleaner-choice').removeClass('active'); $(this).addClass('active');">Yes</button>
                                        <button type="button" class="bathroom-cleaner-choice choice-btn btn btn-outline-dark px-3" onclick="$('.bathroom-cleaner-choice').removeClass('active'); $(this).addClass('active');">No</button>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="fw-bold mb-3">Toilet Brush<span class="red-me">*</span></label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="toilet-brush-choice choice-btn btn btn-outline-dark px-3" onclick="$('.toilet-brush-choice').removeClass('active'); $(this).addClass('active'); $('#noToiletBrush').hide();">Yes</button>
                                        <button type="button" class="toilet-brush-choice choice-btn btn btn-outline-dark px-3" onclick="$('.toilet-brush-choice').removeClass('active'); $(this).addClass('active'); $('#noToiletBrush').fadeIn();">No</button>
                                    </div>
                                    <p class="mb-0" id="noToiletBrush" style="display: none;"><small>This is not an item cleaners bring for hygiene reasons. If you wish the inside of your toilet to be cleaned, then please obtain a toilet brush. Thank you.</small></p>
                                </div>
                            
                                <div class="mb-4">
                                    <label class="fw-bold mb-3">Paper Towels<span class="red-me">*</span></label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="paper-towel-choice choice-btn btn btn-outline-dark px-3" onclick="$('.paper-towel-choice').removeClass('active'); $(this).addClass('active'); $('#noPaperTowels').hide();">Yes</button>
                                        <button type="button" class="paper-towel-choice choice-btn btn btn-outline-dark px-3" onclick="$('.paper-towel-choice').removeClass('active'); $(this).addClass('active'); $('#noPaperTowels').fadeIn();">No</button>
                                    </div>
                                    <p class="mb-0" id="noPaperTowels" style="display: none;"><small>Please provid 3-4 paper towels (preferable Bounty) to avoid an additional charge of $15 + $5 for each PRC room</small></p>
                                </div>

                                <div class="mb-4">
                                    <label class="fw-bold mb-3">Kitchen Trash Bags<span class="red-me">*</span></label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="kitchen-trash-bag-choice choice-btn btn btn-outline-dark px-3" onclick="$('.kitchen-trash-bag-choice').removeClass('active'); $(this).addClass('active');">Yes</button>
                                        <button type="button" class="kitchen-trash-bag-choice choice-btn btn btn-outline-dark px-3" onclick="$('.kitchen-trash-bag-choice').removeClass('active'); $(this).addClass('active');">No</button>
                                    </div>
                                </div>

                        </div>
                    </div>
                    
                    <div class="card mb-3">
                        <div class="card-body">

                            <div class="mb-4">
                                <h6 class="fw-bold mb-4">What type of flooring do you have in the living areas of your home?</h6>
                                <label class="fw-bold mb-3">Carpet<span class="red-me">*</span></label>
                                <div class="btn-group w-100">
                                    <button type="button" class="carpet-choice choice-btn btn btn-outline-dark px-3" onclick="$('.carpet-choice').removeClass('active'); $(this).addClass('active');">Yes</button>
                                    <button type="button" class="carpet-choice choice-btn btn btn-outline-dark px-3" onclick="$('.carpet-choice').removeClass('active'); $(this).addClass('active');">No</button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold mb-3">Area Rugs<span class="red-me">*</span></label>
                                <div class="btn-group w-100">
                                    <button type="button" class="area-rug-choice choice-btn btn btn-outline-dark px-3" onclick="$('.area-rug-choice').removeClass('active'); $(this).addClass('active');">Yes</button>
                                    <button type="button" class="area-rug-choice choice-btn btn btn-outline-dark px-3" onclick="$('.area-rug-choice').removeClass('active'); $(this).addClass('active');">No</button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold mb-3">Wooden Floor<span class="red-me">*</span></label>
                                <div class="btn-group w-100">
                                    <button type="button" class="wooden-floor-choice choice-btn btn btn-outline-dark px-3" onclick="$('.wooden-floor-choice').removeClass('active'); $(this).addClass('active');">Yes</button>
                                    <button type="button" class="wooden-floor-choice choice-btn btn btn-outline-dark px-3" onclick="$('.wooden-floor-choice').removeClass('active'); $(this).addClass('active');">No</button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="customerDoorbellWorking" class="fw-bold mb-3">Other</label>
                                <input type="text" class="form-control" id="customerDoorbellWorking" name="customerDoorbellWorking">
                            </div>
                             
                        </div>
                    </div>

                   
                </div>
            </div>
            
            
            
        </div>
        
        
        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
            <div class="card">
                <div class="card-body">

                    <h5 class="mb-4">ORDER DETAILS</h5>
                    
                    <div class="card mb-3">
                        <div class="card-header">
                            <p class="mb-0"><i class="fa-solid fa-bed"></i> Bedrooms: <span class="badge text-bg-secondary">{{ Session::get('sessionServiceProfile')->bedrooms }}</span> &nbsp;|&nbsp; <i class="fa-solid fa-bath"></i> Bathrooms: <span class="badge text-bg-secondary">{{ Session::get('sessionServiceProfile')->bathrooms }}</span></p>
                        </div>
                        <div class="card-body" id="orderItemsDiv">
                            
                            <div class="d-flex mb-2">
                                <p class="mb-0">{{ Session::get('sessionServiceProfile')->service_type_name }}</p>
                                <p class="mb-0 ms-auto">${{ Session::get('sessionServiceProfile')->service_cost }}</p>
                            </div>
                            @if (Session::get('sessionSpecificCleaningType') !== null && Session::get('sessionSpecificCleaningType') !== 'NONE')
                            <div class="d-flex mb-2">
                                @if (Session::get('sessionSpecificCleaningType') == 'MOVING CLEAN')
                                <p class="mb-0">Moving Clean</p>
                                @elseif (Session::get('sessionSpecificCleaningType') == 'POST-RENOVATION CLEAN')
                                <p class="mb-0">Post-Renovation Clean</p>
                                @elseif (Session::get('sessionSpecificCleaningType') == 'POST-RENOVATION CLEAN AND MOVING CLEAN')
                                <p class="mb-0">Moving Clean / Post-Renovation Clean</p>
                                @endif
                                <p class="mb-0 ms-auto">-------</p>
                            </div>
                            @endif
                            @if (Session::get('isMovingClean') !== null)
                            <div class="d-flex mb-2">
                            <p class="mb-0">Moving Clean</p>
                            <p class="mb-0 ms-auto">-------</p>
                            </div>
                            @endif
                            @if (Session::get('sessionSanitizeService') !== null)
                            <div class="d-flex mb-2">
                                <p class="mb-0">Sanitize Service</p>
                                <p class="mb-0 ms-auto">${{ Session::get('sessionSanitizeServicePrice') }}</p>
                            </div>
                            @endif
                            @if (Session::get('sessionAddOns') !== null)
                            @foreach (Session::get('sessionAddOns') as $indiv_addOn)
                            <div class="d-flex mb-2">
                                <p class="mb-0">{{ $indiv_addOn->add_on_name }}</p>
                                <p class="mb-0 ms-auto">${{ $indiv_addOn->bedroom_1_price }}</p>
                            </div>
                            @endforeach
                            @endif
                            @if (Session::get('sessionPrcAddOn') !== null)
                            <div class="d-flex mb-2">
                                <p class="mb-0">{{ Session::get('sessionPrcAddOn')->add_on_name }}</p>
                                <p class="mb-0 ms-auto">${{ Session::get('sessionPrcAddOn')->bedroom_1_price }}</p>
                            </div>
                            @endif

                        </div>
                    </div>
                    
                    <div class="card mb-3">
                        <div class="card-header">
                            <p class="mb-0">Estimated labor-hours: <span class="badge text-bg-secondary" id="estimatedLaborHoursBadge">{{ Session::get('sessionCurrentLaborHours') }}</span></p>
                        </div>
                        <div class="card-body">
                            Service Providers: <span class="badge text-bg-secondary">{{ Session::get('sessionServiceProfile')->number_of_service_providers }}</span>
                        </div>
                    </div>
                    
                    <div class="card mb-3">
                        <div class="card-header">
                            <p class="mb-0">Estimated duration-hours: <span class="badge text-bg-secondary" id="estimatedDurationHoursBadge">{{ Session::get('sessionCurrentLaborHours') }}</span></p>
                        </div>
                        <div class="card-body">
                            <a href="#">What does this mean?</a>
                        </div>
                    </div>
                    
                    <div class="card mb-2">
                        <div class="card-header d-flex">
                            <p class="mb-0">Subtotal</p>
                            <p class="mb-0 ms-auto" id="subtotalText">${{ number_format(Session::get('subtotal'), 2) }}</p>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header d-flex">
                            <p class="mb-0">Tax (12%)</p>
                            <p class="mb-0 ms-auto" id="taxText">${{ Session::get('taxValue') }}</p>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header d-flex" style="background-color: #81d8d0;">
                            <p class="mb-0 text-white">Total</p>
                            <p class="mb-0 ms-auto text-white" id="grandTotalText">${{ number_format(Session::get('subtotal') + Session::get('taxValue'), 2) }}</p>
                        </div>
                    </div>
                    
                    
                        <hr>
                                      
                    <div style="justify-self: right;">
                        <form action="/checkout-p3" method="post">
                        @csrf
                        <a href="#" onclick="history.back();" class="btn btn-outline-dark" style="margin-right: 11.4em;">Back</a>
                        <input type="hidden" name="prcAddOn" id="prcAddOn">
                        <button class="btn btn-success">Next →</button>
                    </form>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
    
</div>

<script>
    $( document ).ready(function() {
        
        $('.myCalendar').huicalendar({
            viewDay:new Date(),
            enabledDay: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31],
        }).on('changeDate',function(e){
            console.log(e.year)
            console.log(e.month)
            console.log(e.date)
        })
        
        
    });
    
    $(document).ready(function() {
        $('.enabled').click(function(e) {  
            $('.enabled').removeClass('lighten-bg');  
            $('.enabled').removeClass('shadow');  
            $(this).addClass('lighten-bg');
            $(this).addClass('shadow');
        });
    });
</script>

<style>
    .huicalendar {
        width: 360px !important;
        height: 300px !important;
    }
    .huicalendar.huicalendar1.huicalendar2 thead tr th {
        background: #81d8d0;
    }
    .month, .year {
        font-weight: bold !important;
        color: black !important;
        padding-top: 0.4em;
        padding-bottom: 0.4em;
    }
    .enabled {
        border: dotted 1px transparent;
    }
    .lighten-bg {
        background-color: #81d8d0;
        color: white !important;
        /* border: dotted 1px black; */
    }
    td, th {
        font-size: 16px !important;
    }
    .active {
        background-color: #81d8d0 !important;
    }
    .time-choice:hover, .flexible-choice:hover, .organizing-work-choice:hover, .construction-renovation-choice:hover, .moving-clean-choice:hover, .choice-btn:hover {
        background-color: #81d8d0 !important;
    }
    .dotted-bb {
        border-bottom: dotted 1px  black;
    }
    .prc-addon-card:hover {
        background-color: #81d8d0;
        color: white !important;
        transition: 0.3s;
    }
    .prc-addon-card {
        cursor: pointer;
        transition: 0.3s;
        
    }
    .prc-addon-card-selected {
        background-color: #81d8d0;
        color: white !important;
        transition: 0.3s;
    }
    .btn-outline-dark {
        border: solid 1px #dee2e6 !important;
    }
</style>


@endsection

