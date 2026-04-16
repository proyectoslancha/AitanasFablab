<?php 
$page_title = "Reportes - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="admin-page-header">
    <h2><i class="bi bi-bar-chart-line text-primary me-2"></i>Reporte de Ventas</h2>
    <p>Análisis de rendimiento comercial del período actual.</p>
</div>

<!-- KPI Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-mini d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:rgba(37,99,235,.1);">
                <i class="bi bi-cash-coin text-primary"></i>
            </div>
            <div>
                <div class="stat-value">S/ <?= number_format($hoy['total'] ?? 0, 2) ?></div>
                <div class="stat-label">Ventas de Hoy</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-mini d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:rgba(16,185,129,.1);">
                <i class="bi bi-receipt text-success"></i>
            </div>
            <div>
                <div class="stat-value"><?= $hoy['transacciones'] ?? 0 ?></div>
                <div class="stat-label">Tickets hoy</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-mini d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:rgba(245,158,11,.1);">
                <i class="bi bi-calendar-week text-warning"></i>
            </div>
            <div>
                <div class="stat-value"><?= date('d/m/Y') ?></div>
                <div class="stat-label">Fecha actual</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-mini d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:rgba(16,185,129,.1);">
                <i class="bi bi-activity text-success"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size:1.3rem;">🟢 OK</div>
                <div class="stat-label">Sistema operativo</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card card h-100">
            <div class="card-header-bar"><i class="bi bi-graph-up"></i> Evolución de Ventas (Últimos 7 días)</div>
            <div class="p-4" style="height: 320px; position: relative;">
                <canvas id="chartVentas"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card card h-100">
            <div class="card-header-bar"><i class="bi bi-award"></i> Top Productos</div>
            <div class="p-4" style="height: 320px; position: relative;">
                <canvas id="chartProductos"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
const historial = <?= $dataHistorial ?? '[]' ?>;
const topProd   = <?= $dataTop ?? '[]' ?>;

Chart.defaults.font.family = "'Outfit', sans-serif";

const ctxVentas = document.getElementById('chartVentas');
if (ctxVentas) {
    new Chart(ctxVentas, {
        type: 'line',
        data: {
            labels: historial.map(i => i.fecha),
            datasets: [{
                label: 'Ventas (S/)',
                data: historial.map(i => i.total),
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37,99,235,0.08)',
                fill: true, tension: 0.4, pointRadius: 5,
                pointBackgroundColor: '#2563EB', pointBorderColor: '#fff', pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { color: '#94a3b8' } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
            }
        }
    });
}

const ctxProd = document.getElementById('chartProductos');
if (ctxProd) {
    new Chart(ctxProd, {
        type: 'doughnut',
        data: {
            labels: topProd.map(i => i.nombre),
            datasets: [{
                data: topProd.map(i => i.cantidad),
                backgroundColor: ['#2563EB','#10B981','#F59E0B','#8B5CF6','#EF4444'],
                borderWidth: 0, hoverOffset: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { padding: 16, font: { size: 12 } } } },
            cutout: '65%'
        }
    });
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>