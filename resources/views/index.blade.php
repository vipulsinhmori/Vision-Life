@extends('layout.index')
@section('title')
    Home
@endsection
@section('content')
    <section class="bannersec">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="bannersec_content">
                        <h1 class="big-title">All Daily Services, One Platform</h1>
                        <p class="comman-des">Save time. Save money. Get more done — every day.</p>
                        <a href="#" class="theam_button">Get Started</a>
                    </div>
                </div>
            </div>
    </section>
    <section class="aboutsec big_padding">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="bg-block">
                        <div class="row">
                            <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-6 col-sm-12 col-12">
                                <div class="left-block">
                                    <div class="aboutsec_content">
                                        <h2 class="small_title">About Us</h2>
                                        <p class="comman-des">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                            Veniam expedita
                                            perferendis quis ipsum delectus ipsam, repellat odit perspiciatis sed fuga rem
                                            reiciendis
                                            molestiae nostrum assumenda labore provident nam blanditiis dolore quas
                                            explicabo aperiam
                                            et?
                                            Amet explicabo, dolor obcaecati sed provident, accusamus placeat possimus
                                            molestiae quaerat
                                            velit sit cupiditate tempora suscipit earum asperiores quod animi quidem beatae
                                            ipsam dolore
                                            ipsa ut. </p>
                                        <a href="#" class="theam_button">About</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-6 col-sm-12 col-12">
                                <div class="right-block">
                                    <div class="image-block">
                                        <img src="{{ asset('assets/images/about.jpg') }}" alt="About"
                                            class="img-resposive">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <section class="servicesec">
        <div class="container">
            <div class="row">
            </div>
        </div>
    </section>
@endsection
