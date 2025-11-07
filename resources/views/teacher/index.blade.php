<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Teacher</h1>
            <a href="{{ route('teacher.create') }}" class="btn btn-primary">Create Student</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($teacher->count())
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Subjects</th>
                        <th>Phone</th>
                        <th>Create_Date</th>
                        <th>Update_Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teacher as $teacherItem)
                        <tr>
                            <td> <img src="{{asset('images/teacher/' . $teacherItem->image)}}" alt="{{ $teacherItem->name }}" width="60"></td>
                            <td>{{ $teacherItem->name }}</td>
                            <td>{{ $teacherItem->gender }}</td>
                            <td>{{ $teacherItem->subject }}</td>
                            <td>{{ $teacherItem->phone }}</td>
                            <td>{{ $teacherItem->created_at }}</td>
                            <td>{{ $teacherItem->updated_at }}</td>
                            <td>
                                <a href="{{ route('teacher.show', $teacherItem) }}" class="btn btn-sm btn-info">Show</a>
                                <a href="{{ route('teacher.edit', $teacherItem) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('teacher.destroy', $teacherItem) }}" method="POST"
                                    style="display:inline-block" onsubmit="return confirm('Delete this teacher?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $teacher->links() }}
        @else
            <div class="alert alert-secondary">No teacher found.</div>
        @endif

        <a href="{{ url('/') }}" class="btn btn-link mt-3">Back to welcome</a>
    </div>
</body>

</html>