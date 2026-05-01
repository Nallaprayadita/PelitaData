@extends('layouts.admin')

@section('content')

<style>
.dashboard-wrapper{
    background:#f4f7fb;
    padding:24px;
    border-radius:18px;
}

/* ===== SUMMARY CARD ===== */
.summary-card{
    background:#ffffff;
    border-radius:18px;
    padding:22px;
    height:100%;
    box-shadow:0 8px 24px rgba(15,94,168,.08);
    display:flex;
    justify-content:space-between;
    align-items:center;
    transition:.2s;
    border-left:4px solid #0f5ea8;
}

.summary-card:hover{
    transform:translateY(-4px);
}

.summary-title{
    font-size:12px;
    font-weight:600;
    color:#94a3b8;
    text-transform:uppercase;
}

.summary-value{
    font-size:30px;
    font-weight:700;
    margin:6px 0;
    color:#0f172a;
}

.summary-sub{
    font-size:13px;
    color:#64748b;
}

.icon-box{
    width:48px;
    height:48px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    background:linear-gradient(135deg,#0a3d6f,#0f5ea8);
    color:#ffffff;
    box-shadow:0 6px 18px rgba(15,94,168,.35);
}

/* ===== CARD MODERN ===== */
.card-modern{
    background:#ffffff;
    border-radius:20px;
    padding:24px;
    box-shadow:0 8px 24px rgba(15,94,168,.08);
}

.chart-box{
    height:260px;
}
</style>

<div class="dashboard-wrapper">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Overview</h3>
        <p class="text-muted mb-0">
            Selamat datang Admin.
        </p>
    </div>

    {{-- SUMMARY --}}
    <div class="row g-4 mb-4">


        <div class="col-md-4">
            <div class="summary-card">
                <div>
                    <div class="summary-title">Materi</div>
                    <div class="summary-value">{{ $jumlahMateri }}</div>
                    <div class="summary-sub">Kelola Materi</div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-book"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div>
                    <div class="summary-title">Quiz</div>
                    <div class="summary-value">{{ $jumlahQuiz }}</div>
                    <div class="summary-sub">Total Quiz</div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-patch-question"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div>
                    <div class="summary-title">Lulus</div>
                    <div class="summary-value">{{ $lulus }}</div>
                    <div class="summary-sub">Peserta Lulus</div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- GRAFIK SECTION --}}
    <div class="row g-4">

        {{-- LINE CHART --}}
        <div class="col-md-7">
            <div class="card-modern">
                <h6 class="fw-bold mb-3">
                    Data LULUS Dan TIDAK LULUS
                </h6>
                <div class="chart-box">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>

        {{-- DONUT CHART --}}
        <div class="col-md-5">
            <div class="card-modern">
                <h6 class="fw-bold mb-3">
                    Statistik Pembelajaran
                </h6>
                <div class="chart-box">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* ================= LINE CHART ================= */
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
        datasets: [{
            label: 'Quiz Diselesaikan',
            data: @json($quizPerBulan),
            borderColor: '#0f5ea8',
            backgroundColor: 'rgba(15,94,168,0.15)',
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#0f5ea8'
        }]
    },
    options: {
        maintainAspectRatio:false,
        plugins:{ legend:{ display:true }},
        scales:{
            y:{ beginAtZero:true },
            x:{ grid:{ display:false }}
        }
    }
});

/* ================= DONUT CHART ================= */
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Materi','Quiz'],
        datasets: [{
            data: [
                {{ $jumlahMateri }},
                {{ $jumlahQuiz }}
            ],
            backgroundColor: [
                '#0f5ea8',
                '#3b82f6'
            ],
            borderWidth:0
        }]
    },
    options:{
        maintainAspectRatio:false,
        cutout:'65%',
        plugins:{ legend:{ position:'top' }}
    }
});
</script>

@endsection