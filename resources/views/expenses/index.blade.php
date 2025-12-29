<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Expenses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <!-- Navigation Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary me-2">← Back to Dashboard</a>
            <a href="{{ route('expenses.index') }}" class="btn btn-outline-info">📋 View All Expenses</a>
        </div>
        <h2 class="mb-0">✏️ Manage Expenses</h2>
    </div>
    <h2 class="mb-4">All Expenses</h2>

    <a href="{{ route('expenses.create') }}" class="btn btn-success mb-3">+ Add New Expense</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Images</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($expenses as $expense)
            <tr>
                <td>{{ $expense->title }}</td>
                <td>{{ $expense->description }}</td>
                <td>₹{{ number_format($expense->amount, 2) }}</td>
                <td>
                    <div class="d-flex flex-wrap">
                        @foreach ($expense->images as $img)
                            <img src="{{ asset('uploads/' . $img->image_path) }}" alt="img" width="50" height="50" class="me-1 mb-1 rounded border">
                        @endforeach
                    </div>
                </td>
                <td>
                    <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <!-- Add delete option here if needed -->
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
