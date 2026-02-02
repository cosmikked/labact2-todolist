<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ isset($title) ? $title . " - To Do" : "To Do"}}</title>
</head>
<body>
    <div class="header">
        <div class="logo-navigation">
            <button>To Do</button>
        </div>

        @if(!in_array(Route::currentRouteName(), ['register', 'login', 'profile']))
        <div class="profile-navigation">
            <button>Profile</button>
        </div>
        @endif

        @if(!in_array(Route::currentRouteName(), ['register', 'login']))
        <div class="logout-navigation">
            <button>Log Out</button>
        </div>
        @endif
    </div>

    <div class="main-content">
        {{ $slot }}
    </div>
</body>
</html>


