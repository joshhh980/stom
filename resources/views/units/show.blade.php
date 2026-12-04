<div class="container-fluid">
    <dl class="row mb-0">
        <dt class="col-md-4">Name</dt>
        <dd class="col-md-8">{{ $unit->name }}</dd>
        <dt class="col-md-4">Status</dt>
        <dd class="col-md-8">
            @if($unit->isActive())
                <span class="badge badge-success">Active</span>
            @else
                <span class="badge badge-danger">Inactive</span>
            @endif
        </dd>
    </dl>
</div>
