@extends('templates.website_nav')

@section('title', 'Reviews | E-Z Clean')

@section('content')

<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Reviews</h2>
        <p class="text-muted">Here’s what our customers are saying about E-Z Clean</p>
    </div>

<div class="text-center">
    <img src="{{ asset('https://e-zclean4u.com/wp-content/uploads/2016/10/shutterstock_412734298-300x180.jpg') }}" alt="Reviewer 1" class="mb-3">
</div>


    <div id="reviewsCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

            {{-- Review 1 --}}
            <div class="carousel-item active">
                <div class="d-flex flex-column align-items-center">
                    <div class="mb-2 text-warning">
                        @for ($i = 0; $i < 5; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <blockquote class="blockquote text-center">
                        <p class="mb-3">E-Z Clean did an incredible job with our post-renovation cleanup. The place was spotless!</p>
                        <footer class="blockquote-footer">Jane D. <cite title="Review Date">— August 2025</cite></footer>
                    </blockquote>
                </div>
            </div>

            {{-- Review 2 --}}
            <div class="carousel-item">
                <div class="d-flex flex-column align-items-center">
                    <div class="mb-2 text-warning">
                        @for ($i = 0; $i < 5; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <blockquote class="blockquote text-center">
                        <p class="mb-3">The team is always punctual and leaves our home smelling fresh and looking great. Highly recommended!</p>
                        <footer class="blockquote-footer">Michael S. <cite title="Review Date">— July 2025</cite></footer>
                    </blockquote>
                </div>
            </div>

            {{-- Review 3 --}}
            <div class="carousel-item">
                <div class="d-flex flex-column align-items-center">
                    <div class="mb-2 text-warning">
                        @for ($i = 0; $i < 5; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <blockquote class="blockquote text-center">
                        <p class="mb-3">They missed a small spot, but overall it was a thorough cleaning. Will book again.</p>
                        <footer class="blockquote-footer">Laura K. <cite title="Review Date">— June 2025</cite></footer>
                    </blockquote>
                </div>
            </div>

        </div>

        {{-- Controls --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

<div class="text-center mt-5">
<a href="#" class="btn btn-info">Read More Reviews</a>
</div>

</div>

@endsection
