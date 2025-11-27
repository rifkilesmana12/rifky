<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create List</title>

    <style>
        /* Full Layout */
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Card */
        .card {
            background: #fff;
            width: 350px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 22px;
            text-align: center;
        }

        /* Input */
        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        /* Save Button */
        button {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.25s;
        }

        button:hover {
            background: #218838;
        }

        /* Cancel button */
        .cancel {
            margin-top: 15px;
            display: block;
            text-align: center;
            color: #555;
            font-size: 15px;
            text-decoration: none;
        }

        .cancel:hover {
            color: #000;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Create List</h2>

        <form action="{{ route('lists.store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="List Name" required>

            <button type="submit">Save</button>
        </form>

        <a href="{{ route('home') }}" class="cancel">Cancel</a>
    </div>

</body>
</html>
