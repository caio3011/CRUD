<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Food</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f8f8; }
        form { background: white; padding: 20px; border-radius: 5px; max-width: 400px; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px; background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Food</h1>

    <form action="{{ route('food.update', $food->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Name:</label>
        <input type="text" name="name" value="{{ $food->name }}" required>

        <label for="description">Description:</label>
        <textarea name="description" required>{{ $food->description }}</textarea>

        <label for="price">Price:</label>
        <input type="number" step="0.01" name="price" value="{{ $food->price }}" required>

        <button type="submit">Update</button>
    </form>

    <a href="{{ route('food.index') }}">⬅ Back to list</a>
</body>
</html>
