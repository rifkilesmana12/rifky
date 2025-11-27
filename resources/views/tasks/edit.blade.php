<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #fff;
            width: 380px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card h1 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
            font-size: 22px;
        }

        label {
            font-size: 14px;
            color: #444;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        textarea {
            height: 100px;
            resize: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .cancel {
            margin-top: 10px;
            display: block;
            text-align: center;
            color: #555;
            text-decoration: none;
            font-size: 15px;
        }

        .cancel:hover {
            color: #000;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Edit Tugas</h1>

        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Judul:</label>
            <input type="text" name="title" value="{{ $task->title }}" required>

            <label>Keterangan:</label>
            <textarea name="description" required>{{ $task->description }}</textarea>

            <button type="submit">Update</button>
        </form>

        <a href="{{ route('home') }}" class="cancel">Cancel</a>
    </div>

</body>
</html>
