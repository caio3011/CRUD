<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Park - List of Foods</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f8f8; }
        h1 { color: #333; } 
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #444; color: white; }
        a, button { margin: 2px; padding: 6px 12px; text-decoration: none; border: none; border-radius: 4px; }
        a { background: #3498db; color: white; }
        button { background: #e74c3c; color: white; cursor: pointer; }
    </style>
</head>
<body>
    <h1> Food Park - List of Food</h1>

    <a href="{{ route('food.create') }}">➕ Add New Food</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        @foreach ($foods as $food)
        <tr>
            <td>{{ $food->id }}</td>
            <td>{{ $food->name }}</td>
            <td>{{ $food->description }}</td>
            <td>$ {{ number_format($food->price, 2, '.', ',') }}</td>
            <td>
                <a href="{{ route('food.edit', $food->id) }}">✏️ Edit</a>
                <form action="{{ route('food.destroy', $food->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
