<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1>Edit Teacher</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('teacher.update', $teacher) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option value="Male" {{ old('gender', $teacher->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $teacher->gender) == 'Female' ? 'selected' : '' }}>Female
                    </option>
                    <option value="Other" {{ old('gender', $teacher->gender) == 'Other' ? 'selected' : '' }}>Other
                    </option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Subject</label>
                <select name="subject" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option value="Khmer" {{ old('subject', $teacher->subject) == 'Khmer' ? 'selected' : '' }}>Khmer
                    </option>
                    <option value="English" {{ old('subject', $teacher->subject) == 'English' ? 'selected' : '' }}>English
                    </option>
                    <option value="IT" {{ old('subject', $teacher->subject) == 'IT' ? 'selected' : '' }}>IT</option>
                    <option value="Other" {{ old('subject', $teacher->subject) == 'Other' ? 'selected' : '' }}>Other
                    </option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
                @if($teacher->image)
                    <img src="{{ asset('images/teacher/' . $teacher->image) }}" alt="{{ $teacher->name }}" width="100" class="mt-2">
                @endif
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('teacher.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</body>

</html>