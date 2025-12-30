<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />     --}}
    
    <script src="https://kit.fontawesome.com/5fea3d91b8.js" crossorigin="anonymous"></script>

    <title>Jafoson Group</title>
</head>
<body>
    <div class="wrapper">
        @include('partials._header')
        <main>
            @php
                $room = App\Http\Controllers\MainController::getRoom($booking->room_id);
                $customer = App\Http\Controllers\MainController::getCustomer($booking->customer_id);
                $category = App\Http\Controllers\MainController::getCategory($room->category_id);
            @endphp
            @include('booking-detail')
        </main>
    </div>
</body>
</html>