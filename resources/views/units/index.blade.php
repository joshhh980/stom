@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-0">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
    @endif
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">List of Units</h3>
            <div class="card-tools">
                <a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-primary">
                    <span class="fas fa-plus"></span> Add New
                </a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped" id="unit-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($units as $unit)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $unit->name }}</td>
                        <td class="text-center">
                            @if($unit->isActive())
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">Action</button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item view_data" href="javascript:void(0)" data-id="{{ $unit->id }}"><span class="fa fa-eye text-dark"></span> View</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item edit_data" href="javascript:void(0)" data-id="{{ $unit->id }}"><span class="fa fa-edit text-primary"></span> Edit</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="{{ $unit->id }}"><span class="fa fa-trash text-danger"></span> Delete</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(function () {
    $('#unit-table').dataTable();
    $('#create_new').on('click', function () {
        uni_modal("<i class='fa fa-plus'></i> Add New Unit", "{{ route('units.create') }}", "");
    });
    $(document).on('click', '.view_data', function () {
        uni_modal("<i class='fa fa-ruler'></i> Unit Details", "/units/" + $(this).data('id'), "");
    });
    $(document).on('click', '.edit_data', function () {
        uni_modal("<i class='fa fa-edit'></i> Edit Unit", "/units/" + $(this).data('id') + "/edit", "");
    });
    $(document).on('click', '.delete_data', function () {
        _conf("Are you sure to delete this unit permanently?", "delete_unit", [$(this).data('id')]);
    });
});
function delete_unit(id) {
    start_loader();
    $.ajax({
        url: "/units/" + id,
        method: "POST",
        data: {_method: "DELETE", _token: "{{ csrf_token() }}"},
        dataType: "json",
        success: function (resp) {
            if (resp.status === 'success') location.reload();
            else alert_toast(resp.message || 'Unable to delete unit.', 'error');
        },
        error: function (xhr) {
            alert_toast(xhr.responseJSON?.message || 'Unable to delete unit.', 'error');
        },
        complete: function () { end_loader(); }
    });
}
</script>
@endpush
