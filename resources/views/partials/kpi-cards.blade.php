<div class="row g-3">
    <!-- Card 1: Suhu Inkubator -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ds-kpi-card ds-kpi-card--temp">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="ds-kpi-icon-box" aria-hidden="true">
                    <i class="bi bi-thermometer-half"></i>
                </div>
                <span class="ds-kpi-pill is-good" id="kpiTempBadge">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span>Stabil</span>
                </span>
            </div>
            <div>
                <div class="ds-kpi-value" id="kpiTempValue">37.5°C</div>
                <div class="ds-kpi-label">Suhu saat ini</div>
                <div class="ds-kpi-sub">Target ideal: 37.0 – 38.0°C</div>
            </div>
        </div>
    </div>

    <!-- Card 2: Kelembapan -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ds-kpi-card ds-kpi-card--humidity">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="ds-kpi-icon-box" aria-hidden="true">
                    <i class="bi bi-droplet-fill"></i>
                </div>
                <span class="ds-kpi-pill is-good" id="kpiHumidityBadge">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span>Ideal</span>
                </span>
            </div>
            <div>
                <div class="ds-kpi-value" id="kpiHumidityValue">65%</div>
                <div class="ds-kpi-label">Kelembapan saat ini</div>
                <div class="ds-kpi-sub">Target ideal: 55 – 70% RH</div>
            </div>
        </div>
    </div>

    <!-- Card 3: Gas Amonia MQ-135 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ds-kpi-card ds-kpi-card--ammonia">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="ds-kpi-icon-box" aria-hidden="true">
                    <i class="bi bi-wind"></i>
                </div>
                <span class="ds-kpi-pill is-good" id="kpiAmmoniaBadge">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span>Aman</span>
                </span>
            </div>
            <div>
                <div class="ds-kpi-value" id="kpiAmmoniaValue">12 ppm</div>
                <div class="ds-kpi-label">Gas amonia (MQ-135)</div>
                <div class="ds-kpi-sub">Indikasi kualitas udara (Simulasi)</div>
            </div>
        </div>
    </div>

    <!-- Card 4: Status Inkubator -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ds-kpi-card ds-kpi-card--status">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="ds-kpi-icon-box" aria-hidden="true">
                    <i class="bi bi-shield-check"></i>
                </div>
                <span class="ds-kpi-pill is-good" id="kpiStatusBadge">
                    <i class="bi bi-activity" aria-hidden="true"></i>
                    <span>Optimal</span>
                </span>
            </div>
            <div>
                <div class="ds-kpi-value ds-kpi-value--status" id="kpiStatusValue">NORMAL</div>
                <div class="ds-kpi-label">Kondisi inkubator</div>
                <div class="ds-kpi-sub" id="kpiStatusSub">Semua parameter dalam batas aman</div>
            </div>
        </div>
    </div>
</div>
