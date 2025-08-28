@extends('templates.website_nav')

@section('title', "Labor Hours | E-Z Clean")

@section('content')

<div class="container mt-5 pt-5" style="min-height: 80vh;">
    <div class="mt-5">
        <div class="accordion mb-5" id="accordionFlushExample">

            {{-- Post-Renovation Clean --}}
            <div class="accordion-item" id="section-post-renovation">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne"  aria-controls="flush-collapseOne">
                        What is a labor-hour?
                    </button>
                </h2>
                <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p class="mb-4">Generally, our service providers work in teams of one or two, and sometimes three or four. Our pricing is based on how long each job is estimated to take with just one person.</p>

<p class="mb-4">When more than one person is assigned the amount of time is reduced. For example, if you were scheduled for a six labor-hour service and two service providers are assigned, the total in-home cleaning time is three hours. If three service providers are assigned, then the cleaning time is two hours.</p>

<p class="mb-4">Please be aware that our pricing structure for Deep Clean, Get It Clean, and Keep It Clean, is not based on a set number of hours but rather on providing a cleaning service using a selected cleaning service that calculates estimated time based on a home configuration. It’s possible if the home is small and not particularly dirty that the cleaning may be completed in less time than what’s estimated on our website.</p>
                    </div>
                </div>
            </div>

            {{-- Sanitize Service --}}
            <div class="accordion-item" id="section-sanitize">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-controls="flush-collapseTwo">
                        Estimated number of labor-hours
                    </button>
                </h2>
                <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p class="mb-4">The estimated time for each configuration is arrived upon utilizing our broad experience of cleaning hundreds of different types of homes of every imaginable size and cleaning condition.</p>

<p class="mb-4">For homes that are significantly soiled, or have been neglected for a long-time, then the amount of time needed to clean such homes may take longer than the figures displayed.</p>

<p class="mb-4">In such instances Client will be given the choice of prioritizing areas of the home to clean to our best ability within the allocated time, or the option of requesting additional time in order to continue cleaning beyond the allocated time.</p>
                    </div>
                </div>
            </div>

            {{-- Deep Clean --}}
            <div class="accordion-item" id="section-deep-clean">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-controls="flush-collapseThree">
                        What are my additional labor-hour charges if needed and approved by me?
                    </button>
                </h2>
                <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        <p class="mb-4">Amounts charged will be at the following rates corresponding to Maid EZ’s different cleaning types:</p>

<p class="mb-1">Deep Clean/Moving Cleans: $60 per labor-hour (i.e. $30 for each 30-minute increment, per cleaner)</p>
<p class="mb-1">Get It Clean: $50 per labor-hour (i.e. $25 for each 30-minute increment, per cleaner)</p>
<p class="mb-4">Keep It Clean: $40 per labor-hour (i.e. $20 for each 30-minute increment, per cleaner)</p>

<p class="mb-4">In Maid EZ’s experience the vast majority of homes can be well cleaned within the estimated time therefore this only happens occasionally, and on homes that haven’t been professionally cleaned in a long time or perhaps not at all.</p>

<p class="mb-4">Homes that are old; have musty smelling odors; are in overall neglect, although they can be cleaned to a condition that is significantly improved upon in comparison to before cleaning, are not likely to be as clean as homes that are in better physical condition and those that have been more recently professionally cleaned.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


@endsection
