<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.backend.head')
</head>

<body>

    @include('layouts.backend.sidebar')

    <div class="main-content">
        @include('layouts.backend.topnav')

        <div class="container-fluid pt-4">
            @yield('content')
        </div>
    </div>

    @include('layouts.backend.scripts')

</body>
</html>