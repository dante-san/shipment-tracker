@extends('layout')

@section('content')
    <!-- Back link -->
    <a href="{{ route('shipments.index') }}" class="btn btn-sm btn-outline-secondary mb-4">
        ← Back to Shipments
    </a>

    <div class="row">

        <!-- Left column: Shipment Info Cards -->
        <div class="col-lg-7">

            <!-- Header Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="card-title mb-1">{{ $shipment->tracking_number }}</h4>
                            <p class="text-muted mb-0">Shipment Date: {{ $shipment->shipment_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            @if ($shipment->status === 'Pending')
                                <span class="badge bg-warning text-dark fs-6">Pending</span>
                            @elseif($shipment->status === 'In Transit')
                                <span class="badge bg-info text-dark fs-6">In Transit</span>
                            @else
                                <span class="badge bg-success fs-6">Delivered</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sender & Receiver -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h6 class="card-subtitle text-muted mb-2 text-uppercase">📤 Sender</h6>
                            <p class="mb-1"><strong>{{ $shipment->sender_name }}</strong></p>
                            <p class="text-muted mb-0">{{ $shipment->sender_address }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h6 class="card-subtitle text-muted mb-2 text-uppercase">📥 Receiver</h6>
                            <p class="mb-1"><strong>{{ $shipment->receiver_name }}</strong></p>
                            <p class="text-muted mb-0">{{ $shipment->receiver_address }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right column: Status Timeline -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-4">📋 Status Timeline</h5>

                    <div class="timeline">
                        @foreach ($shipment->statusLogs as $log)
                            <div class="timeline-item {{ $loop->last ? 'active' : '' }}">

                                <!-- Dot + vertical line -->
                                <div class="timeline-dot">
                                    @if ($log->status === 'Pending')
                                        <div class="dot bg-warning"></div>
                                    @elseif($log->status === 'In Transit')
                                        <div class="dot bg-info"></div>
                                    @else
                                        <div class="dot bg-success"></div>
                                    @endif

                                    @if (!$loop->last)
                                        <div class="line"></div>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong>
                                            @if ($log->status === 'Pending')
                                                <span class="text-warning">Pending</span>
                                            @elseif($log->status === 'In Transit')
                                                <span class="text-info">In Transit</span>
                                            @else
                                                <span class="text-success">Delivered</span>
                                            @endif
                                        </strong>
                                        <small class="text-muted">{{ $log->created_at->format('d M Y, H:i') }}</small>
                                    </div>
                                    <p class="text-muted mb-0 small mt-1">📍 {{ $log->location }}</p>
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
