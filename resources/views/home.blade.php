<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />     --}}
    
    <script src="https://kit.fontawesome.com/5fea3d91b8.js" crossorigin="anonymous"></script>

    <title>Jafoson Group</title>
</head>
<body>
    <div class="wrapper">
        @include('partials._header')
        <main>
            <div class="container">
                <div class="cards">
                    <div class="card">
                        <div class="image">
                            <img src="{{ asset('img/hotel white tiny.jpg') }}" alt="hotel on a laptop screen">
                        </div>
                        <div class="words">
                            <div class="large">Hotels</div>
                            <div class="small">
                                <div class="primary">Experience comfort in one of our beautiful and serene accomodations.</div>
                                <div class="secondary">Experience comfort in one of our beautiful and serene accomodations.</div>

                            </div>
                            <a href="{{ route('hotels') }}">Book Now</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="{{ asset('img/store-2-tiny.jpg') }}" alt="hotel on a laptop screen">
                        </div>
                        <div class="words">
                            <div class="large">Super Stores</div>
                            <div class="small">
                                <div class="primary">Buy from one of our super stores</div>
                                <div class="secondary">Experience comfort in one of our beautiful and serene accomodations.</div>

                            </div>
                            <a href="">See locations</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="{{ asset('img/fuel station tiny.jpg') }}" alt="hotel on a laptop screen">
                        </div>
                        <div class="words">
                            <div class="large">Fuel Stations</div>
                            <div class="small">
                                <div class="primary">Premium Motor Spirit readily available at Jafoson's fuel stations</div>
                                <div class="secondary">Experience comfort in one of our beautiful and serene accomodations.</div>

                            </div>
                            <a href="">See locations</a>
                        </div>
                    </div>
                    
                </div>
            </div>
            <section class="about_us">
                @include('partials._about-us')
            </section>
        </main>
    </div>
    
</body>
</html>