<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('style/home.css') }}">


    <title>Home PrasaranaID</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                    <a  href="{{ route('home') }}" style="margin-top: 5px; padding: 5px;">Home</a>
                    </li>
                    <li class="nav-item">
                    <a  href="{{ route('profile') }}" style="margin-top: 5px; padding: 5px;">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <img class="img-laptop" src="{{ asset('images/laptop.jpg') }}" alt="Example Image">

    <div class="container">
        <div class="row">
            @foreach([1,2, 3, 4] as $data)
            <div class="col-sm">
                <div>
                    <img class="img-headphones" src="{{ asset('images/headphones.jpg') }}" alt="Example Image">
                    <h6 style="margin-left: 50px;">headphone</h6>
                    <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing.</p>
                    <button class="button-pinjam" style="margin-left: 50px;">Pinjam</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @foreach ($posts as $post)
        <div style="margin-bottom: 20px;">
            <h3>{{ $post->name }}</h3>
            <p>{{ $post->category_id }}</p>
            <p>{{ $post->stock }}</p>
        </div>
    @endforeach

    <div class="container">
        <div class="row">
            @foreach([1,2, 3, 4] as $data)
            <div class="col-sm">
                <div>
                    <img class="img-camera" src="{{ asset('images/camera.jpg') }}" alt="Example Image">
                    <h6 style="margin-left: 50px;">camera</h6>
                    <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing.</p>
                    <button class="button-pinjam" style="margin-left: 50px;">Pinjam</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- <div>
        <img class="img-headphones" src="{{ asset('images/headphones.jpg') }}" alt="Example Image">
        <h6>headphone</h6>
    </div> -->


    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>