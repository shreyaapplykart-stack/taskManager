<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 50px auto; padding: 20px; }
        input, textarea, select { width: 100%; padding: 8px; margin: 8px 0 16px 0; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn-blue { background: #007bff; color: white; }
        .error { color: red; font-size: 14px; }
    </style>
</head>
<body>
    <h1>✏️ Edit Task</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Title:</label>
        <input type="text" name="title" value="{{ $task->title }}">
        @error('title') <span class="error">{{ $message }}</span> @enderror

        <label>Description:</label>
        <textarea name="description" rows="4">{{ $task->description }}</textarea>

        <label>Status:</label>
        <select name="status">
            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in-progress" {{ $task->status == 'in-progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <button type="submit" class="btn btn-blue">Update Task</button>
        <a href="{{ route('tasks.index') }}" class="btn" style="background:#6c757d; color:white;">Cancel</a>
    </form>
</body>
</html>
