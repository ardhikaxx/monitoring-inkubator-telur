@extends('layouts.app')

@section('title', 'Dashboard Monitoring')
@section('page-title', 'Dashboard Monitoring')
@section('page-id', 'dashboard')

@section('content')
<div class="d-flex flex-column gap-3 gap-lg-4">
    <!-- 1. Welcome Header -->
    <section class="ds-hero-card" aria-label="Informasi Inkubator">
        <h2 class="ds-hero-title mb-1">Selamat Datang di Sistem Monitoring Inkubator Telur Bebek Berbasis IoT</h2>
        <p class="ds-hero-desc">
            Pantau kondisi suhu, kelembapan, dan kualitas udara inkubator telur bebek secara real-time.
        </p>
    </section>

    <!-- 2. Four Main Colored KPI Cards -->
    <section aria-label="Ringkasan Statistik Sensor">
        @include('partials.kpi-cards')
    </section>

    <!-- 3. Primary Sensor Gauge Monitoring Panels -->
    <section id="monitoring-sensor" aria-label="Panel Gauge Monitoring Sensor">
        @include('partials.sensor-panels')
    </section>

    <!-- 4. Time-Series History Chart Card -->
    <section class="ds-panel" id="grafik-sensor" aria-labelledby="chartHistoryTitle">
        <div class="ds-panel-header flex-wrap">
            <div class="ds-panel-title-wrap">
                <div class="ds-panel-icon" aria-hidden="true">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div>
                    <h2 class="ds-panel-title" id="chartHistoryTitle">Grafik Riwayat Sensor</h2>
                    <p class="ds-panel-subtitle">Perubahan suhu, kelembapan, dan indikasi gas amonia berdasarkan waktu (sumbu terpisah)</p>
                </div>
            </div>

            <div class="ds-period-group" role="group" aria-label="Filter Periode Grafik">
                <button type="button" class="ds-period-btn is-active" data-period="1h">1 Jam</button>
                <button type="button" class="ds-period-btn" data-period="6h">6 Jam</button>
                <button type="button" class="ds-period-btn" data-period="12h">12 Jam</button>
                <button type="button" class="ds-period-btn" data-period="24h">24 Jam</button>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-xl-7">
                <div class="ds-subchart-card">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <h3 class="ds-subchart-title mb-0">Suhu (°C) &amp; Kelembapan (%)</h3>
                        <span class="ds-xs-text text-muted">Sumbu Y Ganda (°C &amp; %)</span>
                    </div>
                    <div class="ds-chart-container">
                        <canvas id="historyTempHumChart" aria-label="Grafik Riwayat Suhu dan Kelembapan"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="ds-subchart-card">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <h3 class="ds-subchart-title mb-0">Indikasi Gas Amonia (MQ-135)</h3>
                        <span class="ds-xs-text text-muted">Satuan ppm (Simulasi)</span>
                    </div>
                    <div class="ds-chart-container">
                        <canvas id="historyAmmoniaChart" aria-label="Grafik Riwayat Gas Amonia"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Recent Monitoring Activity & IoT Device Status -->
    <div class="row g-3">
        <!-- Aktivitas Monitoring Terbaru -->
        <div class="col-12 col-xl-7">
            <section class="ds-panel" aria-labelledby="recentLogsTitle">
                <div class="ds-panel-header flex-wrap">
                    <div class="ds-panel-title-wrap">
                        <div class="ds-panel-icon" aria-hidden="true">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <h2 class="ds-panel-title" id="recentLogsTitle">Aktivitas Monitoring Terbaru</h2>
                            <p class="ds-panel-subtitle">Log pembacaan sensor terbaru (data simulasi)</p>
                        </div>
                    </div>

                    <a href="{{ route('monitoring.riwayat') }}" class="btn ds-btn-outline-terracotta btn-sm">
                        Lihat Semua Riwayat
                        <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>

                <!-- Desktop & Tablet Table -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table ds-table">
                        <thead>
                            <tr>
                                <th>Waktu Pembacaan</th>
                                <th>Suhu</th>
                                <th>Kelembapan</th>
                                <th>Gas Amonia</th>
                                <th>Status Kondisi</th>
                            </tr>
                        </thead>
                        <tbody id="recentLogsTableBody">
                            <!-- Populated & updated live by dashboard.js -->
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card List (Zero Horizontal Scroll) -->
                <div class="d-flex flex-column gap-2 d-md-none" id="recentLogsMobileList">
                    <!-- Populated & updated live by dashboard.js -->
                </div>
            </section>
        </div>

        <!-- Status Perangkat IoT -->
        <div class="col-12 col-xl-5">
            <section class="ds-panel" id="status-perangkat" aria-labelledby="devicePanelTitle">
                <div class="ds-panel-header flex-wrap">
                    <div class="ds-panel-title-wrap">
                        <div class="ds-panel-icon" aria-hidden="true">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <div>
                            <h2 class="ds-panel-title" id="devicePanelTitle">Status Perangkat IoT</h2>
                            <p class="ds-panel-subtitle">Informasi konektivitas mikrokontroler ESP32</p>
                        </div>
                    </div>
                    <span class="ds-status-pill ds-status-pill--normal js-device-status-pill">
                        <i class="bi bi-circle-fill" style="font-size: 0.55rem;" aria-hidden="true"></i>
                        <span class="js-device-status-text">Terhubung</span>
                    </span>
                </div>

                <div class="flex-grow-1">
                    <div class="ds-device-row">
                        <span class="ds-device-label">
                            <i class="bi bi-motherboard text-muted" aria-hidden="true"></i>
                            <span>Nama Perangkat</span>
                        </span>
                        <span class="ds-device-value">ESP32-DevKit V1 (Inkubator #01)</span>
                    </div>

                    <div class="ds-device-row">
                        <span class="ds-device-label">
                            <i class="bi bi-upc-scan text-muted" aria-hidden="true"></i>
                            <span>ID Perangkat</span>
                        </span>
                        <span class="ds-device-value">DS-INC01-ESP32</span>
                    </div>

                    <div class="ds-device-row">
                        <span class="ds-device-label">
                            <i class="bi bi-wifi text-muted" aria-hidden="true"></i>
                            <span>Kekuatan Sinyal Wi-Fi</span>
                        </span>
                        <span class="ds-device-value d-flex align-items-center gap-2">
                            <span class="ds-signal-bar" aria-hidden="true">
                                <span class="ds-signal-fill d-block" id="wifiSignalBar" style="width: 88%;"></span>
                            </span>
                            <span id="wifiSignalValue">88%</span>
                        </span>
                    </div>

                    <div class="ds-device-row">
                        <span class="ds-device-label">
                            <i class="bi bi-clock text-muted" aria-hidden="true"></i>
                            <span>Waktu Aktif (Uptime)</span>
                        </span>
                        <span class="ds-device-value" id="deviceUptimeValue">4 hari 12 jam 35 menit</span>
                    </div>

                    <div class="ds-device-row">
                        <span class="ds-device-label">
                            <i class="bi bi-activity text-muted" aria-hidden="true"></i>
                            <span>Sinkronisasi Terakhir</span>
                        </span>
                        <span class="ds-device-value js-last-update-time">05 Des 2026, 23:05:00</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-2 border-top">
                    <span class="ds-xs-text text-muted">Interval pembaruan simulasi: 4 detik</span>
                    <button type="button" class="btn ds-btn-outline-terracotta btn-sm js-ping-device">
                        <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>Uji Koneksi ESP32
                    </button>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
