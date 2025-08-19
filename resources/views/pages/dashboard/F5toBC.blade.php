@extends('layouts.app')
@section('title', 'FUNNELING F5 TO BC')
@section('content_header')
<h1>F5 to BC Dashboard</h1>
@endsection
@section('content')
<!-- AdminLTE & Bootstrap 4 (CDN) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" />
 
<style>
    .card-header-custom {
        background-color: #004080;
        color: white;
        border-radius: 10px;
        padding: 15px;
    }
    .big-number {
        font-size: 50px;
        font-weight: bold;
    }
    .sub-text {
        font-size: 18px;
        font-style: italic;
        color: #ddd;
    }
    .info-box-custom {
        background-color: #0a3d91;
        color: white;
        border-radius: 5px;
        padding: 5px 10px;
        font-weight: bold;
    }
    .table-custom th {
        font-weight: bold;
        background-color: white;
        color: black;
        border: none;
    }
    .table-custom td {
        border: none;
        vertical-align: middle;
    }
    .cell-black {
        background-color: black;
        color: white;
        font-weight: bold;
        text-align: center;
    }
    .cell-blue {
        background-color: #d9e6ff;
        color: #004080;
        font-weight: bold;
        text-align: center;
    }
    .cell-green {
        background-color: #d1f7d1;
        color: #006600;
        font-weight: bold;
        text-align: center;
    }
    .legend-swatch { display:inline-block; width:14px; height:14px; border-radius:3px; margin-right:8px; }
    .legend-item { margin-right:18px; font-size:.9rem; color:#b8c7e0; }
    .x-anno { font-size:.8rem; color:#b8c7e0; }
    .density-badges .badge { font-weight:600; border:1px dashed #59a7ff; background:rgba(21,101,192,.05); color:#bfe0ff; }
</style>
<div class="row">
    <!-- Card Biru -->
    <div class="col-md-6">
        <div class="card">
                <!-- Header Card -->
                <div class="text-center card-header-custom mb-4">
                    <div class="big-number">87 LOP</div>
                    <div class="sub-text">(500 layanan)</div>
                    <div class="row mt-3">
                        <div class="col">
                            <div class="info-box-custom bg-primary">N.Project -> 132,78 M</div>
                        </div>
                        <div class="col">
                            <div class="info-box-custom" style="background-color:#1a7f3c;">N.Profit -> 43,76 M</div>
                        </div>
                        <div class="col">
                            <div class="info-box-custom" style="background-color:#555;">Avg Profit Win -> 32%</div>
                        </div>
                    </div>
                </div>
            <div class="card-body">

                <!-- Table KAT KONTRAK -->
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="bg-light">
                        <tr>
                        <th >KAT KONTRAK</th>
                        <th>LOP</th>
                        <th class="bg-primary text-white">NIL.PROJEK</th>
                        <th class="bg-success text-white">NIL.PROFIT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td class="bg-dark text-white">OWN CHANNEL</td>
                        <td>10</td>
                        <td class="bg-primary-subtle">1,000,000,000</td>
                        <td class="bg-success-subtle">1,000,000,000</td>
                        </tr>
                        <tr>
                        <td class="bg-dark text-white">OWN CHANNEL SUBS</td>
                        <td>10</td>
                        <td class="bg-primary-subtle">1,000,000,000</td>
                        <td class="bg-success-subtle">1,000,000,000</td>
                        </tr>
                        <tr>
                        <td class="bg-dark text-white">GTMA</td>
                        <td>10</td>
                        <td class="bg-primary-subtle">1,000,000,000</td>
                        <td class="bg-success-subtle">1,000,000,000</td>
                        </tr>
                        <tr>
                        <td class="bg-dark text-white">NEW GTMA</td>
                        <td>10</td>
                        <td class="bg-primary-subtle">1,000,000,000</td>
                        <td class="bg-success-subtle">1,000,000,000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Table KAT KONTRAK -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-bordered table-hover mb-0">
                <thead style="background-color: #004080;">
                    <tr>
                    <th class="text-white text-center">KATEGORI</th>
                    <th class="text-white text-center">JUMLAH LAYANAN</th>
                    <th class="text-white text-center">NILAI KONTRAK</th>
                    <th class="text-white text-center">% POPULASI (N.KONTRAK)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-secondary fw-bold">
                    <td class="bg-dark text-white text-center">IBL</td>
                    <td class="bg-dark text-white text-center">452</td>
                    <td class="fw-bold-num bg-dark text-white text-center">87,999,999,999</td>
                    <td class="bg-dark text-white text-center">66%</td>
                    </tr>
                    <tr>
                    <td>IN PROGRESS (ORDER)</td>
                    <td class="text-center">66</td>
                    <td class="text-center">20,899,999,999</td>
                    <td class="text-center">31%</td>
                    </tr>
                    <tr>
                    <td>PENDING BASO</td>
                    <td class="text-center">40</td>
                    <td class="text-center">20,899,999,999</td>
                    <td class="text-center">31%</td>
                    </tr>
                    <tr>
                    <td>BILLCOMP</td>
                    <td class="text-center">40</td>
                    <td class="text-center">20,899,999,999</td>
                    <td class="text-center">31%</td>
                    </tr>
                    <tr class="table-secondary fw-bold">
                    <td class="bg-dark text-white text-center">OBL</td>
                    <td class="bg-dark text-white text-center">452</td>
                    <td class="fw-bold-num bg-dark text-white text-center">87,999,999,999</td>
                    <td class="bg-dark text-white text-center">66%</td>
                    </tr>
                    <tr>
                    <td>IN PROGRESS DOC</td>
                    <td class="text-center">43</td>
                    <td class="text-center">6,000,000,000</td>
                    <td class="text-center">10%</td>
                    </tr>
                    <tr>
                    <td>IN PROGRESS (ORDER)</td>
                    <td class="text-center">100</td>
                    <td class="text-center">6,000,000,000</td>
                    <td class="text-center">10%</td>
                    </tr>
                    <tr>
                    <td>PENDING BASO</td>
                    <td class="text-center">10</td>
                    <td class="text-center">6,000,000,000</td>
                    <td class="text-center">10%</td>
                    </tr>
                    <tr>
                    <td>BILLCOMP</td>
                    <td class="text-center">10</td>
                    <td class="text-center">6,000,000,000</td>
                    <td class="text-center">10%</td>
                    </tr>
                </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<div class="row">

    <div class="col-md-6">
    <h2 class="page-title mb-1">Wholesale Builds Cheaper; MEP the Bulk of Costs</h2>
    <p class="page-sub mb-3">(Public Operator Build Cost Breakdown, in millions, per MW)</p>

    <div class="card bg-dark">
        <div class="card-body">
        <div class="d-flex align-items-center mb-2">
            <span class="legend-item"><i class="legend-swatch" style="background:#16417d"></i>Core & Shell</span>
            <span class="legend-item"><i class="legend-swatch" style="background:#9aa0a6"></i>Building Improvements</span>
            <span class="legend-item"><i class="legend-swatch" style="background:#4fb7ff"></i>MEP</span>
            <span class="legend-item"><i class="legend-swatch" style="background:#f4a261"></i>Other</span>
        </div>
        <canvas id="costChart" height="130"></canvas>
        <div class="d-flex justify-content-between density-badges flex-wrap mt-3">
            <span class="badge badge-pill px-3 py-2 mb-2">Hyperscale</span>
            <span class="badge badge-pill px-3 py-2 mb-2">Mostly Wholesale</span>
            <span class="badge badge-pill px-3 py-2 mb-2">Mostly Wholesale</span>
            <span class="badge badge-pill px-3 py-2 mb-2">Mostly Wholesale</span>
            <span class="badge badge-pill px-3 py-2 mb-2">Mostly Wholesale</span>
            <span class="badge badge-pill px-3 py-2 mb-2">EMEA Retail</span>
            <span class="badge badge-pill px-3 py-2 mb-2">Global Retail</span>
        </div>
        <div class="text-center mt-2 x-anno">Higher Average Density →</div>
        </div>
    </div>

    </div>
       
</div>

<!-- REQUIRED SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- Chart.js + DataLabels plugin -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<script>
    const labels = @json($labels);
    const core_shell = @json($core_shell);
    const building = @json($building);
    const mep = @json($mep);
    const other = @json($other);

    const totals = labels.map((_,i) => core_shell[i]+building[i]+mep[i]+other[i]);

    const ctx = document.getElementById('costChart');
    if(window.myChart){
        window.myChart.destroy();
    }
    window.myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Core & Shell', data: core_shell, backgroundColor: '#16417d', stack: 'stack1' },
                { label: 'Building Improvements', data: building, backgroundColor: '#9aa0a6', stack: 'stack1' },
                { label: 'MEP', data: mep, backgroundColor: '#4fb7ff', stack: 'stack1' },
                { label: 'Other', data: other, backgroundColor: '#f4a261', stack: 'stack1' }
            ]
        },
        options: {
            responsive: true,
            scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
        }
    });
</script>

@endsection