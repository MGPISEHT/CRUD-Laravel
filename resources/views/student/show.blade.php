<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1>Student Details</h1>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $student->name }}</h5>
                <p class="card-text"><strong>Gender:</strong> {{ $student->gender }}</p>
                <p class="card-text"><strong>Phone:</strong> {{ $student->phone }}</p>
                <p class="card-text"><strong>Create Date:</strong> {{ $student->created_at }}</p>
                <p class="card-text"><strong>Update Date:</strong> {{ $student->updated_at }}</p>
                <p class="card-text"><strong>Image:</strong> <img src="{{ asset('images/student/'.$student->image) }}" alt="{{ $student->name }}" width="100"></p>
                <p class="card-text"><small class="text-muted">ID: {{ $student->id }}</small></p>
            </div>
        </div>

        <a href="{{ route('student.index') }}" class="btn btn-link mt-3">Back to list</a>
    </div>
</body>

</html>