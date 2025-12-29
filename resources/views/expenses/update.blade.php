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
            transition: background-color 0.2s ease-in-out;
        }
        .drop-zone.dragover {
            background-color: #e9f5ff;
        }
        .preview-img {
            height: 80px;
            margin-right: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            padding: 4px;
            border-radius: 5px;
            object-fit: cover;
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
        <h2 class="mb-0">✏️ Update Expenses</h2>
    </div>

    <!-- Edit Form -->
    <form action="{{ route('expenses.update', $expense->id) }}" method="POST" enctype="multipart/form-data" class="bg-light p-4 rounded shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $expense->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $expense->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Amount (₹)</label>
            <input type="number" name="amount" step="0.01" class="form-control" value="{{ $expense->amount }}" required>
        </div>

        <!-- Existing Images -->
        @if($expense->images->count())
        <div class="mb-4">
            <label class="form-label fw-semibold">Existing Images</label>
            <div class="d-flex flex-wrap">
                @foreach ($expense->images as $img)
                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="expense-img" class="preview-img">
                @endforeach
            </div>
        </div>
        @endif

        <!-- New Image Upload -->
        <div class="mb-4">
            <label class="form-label fw-semibold">Upload New Images</label>
            <div class="drop-zone" id="dropZone">📁 Drag & Drop or Click to Upload</div>
            <input type="file" name="images[]" id="imageInput" hidden multiple accept="image/*">
            <div id="imagePreview" class="d-flex flex-wrap mt-2"></div>
        </div>

        <button type="submit" class="btn btn-primary w-100">💾 Update Expense</button>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript for Drag & Drop Preview -->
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
        imageInput.files = e.dataTransfer.files; // So they are submitted too
        handleFiles(files);
    });

    imageInput.addEventListener('change', () => {
        handleFiles(Array.from(imageInput.files));
    });

    function handleFiles(files) {
        preview.innerHTML = ''; // Clear old previews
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
