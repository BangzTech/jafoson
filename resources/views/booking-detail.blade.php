<!DOCTYPE html>
<html lang="en">
<body>
    <div class="wrapper">
        {{-- @include('partials._header') --}}
        <main>
            <div class="booking_details">
                <div class="title">Booking Details</div>
                <div class="booking_table">
                    <table>
                        <tr>
                            <td>Booking Reference</td>
                            <td>{{ $booking->booking_ref }}</td>
                        </tr>
                        <tr>
                            <td>Name</td>
                            <td>{{ Str::upper($customer->name) }}</td>
                        </tr>
                        <tr>
                            <td>Phone Number</td>
                            <td>{{ $customer->phone_number }}</td>
                        </tr>
                        <tr>
                            <td>Alloted Room Number</td>
                            <td>{{ $room->room_no }}</td>
                        </tr>
                        <tr>
                            <td>Room Category</td>
                            <td>{{ Str::upper($category->name) }}</td>
                        </tr>
                        <tr>
                            <td>Check-in Date</td>
                            <td>{{ $booking->check_in }}</td>
                        </tr>
                        <tr>
                            <td>Check-out Date</td>
                            <td>{{ $booking->check_out }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>