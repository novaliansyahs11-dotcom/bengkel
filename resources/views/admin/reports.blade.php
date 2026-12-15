@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <h3 class="fw-bold mb-4">Laporan &amp; Grafik</h3>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card card-stat p-3">
                <canvas id="b"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-stat p-3">
                <canvas id="r"></canvas>
            </div>
        </div>
    </div>

    <div class="card card-stat">
        <div class="table-wrap p-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Motor</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $h)
                        <tr>
                            <td>{{ $h->created_at->format('d/m/Y') }}</td>
                            <td>{{ $h->booking->customer->user->name }}</td>
                            <td>{{ $h->motorcycle->plate_number }}</td>
                            <td>Rp {{ number_format($h->total_cost, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $rows->links() }}
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const l = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        new Chart(document.getElementById('b'), {
            type: 'bar',
            data: {
                labels: l,
                datasets: [{
                    label: 'Booking',
                    data: {!! json_encode(array_values($monthly->toArray())) !!},
                    backgroundColor: '#cc0c16'
                }]
            }
        });
        new Chart(document.getElementById('r'), {
            type: 'line',
            data: {
                labels: l,
                datasets: [{
                    label: 'Pendapatan',
                    data: {!! json_encode(array_values($revenue->toArray())) !!},
                    borderColor: '#cc0c16'
                }]
            }
        });
    </script>
@endsection
