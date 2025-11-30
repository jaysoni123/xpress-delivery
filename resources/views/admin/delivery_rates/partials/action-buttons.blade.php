<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-info" 
            data-bs-toggle="modal" data-bs-target="#deliveryRateModal"
            data-mode="view" data-id="{{ $row->id }}">
        View
    </button>

    <button type="button" class="btn btn-sm btn-warning"
            data-bs-toggle="modal" data-bs-target="#deliveryRateModal"
            data-mode="edit" data-id="{{ $row->id }}">
        Edit
    </button>

    <button type="button" class="btn btn-sm btn-danger" 
            onclick="deleteRate({{ $row->id }})">
        Delete
    </button>
</div>