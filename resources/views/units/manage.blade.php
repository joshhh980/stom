<div class="container-fluid">
    <form action="{{ route('units.store') }}" id="unit-form">
        @csrf
        <input type="hidden" name="id" value="{{ $unit->id ?? '' }}">
        <div class="form-group">
            <label for="name">Name</label>
            <input name="name" id="name" class="form-control rounded-0" value="{{ old('name', $unit->name) }}" required>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="custom-select rounded-0">
                <option value="1" @selected(old('status', $unit->status?->value ?? 1) == 1)>Active</option>
                <option value="0" @selected(old('status', $unit->status?->value ?? 1) == 0)>Inactive</option>
            </select>
        </div>
    </form>
</div>
<script>
$(function () {
    $('#unit-form').on('submit', function (event) {
        event.preventDefault();
        const form = this;
        $('.err-msg').remove();
        start_loader();
        $.ajax({
            url: form.action,
            method: 'POST',
            data: new FormData(form),
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') location.reload();
            },
            error: function (xhr) {
                end_loader();
                const errors = xhr.responseJSON?.errors || {};
                Object.values(errors).flat().forEach(function (message) {
                    $('<div class="alert alert-danger err-msg"></div>').text(message).prependTo(form);
                });
                if (!Object.keys(errors).length) alert_toast('An error occurred.', 'error');
            }
        });
    });
});
</script>
