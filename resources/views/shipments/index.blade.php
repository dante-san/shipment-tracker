@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Shipments</h1>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('shipments.index') }}" class="mb-4">
        <div class="input-group" style="max-width: 420px;">
            <input type="text" name="search" class="form-control" placeholder="Search by tracking number…"
                value="{{ $search }}" autocomplete="off" />
            <button class="btn btn-primary" type="submit">Search</button>
            @if ($search)
                <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </div>
    </form>

    <!-- Shipment Table -->
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Tracking Number</th>
                    <th>Receiver Name</th>
                    <th>Destination City</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shipments as $key=>$shipment)
                    <tr>
                        <td>{{ $shipments->firstItem() + $key }}</td>
                        <td>
                            <a href="{{ route('shipments.show', $shipment) }}" class="text-decoration-none fw-semibold">
                                {{ $shipment->tracking_number }}
                            </a>
                        </td>
                        <td>{{ $shipment->receiver_name }}</td>
                        <td>{{ $shipment->destination_city }}</td>
                        <td>
                            @if ($shipment->status === 'Pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($shipment->status === 'In Transit')
                                <span class="badge bg-info text-dark">In Transit</span>
                            @else
                                <span class="badge bg-success">Delivered</span>
                            @endif
                        </td>
                        <td>{{ $shipment->shipment_date->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            @if ($search)
                                No shipments found matching "{{ $search }}".
                            @else
                                No shipments found.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $shipments->links('pagination::bootstrap-5') }}
    </div>
@endsection
