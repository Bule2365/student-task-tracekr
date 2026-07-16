<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">Edit Tugas</div>
                    <div class="card-body">
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                            @csrf @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Judul Tugas</label>
                                <input type="text" name="title" value="{{ $task->title }}" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mata Kuliah</label>
                                <input type="text" name="subject" value="{{ $task->subject }}" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deadline</label>
                                <input type="date" name="deadline" value="{{ $task->deadline }}" class="form-control"
                                    required>
                            </div>

                            <button type="submit" class="btn btn-warning w-100">Update Tugas</button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
