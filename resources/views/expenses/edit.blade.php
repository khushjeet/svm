<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Expense</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .drop-zone {
            border: 2px dashed #0d6efd;
            border-radius: 6px;
            padding: 30px;
            text-align: center;
            color: #6c757d;
            cursor: pointer;
        }
        .drop-zone.dragover {
            background-color: #e9f5ff;
        }
        .preview-img {
            height: 80px;
            margin-right: 10px;
            margin-top: 10px;
            border: 1px solid #ccc;
            padding: 4px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

       <!-- Navigation Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary me-2">← Back to Dashboard</a>
            <a href="{{ route('expenses.index') }}" class="btn btn-outline-info">📋 View All Expenses</a>
        </div>
        <h2 class="mb-0">✏️ Edit Expense</h2>
    </div>

    <form action="{{ route('expenses.update', $expense->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $expense->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $expense->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="number" name="amount" class="form-control" step="0.01" value="{{ $expense->amount }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Existing Images</label>
            <div class="d-flex flex-wrap">
                @foreach ($expense->images as $img)
                    <img src="{{ asset('storage/' . $img->image_path) }}" class="preview-img">
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload New Images</label>
            <div class="drop-zone" id="dropZone">Drag & Drop or Click to Upload</div>
            <input type="file" name="images[]" id="imageInput" hidden multiple accept="image/*">
            <div id="imagePreview" class="d-flex flex-wrap mt-2"></div>
        </div>

        <button type="submit" class="btn btn-primary">Update Expense</button>
    </form>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const imageInput = document.getElementById('imageInput');
    const preview = document.getElementById('imagePreview');

    dropZone.addEventListener('click', () => imageInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');

        const files = Array.from(e.dataTransfer.files);
        handleFiles(files);
    });

    imageInput.addEventListener('change', () => {
        handleFiles(Array.from(imageInput.files));
    });

    function handleFiles(files) {
        preview.innerHTML = ''; // clear existing previews
        files.forEach(file => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'preview-img';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
</script>

</body>
</html>
