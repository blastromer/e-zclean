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
                    
                    
                    <div class="card mb-3">
                        <div class="card-body">
                            
                            <h6 class="fw-bold mb-4">Will you be present while you home cleaning is taking place, to supervise the provider(s), as well as to do a walk through, and to sign off on our Confirmation of Provided Service form? A link to view the form will be sent to you separately via your selected preferences. I understand that if my home has clutther, clothes / toys lying around, that I should select additional Organizing time to my order so the service provider(s) can focus on actual cleaning.</h6>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" value="" id="checkDefaultW" name="spAcceptor">
                                <label class="form-check-label" for="checkDefaultW">
                                    Yes, I personally will be there to supervise the service provider(s); to do a walk-through; to ask the service provider(s) to over any areas that may have been missed or may need a touch up to my satisfaction before signing off on your completion form, and BEFORE the service provider(s) leaves my residence. Should my plans change and my assigned representative and his/her signing off on you your completion form. I understabd tat I will have no recourse with EZ Clean once this occurs.
                                </label>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="" id="checkDefaultWW" name="spAcceptor">
                                <label class="form-check-label" for="checkDefaultWW">
                                    My assigned represetative will be there to supervise the service provider(s); to do a walk-through; to ask the service provider(s) to over any areas that may have been missed or may need a touch up to my satisfaction before signing off on your completion form, and BEFORE the service provider(s) leaves my residence. Should my plans change and my assigned representative and his/her signing off on you your completion form. I understabd tat I will have no recourse with EZ Clean once this occurs.
                                </label>
                            </div>
                            <div class="form-check mt-2 mb-4">
                                <input class="form-check-input" type="checkbox" value="" id="checkDefaultWWW" name="spAcceptor">
                                <label class="form-check-label" for="checkDefaultWWW">
                                    I, or my representative, will let your service provider(s) in but will NOT be back by the time they leave. I agree to complete, sign and return the form to you via SMS, Email, of fax within 24 hours of provided service. I understand that if I do not return the completion form within this time period, then the assignment will have been deemed completed to my satisfaction.
                                </label>
                            </div>
                            
                            <p class="mb-1 cursor-pointer" onclick="$('#plansChangeParagraph').fadeIn();"><a class="helper-link">What if my plans change?</a></p>
                            <p id="plansChangeParagraph" style="display: none;">Should my plans change and no-one will be present during the cleaning service, contrary to my above representation, then I will reschedule the cleaning service to another day, according to EZ Clean's availability. If rescheduled with less than 2 full-days' notice of the confirmed appointment, confirmed by EZ Clean, I may be subject to a $50 surcharge as EZ Clean will have lost that slot in its busy schedule.</p>
                            <p class="mb-1 cursor-pointer" onclick="$('#representativeAbsentParagraph').fadeIn();"><a class="helper-link">What if I, or my representative, are not present during the cleaning service and walk-through despite my above selection?</a></p>
                            <p id="representativeAbsentParagraph" style="display: none;">Should the service provider(s) upon entry find neither that I, or my representative, will be present during the cleaning service and service has not been rescheduled in accordance to the above wording then EZ Clean reserves the right to immediately pull out its service provider(s) in which case 50% of your payment may be forfeited in which case the remaining 50% will be held as credit until I have rescheduled the service and paid the additional reschedule fee of 50% and confirmed in writing that either I or my representative will be present for the rescheduled cleanintg service.</p>
                            
                        </div>
                    </div>
                    
                    <div class="card mb-3">
                        <div class="card-body">
                            
                            <div class="mb-4">
                                <label class="fw-bold mb-3">When was this home last professionally cleaned?<span class="red-me">*</span></label>
                                <select class="form-select" onchange="detectIfMovingClean(this.value);">
                                    <option selected>Please select from the following</option>
                                    <option value="moving-clean">We are moving and want it cleaned professionally</option>
                                    <option>It was professionally cleaned within the past month</option>
                                    <option>It was professionally cleaned about 3-6 months ago</option>
                                    <option>It was professionally cleaned about 1 year ago or longer</option>
                                    <option>It was never professionally cleaned before</option>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label class="fw-bold mb-3">How would you describe the cleaning condition of your home?<span class="red-me">*</span></label>
                                <select class="form-select" onchange="detectIfDeepClean(this.value);">
                                    <option selected>Please select from the following</option>
                                    <option value="deep-clean">It is in real need of a deep clean</option>
                                    <option value="other-choice1">Other Choice 2</option>
                                    <option value="other-choice2">Other Choice 3</option>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label class="fw-bold mb-3">Is your home's current condition considered insanitary or extremely cluttered?<span class="red-me">*</span></label>
                                <p><small><i>Examples: Nasty smell, hoarding, infestation (mice, rats, cockroaches, bedbugs, animal waste, human defecation) whereby it may pose a health threat to our cleaning professionals? If your home looks like <a href="#" class="fw-bold" data-bs-toggle="modal" data-bs-target="#dirtyExampleModal">this</a> (click link) then please DO NOT place an order without first contacting us with additional details, together with photos, so we can advise whether we can provide service</i></small></p>
                                <div class="btn-group w-100">
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').show(); $('#serviceabilityToBeConfirmedText').fadeIn();">Yes</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#serviceabilityToBeConfirmedText').hide();">No</button>
                                </div>
                                <p class="mt-2" id="serviceabilityToBeConfirmedText" style="display: none;"><small>Before placing any order, please <a href="#">contact us</a> with specifics and photos so we can advise whether we can provide service to you. We must consider the health and wellness of our cleaning professionals, thank you for your understanding.</small></p>
                            </div>
                            
                            
                        </div>
                    </div>
                    
                    
                    <div class="card mb-3">
                        <div class="card-body">
                            
                            <img src="https://vietshopdesign.com/wp-content/uploads/2021/05/Paypal-Ico.png" style="width: 15em;"><small class="ms-2"><a href="#">What is PayPal?</a></small>
                            
                            <div class="form-check mt-3 mb-4">
                                <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                                <label class="form-check-label" for="checkDefault">
                                    I, Miguel L., hereby acknowledge in placing my online order that I am entering into a contract with E-Z Clean for cleaning service in acoordance with their <a href="#">terms & conditions</a> that I have read and accept; that the provided contact details, including telephone number, and email address belong to me, or to my authorized representative, and that my name as referenced here, together with my inserted initial <input type="text" style="width: 3em; height: 1.3em; text-align: center;" id="initialsToolTip" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Please enter your initials here" oninput="checkInitials(this.value);" maxlength="2">, serve as my electronic signature to this contract by selecting the check box and proceeding with this order. I affirm that once I, or my designated representative, have completed the mandatory walk-through, I will ask the service provider(s), if applicable, to go over anything that may have been missed, or to do again, before they leave my residence. I will then sign off on your completion form attesting that the cleaning assignment has been completed, and to my satisfaction, whereby I will have no recourse with E-Z Clean<span class="red-me">*</span>
                                </label>
                                <p class="mt-2 red-me" style="display: none;" id="initialsFailWarning"><small>The inserted initials do not correspond to the first name and last name of your your contact details. Please try again.</small></p>
                            </div>

                            <script>
                                function checkInitials (initialsEntered) {
                                    if (initialsEntered.length == 2) {
                                        if (initialsEntered != 'ML') {
                                            $('#initialsFailWarning').fadeIn();
                                        }
                                        else {
                                            $('#initialsFailWarning').hide();
                                        }
                                    }
                                }
                            </script>

                            <div class="mb-4">
                                <label class="fw-bold mb-3">Is the credit/debit/payment method being made for this order in your name, Miguel L.?<span class="red-me">*</span></label>
                                <div class="btn-group w-100">
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').show(); $('#creditCardNotTheOrdererDiv').hide();">Yes</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#creditCardNotTheOrdererDiv').fadeIn(); showToolTip();">No</button>
                                </div>
                            </div>

                            <div class="form-check mt-3 mb-4" id="creditCardNotTheOrdererDiv" style="display: none;">
                                <h6 class="fw-bold mb-3">3rd Party Authorization</h6>
                                <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                                <label class="form-check-label" for="checkDefault">
                                    By inserting my initials <input type="text" style="width: 3em; height: 1.3em; text-align: center;" id="initialsToolTipN" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Please enter your initials here" oninput="checkInitialsSecond(this.value);" maxlength="2">, I hereby acknowledge that I am authorized to pay this order on behalf of the person named above and in doing so I become a co-signor to the same contract as stated above in accordance with E-Z Clean's <a href="#">terms & conditions</a> that I have read and accept.<span class="red-me">*</span>
                                </label>
                                <p class="fw-bold mt-3">Please advise what your relationship is to the person named on the order and provide your name, email, and cell phone number</p>
                                <div class="btn-group w-100">
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').show(); $('#serviceabilityToBeConfirmedText').fadeIn();">Parent</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#serviceabilityToBeConfirmedText').hide();">Spouse</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#serviceabilityToBeConfirmedText').hide();">Another Relative</button>
                                </div>
                                <div class="btn-group w-100">
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#serviceabilityToBeConfirmedText').hide();">Boyfriend, Girlfriend, Partner</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#serviceabilityToBeConfirmedText').hide();">Friend</button>
                                </div>
                                <p class="mt-2 red-me" id="initialsFailWarningX" style="display: none;"><small>The inserted initials do not correspond to the first name and last name of your your contact details. Please try again.</small></p>

                                <script>
                                    function checkInitialsSecond (initialsEntered) {
                                        if (initialsEntered.length == 2) {
                                            if (initialsEntered != 'ML') {
                                                $('#initialsFailWarningX').fadeIn();
                                            }
                                            else {
                                                $('#initialsFailWarningX').hide();
                                            }
                                        }
                                    }
                                </script>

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
                                        <label for="customerFirstName" class="fw-bold mb-3">Email Address<span class="red-me">*</span></label>
                                        <input type="text" class="form-control" name="customerFirstName" id="customerFirstName">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                        <label for="customerLastName" class="fw-bold mb-3">Repeat Email Address<span class="red-me">*</span></label>
                                        <input type="text" class="form-control" name="customerLastName" id="customerLastName">
                                    </div>
                                </div>
                                
                                <div class="row g-3 mb-4">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                        <label for="customerFirstName" class="fw-bold mb-3">Cellphone Number<span class="red-me">*</span></label>
                                        <input type="text" class="form-control" name="customerFirstName" id="customerFirstName">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                        <label for="customerLastName" class="fw-bold mb-3">What is Your Billing Address<span class="red-me">*</span></label>
                                        <input type="text" class="form-control" name="customerLastName" id="customerLastName">
                                        <div class="form-check mt-1 mb-4">
                                            <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                                            <label class="form-check-label" for="checkDefault">
                                                Same as Service Address</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="fw-bold mb-3">Who completed this section?<span class="red-me">*</span></label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').show(); $('#creditCardNotTheOrdererDiv').hide();">Person placing order</button>
                                        <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#creditCardNotTheOrdererDiv').fadeIn(); showToolTip();">Person making payment</button>
                                    </div>
                                </div>


                            </div>
                            
                            
                            
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="fw-bold mb-3">Would you like to elave a tip for our cleaning professional?</label>
                                <div class="btn-group w-100">
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').show(); $('#creditCardNotTheOrdererDiv').hide();">$0.00</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#creditCardNotTheOrdererDiv').fadeIn(); showToolTip();">$20.00</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#creditCardNotTheOrdererDiv').fadeIn(); showToolTip();">$40.00</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#creditCardNotTheOrdererDiv').fadeIn(); showToolTip();">$80.00</button>
                                    <button type="button" class="pets-choice choice-btn btn btn-outline-dark px-3" onclick="$('.pets-choice').removeClass('active'); $(this).addClass('active'); $('#customerHasPetsYesDiv').hide(); $('#creditCardNotTheOrdererDiv').fadeIn(); showToolTip();">Custom</button>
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
                            <p class="mb-0">{{ Session::get('sessionServiceProfile')->bedrooms }} Bedroom, {{ Session::get('sessionServiceProfile')->bathrooms }} Bathroom</p>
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
                        <form action="/checkout-p2" method="post">
                        @csrf
                        <a href="#" onclick="history.back();" class="btn btn-outline-dark" style="margin-right: 9.3em;">Back</a>
                        <input type="hidden" name="prcAddOn" id="prcAddOn">
                        <button class="btn btn-success">Proceed to PayPal →</button>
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
    
    $(document).ready(function() {
        var myTooltip = document.getElementById('initialsToolTip')
        var tooltip = new bootstrap.Tooltip(myTooltip)
        tooltip.show();
        
    });
    function showToolTip () {
        var myTooltipN = document.getElementById('initialsToolTipN')
        var tooltipN = new bootstrap.Tooltip(myTooltipN)
        tooltipN.show();
    }
    
    function detectIfDeepClean (chosenOption) {
        console.log(chosenOption);
        if (chosenOption == 'deep-clean') {
            $('#updateToDeepCleanModal').modal('show');
        }
    }

    function detectIfMovingClean (chosenOption) {
        console.log(chosenOption);
        if (chosenOption == 'moving-clean') {
            $('#updateToMovingCleanModal').modal('show');
        }
    }
</script>

<style>
    .helper-link {
        text-decoration: none !important;
        
    }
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

  <!-- Modal -->
  <div class="modal fade" id="dirtyExampleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body">
            <div class="mb-3" style="text-align: end;">
                <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
            </div>
          <img src="{{asset('img/dirtyexamples.png')}}" class="w-100">
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="updateToDeepCleanModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body">
            <div class="mb-3" style="text-align: end;">
                <a href="#" data-bs-dismiss="modal" aria-label="Close" style="color: darkgray;"><i class="fa-solid fa-circle-xmark"></i></a>
            </div>
            <p>Based on the cleaning condition of your home, <b>Deep Clean</b> cleaning type is required. Would you like to update your choice to Deep Clean?</p>
            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-success">Yes, I do</button>
          </div>
      </div>
    </div>
  </div>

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
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-success">Yes, I do</button>
          </div>
      </div>
    </div>
  </div>

@endsection

