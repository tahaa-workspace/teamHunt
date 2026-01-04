<h2>Add New Project</h2>

<form method="POST" action="/projects">
    @csrf
    <input type="text" name="title" placeholder="Project Title"><br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>
    <input type="text" name="skills_required" placeholder="Required Skills"><br><br>
    <input type="number" name="max_members" placeholder="Max Members"><br><br>
    <button>Add Project</button>
</form>
