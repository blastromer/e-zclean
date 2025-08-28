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
                    {{-- <p class="mb-0">Returning customer? Click here to <a href="#">login.</a> Otherwise, please <a href="#">register an account.</a></p> --}}
                    <p class="mb-0">Returning customer? Click here to <a href="#">login.</a></p>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body">
                    <p class="mb-0">To apply coupon, <a href="#">click here</a> to return to previous page.</p>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body">
                    <p class="fw-bold">When should we come clean?</p>
                    
                    <div class="alert alert-primary" role="alert" style="max-width: 360px;">
                        <i class="fa-solid fa-calendar-days"></i> &nbsp;Today is {{\Carbon\Carbon::now()->format('F d, Y')}}
                    </div>
                    <div class="myCalendar">
                        <div>
                            <p>Hello</p>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body">
                    
                    <div class="mb-4">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold mb-1">What time should we arrive?</p>
                                <p class="mb-3"><small class="red-me">(Scheduling is not as yet an automated process. Please note day and time to be confirmed by E-Z Clean. Same day times of 9 AM, 10 AM, and 12 PM are not available. Same day afternoon/evening bookings, if available, are subject to a $30 expedite fee.)</small></p>
                                <div class="btn-group w-100">
                                    <button type="button" class="time-choice choice-btn btn btn-outline-dark px-3" onclick="$('.time-choice').removeClass('active'); $(this).addClass('active');">9:00AM</button>
                                    <button type="button" class="time-choice choice-btn btn btn-outline-dark px-3" onclick="$('.time-choice').removeClass('active'); $(this).addClass('active');">10:00AM</button>
                                    <button type="button" class="time-choice choice-btn btn btn-outline-dark px-3" onclick="$('.time-choice').removeClass('active'); $(this).addClass('active');">12:00PM</button>
                                </div>    
                                <div class="btn-group w-100">
                                    <button type="button" class="time-choice choice-btn btn btn-outline-dark px-3" onclick="$('.time-choice').removeClass('active'); $(this).addClass('active');">2:00PM</button>
                                    <button type="button" class="time-choice choice-btn btn btn-outline-dark px-3" onclick="$('.time-choice').removeClass('active'); $(this).addClass('active');">4:00PM</button>
                                    <button type="button" class="time-choice choice-btn btn btn-outline-dark px-3" onclick="$('.time-choice').removeClass('active'); $(this).addClass('active');">6:00PM</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold mb-1">Are you flexible?</p>
                                <p class="mb-3"><small class="red-me">(If your desired time is not available, check all that apply)</small></p>
                                <div class="btn-group w-100">
                                    <button type="button" class="flexible-choice choice-btn btn btn-outline-dark px-3" onclick=" $(this).addClass('active');">MORNING</button>
                                    <button type="button" class="flexible-choice choice-btn btn btn-outline-dark px-3" onclick=" $(this).addClass('active');">AFTERNOON</button>
                                    <button type="button" class="flexible-choice choice-btn btn btn-outline-dark px-3" onclick=" $(this).addClass('active');">EVENING</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="card">
                            <div class="card-body">
                                <label for="specialNotesTextArea" class="fw-bold mb-3">Special Notes or Instructions</label>
                                <textarea id="specialNotesTextArea" placeholder="I've left fresh linen out, please make up the beds." class="form-control" cols="3" style="border: solid 1px black;"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold">Do you require any organizing work such as picking up of clothes, folding, putting away?</p>
                                <div class="btn-group w-100">
                                    <button type="button" class="organizing-work-choice choice-btn btn btn-outline-dark px-3" onclick="$('.organizing-work-choice').removeClass('active'); $(this).addClass('active'); $('.organizingWorkYesDiv').show(); $('#organizingWorkNoDiv').hide();">Yes</button>
                                    <button type="button" class="organizing-work-choice choice-btn btn btn-outline-dark px-3" onclick="$('.organizing-work-choice').removeClass('active'); $(this).addClass('active'); $('.organizingWorkYesDiv').hide(); $('#organizingWorkNoDiv').show();">No</button>
                                </div>

                                <div class="mt-3 organizingWorkYesDiv" style="display: none;">
                       
                                    <select class="form-select organizingWorkYesDiv" style="border: solid 1px black; display: none;">
                                        <option selected>Please select from the following</option>
                                        <option value="1">1/2 hour - $35.00</option>
                                        <option value="2">1 hour - $60.00</option>
                                        <option value="3">1.5 hours - $90.00</option>
                                        <option value="4">2 hours $120.00</option>
                                    </select>
                                    <p class="mt-3"><small>Our primary mission is to clean your home within the estimated number of labor-hours as per your home configuration, size, cleaning condition, and order. If you have items all over the place that you don't have time to pick up then our service professionals will be happy to pick them up, and/or to attend to other organizing taks, as per your instrictions, at our corresponding rates.</small></p>
                          
                        </div>
                        

                        <div class="" id="organizingWorkNoDiv" style="display: none;">
                            <p class="mt-3"><small>If our service professionals have to pick items up before being able to clean, then this will eat into the estimated time; it may be necessary to extend the number of labor-hours if such combined or separate tasks cannot be completed within the estimated timeframe. For more details on costs for such extensions, please <a href="#">click here</a>.</small></p>
                </div>

                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="mb-4">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold">Has your home had recent construction or renovation work?</p>
                                <p class="mt-3"><small>Homes that have had recent construction/renovation work will have a significant amount of dust throughout the house, likely even if the work was only confined to certain areas. As such, additional time will be needed to satisfactorily clean the home beyone that of a typical <span class="dotted-bb fw-bold">Deep Clean</span> or <span class="dotted-bb fw-bold">Moving Clean</span> service. It is also advisable to select Steam Mop Floors in home with wooden or tiled floors, and Vacuum and Wet Wipe Baseboards if present, where construction/renovation dust exists.</small></p>
                                <div class="btn-group w-100">
                                    <button type="button" class="construction-renovation-choice choice-btn btn btn-outline-dark px-3" onclick="$('.construction-renovation-choice').removeClass('active'); $(this).addClass('active'); $('#organizingWorkYesDiv').show(); $('#movingCleanDiv').show();" id="constructionRenovationChoiceYes">Yes</button>
                                    <button type="button" class="construction-renovation-choice choice-btn btn btn-outline-dark px-3" onclick="$('.construction-renovation-choice').removeClass('active'); $(this).addClass('active'); $('#organizingWorkYesDiv').hide(); $('#organizingWorkNoDiv').show(); $('#movingInOutDiv').show();">No</button>
                                </div>
                            </div>   
                        </div>
                    </div>

                    @if (Session::get('sessionSpecificCleaningType') == 'POST-RENOVATION CLEAN' || Session::get('sessionSpecificCleaningType') == 'POST-RENOVATION CLEAN AND MOVING CLEAN')
                    <script>
                        $('#constructionRenovationChoiceYes').click();
                    </script>
                    @endif
                    
                  
                    {{-- <div class="mb-4" id="recentConstructionYesDiv" style="display: none;">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold">Has your home had recent construction or renovation work?</p>
                                <div class="btn-group w-100">
                                    <button type="button" class="construction-renovation-choice choice-btn btn btn-outline-dark px-3" onclick="$('.construction-renovation-choice').removeClass('active'); $(this).addClass('active'); $('#organizingWorkYesDiv').show(); $('#organizingWorkNoDiv').hide();">Yes</button>
                                    <button type="button" class="construction-renovation-choice choice-btn btn btn-outline-dark px-3" onclick="$('.construction-renovation-choice').removeClass('active'); $(this).addClass('active'); $('#organizingWorkYesDiv').hide(); $('#organizingWorkNoDiv').show();">No</button>
                                </div>
                            </div> 
                        </div>
                    </div> --}}
                  
                    
                    
                    <div class="mb-4" id="movingCleanDiv">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold">Is this a moving clean?</p>
                                <div class="btn-group w-100">
                                    <button type="button" id="movingInOutYesButton" class="moving-clean-choice choice-btn btn btn-outline-dark px-3" onclick="$('.moving-clean-choice').removeClass('active'); $(this).addClass('active'); @if (Session::get('sessionSpecificCleaningType') == 'MOVING CLEAN' || Session::get('sessionSpecificCleaningType') == 'POST-RENOVATION CLEAN AND MOVING CLEAN') $('#movingInOutDiv').show(); @endif " @if (Session::get('sessionSpecificCleaningType') == 'POST-RENOVATION CLEAN' || Session::get('sessionSpecificCleaningType') == 'NONE') data-bs-toggle="modal" data-bs-target="#updateToMovingCleanModal" @endif >Yes</button>
                                    <button type="button" class="moving-clean-choice choice-btn btn btn-outline-dark px-3" onclick="$('.moving-clean-choice').removeClass('active'); $(this).addClass('active'); $('#movingInOutDiv').hide();">No</button>
                                </div>
                                <div class="btn-group mt-3 w-100" id="movingInOutDiv" @if (Session::get('sessionSpecificCleaningType') != 'MOVING CLEAN' || Session::get('sessionSpecificCleaningType') != 'POST-RENOVATION CLEAN AND MOVING CLEAN') style="display: none;" @endif >
                                    <button type="button" class="construction-renovation-choice choice-btn btn btn-outline-dark px-3" onclick="$('.construction-renovation-choice').removeClass('active'); $(this).addClass('active'); ">I am moving in</button>
                                    <button type="button" class="construction-renovation-choice choice-btn btn btn-outline-dark px-3" onclick="$('.construction-renovation-choice').removeClass('active'); $(this).addClass('active'); ">I am moving out</button>
                                </div>
                                <p class="mt-3"><small>Moving Cleans are completely empty spaces void of furniture and unwanted items and/or trash. Our cleaning professionals are there to clean an empty space, not to go around and collect unwanted items/trash and to dispose of them. Please ensure that any furniture and/or unwanted items/trash have been removed so that they can provide the cleaning service.</small></p>
                                <p class="mt-2"><small>If you have items/trash all over the place that prevent them from providing cleaning service, or eats into their time, in their sole judgment then one of the following will occur: a) you will need to remove all items/trash while the cleaning professional is working in another unimpeded area of the home; b) you will be invoiced an additional amount if the cleaning professional is willing to clear such items/trash at the rate of $60 + tax per labor-hour; c) the cleaning assignment may need to be rescheduled requiring a new order of at least 50% of the original order; d) in extreme circumstances to forfeit your payment if service is refused.</small></p>
                                <p class="mt-2"><small>If you are not sure then send us photos before placing your order so we can advise further.</small></p>
                            </div> 
                        </div>
                    </div>
                    
                    @if (Session::get('sessionSpecificCleaningType') == 'MOVING CLEAN' || Session::get('sessionSpecificCleaningType') == 'POST-RENOVATION CLEAN AND MOVING CLEAN')
                    <script>
                        $('#constructionRenovationChoiceYes').click();
                        $('#movingInOutYesButton').click();
                    </script>
                    @endif

                    <div class="mb-4" id="homePaintedDiv">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold">Has your home been painted within the past 2 weeks?</p>
                                <div class="btn-group w-100">
                                    <button type="button" class="home-painted-choice choice-btn btn btn-outline-dark px-3" onclick="$('.home-painted-choice').removeClass('active'); $(this).addClass('active');" data-bs-toggle="modal" data-bs-target="#newlyPaintedModal">Yes</button>
                                    <button type="button" class="home-painted-choice choice-btn btn btn-outline-dark px-3" onclick="$('.home-painted-choice').removeClass('active'); $(this).addClass('active');">No</button>
                                </div>
                            </div> 
                        </div>
                    </div>
                    
                    <div class="mb-4" id="haveCouponCodeDiv">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold">Do you have a coupon code?</p>
                                <div class="btn-group w-100">
                                    <button type="button" class="have-coupon-code-choice choice-btn btn btn-outline-dark px-3" onclick="$('.have-coupon-code-choice').removeClass('active'); $(this).addClass('active');" data-bs-toggle="modal" data-bs-target="#enterCouponCodeRedirectModal">Yes</button>
                                    <button type="button" class="have-coupon-code-choice choice-btn btn btn-outline-dark px-3" onclick="$('.have-coupon-code-choice').removeClass('active'); $(this).addClass('active');">No</button>
                                </div>
                            </div> 
                        </div>
                    </div>
                    
                    <div class="mb-4" id="postRenovationCleanAddOn">
                        <div class="card">
                            <div class="card-body">
                                <p class="fw-bold">Post Renovation Clean Add Ons?</p>
                                <p class="mt-3"><small>Post-Renovation Cleans take longer than homes that only require Deep Clean service due to the accumulation if dust. Dust is usually found throughout the house even if the construction/renovation was confined to certain areas. If the home was "cleaned" by others before our cleaning professionals arrive but dust is still visible then this indicates that Post-Renovation Cleaning is needed and if the floors are wooden or tiled then it is advisable to also select Steam Mop Floors, and Vacuum and Wet Wipe Baseboards if present. Post-Renovation cleans automatically select Deep Clean cleaning type.</small></p>
                                <p class="mt-3"><small>Be aware that such cleans are more costly than our Deep Clean service, this is not about looking at ways to charge you more money but to advise that more time is needed to be able to obtain the desired results. After spending what could be thousands of dollars on renovating we want to be sire that you will be happy with our cleaning service and in this regard it is money well spent</small></p>
                                <p class="mt-3"><small>Please select number of rooms requiring Post-Renovation Clean. Bedrooms, Bathrooms, half-baths, kitchen, den, basement, office, pantry, living room, family room, dining room, all count as individual rooms. Please note that all debris, including dried concrete in bathtubs, sinks. kitchen sinks, and dried paint, from construction/renovation work must be removed by clean-up crew before our cleaning professional will be able to proceed with cleaning.</small></p>
                                
                                <div class="row mt-4">

                                    @foreach ($prcAddOns as $indiv_prc_AddOn) 
                                    <div class="col-lg-4 col-md-4 col-sm-12 col-12 mb-4">
                                        <div class="card prc-addon-card" onclick="$('.prc-addon-card').removeClass('prc-addon-card-selected'); $(this).addClass('prc-addon-card-selected'); addPrcAddOn('{{ $indiv_prc_AddOn->id }}','{{ $indiv_prc_AddOn->add_on_name }}', '{{ $indiv_prc_AddOn->bedroom_1_price }}', '{{ $indiv_prc_AddOn->bedroom_1_hours }}');">
                                            <div class="row g-0">
                                                <div class="col-md-4">
                                                    <div class="card-body px-0">
                                                        <img src="https://cdn-icons-png.freepik.com/512/8572/8572035.png" class="img-fluid rounded-start" alt="...">
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="card-body">
                                                        <h6>{{ $indiv_prc_AddOn->add_on_name }}</h6>
                                                        <p class="card-text"><small>${{ $indiv_prc_AddOn->bedroom_1_price }}</small></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

