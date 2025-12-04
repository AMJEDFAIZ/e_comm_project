@extends('layouts.master')
@section('content')

<!-- contact form and testimonials section -->
<div class="contact-from-section mt-150 mb-150">
    <div class="container">
        <div class="row flex-row-reverse">
            <!-- Contact Form (RTL) -->
            <div class="col-lg-8 mb-5 mb-lg-0">
                <div class="form-title text-right" style="direction: rtl;">
                    <h2>أضف رأيك:</h2>
                    <h5>شاركنا رايك وتجربتك لمتجرنا 💖</h5>
                </div>
                <div id="form_status"></div>
                <div class="contact-form" style="direction: rtl; text-align: right;">
                    <form method="POST" action="/storeReview" id="fruitkha-contact">
                        @csrf
                        <p>
                            <input type="text" placeholder="الاسم" name="name" id="name" value="{{ old('name') }}">
                            <span class="text-danger">
                                @error('name')
                                    {{ $message }}
                                @enderror
                            </span>
                            <input type="email" placeholder="البريد الإلكتروني" name="email" id="email" value="{{ old('email') }}">
                        <span class="text-danger">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </span>
                        </p>
                        <p>
                            <input type="tel" placeholder="الهاتف" name="phone" id="phone" value="{{ old('phone') }}">
                           <span class="text-danger">
                            @error('phone')
                                {{ $message }}
                            @enderror
                        </span>
                            <input type="text" placeholder="الموضوع" name="subject" id="subject" value="{{ old('subject') }}">
                       <span class="text-danger">
                            @error('subject')
                                {{ $message }}
                            @enderror
                        </span>
                        </p>
                        <p>
                            <textarea name="message" id="message" cols="30" rows="10" placeholder="الرسالة">{{ old('message') }}</textarea>
                       <span class="text-danger">
                            @error('message')
                                {{ $message }}
                            @enderror
                        </span>
                        </p>
                        <p><input type="submit" value="إرسال"></p>
                    </form>
                </div>
            </div>
            <!--  جزء عرض الاراء -->
            <div class="col-lg-4">
                <div class="testimonail-section mt-0 mb-0">
                    <div class="section-title text-right text-center" >
                        <h3><span class="orange-text">آراء</span> العملاء</h3>
                    </div>
                    <div class="testimonial-sliders">
                        @foreach ($reviews as $item)
                            <div class="single-testimonial-slider" style="direction: rtl; text-align: right;">
                                <div class="client-avater">
                                    <img src="assets/img/avaters/avatar2.png" alt="">
                                </div>
                                <div class="client-meta">
                                    <h3>{{$item->name}}<span>{{$item->subject}}</span></h3>
                                    <p class="testimonial-body">
                                        " {{$item->message}} "
                                    </p>
                                    <div class="last-icon">
                                        <i class="fas fa-quote-right"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end contact form and testimonials section -->
@endsection
