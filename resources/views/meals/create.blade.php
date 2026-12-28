
<!DOCTYPE html>
<html>
<head>
    <title>Add Meal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h2 class="mb-4">Add New Meal</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('meals.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="form-label">Meal Name</label>
        <input type="text" name="name" class="form-control mb-3"
               value="{{ old('name') }}" required>

        <label class="form-label">Description</label>
        <textarea name="description" class="form-control mb-3">{{ old('description') }}</textarea>

        <label class="form-label">Price</label>
        <input type="number" step="0.01" min="0" name="price"
               class="form-control mb-3" value="{{ old('price') }}" required>

        <label class="form-label">Category</label>
        <select name="category_id" class="form-select mb-3" required>
            <option value="">Choose Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label class="form-label">Meal Image</label>
        <input type="file" name="image" class="form-control mb-3" accept="image/jpeg,image/png">

        <button type="submit" class="btn btn-success">Save Meal</button>

        <a href="{{ route('meals.index') }}" class="btn btn-secondary">Back</a>

    </form>

</body>
</html>
