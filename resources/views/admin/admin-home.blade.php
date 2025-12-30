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
<body onload="askForPermission()">
    <div class="wrapper">
        @include('partials._admin-header')
        <main>
            <div class="home-wrapper">
                <div class="cards">
                    @php
                        $pending_bookings_count = count($bookings) - count($confirmedBookings);
                    @endphp
                    <div class="card">
                        <div class="card_icon">
                            <span class="fa-solid fa-hourglass-half"></span>
                        </div>
                        <div class="card_details">
                            <div class="title">Pending Bookings</div>
                            <div class="value">{{ $pending_bookings_count }}</div>
                        </div>
    
                    </div>
                    <div class="card">
                        <div class="card_icon">
                            <span class="fa-solid fa-check-to-slot"></span>
                        </div>
                        <div class="card_details">
                            <div class="title">Confirmed Bookings</div>
                            <div class="value">{{ count($confirmedBookings) }}</div>
                        </div>
    
                    </div>
                    <div class="card">
                        <div class="card_icon">
                            <span class="fa-solid fa-users"></span>
                        </div>
                        <div class="card_details">
                            <div class="title">Registered Clients</div>
                            <div class="value">{{ count($customers) }}</div>
                        </div>
    
                    </div>
                </div>
                <div class="recent_items">
                    <div class="recent_bookings">
                        <div class="title">Recent Bookings</div>
                        @if (Session::has('message'))
                            <div class="response server-response">{{ Session::get('message') }}</div>
                        @endif
            
                        @if (sizeof($bookings)==0)
                            <div class="empty_content">
                                <h2>There are No Transactions Yet</h2>
                            </div>
                        @else
                        <div class="table_contents">
                            <div class="table_responsive">
                                <table width="100%">
                                    <thead>
                                        <tr>
                                            <td>Booking Ref</td>
                                            <td>Booking Date</td>
                                            <td>Check In</td>
                                            <td>Checkout</td>
                                            <td>Status</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bookings as $booking)
                                                <tr>
                                                    @php
                                                        if ($booking->confirmed){
                                                            $status= 'confirmed';
                                                        }
                                                        else{
                                                            $status = 'pending';
                                                        }
                                                    @endphp
                                                    
                                                        <td><a href="{{ route('admin-booking-detail-view', $booking->booking_ref) }}">{{ $booking->booking_ref }}</a></td>
                                                        <td>{{ $booking->created_at }}</td>
                                                        <td>{{ $booking->check_in }}</td>
                                                        <td>{{ $booking->check_out }}</td>
                                                        <td>
                                                            <span class="status {{ $booking->confirmed ? 'green' : 'yellow' }}"></span>
                                                            {{ Str::ucfirst($status) }}
                                                        </td>
                                                    
                                                </tr>
                                            
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                       
                        
                        
                    </div>
                    <div class="recent_clients">
                        @if (sizeof($customers)==0)
                            <div class="empty_content">
                                <h2>No Registrations Yet</h2>
                            </div>
                        @else
                        <div class="title">Customer List</div>
        
                            @foreach ($customers as $customer)
                                <div class="user_details">
                                    <h4><a href="">{{ $customer->name }}</a></h4>
                                    <h4>{{ $customer->phone_number }}</h4>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            
        </main>
    </div>

    <script>
        $(document).ready(function(){
            $(".server-response").delay(3000).fadeOut('slow');
        });
    </script>
    {{-- Public Key:
    BAsjW3KDzJWNlxQop-tCTu9UBoywtkV3qhLSrXK3-Ro6XBHHtwm_CVVlaxbn_9C1oLwtHAKdBF_prt4ti9ZQqbk
    
    Private Key:
    lAwxXV0pZnbzg3qm5phCS04hL1ftulpIym6weKiNZqk --}}
</body>
</html>