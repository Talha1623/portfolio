<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Project</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1f2937, #0f172a);
            font-family: 'Inter', sans-serif;
            color: #fff;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(14px);
            border-radius: 18px;
            padding: 40px;
            width: 100%;
            max-width: 650px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            animation: floatUp 0.6s ease-out;
        }

        @keyframes floatUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 25px;
            font-size: 1.8rem;
        }

        .form-label {
            font-weight: 500;
            display: block;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.12);
            border: none;
            border-radius: 10px;
            padding: 12px 15px;
            color: #fff;
            width: 100%;
            margin-bottom: 18px;
            font-size: 0.95rem;
            transition: background 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.22);
            outline: none;
        }

        textarea {
            resize: none;
        }

        .btn-primary {
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #4f46e5, #2563eb);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(99, 102, 241, 0.5);
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Create New Project</h1>
    <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>

        <label class="form-label">Category</label>
        <select name="category" class="form-select" required>
            <option value="web">Web</option>
            <option value="graphic">Graphic</option>
            <option value="print">Print</option>
        </select>

        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>

        <label class="form-label">Project Image</label>
        <input type="file" name="image" class="form-control">

        <label class="form-label">Badge</label>
        <input type="text" name="badge" class="form-control" placeholder="e.g., Featured, New">

        <label class="form-label">Project Link</label>
        <input type="url" name="link" class="form-control" placeholder="https://example.com">

        <label class="form-label">Tags (comma separated)</label>
        <input type="text" name="tags" class="form-control" placeholder="HTML, CSS, Laravel">

        <button type="submit" class="btn-primary">Save Project</button>
    </form>
</div>

</body>
</html>
