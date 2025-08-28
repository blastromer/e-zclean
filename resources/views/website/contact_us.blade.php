@extends('templates.website_nav')

@section('title', "Contact Us | E-Z Clean")

@section('content')


<div class="container" style="min-height: 80vh;">
    <div class="mt-5 mb-5">
        <h2 class="text-center">Contact Us</h2>
    </div>    
    <div class="row mb-5">
        <div class="col">
            <h5 class="text-center">Contact us anytime and we promise to get back to you quickly.</h5>
            {{-- <h5 class="text-center">We look forward to serving you soon!</h5> --}}
            <h5 class="text-center">How can we assist you?</h5>

            <form class="row g-3 mt-5">
                <div class="col-md-6">
                  <label for="inputEmail4" class="form-label">First Name</label>
                  <input type="email" class="form-control" id="inputEmail4">
                </div>
                <div class="col-md-6">
                  <label for="inputPassword4" class="form-label">Last Name</label>
                  <input type="password" class="form-control" id="inputPassword4">
                </div>
                <div class="col-12">
                  <label for="inputAddress" class="form-label">Address</label>
                  <input type="text" class="form-control" id="inputAddress">
                </div>

                <div class="col-4">
                  <label for="inputAddress2" class="form-label">City</label>
                  <input type="text" class="form-control" id="inputAddress2" >
                </div>
                <div class="col-4">
                    <label for="inputAddress2" class="form-label">State</label>
                    <input type="text" class="form-control" id="inputAddress2" >
                  </div>
                  <div class="col-4">
                    <label for="inputAddress2" class="form-label">Zip Code</label>
                    <input type="text" class="form-control" id="inputAddress2" >
                  </div>

                  <div class="col-6">
                    <label for="inputAddress2" class="form-label">Email</label>
                    <input type="text" class="form-control" id="inputAddress2" >
                  </div>
                  <div class="col-6">
                    <label for="inputAddress2" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="inputAddress2" >
                  </div>


                <div class="col-md-12">
                <label for="inputCity" class="form-label">Your Questions</label>
                  <textarea class="form-control" id="inputCity"></textarea>
                </div>
        
                <div class="col-12">
                  <button type="submit" class="btn btn-primary">SEND</button>
                </div>
              </form>

        </div>
        <div class="col">
            <h5 class="text-center">Toll Free: (800) 376-1464</h5>
            <h5 class="text-center">Text Messages: (212) 518-0600</h5>
            <h5 class="text-center">Fax: (800) 399-4606</h5><br>
            <h5 class="text-center">Text Messages: (212) 518-0600</h5>
        </div>
    </div>
 

    
</div>


@endsection

