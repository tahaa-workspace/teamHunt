<h2>Edit Project</h2>

<form method="POST" action="/projects/{{ $project->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $project->title }}"><br><br>
    <textarea name="description">{{ $project->description }}</textarea><br><br>
    <input type="text" name="skills_required" value="{{ $project->skills_required }}"><br><br>
    <input type="number" name="max_members" value="{{ $project->max_members }}"><br><br>

    <button>Update Project</button>
</form>
