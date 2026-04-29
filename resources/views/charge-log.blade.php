@extends('layouts.app')

@section('breadcrumb')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Charge Log List</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Charge Log</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <style>
        #chargeLogTableId {
            border-collapse: collapse !important;
            border: 1px solid #dee2e6 !important;
        }
        #chargeLogTableId th, #chargeLogTableId td {
            border: 1px solid #dee2e6 !important;
            padding: 12px 8px;
        }
        /* Date input field-এ ক্যালেন্ডার আইকন সব সময় দেখানোর জন্য */
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(0.5); /* আইকনটি হালকা ধূসর দেখাবে */
        }
    </style>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label class="form-label font-weight-bold">From Date</label>
                                <input type="date" id="start_date" class="form-control" placeholder="dd-mm-yyyy">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label font-weight-bold">To Date</label>
                                <input type="date" id="end_date" class="form-control" placeholder="dd-mm-yyyy">
                            </div>
                            <div class="col-md-4">
                                <button id="filterBtn" class="btn btn-primary px-4">
                                    <i class="fas fa-search mr-1"></i> Filter
                                </button>
                                <button id="resetBtn" class="btn btn-outline-danger px-4 ml-1">
                                    <i class="fas fa-sync mr-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title"><i class="fas fa-list mr-2"></i> Charge Log Details</h3>
                    </div>
                    <div class="card-body p-2 mt-3">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0" id="chargeLogTableId">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-center" width="5%">SL</th>
                                        <th>Msisdn</th>
                                        <th>Keyword</th>
                                        <th class="text-center">Amount</th>
                                        <th class="text-center">Charge Date</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function() {
            let table = $('#chargeLogTableId').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: "{{ route('charge-log.index') }}",
                    data: function (d) {
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                    }
                },
                columns: [
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { data: 'msisdn', name: 'msisdn' },
                    { data: 'keyword', name: 'keyword' },
                    {
                        data: 'amount',
                        name: 'amount',
                        render: function(data) {
                            return `<strong>${data}</strong>`;
                        }
                    },
                    {
                        data: 'charge_date',
                        name: 'charge_date',
                        render: function(data) {
                            if (!data) return "N/A";
                            const date = new Date(data);
                            return date.toLocaleDateString('en-GB', {
                                day: '2-digit', month: 'short', year: 'numeric'
                            });
                        }
                    }
                ],
                columnDefs: [{ className: "text-center", targets: [0, 3, 4] }]
            });

            // Filter
            $('#filterBtn').on('click', function() {
                table.draw();
            });

            // Reset
            $('#resetBtn').on('click', function() {
                $('#start_date').val('');
                $('#end_date').val('');
                table.draw();
            });
        });
    </script>
@endpush