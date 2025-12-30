<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://kit.fontawesome.com/5fea3d91b8.js" crossorigin="anonymous"></script>

    <title>Jafoson Group</title>
</head>
<body>
    <div class="wrapper">
        @include('partials._admin-header')
        <main>
            @php
                $room = App\Http\Controllers\MainController::getRoom($booking->room_id);
                $customer = App\Http\Controllers\MainController::getCustomer($booking->customer_id);
                $category = App\Http\Controllers\MainController::getCategory($room->category_id);
            @endphp
            @include('booking-detail')
            <div class="booking_action">
                <form action="{{ route('booking-action') }}" method="POST" id="form_action">
                    @csrf
                    <input type="hidden" name="booking_id" id="" value="{{ $booking->id }}">
                    <input type="hidden" name="booking_action" id="booking_action" value="">
                    <button type="button" id="confirm_btn">Confirm</button>
                    <button type="button" id="delete_btn">Delete</button>
                    @if (Session::has('message'))
                        <div class="server-message booking_response"><h4>{{ Session::get('message') }}</h4></div>
                    @endif
                </form>
                
                
            </div>
        </main>
    </div>
    <script>
        $("#confirm_btn").click(function(){
                if (confirm("Confirm Booking?")) {
                    $("#booking_action").val('confirm');
                    $("#form_action").submit();
                    
                } 
        });
        $("#delete_btn").click(function(){
            if (confirm("Are you sure you want to delete booking?")) {
                $("#booking_action").val('delete');
                $("#form_action").submit();
            } 
        });
        
    </script>
</body>
</html>