@props(['resource', 'record'])

<div class="table-actions">
    <a href="{{ route($resource.'.show', $record) }}" class="btn btn-secondary btn-small">View</a>
    <a href="{{ route($resource.'.edit', $record) }}" class="btn btn-secondary btn-small">Edit</a>
    <x-delete-form :action="route($resource.'.destroy', $record)" />
</div>
