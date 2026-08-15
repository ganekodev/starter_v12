<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TMS-STL</title>

    <link rel="icon" type="image/x-icon" href="{{asset('../images/favicon/favicon.ico')}}">
    <link rel="stylesheet" href="{{asset('../css/mdb/mdb.min.css')}}">
    <!-- <link rel="stylesheet" href="{{asset('../css/mdb/mdb.dark.min.css')}}"> -->
    <link rel="stylesheet" href="{{asset('../css/mystyle/login.css')}}">
    <link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet'>

</head>
<body>
    <div class="row w-100 h-100 m-0">
        <div class="col-3" id="login_area">
            <form method="POST" action="{{ route('login') }}" class="w-100 px-3" id="login-form">
                @csrf
                {{-- <div class="form-outline form-white input-group">
                    <input type="text" class="form-control text-light" id="username" name="username" value="{{old('username')}}"required autocomplete="off">
                    <label for="username" class="form-label">{{ __('Username') }}</label>
                </div> --}}
                <div class="form-outline form-white input-group">
                    <input type="email" class="form-control text-light" id="email" name="email" value="{{old('email')}}"required autocomplete="off">
                    <label for="email" class="form-label">{{ __('Email') }}</label>
                </div>
                <div class="form-outline form-white input-group mt-3">
                    <input id="password" type="password" class="form-control" id="password" name="password" required autocomplete="off">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                </div>
                @if(Session::has('errors'))
                    <div class="text-danger alert d-flex justify-content-between p-0 my-1">
                        <span style="font-size: 0.7rem">{{ $errors->first('email') .$errors->first('active') }}</span>
                        <button type="button" class="btn-close p-0 m-0 mt-1" data-mdb-dismiss="alert" aria-label="Close" style="font-size: 0.6rem;"></button>
                    </div>
                @endif
                {{-- @if($errors)
                    @foreach($errors as $error)
                    {{$error->message}}
                    @endforeach
                @endif --}}
                {{-- @if ($errors->has('username'))
                <div class="text-danger alert d-flex justify-content-between p-0 my-1">
                    <span style="font-size: 0.7rem">{{ $errors->first('username') }}</span>
                    <button type="button" class="btn-close p-0 m-0 mt-1" data-mdb-dismiss="alert" aria-label="Close" style="font-size: 0.6rem;"></button>
                </div>
                @endif --}}
                <div class="row mb-0">
                    <div class="">
                        <button type="submit" class="btn btn-primary w-100 mt-3">
                            {{ __('Login') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-9">
            <img src="{{asset('../images/login/company-area.png')}}" class="img img-rounded" style="position:static;width:100%;margin:3% auto">
        </div>
    </div>
    <script src="{{asset('../js/mdb/mdb.min.js')}}"></script>
</body>
