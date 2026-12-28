
<!DOCTYPE html>
<html>
<head>
    <title>Edit Meal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h2>Edit Meal</h2>

    <form action="{{ route('meals.update', $meal->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label class="form-label">Meal Name</label>
        <input type="text" name="name" class="form-control mb-3" value="{{ $meal->name }}" required>

        <label class="form-label">Description</label>
        <textarea name="description" class="form-control mb-3">{{ $meal->description }}</textarea>

        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control mb-3" value="{{ $meal->price }}" required>

        <label class="form-label">Category</label>
        <select name="category_id" class="form-control mb-3" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $meal->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label class="form-label">Meal Image</label>
        <input type="file" name="image" class="form-control mb-3" accept="image/*">

        @if($meal->image)
            <img src="{{ asset('storage/' . $meal->image) }}" width="120" class="mb-3">
        @endif

        <button class="btn btn-success">Update Meal</button>

        <a href="{{ route('meals.index') }}" class="btn btn-secondary">Back</a>
    </form>

</body>
</html>
