<div class="row g-3">
    <!-- Panel 1: Monitoring Suhu & Kelembapan -->
    <div class="col-12 col-lg-7">
        <section class="ds-panel" aria-labelledby="panelTempHumTitle">
            <div class="ds-panel-header flex-wrap">
                <div class="ds-panel-title-wrap">
                    <div class="ds-panel-icon" aria-hidden="true">
                        <i class="bi bi-thermometer-half"></i>
                    </div>
                    <div>
                        <h2 class="ds-panel-title" id="panelTempHumTitle">Monitoring Suhu &amp; Kelembapan</h2>
                        <p class="ds-panel-subtitle">Pembacaan sensor suhu dan kelembapan ruang inkubator secara berkala</p>
                    </div>
                </div>
            </div>

            <div class="row g-3 flex-grow-1">
                <!-- Gauge Suhu -->
                <div class="col-12 col-sm-6">
                    <div class="ds-gauge-box">
                        <div>
                            <div class="ds-gauge-canvas-wrap">
                                <canvas id="gaugeTempCanvas" aria-label="Gauge Suhu Inkubator"></canvas>
                                <div class="ds-gauge-center">
                                    <span class="ds-gauge-reading" id="gaugeTempReading">37.5</span><span class="ds-gauge-unit">°C</span>
                                </div>
                            </div>
                            <div class="ds-gauge-scale">
                                <span>0°C</span>
                                <span>25°C</span>
                                <span>50°C</span>
                            </div>
                        </div>
                        <div>
                            <div class="ds-gauge-name">Suhu Inkubator</div>
                            <div class="ds-gauge-target">Rentang ideal penetasan: 37.0 – 38.0°C</div>
                            <span class="ds-status-pill ds-status-pill--normal" id="gaugeTempStatus">
                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                <span>Stabil</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Gauge Kelembapan -->
                <div class="col-12 col-sm-6">
                    <div class="ds-gauge-box">
                        <div>
                            <div class="ds-gauge-canvas-wrap">
                                <canvas id="gaugeHumidityCanvas" aria-label="Gauge Kelembapan Inkubator"></canvas>
                                <div class="ds-gauge-center">
                                    <span class="ds-gauge-reading" id="gaugeHumidityReading">65</span><span class="ds-gauge-unit">%</span>
                                </div>
                            </div>
                            <div class="ds-gauge-scale">
                                <span>0%</span>
                                <span>50%</span>
                                <span>100%</span>
                            </div>
                        </div>
                        <div>
                            <div class="ds-gauge-name">Kelembapan Relatif</div>
                            <div class="ds-gauge-target">Rentang ideal penetasan: 55 – 70% RH</div>
                            <span class="ds-status-pill ds-status-pill--normal" id="gaugeHumidityStatus">
                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                <span>Ideal</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Panel 2: Monitoring Gas Amonia -->
    <div class="col-12 col-lg-5">
        <section class="ds-panel" aria-labelledby="panelAmmoniaTitle">
            <div class="ds-panel-header flex-wrap">
                <div class="ds-panel-title-wrap">
                    <div class="ds-panel-icon" aria-hidden="true">
                        <i class="bi bi-wind"></i>
                    </div>
                    <div>
                        <h2 class="ds-panel-title" id="panelAmmoniaTitle">Monitoring Gas Amonia</h2>
                        <p class="ds-panel-subtitle">Deteksi indikasi kualitas udara &amp; gas amonia</p>
                    </div>
                </div>
            </div>

            <div class="ds-gauge-box flex-grow-1">
                <div>
                    <div class="ds-gauge-canvas-wrap">
                        <canvas id="gaugeAmmoniaCanvas" aria-label="Gauge Indikasi Gas Amonia MQ-135"></canvas>
                        <div class="ds-gauge-center">
                            <span class="ds-gauge-reading" id="gaugeAmmoniaReading">12</span><span class="ds-gauge-unit">ppm</span>
                        </div>
                    </div>
                    <div class="ds-gauge-scale">
                        <span>0 ppm</span>
                        <span>50 ppm</span>
                        <span>100 ppm</span>
                    </div>
                </div>

                <div>
                    <div class="ds-gauge-name">Indikasi Gas Amonia (MQ-135)</div>
                    <div class="ds-gauge-target">Skala visual simulasi: 0 – 100 ppm (Batas aman &lt; 25 ppm)</div>
                    <span class="ds-status-pill ds-status-pill--normal" id="gaugeAmmoniaStatus">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <span>Aman</span>
                    </span>
                </div>
            </div>
        </section>
    </div>
</div>
