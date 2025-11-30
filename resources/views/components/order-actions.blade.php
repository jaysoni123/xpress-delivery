<div class="btn-group">
    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Actions
    </button>
    <div class="dropdown-menu">
        <a class="dropdown-item view-order-details" href="javascript:void(0)" data-id="{{ $order->id }}">
            <i class="uil uil-eye"></i> View Details
        </a>
        @if($order->status == 'pending' || $order->status == 'pending_payment')
        <a class="dropdown-item approve-order" href="javascript:void(0)" data-id="{{ $order->id }}">
            <i class="uil uil-check-circle"></i> Approve
        </a>
        <a class="dropdown-item reject-order" href="javascript:void(0)" data-id="{{ $order->id }}">
            <i class="uil uil-times-circle"></i> Reject
        </a>
        @endif
        @if($order->status == 'approved')
        <a class="dropdown-item mark-in-transit" href="javascript:void(0)" data-id="{{ $order->id }}">
            <i class="uil uil-truck"></i> Mark In Transit
        </a>
        @endif
        @if($order->status == 'in_transit')
        <a class="dropdown-item mark-delivered" href="javascript:void(0)" data-id="{{ $order->id }}">
            <i class="uil uil-check-square"></i> Mark Delivered
        </a>
        @endif
    </div>
</div>