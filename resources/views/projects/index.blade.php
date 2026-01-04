<h2>Team Hunt – Project List</h2>

<a href="/projects/create">Add New Project</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Skills</th>
        <th>Members</th>
        <th>Actions</th>
    </tr>

    @foreach($projects as $project)
    <tr>
        <td>{{ $project->title }}</td>
        <td>{{ $project->description }}</td>
        <td>{{ $project->skills_required }}</td>
        <td>{{ $project->max_members }}</td>
        <td>
            <a href="/projects/{{ $project->id }}/edit">Edit</a>
            <form action="/projects/{{ $project->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button>Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
