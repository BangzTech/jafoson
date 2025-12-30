<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />    
    <script src="https://kit.fontawesome.com/5fea3d91b8.js" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    
    <title>Jafoson Group</title>
</head>
<body>
    <section class="home">
        @include('partials._header')
        <main>
            @if (Session::has('message'))
                @dd(Session::get('message'))
            @endif
            <div class="main_wrapper">
                <div class="slider hotels">
                    <div class="slide">
                        <div class="center">
                            <div class="border_circle">
                                <div class="large">
                                    <h1 class="anim">Ho<span>te</span><span>ls</span></h1>
                                </div>
                                <div class="small">
                                    <a href="" class="anim2">Book</a>
                                    <a href="" class="anim2">Locations</a>
                                    <a href="" class="anim2"><span>View </span>Prices</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <div class="center">
                            <div class="border_circle">
                                <div class="large">
                                    <h1 class="anim">Hotels</h1>
                                </div>
                                <div class="small">
                                    <a href="" class="anim2">Book</a>
                                    <a href="" class="anim2">Locations</a>
                                    <a href="" class="anim2"><span>View </span>Prices</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <div class="center">
                            <div class="border_circle">
                                <div class="large">
                                    <h1 class="anim">Hotels</h1>
                                </div>
                                <div class="small">
                                    <a href="" class="anim2">Book</a>
                                    <a href="" class="anim2">Locations</a>
                                    <a href="" class="anim2"><span>View </span>Prices</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <div class="center">
                            <div class="border_circle">
                                <div class="large">
                                    <h1 class="anim">Hotels</h1>
                                </div>
                                <div class="small">
                                    <a href="" class="anim2">Book</a>
                                    <a href="" class="anim2">Locations</a>
                                    <a href="" class="anim2"><span>View </span>Prices</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                
            </div>

        </main>
        
    </section>
    <section class="single">
        <div class="single_wrapper">
            <div class="image">
                <img src="{{ asset('img/jafoson-hotel.jpg') }}" alt="">
            </div>
            <div class="details">
                <div class="booking_form">
                    <div class="title">
                        <h2>Make a Reservation</h2>
                    </div>
                    @if ($errors->any())
                        <div class="errors">
                            Something went wrong...
                        </div>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    
                    @endif
                    @foreach ($hotels as $hotel)
                        <div class="hotels_forms">
                            <div class="location">
                                <span class="fa-solid fa-location-dot"></span>
                                <h3>{{ Str::ucfirst($hotel->address) }}, {{ Str::ucfirst($hotel->state_located) }}</h3>
                            </div>
                            <form action="{{ route('create-booking') }}" id="booking_form" method="POST">
                                @csrf
                                <input type="hidden" name="hotel_id" value="{{ $hotel->id }}" id="hotel_id">
                                <div class="check_in_details">
                                    <div class="input_items">
                                        <div class="check_in">
                                            <label for="">Check In</label><br>
                                            <input type="date" name="check_in" id="check_in" min="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="check_out">
                                            <label for="">Check Out</label><br>
                                            <input type="date" name="check_out" id="check_out" min="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="input_item">
                                        <div class="label">
                                            <label for="">Enter Phone Number</label>
                                        </div>
                                        <div class="phone_number">
                                            <input type="tel" name="phone_number" id="phone_number">
                                        </div>
                                    </div>
                                    <div class="input_item">
                                        <div class="label">
                                            <label for="">Enter Full Name</label>
                                        </div>
                                        <div class="phone_number">
                                            <input type="text" name="fullname" id="fullname">
                                        </div>
                                    </div>
                                    <div class="hotel_rooms">
                                        @foreach ($categories as $category)
                                            <div class="hotel_room">
                                                <div class="hotel_room_image_type_price">
                                                    <div class="hotel_room_image">
                                                        <img src="{{ asset('img/hotel white tiny.jpg') }}" alt="">
                                                    </div>
                                                    <div class="hotel_room_type_price">
                                                        <div class="hotel_room_type">
                                                            <b>{{ Str::ucfirst($category->name) }}</b>
                                                        </div>
                                                        <div class="best_deals">
                                                            Best Deals
                                                        </div>
                                                        <div class="hotel_room_price">
                                                            <b>NGN{{ $category->price }}</b>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="hotel_room_select">
                                                    <button type="button" value="{{ $category->id }}" onclick="chooseCategory(value)">Select Room</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <input type="hidden" name="room_category" id="room_category" value="">
                                </div>
                                
                            </form>
                        </div> 
                    @endforeach
                    
                    
                </div>
            </div>
        </div>
    </section>
    <script>
        function chooseCategory(val){
            document.getElementById("room_category").value= val;
            // console.log(document.getElementById("room_category").value);
            let check_in = document.getElementById('check_in').value;
            let check_out = document.getElementById('check_out').value;
            let hotel_id = document.getElementById('hotel_id').value;
            let fullname = document.getElementById('fullname').value;
            let phone_number = document.getElementById('phone_number').value;
            let room_category = document.getElementById('room_category').value;
            const date = new Date();
            // console.log(date);
            if (check_in==""||check_out==""||hotel_id==""||fullname==""||phone_number==""||room_category=="") {
                alert("Please Provide All Required Details");
            } 
            else {
                let confirmBooking = confirm("Confirm Booking?");
                if(confirmBooking){
                    document.getElementById('booking_form').submit();
                }
                else{

                }
            }
        }
        // $(document).ready(function(){
        //     $(".hotel_room_select button").click(function(){
        //         if (condition) {
                    
        //         } else {
                    
        //         }
        //     });
        // });
    </script>
        <script>
            navigator.serviceWorker.register("{{ URL::asset('sw.js') }}");
    
            function askForPermission(){
                Notification.requestPermission().then((permission) => {
                    if (permission === 'granted'){
                        navigator.serviceWorker.ready.then((sw) => {
                            sw.pushManager.subscribe({
                                userVisibleOnly: true,
                                applicationServerKey: "BAsjW3KDzJWNlxQop-tCTu9UBoywtkV3qhLSrXK3-Ro6XBHHtwm_CVVlaxbn_9C1oLwtHAKdBF_prt4ti9ZQqbk"
                            }).then((subscription) => {
                                console.log(subscription);
                                saveSub(JSON.stringify(subscription));
                            })
                        })
                    }
                })
            }
            function saveSub(sub){
                $.ajax({
                    type: 'post',
                    url: '{{ URL('save-push-notification-sub') }}',
                    data: {
                        '_token': "{{ csrf_token() }}",
                        'sub': sub
                    },
                    success: function (response){
                        console.log(response);
                    }
                })
            }
        </script>
</body>
</html>