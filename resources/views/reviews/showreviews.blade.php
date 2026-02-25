@extends('layouts.master')
@section('content')
<div class="testimonail-section mt-80 mb-150">
 <div class="container">
        @if ($reviews->isEmpty())
            <div class="row">
                <div class="col-lg-12 text-center">
                    <p>لا توجد تقييمات حاليًا لعرضها.</p>
                </div>
            </div>
        @else
            @foreach ($reviews as $review)
            <div class="row mb-5"> <div class="col-lg-10 offset-lg-1 text-center">
                    <div class="testimonial-content">
                        <div class="single-testimonial-slider">
                            <div class="client-avater">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="30" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
  <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
  <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
</svg>
                            </div>
                            <div class="client-meta">
                                <h3>{{ $review->name }} <span>{{ $review->email }}</span></h3>
                                <p class="testimonial-body">
                                    {{ $review->message }}
                                    <i class="fas fa-quote-right"></i>
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            @endforeach
        @endif
</div>
</div>
@endsection
