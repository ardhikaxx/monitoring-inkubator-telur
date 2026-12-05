@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('page-id', 'pengaturan')

@section('content')
<div class="d-flex flex-column gap-3 gap-lg-4">
    <section class="ds-hero-card">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h2 class="ds-hero-title mb-1">Pengaturan Ambang Batas Inkubator</h2>
                <p class="ds-hero-desc">
                    Atur ambang batas peringatan parameter suhu, kelembapan, dan gas amonia inkubator telur bebek.
                </p>
            </div>
        </div>
    </section>

    <section class="ds-panel">
        <div class="ds-panel-header">
            <div class="ds-panel-title-wrap">
                <div class="ds-panel-icon" aria-hidden="true">
                    <i class="bi bi-thermometer-sun"></i>
                </div>
                <div>
                    <h2 class="ds-panel-title">Ambang Batas Target Inkubator</h2>
                    <p class="ds-panel-subtitle">Digunakan sebagai acuan indikator status Normal / Peringatan</p>
                </div>
            </div>
        </div>

        <form id="settingsForm" class="d-flex flex-column gap-3">
            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <label for="settingTempMin" class="form-label fw-semibold small">Suhu Minimum Ideal (°C)</label>
                    <input type="number" step="0.1" class="form-control" id="settingTempMin" value="37.0">
                </div>
                <div class="col-12 col-sm-6">
                    <label for="settingTempMax" class="form-label fw-semibold small">Suhu Maksimum Ideal (°C)</label>
                    <input type="number" step="0.1" class="form-control" id="settingTempMax" value="38.0">
                </div>
                <div class="col-12 col-sm-6">
                    <label for="settingHumMin" class="form-label fw-semibold small">Kelembapan Minimum (%)</label>
                    <input type="number" step="1" class="form-control" id="settingHumMin" value="55">
                </div>
                <div class="col-12 col-sm-6">
                    <label for="settingHumMax" class="form-label fw-semibold small">Kelembapan Maksimum (%)</label>
                    <input type="number" step="1" class="form-control" id="settingHumMax" value="70">
                </div>
                <div class="col-12">
                    <label for="settingAmmoniaMax" class="form-label fw-semibold small">Batas Aman Indikasi Gas Amonia MQ-135 (ppm)</label>
                    <input type="number" step="1" class="form-control" id="settingAmmoniaMax" value="25">
                    <div class="form-text">Jika melebihi batas ini, status akan berubah menjadi Peringatan.</div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 pt-2">
                <button type="submit" class="btn ds-btn-primary-orange">
                    <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Simpan Pengaturan
                </button>
                <button type="button" class="btn ds-btn-outline-terracotta" id="resetSettingsBtn">
                    Reset Default
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
