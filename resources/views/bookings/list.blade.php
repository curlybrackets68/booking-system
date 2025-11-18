{{-- @extends('layouts.app')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
@endsection
@section('content')
    
@endsection

@section('script')
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script>
        $(document).ready(function() {
            $('#bookingTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50],
                "ordering": true
            });
        });
    </script>
@endsection --}}
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-4">
        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Booking List</h4>

                {{-- <button class="btn btn-primary btn-sm px-4" data-bs-toggle="modal" data-bs-target="#addBookingModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Booking
                </button> --}}
                <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-sm px-4" target="_blank">Add
                    Booking</a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th style="width: 60px;">Sr No</th>
                                <th>User Name</th>
                                <th>Customer Name</th>
                                <th>Customer Email</th>
                                <th>Booking Date</th>
                                <th>Booking Type</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php $srNo = 1; @endphp

                            @foreach ($booking as $bookings)
                                <tr>
                                    <td class="text-center">{{ $srNo++ }}</td>
                                    <td>{{ $bookings->user->name ?? '' }} {{ $bookings->user->last_name ?? '' }}
                                    </td>
                                    <td>{{ $bookings->customer_name }}</td>
                                    <td>{{ $bookings->customer_email }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bookings->booking_date)->format('d-m-Y') }}</td>
                                    <td class="text-capitalize">{{ str_replace('_', ' ', $bookings->booking_type) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#bookingTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50],
                "ordering": true
            });
        });
    </script>
</body>

</html>
