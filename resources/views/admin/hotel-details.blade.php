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
        @include('partials._admin-header')
        <main>
            
            <div class="hotel-details-wrapper">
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
                <div class="add_hotel form_container">
                    <div class="title">Add Hotel</div>

                    <form action="{{ route('add-hotel') }}" method="POST">
                        @csrf
                        <div class="input-item">
                            <input type="text" name="hotel_name" placeholder="Hotel Name" id="" required>
                        </div>
                        <div class="input-item">
                            <input type="number" name="no_of_rooms" id="" placeholder="Total No Of Rooms" required>
                        </div>
                        <div class="input-item">
                            <input type="text" name="state_located" id="" placeholder="State" required>
                        </div>
                        <div class="input-item">
                            <input type="text" name="address" id="" placeholder="Address" required>

                        </div>
                        <div class="input-item">
                            <input type="number" name="no_of_room_categories" id="" placeholder="Number of Room Categories" required>

                        </div>
                        <div class="input-item">
                            <input type="text" name="contact_1" id="" placeholder="Contact Number 1" required>

                        </div>
                        <div class="input-item">
                            <input type="text" name="contact_2" id="" placeholder="Contact Number 2">

                        </div>
                        <div class="input-item">
                            <input type="submit" value="Add Hotel">

                        </div>
                    </form>
                </div>
                <div class="add_room_categories form_container">
                    <div class="title">Add Category</div>

                    <form action="{{ route('add-room-category') }}" method="POST">
                        @csrf
                        <div class="input-item">
                            <select name="hotel_id" id="">
                                @foreach ($hotels as $hotel)
                                    <option value="{{ $hotel->id }}">{{ $hotel->hotel_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="input-item">
                            <input type="text" name="category_name" id="" placeholder="Category Name" required>

                        </div>
                        <div class="input-item">
                            <input type="number" name="price" id="" placeholder="Price" required>

                        </div>
                        <div class="input-item">
                            <input type="submit" value="Add Category">

                        </div>
                        
                    </form>
                </div>
                <div class="add_room form_container">
                    <div class="title">Add Room</div>
                    <form action="{{ route('add-room') }}" method="POST">
                        @csrf
                        <div class="input-item">
                            <select name="hotel" id="">
                                @foreach ($hotels as $hotel)
                                    <option value="{{ $hotel->id }}">{{ $hotel->hotel_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="input-item">
                            <select name="room_category" id="">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="input-item">
                            <input type="text" name="room_no" id="" placeholder="Room Number" required>

                        </div>
                        <div class="input-item">
                            <input type="submit" value="Add Room">
                        </div>
                        
                        
                        
                    </form>
                </div>
            </div>
            
        </main>
    </div>
</body>
</html>