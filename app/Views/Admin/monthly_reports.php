<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
            <div class="mb-3 mb-md-0">
                <h1 class="h3 mb-0 text-gray-800">Monthly Reports</h1>
                <p class="text-muted mb-0">Department performance and workload statistics</p>
            </div>
            <div class="d-flex align-items-center">
                <label for="monthSelect" class="mr-2 mb-0">Select Month:</label>
                <input type="month" id="monthSelect" class="form-control" style="width: auto;" value="<?= date('Y-m') ?>">
                <button class="btn btn-primary ml-2" onclick="loadMonthlyStats()">
                    <i class="fas fa-sync-alt"></i> Load Report
                </button>
            </div>
        </div>

        <!-- Loading Spinner -->
        <div id="loadingSpinner" class="text-center py-5" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-2">Loading monthly statistics...</p>
        </div>

        <!-- Monthly Statistics Content -->
        <div id="monthlyStatsContent" style="display: none;">
            <!-- Total Documents Card -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Documents This Month</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalDocumentsMonth">0</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Performance Cards -->
            <div class="row">
                <!-- Slowest Departments -->
                <div class="col-xl-6 col-lg-12 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-warning">
                                <i class="fas fa-clock"></i> Departments Taking Longest to Process
                            </h6>
                        </div>
                        <div class="card-body">
                            <div id="slowestDepartments">
                                <p class="text-muted">No data available for the selected month.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Busiest Departments -->
                <div class="col-xl-6 col-lg-12 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-info">
                                <i class="fas fa-chart-bar"></i> Departments with Most Assigned Documents
                            </h6>
                        </div>
                        <div class="card-body">
                            <div id="busiestDepartments">
                                <p class="text-muted">No data available for the selected month.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Performance Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-table"></i> Department Performance Overview
                            </h6>
                        </div>
                        <div class="card-body">
                            <!-- Desktop Table View -->
                            <div class="table-responsive desktop-table-view">
                                <table class="table table-bordered" id="departmentPerformanceTable">
                                    <thead>
                                        <tr>
                                            <th>Department</th>
                                            <th>Documents Assigned</th>
                                            <th>Documents Completed</th>
                                            <th>Completion Rate</th>
                                            <th>Avg Processing Time</th>
                                        </tr>
                                    </thead>
                                    <tbody id="departmentPerformanceBody">
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No data available</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Mobile Card View -->
                            <div class="mobile-card-view" id="mobileDepartmentPerformanceView" style="display: none;">
                                <div class="text-center py-5 text-muted">No data available</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Workload Chart -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">
                                <i class="fas fa-chart-pie"></i> Department Workload Distribution
                            </h6>
                        </div>
                        <div class="card-body">
                            <canvas id="workloadChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- No Data Message -->
        <div id="noDataMessage" class="text-center py-5" style="display: none;">
            <i class="fas fa-chart-line fa-3x text-gray-300 mb-3"></i>
            <h4 class="text-gray-500">No Data Available</h4>
            <p class="text-muted">No document activity found for the selected month.</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* Mobile Responsive Styles */
@media (max-width: 768px) {
    .desktop-table-view {
        display: none !important;
    }
    .mobile-card-view {
        display: block !important;
    }
}

@media (min-width: 769px) {
    .desktop-table-view {
        display: block !important;
    }
    .mobile-card-view {
        display: none !important;
    }
}

.mobile-performance-card {
    background: #fff;
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.mobile-performance-card-header {
    margin-bottom: 12px;
    padding-bottom: 12px;
    border-bottom: 2px solid #4e73df;
}

.mobile-performance-card-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2e59d9;
    margin: 0;
}

.mobile-performance-card-body {
    margin-bottom: 0;
}

.mobile-performance-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.mobile-performance-label {
    font-weight: 600;
    color: #5a5c69;
    font-size: 0.85rem;
}

.mobile-performance-value {
    font-size: 0.85rem;
}
</style>
<script>
let workloadChart = null;

function loadMonthlyStats() {
    const month = document.getElementById('monthSelect').value;
    const loadingSpinner = document.getElementById('loadingSpinner');
    const monthlyStatsContent = document.getElementById('monthlyStatsContent');
    const noDataMessage = document.getElementById('noDataMessage');
    
    // Show loading spinner
    loadingSpinner.style.display = 'block';
    monthlyStatsContent.style.display = 'none';
    noDataMessage.style.display = 'none';
    
    // Fetch monthly statistics
    fetch(`<?= base_url('reports/getMonthlyStats') ?>?month=${month}`)
        .then(response => response.json())
        .then(data => {
            loadingSpinner.style.display = 'none';
            
            if (data.success && data.data.total_documents > 0) {
                displayMonthlyStats(data.data);
                monthlyStatsContent.style.display = 'block';
            } else {
                noDataMessage.style.display = 'block';
            }
        })
        .catch(error => {
            loadingSpinner.style.display = 'none';
            console.error('Error loading monthly stats:', error);
            alert('Error loading monthly statistics. Please try again.');
        });
}

function displayMonthlyStats(stats) {
    // Update total documents
    document.getElementById('totalDocumentsMonth').textContent = stats.total_documents;
    
    // Display slowest departments
    displaySlowestDepartments(stats.slowest_departments);
    
    // Display busiest departments
    displayBusiestDepartments(stats.busiest_departments);
    
    // Display department performance table
    displayDepartmentPerformance(stats.department_workload, stats.department_performance);
    
    // Create workload chart
    createWorkloadChart(stats.department_workload);
}

