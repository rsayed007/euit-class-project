<!DOCTYPE html>
<html lang="en">
<head>
    <title>About us</title>
</head>
<body>
    <h1>this is our about page</h1>
    <h2>{{ $msg }}</h2>

    @foreach ($abouts as $about)
        {{ $about->title }}
        <br>
        {{ $about->description }}
        <br>
        {{ '----------------------'}}
    @endforeach

</body>
</html>