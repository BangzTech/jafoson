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
                @if (Session::has('message'))
                    <div class="response server-response">{{ Session::get('message') }}</div>
                @endif
                <div class="login_form form_container">
                    <div class="title">Login</div>
                    <form action="{{ route('login-user') }}" method="POST">
                        @csrf
                        <div class="input-item">
                            <input type="email" name="email" id="" placeholder="Email" required>
                        </div>
                        <div class="input-item">
                            <input type="password" name="password" id="password" placeholder="Password" required>
                        </div>
                        <div class="input-item">
                            <input type="submit" value="Login">

                        </div>
                    </form>
                    <div class="forgot-password"><a href="">Forgot Password?</a></div>
                    <div class="redirect">
                        <div>Don't have an account?</div>
                        <div><a href="{{ route('signup-view') }}">Signup</a></div>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
</body>
</html>