<script>
    function addPrcAddOn (id, name, price, hours) {
        $("#orderItemsDiv").last().append("<div class='d-flex mb-2'><p class='mb-0'>"+name+"</p><p class='mb-0 ms-auto'>$"+price+"</p></div>");
        document.getElementById('estimatedLaborHoursBadge').innerText = parseFloat(document.getElementById('estimatedLaborHoursBadge').innerText) + parseFloat(hours);
        document.getElementById('estimatedDurationHoursBadge').innerText = parseFloat(document.getElementById('estimatedDurationHoursBadge').innerText) + parseFloat(hours);
        var newTotal = parseFloat(document.getElementById('subtotalText').innerText.slice(1)) + parseFloat([price]);
        document.getElementById('subtotalText').innerText = '$'+newTotal+'.00';
        var newTax = (newTotal * 0.12);
        console.log(newTax);
        document.getElementById('taxText').innerText = '$'+newTax.toFixed(2);
        var newGrandTotal = newTax + newTotal;
        document.getElementById('grandTotalText').innerText = '$'+newGrandTotal.toFixed(2);
        document.getElementById('prcAddOn').value = id;
        
    }
</script>




                                    
                                </div>    
                                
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
                        <form action="/checkout-p2" method="post">
                        @csrf
                        <a href="#" onclick="history.back();" class="btn btn-outline-dark" style="margin-right: 11.3em;">Back</a>
                        <input type="hidden" name="prcAddOn" id="prcAddOn">
                        <input type="hidden" name="isMovingClean" id="isMovingClean">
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
    .time-choice:hover, .flexible-choice:hover, .organizing-work-choice:hover, .construction-renovation-choice:hover, .moving-clean-choice:hover, .home-painted-choice:hover, .have-coupon-code-choice:hover {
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
</style>

         {{-- MODALS AREA --}}
         <div class="modal fade" id="updateToMovingCleanModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <p>Moving Cleans require selection of Moving Clean cleaning type. Would you like to update your choice to <b>Moving Clean?</b></p>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No thanks</button>
                    <button type="button" class="btn btn-success" onclick="$('#movingInOutDiv').show(); addMovingCleanToTotal();" data-bs-dismiss="modal">Yes, I do</button>
                  </div>
              </div>
            </div>
          </div>


          <script>
            function addMovingCleanToTotal () {
                $("#orderItemsDiv").last().append("<div class='d-flex mb-2'><p class='mb-0'>Moving Clean</p><p class='mb-0 ms-auto'>-------</p></div>");
                document.getElementById('isMovingClean').value = 'true'
            }
        </script>
        
          <div class="modal fade" id="newlyPaintedModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <p>If there is leftover dust from your decorating then cleaning your home will take longer than just a deep clean. Would you like to update your choice to <b>Post-Renovation Clean?</b> Be sure to select the number of rooms impacted by dust - you will see this option at the bottom of the page once Post-Renovation Clean is selected.</p>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No thanks</button>
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Yes, I do</button>
                  </div>
              </div>
            </div>
          </div>
        
          <div class="modal fade" id="enterCouponCodeRedirectModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-body">
                    <div class="mb-3" style="text-align: end;">
                        <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
                    </div>
                    <p>We are taking you back to the Service Booking page where the coupon code is inserted. When you see a Blue Apply Coupon button, select it to apply the coupon credit. If you do not see this button after inserting the code, then kindly check the description of the code that matches to your selections.</p>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    <a href="#" onclick="history.back();" class="btn btn-success">Confirm</a>
                  </div>
              </div>
            </div>
          </div>
        
                    {{-- END OF MODALS AREA --}}


@endsection

