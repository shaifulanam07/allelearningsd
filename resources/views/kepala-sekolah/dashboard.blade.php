@extends('layouts.kepala_sekolah')

@section('title', 'Dashboard Kepala Sekolah')
@section('page_title', 'Dashboard Kepala Sekolah')

@section('content')
    <div class="row g-4 mb-4">
        <!-- Greeting -->
        <div class="col-12">
            <div class="card p-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: white; border-radius: 12px;">
                <h3 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}.</h3>
                <p class="mb-0 opacity-85">Semua data disajikan secara <strong>Read-Only</strong> untuk keperluan pemantauan dan laporan perkembangan sekolah.</p>
            </div>
        </div>

        <!-- Cards Statistik -->
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 border-0 shadow-sm h-100 d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-primary-subtle text-primary rounded-3 fs-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $stats['totalGuru'] }}</h3>
                    <span class="text-muted small">Total Guru</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card p-3 border-0 shadow-sm h-100 d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-success-subtle text-success rounded-3 fs-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $stats['totalSiswa'] }}</h3>
                    <span class="text-muted small">Total Siswa</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card p-3 border-0 shadow-sm h-100 d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-warning-subtle text-warning rounded-3 fs-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-school"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $stats['totalKelas'] }}</h3>
                    <span class="text-muted small">Total Kelas</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card p-3 border-0 shadow-sm h-100 d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-info-subtle text-info rounded-3 fs-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $stats['totalMapel'] }}</h3>
                    <span class="text-muted small">Total Mata Pelajaran</span>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="card p-3 border-0 shadow-sm h-100 d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-secondary-subtle text-secondary rounded-3 fs-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $stats['totalMateri'] }}</h3>
                    <span class="text-muted small">Total Materi</span>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="card p-3 border-0 shadow-sm h-100 d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-danger-subtle text-danger rounded-3 fs-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $stats['totalUjian'] }}</h3>
                    <span class="text-muted small">Total Ujian</span>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-12">
            <div class="card p-3 border-0 shadow-sm h-100 d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-info text-white rounded-3 fs-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; background-color: #0284c7 !important;">
                    <i class="fa-solid fa-clipboard-user"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $stats['kehadiranHariIni'] }}%</h3>
                    <span class="text-muted small">Kehadiran Hari Ini</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4">
        <!-- Attendance Chart -->
        <div class="col-lg-5 col-12">
            <div class="card p-4 border-0 shadow-sm h-100">
                <h5 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-chart-pie text-primary me-2"></i>Persentase Absensi Siswa</h5>
                <div style="position: relative; height: 280px;">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Grade Averages per Class Chart -->
        <div class="col-lg-7 col-12">
            <div class="card p-4 border-0 shadow-sm h-100">
                <h5 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-chart-column text-primary me-2"></i>Rata-rata Nilai per Kelas</h5>
                <div style="position: relative; height: 280px;">
                    <canvas id="gradesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Data Grafik Kehadiran Siswa
            const ctxAttendance = document.getElementById('attendanceChart').getContext('2d');
            new Chart(ctxAttendance, {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Izin', 'Sakit', 'Alfa'],
                    datasets: [{
                        data: [
                            {{ $chartAbsensi['hadir'] }},
                            {{ $chartAbsensi['izin'] }},
                            {{ $chartAbsensi['sakit'] }},
                            {{ $chartAbsensi['alpa'] }}
                        ],
                        backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#ef4444'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 15
                            }
                        }
                    },
                    cutout: '70%'
                }
            });

            // Data Grafik Nilai Rata-rata per Kelas
            const ctxGrades = document.getElementById('gradesChart').getContext('2d');
            new Chart(ctxGrades, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartNilaiKelas['labels']) !!},
                    datasets: [{
                        label: 'Nilai Rata-rata',
                        data: {!! json_encode($chartNilaiKelas['values']) !!},
                        backgroundColor: '#0284c7',
                        borderRadius: 6,
                        maxBarThickness: 45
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
                            max: 100,
                            grid: {
                                drawBorder: false,
                                color: '#f1f5f9'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
