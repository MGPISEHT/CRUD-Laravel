<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Student</h1>
            <a href="{{ route('student.create') }}" class="btn btn-primary">Create Student</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($student->count())
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Images</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Create_Date</th>
                        <th>Update_Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($student as $studentItem)
                        <tr>
                            <td>
                                <img src="{{ asset('images/student/'.$studentItem->image) }}" alt="{{ $studentItem->name }}" width="50">
                            </td>
                            <td>{{ $studentItem->name }}</td>
                            <td>{{ $studentItem->gender }}</td>
                            <td>{{ $studentItem->phone }}</td>
                            <td>{{ $studentItem->created_at }}</td>
                            <td>{{ $studentItem->updated_at }}</td>
                            <td>
                                <a href="{{ route('student.show', $studentItem) }}" class="btn btn-sm btn-info">Show</a>
                                <a href="{{ route('student.edit', $studentItem) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('student.destroy', $studentItem) }}" method="POST"
                                    style="display:inline-block" onsubmit="return confirm('Delete this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $student->links() }}
        @else
            <div class="alert alert-secondary">No student found.</div>
        @endif

        <a href="{{ url('/') }}" class="btn btn-link mt-3">Back to welcome</a>
    </div>
</body>

</html>