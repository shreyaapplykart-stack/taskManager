<!DOCTYPE html>
<html>
<head>
    <title>Add New Task</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 50px auto; padding: 20px; }
        input, textarea, select { width: 100%; padding: 8px; margin: 8px 0 16px 0; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn-green { background: #28a745; color: white; }
        .error { color: red; font-size: 14px; }
    </style>
</head>
<body>
    <h1>➕ Add New Task</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <label>Title:</label>
        <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter task title">
        @error('title') <span class="error">{{ $message }}</span> @enderror

        <label>Description:</label>
        <textarea name="description" rows="4" placeholder="Enter description">{{ old('description') }}</textarea>

        <label>Status:</label>
        <select name="status">
            <option value="pending">Pending</option>
            <option value="in-progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>

        <button type="submit" class="btn btn-green">Save Task</button>
        <a href="{{ route('tasks.index') }}" class="btn" style="background:#6c757d; color:white;">Cancel</a>
    </form>
</body>
</html>
