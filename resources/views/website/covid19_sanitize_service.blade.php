@extends('templates.website_nav')

@section('title', "Covid-19 Sanitize Service | E-Z Clean")

@section('content')


<div class="container" style="min-height: 80vh;">
    <div class="mt-4 mb-5">
        <h2 class="text-center">Covid-19 Sanitize Service</h2>
    </div>    
    <div class="row mb-5">
        <div class="col">
            <p>COVID-19, otherwise known as the novel coronavirus or SARS-CoV-2, has caused fear and anguish not just in this nation, but the entire world. There’s still plenty of unanswered questions surrounding this disease and most of us can only do so much to avoid getting sick and infecting those near us.</p>
        </div>  
        <div class="col">
            <p>The WHO and CDC have been doing their part to inform the public on the latest updates on the disease, as well as precautionary measures that need to be implemented to avoid its spread. While frequent hand washing and social distancing are still a must, it’s also important to ensure that we don’t bring the disease to our homes.</p>
        </div>
        <div class="col-12 text-center">
            <a href="#" class="btn btn-outline-primary text-center my-4">For additional WHO information, click here</a>
        </div>
        <div class="col-12 text-center">
            <p>In light of the recent events, E-Z Clean has decided to enhance its Deep Cleaning Service by offering additional disinfecting measures to help you and your loved ones from acquiring this deadly virus.</p>
            <p>Choose the <b>SANITIZE SERVICE</b> button to add these additional measures to your deep clean – get your home cleaned and SANITIZED at the same time!</p>
            <h5>Together, we can help save lives and fight this virus.</h5>
            <a href="#" class="btn btn-outline-primary text-center my-4">Book a SANITIZE SERVICE today!</a>
            <h5>COUNT ON EZ-CLEAN FOR A CLEANER AND SAFER HOME.</h5>
            <h5>Can I Still Use A Groupon Or Living Social Towards The Cost of Cleaning?</h5>
            <p>Yes you can; however, it needs to be for Deep Clean service when selecting Sanitize Service.</p>
            <a href="#" class="btn btn-outline-primary text-center my-4">To see EZ-Clean's Groupon deals, click here</a>
            <p>If you already have a Get It Clean Groupon/Living Social then you will be able to upgrade the coupon code right on our website without having to swop it out with Groupon – just insert the coupon code and once Deep Clean is selected you will see a pop-up box giving you that option.</p>
            <p>If you don’t select Sanitize Service then the Groupon/Living Social can be upgraded/downgraded between Deep Clean and Get It Clean cleaning types.</p>
            <p>The Groupon is “credit towards” – it provides you with a discount towards the cost of cleaning.</p>
        </div>
        <div class="col-12">
            <hr>
            <h5>Here is how we can help bring peace of mind to your home:</h5>
            <ul>
                <li>For everyone’s safety, our pros wear shoe covers and disposable gloves on both hands throughout the cleaning service.</li>
                <li>We can use your Clorox or Lysol Wipes if you wish. But if you prefer to save that for your personal use, then our professional cleaners can use Clorox or other brands of effective bleach on certain areas.</li>
                <li>We sanitize and disinfect light switches, doorknobs, doors, cabinet handles, remote controls, telephones, faucets, toilet seats, bathroom surfaces, and other commonly touched hard surfaces in homes with our EPA registered disinfectant that is effective against the Coronavirus and has been approved under the EPA’s Emerging Viral Pathogen Guidance, activated in response to the current Coronavirus outbreak.</li>
                <li>Our vacuums are highly effective at capturing particles, including bacteria, mold, pet dander, pollen, and dust mites from soft surfaces like carpets and rugs.</li>
                <li>All cleaning cloths are switched out between homes, laundered, and disinfected before reuse.</li>
                <li>Our vacuums, vacuum attachments, cleaning tools, shoe covers, and caddies are disinfected between homes and at the end of the day.</li>
                <li>Pros have antibacterial hand sanitizer to use while in homes and while in cars between homes.</li>
                <li>All “high-touch” exterior and interior surfaces of our Pros’ cars are disinfected at the end of each work day.</li>
            </ul>
            
            <hr>
            <h5>Take care of your health and protect others from COVID-19 and other respiratory diseases and flu by following recommended protective measures from WHO and CDC:</h5>
            <ul>
                <li>Regularly and thoroughly, wash your hands often with soap and water for at least 20 seconds</li>
                <li>Use an alcohol-based hand rub that contains at least 60% alcohol, if no available soap and water</li>
                <li>Avoid touching eyes, nose and mouth</li>
                <li>Cover your mouth and nose with your bent elbow or tissue when you cough or sneeze. Then dispose of the used tissue immediately</li>
                <li>Maintain social distancing</li>
                <li>Avoid close contact with people who are sick</li>
                <li>Stay at home if you begin to feel unwell, except to get medical care and wear a facemask when you are around other people</li>
                <li>Clean and disinfect frequently touched surfaces daily, in particular computer keyboards, cell phones, door handles, refrigerator doors, cabinet handles, toilet seats, bathroom and kitchen faucets</li>
            </ul>
            
        </div>
        <div class="col-12">
            <div class="container">
                <p>To our wonderful clients,</p>
                <p>With news media overwhelmed by updates on the coronavirus, we wanted to personally reach out to you to let you know that we are remaining vigilant when it comes to cleanliness.</p>
                <p>We are carefully monitoring the advice of the Centers for Disease Control and the World Health Organization. Our primary focus is to continue to serve you, while prioritizing the health and safety of our cleaning pros and clients.</p>
                <p>If you have an existing appointment with us, we look forward to serving you. We want to reassure you that we are doing everything in our power to ensure a safe and convenient cleaning experience.</p>
                <p>Thank you for trusting our team.</p>
            </div>
            <div class="col-12 text-center">
                <p class="mb-1">At E-Z Clean, we want you to enjoy life simplified.</p>
                <p class="mb-1">We look forward to serving your home and thank you for trusting our Company.</p>
                <p class="mb-4">"...we clean so you don't have to!"</p>
                <p class="fw-bold">To Book Service</p>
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
            </div>
        </div>
    </div>
    
    
    
</div>


@endsection

