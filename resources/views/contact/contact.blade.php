@extends('layouts.master');
@section('content')
@if (auth()->check())


<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3><span class="orange-text">للتواصل</span> معنا</h3>

                </div>
            </div>
        </div>


            <div class="row">
                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div  class="form-title" >


                    </div>
                     <div id="form_status"></div>
                    <div class="contact-form">
                        <form method="post" action="{{ route('insert.contact') }}" dir="rtl" >
                            @csrf
                            <p>
                                <input type="text" placeholder="الاسم" name="name" id="name" style="width: 100%" value="{{ old('name') }}" required>
                                <span class="text-danger">
                                    @error('name')
                                    {{ $message }}
                                    @enderror
                                </span>

                            </p>
                            <p>
                                <input type="email" placeholder="البريد الالكترونى" name="email" id="email" style="width: 100% " value="{{ old('email') }}" required>
                                <span>
                                @error('quantity')
                                {{ $message }}
                                @enderror
                                </span>
                                </p>
                                <p>
                                <input type="text" placeholder="رسالتك" name="message" id="message" style="width: 100%" value="{{ old('message') }}" required>
                                <span class="text-danger">
                                @error('price')
                                {{ $message }}

                                @enderror
                            </span>

                            </p>





                            <p><input type="submit" value="ارسال"></p>
                        </form>
                    </div>
                </div>

            </div>
</div>

@else

{{ abort(403,'من فضلك قم بتسجيل الدخول حتى تستطيع اضافة منتج') }}

@endif

@endsection





