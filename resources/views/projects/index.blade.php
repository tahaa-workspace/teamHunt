<!-- resources/views/projects/index.blade.php -->
@extends('layouts.app')

@section('title', 'Project List')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Project List</h2>
        <a href="{{ url('/projects/create') }}" class="btn btn-success">+ Add New Project</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Required Skills</th>
                    <th>Max Members</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($projects->count() > 0)
                    @foreach($projects as $project)
                        <tr>
                            <td><strong>{{ $project->title }}</strong></td>
                            <!-- <td>{{ Str::limit($project->description, 100) }}</td> -->
                            <td>{{ $project->description }}</td>
                            <td>{{ $project->skills_required }}</td>
                            <td class="text-center">{{ $project->max_members }}</td>
                            <td class="text-center">
                                <a href="{{ url('/projects/' . $project->id . '/edit') }}" class="btn btn-sm btn-primary">Edit</a>

                                <form action="{{ url('/projects/' . $project->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this project?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center py-4">No projects found. Create the first one!</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection