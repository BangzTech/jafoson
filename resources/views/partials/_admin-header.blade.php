<header>
    <input type="checkbox" name="check" id="check">
    
    <div class="logo">
        Jafoson
    </div>
    <label for="check" class="checkbtn">
        <i class="fas fa-bars"></i>
    </label>
    <nav>
        <ul>
            <li class=""><a href="">Home</a></li>
            <li class=""><a href="">Bookings</a></li>
            <li class="{{ route('hotel-setup') }}"><a href="">Hotels Setup</a></li>
            <li class=""><a href="">Account</a></li>
            <li><a href="{{ route('do-logout') }}">Logout</a></li>
        </ul>
    </nav>
    
</header>