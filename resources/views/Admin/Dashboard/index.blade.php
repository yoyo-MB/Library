@extends('layouts.admin')

@section('title','Dashboard')

@section('content')
<h3 class="mb-4">Dashboard</h3>

<!-- STAT CARDS -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h6>Classifications</h6>
                <h3>{{ $classification }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h6>Categories</h6>
                <h3>{{ $category }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h6>Types</h6>
                <h3>{{ $type }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-dark">
            <div class="card-body">
                <h6>Books</h6>
                <h3>{{ $book }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- CHART + TABLE -->
<div class="row">
    <!-- Chart -->
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                Categories per Classification
            </div>
            <div class="card-body">
                <canvas id="classificationChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Categories -->
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                Recent Categories
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Classification</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCategories as $cat)
                            <tr>
                                <td>{{ $cat->name }}</td>
                                <td>{{ $cat->classification->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">No data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('classificationChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartlabel),
            datasets: [{
                label: 'Number of Categories',
                data: @json($chartvalues),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>
@endsection
