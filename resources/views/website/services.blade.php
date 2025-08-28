@extends('templates.website_nav')

@section('title', "Services | E-Z Clean")

@section('content')

@php
    $focus = request()->query('focus');
@endphp

<div class="container" style="min-height: 80vh;">
    <div class="mt-4 mb-5">
        <h2 class="text-center">Services</h2>
    </div>
    <div class="mb-5">
        <p class="fw-bold mb-2">What Is Included In Our Service?</p>
        <p>Some prospective customers ask us “What is included in our price” so we thought it productive to prepare outline describing what that our customers have a better understanding of our service.</p>
        <p>E-Z Clean offers a wide array of home cleaning services using high quality standards. Select the type of clean you want, along with any additional services, and together with our online technology have you hooked up for a services comes second to none in no time at all.</p>
    </div>
    <div>
        <div class="accordion mb-5" id="accordionFlushExample">

            {{-- Post-Renovation Clean --}}
            <div class="accordion-item" id="section-post-renovation">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold {{ $focus === 'post-renovation' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="{{ $focus === 'post-renovation' ? 'true' : 'false' }}" aria-controls="flush-collapseOne">
                        Post-Renovation Clean
                    </button>
                </h2>
                <div id="flush-collapseOne" class="accordion-collapse collapse {{ $focus === 'post-renovation' ? 'show' : '' }}" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p>Post-Renovation Cleans take longer than homes that only require Deep Clean service due to the accumulation of dust. Dust is usually found throughout the house even if the construction/renovation was confined to certain areas. If the home was “cleaned” by others before our cleaning professionals arrive but dust is still visible then this indicates that Post-Renovation Cleaning is needed and if the floors are wooden or tiled then it is advisable to also select Steam Mop Floors, and Vacuum and Wet Wipe Baseboards if present. Post-Renovation cleans automatically select Deep Clean cleaning type.</p>
                        <p>Be aware that such cleans are more costly than our Deep Clean service, this is not about looking at ways to charge you more money but to advise that more time is needed to be able to obtain the desired results. After spending what could be thousands of dollars on renovating we want to be sure that you will be happy with our cleaning service and in this regard it is money well spent.</p>
                        <p>Additional time and charges are based on a per room basis and can be viewed on the Order Detail on the right side of our check-out page.</p>
                        <p>Breakdown of these rooms are:</p>
                        <p>Bedrooms, Bathrooms, half-baths, kitchen, den, basement, office, pantry, living room, family room, dining room, all count as individual rooms. Please note all debris, including dried concrete in bathtubs, sinks, kitchen sinks, and dried paint, from construction/renovation work must be removed by clean-up crew before our cleaning professionals will be able to proceed with cleaning.</p>
                    </div>
                </div>
            </div>

            {{-- Sanitize Service --}}
            <div class="accordion-item" id="section-sanitize">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold {{ $focus === 'sanitize' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="{{ $focus === 'sanitize' ? 'true' : 'false' }}" aria-controls="flush-collapseTwo">
                        Sanitize Service
                    </button>
                </h2>
                <div id="flush-collapseTwo" class="accordion-collapse collapse {{ $focus === 'sanitize' ? 'show' : '' }}" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p>This service is only available in conjunction with our Deep Clean service. As each room is cleaned, it is sanitized in order to disinfect points of contact such as door and cabinet handles, knobs, light switches, telephones, remote controls, and commonly touched hard surfaces. Our cleaning professionals use an EPA registered disinfectant that is effective against germs and viruses, including the Coronavirus. Generally available products such as Clorox/Lysol wipes, Clorox or other brands of effective bleach on certain areas will be used in order to thoroughly sanitize ‘hot’ spots around the home.</p>
                    </div>
                </div>
            </div>

            {{-- Deep Clean --}}
            <div class="accordion-item" id="section-deep-clean">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold {{ $focus === 'deep-clean' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="{{ $focus === 'deep-clean' ? 'true' : 'false' }}" aria-controls="flush-collapseThree">
                        Deep Clean
                    </button>
                </h2>
                <div id="flush-collapseThree" class="accordion-collapse collapse {{ $focus === 'deep-clean' ? 'show' : '' }}" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p>A one-time, extremely thorough clean. We recommend this level of service on first time cleans as well as Moving Cleans.</p>
                        <p>Specifics of the service are outlined below:</p>

                        <p class="fw-bold">Bathrooms:</p>
                        <ul>
                            <li>Scrub and disinfect tub/shower</li>
                            <li>Scrub and disinfect tiles</li>
                            <li>Scrub and disinfect sinks</li>
                            <li>Scrub and disinfect toilet inside bowl as well as outside</li>
                            <li>Stain removal within tub/shower/sink – where stain can be removed time permitting (not rust)</li>
                            <li>Wipe down countertops, shelves (exterior), shower door, shower caddy/soap dish, cabinet fronts, window sills, trash cans (exterior)/empty trash/replace liners</li>
                            <li>Detail clean mirrors and chrome</li>
                            <li>Clean (usually hand wash) and disinfect floors</li>
                            <li>Change towels (when provided)</li>
                        </ul>

                        <p class="fw-bold">Kitchen:</p>
                        <ul>
                            <li>Scrub range/stove top and backsplash</li>
                            <li>Scrub sink</li>
                            <li>Clean microwave interior</li>
                            <li>Clean appliance exteriors</li>
                            <li>Clean table tops</li>
                            <li>Damp wipe cabinet fronts</li>
                            <li>Clean countertops</li>
                            <li>Vacuum and wash floor</li>
                            <li>Wipe down trash cans (exterior), window sills</li>
                        </ul>

                        <p class="fw-bold">All rooms:</p>
                        <ul>
                            <li>Pick up and straighten</li>
                            <li>Remove cobwebs</li>
                            <li>Dust/Vacuum furniture</li>
                            <li>Method wipe wooden furniture (where appropriate)</li>
                            <li>Vacuum carpets & area rugs</li>
                            <li>Dust sills, ledges, wall hangings</li>
                            <li>Vacuum stairs</li>
                            <li>Vacuum under beds</li>
                            <li>Vacuum and mopping wooden/tiled/marble floors</li>
                            <li>Change linens, make beds (when linens are provided)</li>
                            <li>Empty trash/recycling & replace liners</li>
                            <li>Dust lighting fixtures/TV and other monitors (not screens)/ceiling fans/door frames/picture frames/table and chairs/shelves</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Get it Clean --}}
            <div class="accordion-item" id="section-get-it-clean">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold {{ $focus === 'get-it-clean' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="{{ $focus === 'get-it-clean' ? 'true' : 'false' }}" aria-controls="flush-collapseFour">
                        Get it Clean
                    </button>
                </h2>
                <div id="flush-collapseFour" class="accordion-collapse collapse {{ $focus === 'get-it-clean' ? 'show' : '' }}" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p>A more rigorous clean for those homes needing that extra attention. We recommend this level of service as an intermediary clean between the first clean (Deep Clean) and the third clean (Keep It Clean) on service calls that are monthly or less frequent. It covers the same items as per the Deep Clean listing although slightly less detailed.</p>
                        <p>For monthly service, it’s pretty much like starting over depending on how many people live in the home, whether there are children, pets, windows that have been kept open and the amount of dirt/dust accumulation – every home and situation is different. It’s not as long as deep cleaning which is why we call this level of service “Get It Clean”.</p>
                    </div>
                </div>
            </div>

            {{-- Keep it Clean --}}
            <div class="accordion-item" id="section-keep-it-clean">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold {{ $focus === 'keep-it-clean' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="{{ $focus === 'keep-it-clean' ? 'true' : 'false' }}" aria-controls="flush-collapseFive">
                        Keep it Clean
                    </button>
                </h2>
                <div id="flush-collapseFive" class="accordion-collapse collapse {{ $focus === 'keep-it-clean' ? 'show' : '' }}" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p>A standard cleaning that can also be scheduled on a weekly, bi-weekly, tri-weekly, or monthly basis. On the first appointment, we recommend a deep clean and all cleans thereafter can be maintenance-based.</p>
                        <p>This level of service requires continued service within each time interval otherwise customer is charged for the Get It Clean difference if second service doesn’t take place. Repeat service may be canceled thereafter. Before Keep It Clean service can be requested customer must already have had either our Deep Clean or Get It Clean service, and service must have taken place within the prior one-month period since the Keep It Clean service is a maintaining clean.</p>
                    </div>
                </div>
            </div>

            {{-- Optional Add-On Services --}}
            <div class="accordion-item" id="section-add-ons">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold {{ $focus === 'add-ons' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="{{ $focus === 'add-ons' ? 'true' : 'false' }}" aria-controls="flush-collapseSix">
                        Optional Add-On Services
                    </button>
                </h2>
                <div id="flush-collapseSix" class="accordion-collapse collapse {{ $focus === 'add-ons' ? 'show' : '' }}" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p>The following services may be selected on our website at an additional cost:</p>
                        <ul>
                            <li>Clean inside refrigerator – standard size and condition</li>
                            <li>Deep Clean inside refrigerator – standard size and condition</li>
                            <li>Clean inside refrigerator – extra large and/or extra dirty</li>
                            <li>Clean inside oven (requires spraying by customer night before service) – standard size and condition</li>
                            <li>Deep Clean inside oven (requires spraying by customer night before service) – standard size and condition</li>
                            <li>Clean inside oven (requires spraying by customer night before service) – extra large and/or extra dirty</li>
                            <li>Clean interior windows</li>
                            <li>Clean inside kitchen cabinets</li>
                            <li>Empty Kitchen Cabinets</li>
                            <li>Clean finished basement – regular clean</li>
                            <li>Clean finished basement – deep clean</li>
                            <li>Laundry (wash and fold)</li>
                            <li>Steam Mop Floors</li>
                            <li>Sweep Garage Floor</li>
                            <li>Clean Dishes / Load Dishwasher</li>
                            <li>Vacuum and Wet Wipe Baseboards</li>
                            <li>Same Day Service</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- What We Don't Clean --}}
            <div class="accordion-item" id="section-excluded">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold {{ $focus === 'excluded' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSeven" aria-expanded="{{ $focus === 'excluded' ? 'true' : 'false' }}" aria-controls="flush-collapseSeven">
                        What We Don't Clean
                    </button>
                </h2>
                <div id="flush-collapseSeven" class="accordion-collapse collapse {{ $focus === 'excluded' ? 'show' : '' }}" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Exterior windows<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Carpet cleaning<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Upholstery Cleaning<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Animal waste<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Mold removal<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Rust removal / Rust cleaning<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Blinds / window treatments<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Permanent stains<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Industrial cleaning<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Lifting of heavy items<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Surfaces above arms reach<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Crown molding<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> High ceiling fans<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Air vents & ducts<br>
                            <i class="fa-solid fa-circle-xmark red-me"></i> Walls & ceilings<br>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const params = new URLSearchParams(window.location.search);
        const focus = params.get('focus');
        if (focus) {
            const target = document.getElementById('section-' + focus);
            if (target) {
                setTimeout(() => {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 250);
            }
        }

        // Scroll accordion to center on click
        const buttons = document.querySelectorAll(".accordion-button");
        buttons.forEach(button => {
            button.addEventListener("click", () => {
                const parentItem = button.closest(".accordion-item");
                if (parentItem) {
                    setTimeout(() => {
                        parentItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 300); // delay for accordion animation
                }
            });
        });
    });
</script>


@endsection
