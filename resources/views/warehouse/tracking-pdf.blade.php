<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <title>Export Tracking Label (Y)</title>
</head>

<body>
    @php
    $total_netto = 0;
@endphp
    @foreach ($tracking_status as $key => $ts)
        @php
            $total_netto += $ts->sack_weight;

        @endphp
    @endforeach
    <div class="container col-lg-12">
        <div class="col-lg-12 py-3 text-center font-bold">
            <h2>Laporan Tracking Label (Y)</h3>
        </div>
        <div class="col-lg-12 py-3 row">
            <div class="col-lg-6">
                <div class="card w-100">
                    <div class="card-body">
                        <h3 class="card-title">{{ count($tracking_status) }} Label</h3>
                        <h6 class="card-subtitle mb-2 text-muted">Total Data Tracking <b>{{ $track }}</b></h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card w-100">
                    <div class="card-body">
                        <h3 class="card-title">{{ isset($total_netto) ? $total_netto : 0 }} Kg</h3>
                        <h6 class="card-subtitle mb-2 text-muted">Total Netto (Kg)</h6>
                    </div>
                </div>
            </div>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Pallet</th>
                    <th>Label</th>
                    <th>Netto (Kg)</th>
                    <th>Status Tracking</th>
                    <th>Status Karung</th>
                    <th>Last Updated</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tracking_status as $key => $ts)
                    <tr>
                        <td><span class="badge badge-dim bg-transparent p-1"><em
                                    class="icon ni ni-layer mr-1"></em>{{ $ts->pallet_code }}</span>
                        </td>
                        <td>{{ isset($ts->label_sample) ? $ts->label_sample : 'Tidak Ada Label' }}
                        </td>
                        <td>{{ $ts->sack_weight }} Kg</td>
                        <td>
                            @if ($ts->track_status == 'Sample QC')
                                <span class="text-warning">{{ $ts->track_status }}</span>
                            @elseif ($ts->track_status == 'Metal Detector')
                                <span class="text-secondary">{{ $ts->track_status }}</span>
                            @elseif ($ts->track_status == 'Rapid Test')
                                <span class="text-danger">{{ $ts->track_status }}</span>
                            @elseif ($ts->track_status == 'Racking')
                                <span class="text-info">{{ $ts->track_status }}</span>
                            @elseif ($ts->track_status == 'OKKPD')
                                <span class="text-success">{{ $ts->track_status }}</span>
                            @elseif ($ts->track_status == 'Shipment')
                                <span class="text-primary">{{ $ts->track_status }}</span>
                            @elseif ($ts->track_status == 'Ready to Shipment')
                                <span class="text-dark">{{ $ts->track_status }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($ts->status_sack == 0)
                                <span class="text-danger">Tidak
                                    Lolos</span>
                            @elseif ($ts->status_sack == 1)
                                <span class="text-success">Lolos</span>
                            @elseif ($ts->status_sack == 10)
                                <span class="text-secondary">Belum
                                    Diproses</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ date('d M Y H:i:s', strtotime($ts->updated_at)) }} WIB</td>


                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
    {{-- <h1>{{ $total_netto }}</h1> --}}

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous">
    </script>
    -->
    <script>
        $(document).ready(function() {
            // Function to reload the page and trigger the print action
            function reloadAndPrint() {
                window.print();
            }

            // Call the reloadAndPrint function when the document is ready
            reloadAndPrint();
        });
    </script>
</body>

</html>
