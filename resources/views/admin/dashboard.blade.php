<form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Title</label>
    <input type="text" name="title" required>

    <label>Description</label>
    <textarea name="description" required></textarea>

    <label>Image</label>
    <input type="file" name="image">

    <button type="submit">Add Project</button>
</form>
