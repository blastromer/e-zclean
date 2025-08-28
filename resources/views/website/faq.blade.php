@extends('templates.website_nav')

@section('title', "FAQs | E-Z Clean")

@section('content')


<div class="container">
    <div class="mt-5 mb-5 text-center">
        <h2>Frequently Asked Questions</h2>
    </div>

    <div class="accordion mb-5" id="faqAccordion">

        {{-- Section Template --}}
        @php
            $faqData = [
                'Service Area' => [
                    "What cities do you serve?" => "E-Z Clean serves major metropolitan areas and their surrounding suburbs. Enter your zip code on our website to check availability.",
                    "Do you offer services in my area?" => "You can verify service availability by entering your zip code on our homepage or during checkout.",
                    "Do you clean commercial properties?" => "Currently, E-Z Clean only services residential properties."
                ],
                'Our Service' => [
                    "How do you select your cleaning professionals?" => "All of our cleaners are thoroughly vetted, background checked, and trained to meet our high standards.",
                    "Will I always get the same cleaner?" => "While we strive for consistency, availability may vary. Recurring clients may request preferred cleaners.",
                    "What services do you offer?" => "We offer standard cleaning, deep cleaning, move-in/move-out cleaning, post-renovation cleaning, and various add-ons.",
                    "What do you NOT clean?" => "We don’t clean exterior windows, carpets, mold, pet waste, or perform heavy lifting. See the full list under 'What We Don’t Clean'.",
                    "Do you bring your own cleaning supplies?" => "Yes. Our cleaners arrive with all necessary supplies and equipment.",
                    "Do I need to be home for the cleaning?" => "No, as long as we have entry instructions. Many clients provide a lockbox or door code.",
                    "Do you clean while pets are home?" => "Yes. We love pets! Let us know in advance so we can plan accordingly.",
                    "What if my pet makes a mess after the clean?" => "Unfortunately, we can’t offer complimentary re-cleans for post-clean accidents.",
                    "Are your products eco-friendly?" => "We use eco-friendly and non-toxic products where possible. You may request fragrance-free products too.",
                    "Can I book a same-day service?" => "Same-day bookings are subject to availability. Check online or contact us directly."
                ],
                'Scheduling' => [
                    "How do I book a clean?" => "Visit our website, choose your service, and complete checkout—it takes just 60 seconds.",
                    "Can I book over the phone?" => "While online booking is preferred, you can contact us for assistance if needed.",
                    "What if I need to reschedule?" => "You can log into your account to reschedule or contact us. Please give at least 24 hours notice.",
                    "Can I schedule recurring cleans?" => "Yes. Choose weekly, bi-weekly, or monthly service when booking.",
                    "Can I set special instructions?" => "Yes. There’s a ‘Special Instructions’ field during checkout and in your account settings.",
                    "What time will my cleaner arrive?" => "Arrival times are approximate. We offer 2-hour windows to accommodate traffic and earlier jobs.",
                    "What if I want to cancel my recurring service?" => "You can cancel anytime through your account with no penalties if done at least 24 hours in advance."
                ],
                'Pricing & Payment' => [
                    "How is pricing determined?" => "Pricing is based on the number of bedrooms and bathrooms, extras, and condition of the home.",
                    "How do I pay?" => "We accept all major credit/debit cards through our secure online system. No cash accepted.",
                    "When is payment charged?" => "Your card is pre-authorized at booking and charged after the clean is complete.",
                    "Are tips expected?" => "Tips are not required but always appreciated. You can tip in cash or via your account.",
                    "Is there a cancellation fee?" => "Cancellations within 24 hours may incur a fee to compensate our cleaners for lost time.",
                    "Do you offer gift cards?" => "Yes! Gift cards can be purchased through our website."
                ],
                'Move-In / Move-Out' => [
                    "Do you offer move-in/move-out services?" => "Yes. Choose 'Move-In/Move-Out' during booking for a detailed clean of empty homes.",
                    "What’s included in a move-in/move-out clean?" => "Includes inside appliances, cabinets, baseboards, and deep cleaning of all surfaces.",
                    "Do I need to be there for move-in/move-out?" => "No. Just provide access instructions.",
                    "Do you clean inside appliances?" => "Yes, if selected as an add-on or if booking a move-in/move-out service."
                ],
                'Deep Cleans' => [
                    "When should I request a deep clean?" => "For first-time cleans, homes not cleaned recently, or before/after events.",
                    "What’s included in a deep clean?" => "Detailed cleaning of all surfaces, fixtures, and extras not included in a standard clean.",
                    "How much more does a deep clean cost?" => "Pricing depends on home size and condition. You’ll see the rate during checkout."
                ],
                'Post-Renovation' => [
                    "What’s a post-renovation clean?" => "It targets construction dust and debris with detailed attention to all surfaces.",
                    "Why is it more expensive?" => "It takes more time and effort due to fine dust, debris, and necessary precision."
                ],
                'Add-Ons' => [
                    "What are add-ons?" => "Optional services like fridge, oven, window, or baseboard cleaning.",
                    "How do I select them?" => "Add them during checkout or in your account before the clean.",
                    "Are add-ons priced separately?" => "Yes. Each add-on has its own rate listed during booking."
                ],
                'Before & After Clean' => [
                    "Do I need to do anything before the clean?" => "Tidy up clutter so our team can clean efficiently. Put away personal items if needed.",
                    "Will everything be spotless?" => "We do our best. However, some stains, buildup, or damage may not be removable.",
                    "What if I’m not happy with the clean?" => "Contact us within 24 hours. We’ll gladly return to fix any missed areas."
                ],
                'COVID-19' => [
                    "What precautions are you taking?" => "Cleaners wear masks and gloves, and disinfect high-touch surfaces.",
                    "Do you offer disinfection services?" => "Yes. Select the ‘Sanitize Service’ add-on when booking."
                ],
                'Security & Trust' => [
                    "Are your cleaners background checked?" => "Yes. All cleaners are background checked and vetted.",
                    "Are you insured?" => "Yes. We’re fully bonded and insured.",
                    "Do you track your cleaners?" => "Yes. Cleaners check in/out and are monitored for punctuality and quality.",
                    "How do I know I can trust my cleaner?" => "Our cleaners are reviewed by clients and held to high standards.",
                    "What if something gets broken?" => "Report issues within 24 hours. We’ll resolve them quickly and fairly."
                ],
                'My Account' => [
                    "How do I create an account?" => "Accounts are created automatically during your first booking.",
                    "What if I forgot my password?" => "Click ‘Forgot Password’ on the login page to reset it.",
                    "How do I update my info?" => "Log into your dashboard and update your details anytime."
                ],
                'Feedback' => [
                    "How do I leave a review?" => "After each clean, we send a feedback email. Or leave a review on Google/Yelp.",
                    "What if I have a complaint?" => "Contact us directly and we’ll address it promptly and professionally."
                ],
                'Miscellaneous' => [
                    "Do you offer discounts?" => "Yes. Follow us on social media and subscribe to our newsletter for deals.",
                    "Do you support local causes?" => "We partner with community orgs and donate cleanings to families in need.",
                    "How do I refer a friend?" => "Use your unique referral link in your account to earn rewards.",
                    "Can I book for someone else?" => "Absolutely. Just provide their name, address, and instructions.",
                    "Is E-Z Clean a franchise?" => "No, we are independently owned and operated.",
                    "Are you hiring?" => "Yes! Visit our careers page to apply."
                ]
            ];
        @endphp

        @foreach ($faqData as $category => $faqs)
            <div class="mb-5">
                <h4 class="fw-bold mb-4">{{ $category }}</h4>
                @foreach ($faqs as $question => $answer)
                    @php $id = 'faq-' . md5($question); @endphp
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-{{ $id }}">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $id }}" aria-expanded="false" aria-controls="collapse-{{ $id }}">
                                {{ $question }}
                            </button>
                        </h2>
                        <div id="collapse-{{ $id }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $id }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                {{ $answer }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>

@endsection