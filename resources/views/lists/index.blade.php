<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do App</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
        }

        .navbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h2 {
            margin: 0;
            color: #6a11cb;
            font-size: 22px;
        }

        .content {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .title {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            background: #6a11cb;
            text-decoration: none;
        }

        .stats {
            display: flex;
            gap: 20px;
            margin-top: 25px;
        }

        .stat-box {
            flex: 1;
            padding: 20px;
            border-radius: 12px;
            color: white;
            font-size: 18px;
        }

        .purple { background: linear-gradient(135deg, #6a11cb, #9c44ff); }
        .green { background: linear-gradient(135deg, #00b09b, #96c93d); }
        .orange { background: linear-gradient(135deg, #ff8c00, #ffaf40); }

        .list-card {
            background: #f7f7f7;
            padding: 20px;
            border-radius: 12px;
            margin-top: 25px;
        }

        .task {
            margin-left: 15px;
            padding: 10px 15px;
            background: white;
            border-radius: 8px;
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
        }

        .task-right {
            display: flex;
            gap: 10px;
        }

        .btn-small {
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            border: none;
        }

        .btn-edit { background: #f0ad4e; }
        .btn-delete { background: #d9534f; }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>📘 To-Do App</h2>

        <div>
            <a href="{{ route('lists.index') }}" class="btn">My Lists</a>
            <a href="{{ route('tasks.index') }}" class="btn">All Tasks</a>
        </div>
    </div>

    <div class="content">
        <div class="title">
            <h1>My To-Do Lists</h1>
            <a href="{{ route('lists.create') }}" class="btn">+ Add New List</a>
        </div>

        <!-- Statistik -->
        <div class="stats">
            <div class="stat-box purple">
                <strong>{{ $lists->count() }}</strong><br> Total Lists
            </div>

            <div class="stat-box green">
                <strong>{{ $completedTasks }}</strong><br> Completed Tasks
            </div>

            <div class="stat-box orange">
                <strong>{{ $pendingTasks }}</strong><br> Pending Tasks
            </div>
        </div>

        <!-- Semua List -->
       <!-- List Card -->
@foreach($lists as $list)
    <div class="list-card">
        <div class="list-header">
            <h3>{{ $list->name }}</h3>

            <!-- Satu tombol Delete untuk hapus list + semua tasks -->
            <form action="{{ route('lists.destroy', $list->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-delete" 
                        onclick="return confirm('Hapus list ini beserta semua task nya?')">
                    Delete List + Tasks
                </button>
            </form>
        </div>

        <!-- Tasks List -->
        @foreach($list->tasks as $task)
            <div class="task">
                <div>
                    <strong>{{ $task->title }}</strong><br>
                    <small>{{ $task->description }}</small>
                </div>

                <div class="task-right">
                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn-small btn-edit">Edit</a>

                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn-small btn-delete">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach

    </div>
@endforeach


    </div>

</body>
</html>
