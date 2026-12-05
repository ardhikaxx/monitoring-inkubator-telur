@extends('layouts.app')

@section('title', 'Riwayat Monitoring')
@section('page-title', 'Riwayat Monitoring')
@section('page-id', 'riwayat')

@section('content')
<div class="d-flex flex-column gap-3 gap-lg-4">
    <section class="ds-hero-card">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <h2 class="ds-hero-title mb-0">Riwayat Pembacaan Sensor</h2>
                    <span class="ds-chip ds-chip--orange">
                        <i class="bi bi-broadcast" aria-hidden="true"></i>
                        <span>Data Simulasi</span>
                    </span>
                </div>
                <p class="ds-hero-desc">
                    Catatan lengkap pembacaan suhu, kelembapan, dan indikasi gas amonia pada Inkubator Bebek #01.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <select class="form-select form-select-sm" id="historyStatusFilter" aria-label="Filter status kondisi" style="width: auto; min-width: 165px; border-radius: 10px;">
                    <option value="all">Semua Status</option>
                    <option value="Normal">Normal</option>
                    <option value="Peringatan">Peringatan</option>
                    <option value="Tidak Stabil">Tidak Stabil</option>
                </select>
                <button type="button" class="btn ds-btn-primary-orange btn-sm" id="exportCsvPreviewBtn">
                    <i class="bi bi-download me-1" aria-hidden="true"></i>Ekspor CSV (Preview)
                </button>
            </div>
        </div>
    </section>

    <section class="ds-panel">
        <div class="ds-panel-header flex-wrap">
            <div class="ds-panel-title-wrap">
                <div class="ds-panel-icon" aria-hidden="true">
                    <i class="bi bi-table"></i>
                </div>
                <div>
                    <h2 class="ds-panel-title">Log Aktivitas Sensor</h2>
                    <p class="ds-panel-subtitle">Menampilkan data terbaru di baris paling atas</p>
                </div>
            </div>
            <span class="ds-chip" id="fullHistoryCountChip">12 Entri</span>
        </div>

        <div class="table-responsive d-none d-md-block">
            <table class="table ds-table">
                <thead>
                    <tr>
                        <th>Waktu Pembacaan</th>
                        <th>Suhu</th>
                        <th>Kelembapan</th>
                        <th>Gas Amonia (MQ-135)</th>
                        <th>Status Kondisi</th>
                    </tr>
                </thead>
                <tbody id="fullHistoryTableBody">
                    <!-- Populated by dashboard.js -->
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-column gap-2 d-md-none" id="fullHistoryMobileList">
            <!-- Populated by dashboard.js -->
        </div>
    </section>
</div>
@endsection
