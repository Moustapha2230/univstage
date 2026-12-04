@extends('admin.layout')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold">Taux de candidatures par offre</h2>

    <div class="card shadow">
        <div class="card-body text-center">
            <div class="d-flex justify-content-center">
                <canvas id="candidatureChart" style="max-width: 400px; max-height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('candidatureChart').getContext('2d');
    const candidatureChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Candidatures par offre',
                data: {!! json_encode($data) !!},
                backgroundColor: [
                    '#007bff',
                    '#ffc107',
                    '#28a745',
                    '#dc3545',
                    '#17a2b8',
                    '#6610f2',
                    '#6c757d',
                    '#fd7e14'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.parsed;
                            return `${label} : ${value} candidature(s)`;
                        }
                    }
                }
            }
        }
    });
</script>
@endsection






