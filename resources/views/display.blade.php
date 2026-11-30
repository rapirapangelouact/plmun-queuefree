<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Reload every 5 seconds so the TV always shows the latest numbers --}}
    <meta http-equiv="refresh" content="5">
    <title>Queue Display - PLMun QueueFree</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0b3d2e; color: #fff; }
        .big-number { font-size: 5rem; font-weight: 700; line-height: 1; }
    </style>
</head>
<body>
<div class="container-fluid p-4">
    <h1 class="text-center fw-bold mb-4">PLMun QueueFree</h1>

    <div class="row g-4">
        @foreach ($services as $service)
            <div class="col-md-6">
                <div class="card text-dark h-100">
                    <div class="card-header bg-warning fs-3 fw-bold">{{ $service->name }}</div>
                    <div class="card-body">

                        <h5 class="text-muted">NOW SERVING</h5>
                        @forelse ($service->servingToday() as $ticket)
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <span class="big-number text-success">{{ $ticket->ticket_number }}</span>
                                <span class="fs-3">{{ $ticket->servedBy->window_name ?? 'Window' }}</span>
                            </div>
                        @empty
                            <p class="fs-4 text-muted">No ticket is being served.</p>
                        @endforelse

                        <h5 class="text-muted mt-4">WAITING</h5>
                        @php $waiting = $service->waitingToday(); @endphp
                        @forelse ($waiting->take(10) as $ticket)
                            <span class="badge bg-secondary fs-4 me-1 mb-1">{{ $ticket->ticket_number }}</span>
                        @empty
                            <p class="text-muted">Nobody is waiting.</p>
                        @endforelse
                        @if ($waiting->count() > 10)
                            <p class="text-muted mt-2">+ {{ $waiting->count() - 10 }} more</p>
                        @endif

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>
