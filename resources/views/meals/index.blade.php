
<!DOCTYPE html>
<html>
<head>
    <title>Meals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h2>Restaurant Meals</h2>

    <a href="{{ route('meals.create') }}" class="btn btn-primary mb-3">
        Add New Meal
    </a>

    <table class="table table-bordered">
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Category</th>
            <th>Action</th>
        </tr>

        @foreach($meals as $meal)
        <tr>
            <td>
                @if($meal->image)
                    <img src="{{ asset('storage/' . $meal->image) }}"
                         width="100" height="80"
                         style="object-fit: cover;">
                @else
                    No Image
                @endif
            </td>

            <td>{{ $meal->name }}</td>
            <td>{{ $meal->description }}</td>
            <td>{{ $meal->price }}</td>
            <td>{{ $meal->category->name ?? 'No Category' }}</td>

            <td>
                <a href="{{ route('meals.edit', $meal->id) }}"
                   class="btn btn-warning btn-sm mb-1">
                    Edit
                </a>

                <form action="{{ route('meals.destroy', $meal->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</body>
</html>
