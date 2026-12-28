<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2>Restaurant Categories</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <input type="text" name="name" class="form-control mb-3" placeholder="Category Name">

        <button class="btn btn-primary">Add Category</button>
    </form>

    <hr>

    <h3>All Categories</h3>

    @foreach($categories as $category)
        <div class="mb-2">
            {{ $category->name }}

            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </div>
    @endforeach

</body>
</html>