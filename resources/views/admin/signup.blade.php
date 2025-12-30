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
    <script src="{{ asset('js/functions.js') }}"></script>
    <title>Jafoson Group</title>
</head>
<body>
    <div class="wrapper">
        @include('partials._header')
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
                
                <div class="signup form_container">
                    <div class="title">Sign Up</div>
                    <form action="{{ route('register-user') }}" method="POST">
                        @csrf
                        <div class="input-item">
                            <input type="text" name="firstname" placeholder="Firstname" id="firstname" oninput="onblurFName()" required>
                            <div class="response" id="firstname-response"></div>
                        </div>
                        <div class="input-item">
                            <input type="text" name="lastname" id="lastname" placeholder="Lastname" oninput="onblurLName()" required>
                            <div class="response" id="lastname-response"></div>
                        </div>
                        <div class="input-item">
                            <input type="email" name="email" id="email" placeholder="Email" oninput="onblurEmail()" required>
                            <div class="response" id="email-response"></div>
                        </div>
                        <div class="input-item">
                            <input type="password" name="password" id="password" placeholder="Password" oninput="onblurPass()" required>
                            <i class="far fa-eye-slash" id="toggle-password" onclick="passwordView()"></i>
                            <div class="response" id="password-response"></div>
                        </div>
                        <div class="input-item">
                            <input type="password" name="c_password" id="cpassword" oninput="onblurCPass()" placeholder="Confirm Password" required>
                            <i class="far fa-eye-slash" id="toggle-cpassword" onclick="passwordCView()"></i>
                            <div class="response" id="cpassword-response"></div>
                        </div>
                        <div class="input-item">
                            <input type="tel" name="phone_number" id="phone-number" oninput="onblurPhone()" placeholder="Phone Number" required>
                            <div class="response" id="phone-number-response"></div>
                        </div>
                        <div class="input-item">
                            <input type="submit" id="submit-btn" value="Sign Up" disabled>
                        </div>
                    </form>
                    <div class="redirect">
                        <div>Already have an account?</div>
                        <div><a href="{{ route('login-view') }}">Login</a></div>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
</body>
</html>