function displaySlowestDepartments(departments) {
    const container = document.getElementById('slowestDepartments');
    
    if (departments.length === 0) {
        container.innerHTML = '<p class="text-muted">No data available for the selected month.</p>';
        return;
    }
    
    let html = '<div class="list-group">';
    departments.forEach((dept, index) => {
        const hours = Math.round(dept.avg_processing_hours);
        const days = Math.floor(hours / 24);
        const remainingHours = hours % 24;
        const timeString = days > 0 ? `${days}d ${remainingHours}h` : `${hours}h`;
        
        html += `
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">${dept.department}</h6>
                    <small class="text-muted">${dept.documents_processed} documents processed</small>
                </div>
                <span class="badge badge-warning badge-pill">${timeString}</span>
            </div>
        `;
    });
    html += '</div>';
    
    container.innerHTML = html;
}

function displayBusiestDepartments(departments) {
    const container = document.getElementById('busiestDepartments');
    
    if (departments.length === 0) {
        container.innerHTML = '<p class="text-muted">No data available for the selected month.</p>';
        return;
    }
    
    let html = '<div class="list-group">';
    departments.forEach((dept, index) => {
        html += `
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">${dept.department}</h6>
                    <small class="text-muted">${dept.documents_completed} completed out of ${dept.documents_assigned} assigned</small>
                </div>
                <span class="badge badge-info badge-pill">${dept.documents_assigned}</span>
            </div>
        `;
    });
    html += '</div>';
    
    container.innerHTML = html;
}

function displayDepartmentPerformance(workload, performance) {
    const tbody = document.getElementById('departmentPerformanceBody');
    const mobileView = document.getElementById('mobileDepartmentPerformanceView');
    
    if (workload.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No data available</td></tr>';
        mobileView.innerHTML = '<div class="text-center py-5 text-muted">No data available</div>';
        return;
    }
    
    // Create a map of performance data by department
    const performanceMap = {};
    performance.forEach(perf => {
        performanceMap[perf.department] = perf;
    });
    
    let html = '';
    let mobileHtml = '';
    
    workload.forEach(dept => {
        const perf = performanceMap[dept.department] || {};
        const avgHours = perf.avg_processing_hours ? Math.round(perf.avg_processing_hours) : 0;
        const days = Math.floor(avgHours / 24);
        const remainingHours = avgHours % 24;
        const timeString = avgHours > 0 ? (days > 0 ? `${days}d ${remainingHours}h` : `${avgHours}h`) : 'N/A';
        
        // Desktop table row
        html += `
            <tr>
                <td><strong>${dept.department}</strong></td>
                <td><span class="badge badge-primary">${dept.documents_assigned}</span></td>
                <td><span class="badge badge-success">${dept.documents_completed}</span></td>
                <td><span class="badge badge-info">${dept.completion_rate}%</span></td>
                <td><span class="badge badge-warning">${timeString}</span></td>
            </tr>
        `;
        
        // Mobile card
        mobileHtml += `
            <div class="mobile-performance-card">
                <div class="mobile-performance-card-header">
                    <h3 class="mobile-performance-card-title">${dept.department}</h3>
                </div>
                <div class="mobile-performance-card-body">
                    <div class="mobile-performance-row">
                        <span class="mobile-performance-label">Documents Assigned</span>
                        <span class="mobile-performance-value"><span class="badge badge-primary">${dept.documents_assigned}</span></span>
                    </div>
                    <div class="mobile-performance-row">
                        <span class="mobile-performance-label">Documents Completed</span>
                        <span class="mobile-performance-value"><span class="badge badge-success">${dept.documents_completed}</span></span>
                    </div>
                    <div class="mobile-performance-row">
                        <span class="mobile-performance-label">Completion Rate</span>
                        <span class="mobile-performance-value"><span class="badge badge-info">${dept.completion_rate}%</span></span>
                    </div>
                    <div class="mobile-performance-row">
                        <span class="mobile-performance-label">Avg Processing Time</span>
                        <span class="mobile-performance-value"><span class="badge badge-warning">${timeString}</span></span>
                    </div>
                </div>
            </div>
        `;
    });
    
    tbody.innerHTML = html;
    mobileView.innerHTML = mobileHtml;
}

function createWorkloadChart(workload) {
    const ctx = document.getElementById('workloadChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (workloadChart) {
        workloadChart.destroy();
    }
    
    if (workload.length === 0) {
        ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
        ctx.fillStyle = '#6c757d';
        ctx.font = '16px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('No data available', ctx.canvas.width / 2, ctx.canvas.height / 2);
        return;
    }
    
    const labels = workload.map(dept => dept.department);
    const data = workload.map(dept => dept.documents_assigned);
    
    workloadChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF',
                    '#FF9F40',
                    '#FF6384',
                    '#C9CBCF'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            },
            tooltips: {
                callbacks: {
                    label: function(tooltipItem, data) {
                        const label = data.labels[tooltipItem.index];
                        const value = data.datasets[0].data[tooltipItem.index];
                        return `${label}: ${value} documents`;
                    }
                }
            }
        }
    });
}

// Load current month's data on page load
document.addEventListener('DOMContentLoaded', function() {
    loadMonthlyStats();
});
</script>
<?= $this->endSection() ?>
