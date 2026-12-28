
<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h1 class="text-center mb-4">Welcome to Our Restaurant</h1>

    <h3>Our Meals</h3>

    <div class="row">

        @foreach($meals as $meal)

            <div class="col-md-4 mb-4">

                <div class="card">

                    <div class="card-body">

                        <h5 class="card-title">{{ $meal->name }}</h5>

                        <p>{{ $meal->description }}</p>

                        <p>Price: {{ $meal->price }} EGP</p>

                        <p>Category: {{ $meal->category->name ?? 'No Category' }}</p>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</body>
</html>
