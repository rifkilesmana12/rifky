<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task</title>

    <style>
        /* Layout Center */
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Card Container */
        .card {
            background: #fff;
            width: 350px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 22px;
            text-align: center;
        }

        /* Input */
        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        textarea {
            height: 100px;
            resize: none;
        }

        /* Tombol Save */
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

        /* Tombol Cancel */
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
        <h2>Create Task</h2>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="hidden" name="list_id" value="{{ $list_id }}">

            <input type="text" name="title" placeholder="Task Title" required>
            <textarea name="description" placeholder="Description"></textarea>

            <button type="submit">Save</button>
        </form>

        <a href="{{ route('home') }}" class="cancel">Cancel</a>
    </div>

</body>
</html>
