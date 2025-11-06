<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
            <div class="mb-3 mb-md-0">
                <p class="text-muted mb-0">Generate and view system reports</p>
            </div>
        </div>

        <!-- Reports Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Document Reports</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Generate</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Activity Reports</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Generate</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Statistics</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">View</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    System Health</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Monitor</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-heartbeat fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reports Content -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Available Reports</h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Select a report type to generate detailed analytics and insights.</p>
                        <div class="row">
                            <div class="col-md-4">
                                <button class="btn btn-primary btn-block mb-3" onclick="generateDocumentReport()">
                                    <i class="fas fa-file-alt"></i> Document Reports
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-success btn-block mb-3" onclick="generateActivityReport()">
                                    <i class="fas fa-chart-line"></i> Activity Reports
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-info btn-block mb-3" onclick="generateMonthlyReport()">
                                    <i class="fas fa-calendar-alt"></i> Monthly Reports
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Statistics Preview -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-info">
                            <i class="fas fa-chart-bar"></i> Monthly Statistics Preview
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Quick overview of this month's document activity and department performance.</p>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    <div class="h4 text-primary mb-1" id="previewTotalDocs">-</div>
                                    <div class="text-xs text-uppercase text-muted">Total Documents</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <canvas id="slowestDeptChart" width="200" height="100"></canvas>
                                    <div class="text-xs text-uppercase text-muted mt-2">Slowest Departments</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <canvas id="busiestDeptChart" width="200" height="100"></canvas>
                                    <div class="text-xs text-uppercase text-muted mt-2">Busiest Departments</div>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="text-center">
                                    <button class="btn btn-outline-primary btn-sm" onclick="generateMonthlyReport()">
                                        <i class="fas fa-eye"></i> View Full Report
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let slowestDeptChart = null;
let busiestDeptChart = null;

function generateDocumentReport() {
    window.location.href = '<?= base_url('reports/documents') ?>';
}

function generateActivityReport() {
    window.location.href = '<?= base_url('reports/activity') ?>';
}

function generateMonthlyReport() {
    window.location.href = '<?= base_url('reports/monthly') ?>';
}

// Load preview data on page load
document.addEventListener('DOMContentLoaded', function() {
    loadMonthlyPreview();
});

function loadMonthlyPreview() {
    const currentMonth = new Date().toISOString().slice(0, 7); // YYYY-MM format
    
    fetch(`<?= base_url('reports/getMonthlyStats') ?>?month=${currentMonth}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update preview elements
                document.getElementById('previewTotalDocs').textContent = data.data.total_documents || 0;
                
                // Create charts for departments
                createSlowestDeptChart(data.data.slowest_departments || []);
                createBusiestDeptChart(data.data.busiest_departments || []);
            }
        })
        .catch(error => {
            console.error('Error loading monthly preview:', error);
            // Show empty charts if no data
            createSlowestDeptChart([]);
            createBusiestDeptChart([]);
        });
}

function createSlowestDeptChart(departments) {
    const ctx = document.getElementById('slowestDeptChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (slowestDeptChart) {
        slowestDeptChart.destroy();
    }
    
    if (departments.length === 0) {
        // Show "No Data" message
        ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
        ctx.fillStyle = '#6c757d';
        ctx.font = '12px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('No Data', ctx.canvas.width / 2, ctx.canvas.height / 2);
        return;
    }
    
    // Prepare data for chart (top 3 slowest departments)
    const topDepartments = departments.slice(0, 3);
    const labels = topDepartments.map(dept => dept.department.length > 10 ? dept.department.substring(0, 10) + '...' : dept.department);
    const data = topDepartments.map(dept => Math.round(dept.avg_processing_hours));
    
    slowestDeptChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Hours',
                data: data,
                backgroundColor: [
                    '#ff6b6b',
                    '#ffa726',
                    '#ffca28'
                ],
                borderColor: [
                    '#d32f2f',
                    '#f57c00',
                    '#f9a825'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value + 'h';
                        }
                    }
                },
                x: {
                    ticks: {
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            },
            tooltips: {
                callbacks: {
                    label: function(tooltipItem) {
                        return tooltipItem.value + ' hours';
                    }
                }
            }
        }
    });
}

function createBusiestDeptChart(departments) {
    const ctx = document.getElementById('busiestDeptChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (busiestDeptChart) {
        busiestDeptChart.destroy();
    }
    
    if (departments.length === 0) {
        // Show "No Data" message
        ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
        ctx.fillStyle = '#6c757d';
        ctx.font = '12px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('No Data', ctx.canvas.width / 2, ctx.canvas.height / 2);
        return;
    }
    
    // Prepare data for chart (top 3 busiest departments)
    const topDepartments = departments.slice(0, 3);
    const labels = topDepartments.map(dept => dept.department.length > 10 ? dept.department.substring(0, 10) + '...' : dept.department);
    const data = topDepartments.map(dept => dept.documents_assigned);
    
    busiestDeptChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Documents',
                data: data,
                backgroundColor: [
                    '#42a5f5',
                    '#66bb6a',
                    '#ab47bc'
                ],
                borderColor: [
                    '#1976d2',
                    '#388e3c',
                    '#7b1fa2'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value + ' docs';
                        }
                    }
                },
                x: {
                    ticks: {
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            },
            tooltips: {
                callbacks: {
                    label: function(tooltipItem) {
                        return tooltipItem.value + ' documents';
                    }
                }
            }
        }
    });
}
</script>
<?= $this->endSection() ?>
