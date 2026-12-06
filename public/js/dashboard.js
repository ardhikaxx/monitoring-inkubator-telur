/**
 * Sistem Monitoring Inkubator Telur Bebek Berbasis IoT
 * Front-End Simulation & Telemetry Visualization
 * Vanilla JavaScript + Chart.js 4 + SweetAlert2
 */
(function () {
    'use strict';

    const STORAGE_KEY_THRESHOLDS = 'inkubator_thresholds_v1';
    const STORAGE_KEY_SIDEBAR = 'inkubator_sidebar_state_v1';

    const DEFAULT_THRESHOLDS = {
        tempMin: 37.0,
        tempMax: 38.0,
        humMin: 55,
        humMax: 70,
        ammoniaMax: 25
    };

    function loadThresholds() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY_THRESHOLDS);
            if (!raw) {
                return { ...DEFAULT_THRESHOLDS };
            }
            const parsed = JSON.parse(raw);
            return { ...DEFAULT_THRESHOLDS, ...parsed };
        } catch (e) {
            return { ...DEFAULT_THRESHOLDS };
        }
    }

    function saveThresholds(thresholds) {
        try {
            localStorage.setItem(STORAGE_KEY_THRESHOLDS, JSON.stringify(thresholds));
        } catch (e) {
            // Ignore storage quota errors in restricted environments
        }
    }

    const monthsId = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function formatDateTime(date) {
        const d = String(date.getDate()).padStart(2, '0');
        const m = monthsId[date.getMonth()];
        const y = date.getFullYear();
        const hh = String(date.getHours()).padStart(2, '0');
        const mm = String(date.getMinutes()).padStart(2, '0');
        const ss = String(date.getSeconds()).padStart(2, '0');
        return `${d} ${m} ${y}, ${hh}:${mm}:${ss}`;
    }

    function formatTimeShort(date) {
        const hh = String(date.getHours()).padStart(2, '0');
        const mm = String(date.getMinutes()).padStart(2, '0');
        return `${hh}:${mm}`;
    }

    function formatTimeWithSeconds(date) {
        const hh = String(date.getHours()).padStart(2, '0');
        const mm = String(date.getMinutes()).padStart(2, '0');
        const ss = String(date.getSeconds()).padStart(2, '0');
        return `${hh}:${mm}:${ss}`;
    }

    function formatUptime(totalSeconds) {
        const days = Math.floor(totalSeconds / 86400);
        const hours = Math.floor((totalSeconds % 86400) / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        return `${days} hari ${hours} jam ${minutes} menit`;
    }

    function clamp(val, min, max) {
        return Math.min(Math.max(val, min), max);
    }

    function buildInitialLogs() {
        const now = new Date();
        const pattern = [
            { temp: 37.5, hum: 65, amm: 12, status: 'Normal' },
            { temp: 37.6, hum: 64, amm: 13, status: 'Normal' },
            { temp: 37.4, hum: 66, amm: 11, status: 'Normal' },
            { temp: 38.2, hum: 63, amm: 14, status: 'Peringatan' },
            { temp: 37.7, hum: 64, amm: 12, status: 'Normal' },
            { temp: 37.3, hum: 53, amm: 16, status: 'Tidak Stabil' },
            { temp: 37.5, hum: 61, amm: 15, status: 'Normal' },
            { temp: 37.6, hum: 65, amm: 13, status: 'Normal' },
            { temp: 37.4, hum: 66, amm: 26, status: 'Peringatan' },
            { temp: 37.5, hum: 64, amm: 18, status: 'Normal' },
            { temp: 37.2, hum: 63, amm: 14, status: 'Normal' },
            { temp: 37.4, hum: 65, amm: 12, status: 'Normal' },
            { temp: 37.8, hum: 66, amm: 13, status: 'Normal' },
            { temp: 38.3, hum: 62, amm: 15, status: 'Peringatan' },
            { temp: 37.5, hum: 65, amm: 11, status: 'Normal' },
            { temp: 37.6, hum: 67, amm: 12, status: 'Normal' }
        ];

        const logs = [];
        for (let i = 0; i < 32; i++) {
            const item = pattern[i % pattern.length];
            const t = new Date(now.getTime() - (i * 5) * 60000);
            logs.push({
                time: formatDateTime(t),
                temp: item.temp,
                hum: item.hum,
                amm: item.amm,
                status: item.status
            });
        }
        return logs;
    }

    function buildSeriesForPeriod(period) {
        const now = new Date();
        const configMap = {
            '1h': { points: 12, stepMinutes: 5 },
            '6h': { points: 12, stepMinutes: 30 },
            '12h': { points: 12, stepMinutes: 60 },
            '24h': { points: 12, stepMinutes: 120 }
        };
        const cfg = configMap[period] || configMap['1h'];

        const labels = [];
        const temps = [];
        const hums = [];
        const amms = [];

        const tempPattern = [37.3, 37.4, 37.5, 37.6, 37.7, 37.5, 37.4, 37.6, 37.8, 37.6, 37.5, 37.5];
        const humPattern = [63, 64, 65, 66, 65, 64, 63, 64, 65, 66, 65, 65];
        const ammPattern = [11, 12, 11, 13, 14, 13, 12, 15, 14, 13, 12, 12];

        const shift = period === '6h' ? 1 : period === '12h' ? 2 : period === '24h' ? 3 : 0;

        for (let i = 0; i < cfg.points; i++) {
            const offsetMinutes = (cfg.points - 1 - i) * cfg.stepMinutes;
            const pointDate = new Date(now.getTime() - offsetMinutes * 60000);
            labels.push(formatTimeShort(pointDate));

            const idx = (i + shift) % tempPattern.length;
            temps.push(tempPattern[idx]);
            hums.push(humPattern[idx]);
            amms.push(ammPattern[idx]);
        }

        return { labels, temps, hums, amms };
    }

    const state = {
        thresholds: loadThresholds(),
        current: {
            temp: 37.5,
            humidity: 65,
            ammonia: 12,
            wifiSignal: 88,
            connected: true,
            uptimeSeconds: (4 * 86400) + (12 * 3600) + (35 * 60),
            lastUpdated: new Date()
        },
        scenario: 'normal',
        simulationRunning: true,
        activePeriod: '1h',
        historyPage: 1,
        historyPerPage: 15,
        seriesByPeriod: {
            '1h': buildSeriesForPeriod('1h'),
            '6h': buildSeriesForPeriod('6h'),
            '12h': buildSeriesForPeriod('12h'),
            '24h': buildSeriesForPeriod('24h')
        },
        logs: buildInitialLogs(),
        charts: {
            gaugeTemp: null,
            gaugeHumidity: null,
            gaugeAmmonia: null,
            historyTempHum: null,
            historyAmmonia: null
        }
    };

    /* ----------------------------------------------------------------------
       Evaluation Helpers (Single Source of Status Logic)
       ---------------------------------------------------------------------- */
    function evaluateParameters() {
        const t = state.current.temp;
        const h = state.current.humidity;
        const a = state.current.ammonia;
        const th = state.thresholds;

        let tempStatus = { label: 'Stabil', level: 'normal' };
        if (t > th.tempMax + 0.8 || t < th.tempMin - 0.8) {
            tempStatus = { label: t > th.tempMax ? 'Terlalu Panas' : 'Terlalu Dingin', level: 'critical' };
        } else if (t > th.tempMax || t < th.tempMin) {
            tempStatus = { label: t > th.tempMax ? 'Agak Tinggi' : 'Agak Rendah', level: 'warning' };
        }

        let humStatus = { label: 'Ideal', level: 'normal' };
        if (h > th.humMax + 10 || h < th.humMin - 8) {
            humStatus = { label: h > th.humMax ? 'Terlalu Lembap' : 'Terlalu Kering', level: 'critical' };
        } else if (h > th.humMax || h < th.humMin) {
            humStatus = { label: 'Perlu Perhatian', level: 'warning' };
        }

        let ammStatus = { label: 'Aman', level: 'normal' };
        if (a >= th.ammoniaMax + 15) {
            ammStatus = { label: 'Tinggi (Kritis)', level: 'critical' };
        } else if (a >= th.ammoniaMax) {
            ammStatus = { label: 'Meningkat', level: 'warning' };
        }

        let overall = {
            code: 'NORMAL',
            badge: 'Optimal',
            title: 'Kondisi Normal',
            level: 'normal',
            desc: 'Suhu, kelembapan, dan kualitas udara berada pada rentang optimal untuk proses penetasan telur bebek. Tidak diperlukan tindakan korektif saat ini.'
        };

        if (tempStatus.level === 'critical' || humStatus.level === 'critical' || ammStatus.level === 'critical') {
            overall = {
                code: 'KRITIS',
                badge: 'Tindakan Segera',
                title: 'Perlu Penanganan Segera',
                level: 'critical',
                desc: 'Salah satu parameter berada jauh di luar batas aman inkubasi telur bebek. Periksa pemanas, baki air, atau ventilasi inkubator sekarang.'
            };
        } else if (tempStatus.level === 'warning' || humStatus.level === 'warning' || ammStatus.level === 'warning') {
            overall = {
                code: 'PERINGATAN',
                badge: 'Perlu Pantauan',
                title: 'Perlu Penyesuaian Ringan',
                level: 'warning',
                desc: 'Terdapat parameter yang sedikit bergeser dari rentang ideal. Pantau pembacaan berikutnya atau lakukan penyesuaian ventilasi.'
            };
        }

        return { tempStatus, humStatus, ammStatus, overall };
    }

    function applyStatusPillClass(el, level, text) {
        if (!el) {
            return;
        }
        el.classList.remove('ds-status-pill--normal', 'ds-status-pill--warning', 'ds-status-pill--critical');
        if (level === 'critical') {
            el.classList.add('ds-status-pill--critical');
        } else if (level === 'warning') {
            el.classList.add('ds-status-pill--warning');
        } else {
            el.classList.add('ds-status-pill--normal');
        }

        const span = el.querySelector('span');
        if (span) {
            span.textContent = text;
        } else {
            el.textContent = text;
        }
    }

    function applyKpiPillClass(el, level, text) {
        if (!el) {
            return;
        }
        el.classList.remove('is-good', 'is-warn', 'is-danger');
        if (level === 'critical') {
            el.classList.add('is-danger');
        } else if (level === 'warning') {
            el.classList.add('is-warn');
        } else {
            el.classList.add('is-good');
        }

        const span = el.querySelector('span');
        if (span) {
            span.textContent = text;
        }
    }

    /* ----------------------------------------------------------------------
       Chart.js Initializers (Gauges + Dual Time-Series)
       ---------------------------------------------------------------------- */
    function createHalfGauge(canvasId, initialVal, maxVal, activeColor) {
        const canvas = document.getElementById(canvasId);
        if (!canvas || typeof Chart === 'undefined') {
            return null;
        }

        const clamped = clamp(initialVal, 0, maxVal);
        return new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [clamped, Math.max(0, maxVal - clamped)],
                    backgroundColor: [activeColor, '#E6E6E6'],
                    borderWidth: 0,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                rotation: -90,
                circumference: 180,
                cutout: '76%',
                animation: {
                    duration: 400
                },
                transitions: {
                    resize: {
                        animation: { duration: 0 }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: false }
                }
            }
        });
    }

    function initGauges() {
        state.charts.gaugeTemp = createHalfGauge('gaugeTempCanvas', state.current.temp, 50, '#D15102');
        state.charts.gaugeHumidity = createHalfGauge('gaugeHumidityCanvas', state.current.humidity, 100, '#C4835A');
        state.charts.gaugeAmmonia = createHalfGauge('gaugeAmmoniaCanvas', state.current.ammonia, 100, '#F07529');
    }

    function updateGauge(chart, value, maxVal, activeColor) {
        if (!chart) {
            return;
        }
        const clamped = clamp(value, 0, maxVal);
        chart.data.datasets[0].data = [clamped, Math.max(0, maxVal - clamped)];
        chart.data.datasets[0].backgroundColor[0] = activeColor;
        chart.update();
    }

    function initHistoryCharts() {
        const tempHumCanvas = document.getElementById('historyTempHumChart');
        const ammCanvas = document.getElementById('historyAmmoniaChart');
        const series = state.seriesByPeriod[state.activePeriod];

        if (tempHumCanvas && typeof Chart !== 'undefined') {
            state.charts.historyTempHum = new Chart(tempHumCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: [...series.labels],
                    datasets: [
                        {
                            label: 'Suhu (°C)',
                            data: [...series.temps],
                            borderColor: '#D15102',
                            backgroundColor: '#D15102',
                            borderWidth: 2.5,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            tension: 0.3,
                            fill: false,
                            yAxisID: 'yTemp'
                        },
                        {
                            label: 'Kelembapan (%)',
                            data: [...series.hums],
                            borderColor: '#C4835A',
                            backgroundColor: '#C4835A',
                            borderWidth: 2.5,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            tension: 0.3,
                            fill: false,
                            yAxisID: 'yHum'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 250
                    },
                    transitions: {
                        resize: {
                            animation: { duration: 0 }
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'start',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 6,
                                boxHeight: 6,
                                pointStyleWidth: 12,
                                padding: 14,
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '600' },
                                color: '#252525'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#252525',
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: {
                                label: function (ctx) {
                                    const suffix = ctx.dataset.yAxisID === 'yTemp' ? '°C' : '%';
                                    return ` ${ctx.dataset.label}: ${ctx.parsed.y}${suffix}`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#737373', font: { size: 11 } }
                        },
                        yTemp: {
                            type: 'linear',
                            position: 'left',
                            suggestedMin: 34,
                            suggestedMax: 41,
                            grid: { color: '#EFEFEF' },
                            ticks: {
                                color: '#D15102',
                                font: { size: 11, weight: '600' },
                                callback: (v) => `${v}°C`
                            }
                        },
                        yHum: {
                            type: 'linear',
                            position: 'right',
                            suggestedMin: 45,
                            suggestedMax: 85,
                            grid: { drawOnChartArea: false },
                            ticks: {
                                color: '#B35419',
                                font: { size: 11, weight: '600' },
                                callback: (v) => `${v}%`
                            }
                        }
                    }
                }
            });
        }

        if (ammCanvas && typeof Chart !== 'undefined') {
            state.charts.historyAmmonia = new Chart(ammCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: [...series.labels],
                    datasets: [
                        {
                            label: 'Gas Amonia (ppm)',
                            data: [...series.amms],
                            borderColor: '#F07529',
                            backgroundColor: '#F07529',
                            borderWidth: 2.5,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            tension: 0.3,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 250
                    },
                    transitions: {
                        resize: {
                            animation: { duration: 0 }
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'start',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 6,
                                boxHeight: 6,
                                pointStyleWidth: 12,
                                padding: 14,
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '600' },
                                color: '#252525'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#252525',
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: {
                                label: (ctx) => ` Gas Amonia: ${ctx.parsed.y} ppm`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#737373', font: { size: 11 } }
                        },
                        y: {
                            suggestedMin: 0,
                            suggestedMax: 35,
                            grid: { color: '#EFEFEF' },
                            ticks: {
                                color: '#737373',
                                font: { size: 11, weight: '600' },
                                callback: (v) => `${v} ppm`
                            }
                        }
                    }
                }
            });
        }
    }

    function refreshHistoryCharts() {
        const series = state.seriesByPeriod[state.activePeriod];

        if (state.charts.historyTempHum) {
            state.charts.historyTempHum.data.labels = [...series.labels];
            state.charts.historyTempHum.data.datasets[0].data = [...series.temps];
            state.charts.historyTempHum.data.datasets[1].data = [...series.hums];
            state.charts.historyTempHum.update();
        }

        if (state.charts.historyAmmonia) {
            state.charts.historyAmmonia.data.labels = [...series.labels];
            state.charts.historyAmmonia.data.datasets[0].data = [...series.amms];
            state.charts.historyAmmonia.update();
        }
    }

    /* ----------------------------------------------------------------------
       DOM Rendering Pipeline (Single Source of Truth)
       ---------------------------------------------------------------------- */
    function renderAll() {
        const evalResult = evaluateParameters();
        const { temp, humidity, ammonia, wifiSignal, connected, uptimeSeconds, lastUpdated } = state.current;
        const formattedTime = formatDateTime(lastUpdated);

        // 1. Navbar & Global Timestamps / Connectivity
        document.querySelectorAll('.js-last-update-time').forEach((el) => {
            el.textContent = formattedTime;
        });

        document.querySelectorAll('.js-device-status-pill').forEach((el) => {
            applyStatusPillClass(el, connected ? 'normal' : 'critical', connected ? 'Terhubung' : 'Terputus');
        });

        // 2. KPI Cards
        const kpiTempValue = document.getElementById('kpiTempValue');
        const kpiHumidityValue = document.getElementById('kpiHumidityValue');
        const kpiAmmoniaValue = document.getElementById('kpiAmmoniaValue');
        const kpiStatusValue = document.getElementById('kpiStatusValue');
        const kpiStatusSub = document.getElementById('kpiStatusSub');

        if (kpiTempValue) {
            kpiTempValue.textContent = `${temp.toFixed(1)}°C`;
        }
        if (kpiHumidityValue) {
            kpiHumidityValue.textContent = `${humidity}%`;
        }
        if (kpiAmmoniaValue) {
            kpiAmmoniaValue.textContent = `${ammonia} ppm`;
        }
        if (kpiStatusValue) {
            kpiStatusValue.textContent = evalResult.overall.code;
        }
        if (kpiStatusSub) {
            kpiStatusSub.textContent = evalResult.overall.level === 'normal'
                ? 'Semua parameter dalam batas aman'
                : 'Ada parameter di luar rentang ideal';
        }

        applyKpiPillClass(document.getElementById('kpiTempBadge'), evalResult.tempStatus.level, evalResult.tempStatus.label);
        applyKpiPillClass(document.getElementById('kpiHumidityBadge'), evalResult.humStatus.level, evalResult.humStatus.label);
        applyKpiPillClass(document.getElementById('kpiAmmoniaBadge'), evalResult.ammStatus.level, evalResult.ammStatus.label);
        applyKpiPillClass(document.getElementById('kpiStatusBadge'), evalResult.overall.level, evalResult.overall.badge);

        // 3. Gauges
        const gaugeTempReading = document.getElementById('gaugeTempReading');
        const gaugeHumidityReading = document.getElementById('gaugeHumidityReading');
        const gaugeAmmoniaReading = document.getElementById('gaugeAmmoniaReading');

        if (gaugeTempReading) {
            gaugeTempReading.textContent = temp.toFixed(1);
        }
        if (gaugeHumidityReading) {
            gaugeHumidityReading.textContent = String(humidity);
        }
        if (gaugeAmmoniaReading) {
            gaugeAmmoniaReading.textContent = String(ammonia);
        }

        applyStatusPillClass(document.getElementById('gaugeTempStatus'), evalResult.tempStatus.level, evalResult.tempStatus.label);
        applyStatusPillClass(document.getElementById('gaugeHumidityStatus'), evalResult.humStatus.level, evalResult.humStatus.label);
        applyStatusPillClass(document.getElementById('gaugeAmmoniaStatus'), evalResult.ammStatus.level, evalResult.ammStatus.label);

        updateGauge(state.charts.gaugeTemp, temp, 50, evalResult.tempStatus.level === 'critical' ? '#B42318' : '#D15102');
        updateGauge(state.charts.gaugeHumidity, humidity, 100, evalResult.humStatus.level === 'critical' ? '#B42318' : '#C4835A');
        updateGauge(state.charts.gaugeAmmonia, ammonia, 100, evalResult.ammStatus.level === 'critical' ? '#B42318' : '#F07529');

        // 4. Device Status Panel
        const wifiVal = document.getElementById('wifiSignalValue');
        const wifiBar = document.getElementById('wifiSignalBar');
        const uptimeEl = document.getElementById('deviceUptimeValue');

        if (wifiVal) {
            wifiVal.textContent = connected ? `${wifiSignal}%` : '0%';
        }
        if (wifiBar) {
            wifiBar.style.width = connected ? `${wifiSignal}%` : '0%';
        }
        if (uptimeEl) {
            uptimeEl.textContent = formatUptime(uptimeSeconds);
        }

        // 5. Logs
        renderLogs();
    }

    function getLogBadgeHtml(status) {
        if (status === 'Normal') {
            return '<span class="ds-status-pill ds-status-pill--normal">Normal</span>';
        }
        if (status === 'Peringatan') {
            return '<span class="ds-status-pill ds-status-pill--warning">Peringatan</span>';
        }
        return '<span class="ds-status-pill ds-status-pill--critical">Tidak Stabil</span>';
    }

    function buildLogTableRowsHtml(rows) {
        return rows.map((row) => `
            <tr>
                <td class="ds-tabular fw-medium">${row.time}</td>
                <td class="ds-tabular fw-bold">${row.temp.toFixed(1)}°C</td>
                <td class="ds-tabular">${row.hum}%</td>
                <td class="ds-tabular">${row.amm} ppm</td>
                <td>${getLogBadgeHtml(row.status)}</td>
            </tr>
        `).join('');
    }

    function buildLogMobileCardsHtml(rows) {
        return rows.map((row) => `
            <div class="ds-mobile-log-card">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <span class="ds-xs-text fw-semibold text-muted ds-tabular">${row.time}</span>
                    ${getLogBadgeHtml(row.status)}
                </div>
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="ds-xs-text text-muted">Suhu</div>
                        <div class="fw-bold ds-tabular">${row.temp.toFixed(1)}°C</div>
                    </div>
                    <div class="col-4">
                        <div class="ds-xs-text text-muted">Kelembapan</div>
                        <div class="fw-bold ds-tabular">${row.hum}%</div>
                    </div>
                    <div class="col-4">
                        <div class="ds-xs-text text-muted">Amonia</div>
                        <div class="fw-bold ds-tabular">${row.amm} ppm</div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function renderHistoryPagination(totalItems, totalPages) {
        const listEl = document.getElementById('historyPaginationList');
        const infoEl = document.getElementById('historyPaginationInfo');

        if (infoEl) {
            if (totalItems === 0) {
                infoEl.textContent = 'Tidak ada data yang cocok';
            } else {
                const start = ((state.historyPage - 1) * state.historyPerPage) + 1;
                const end = Math.min(state.historyPage * state.historyPerPage, totalItems);
                infoEl.textContent = `Menampilkan ${start}–${end} dari ${totalItems} data`;
            }
        }

        if (!listEl) {
            return;
        }

        if (totalPages <= 1) {
            listEl.innerHTML = totalItems > 0
                ? '<li class="page-item active"><button type="button" class="page-link" data-page="1" aria-current="page">1</button></li>'
                : '';
            return;
        }

        let html = '';
        for (let p = 1; p <= totalPages; p++) {
            const isActive = p === state.historyPage;
            html += `
                <li class="page-item ${isActive ? 'active' : ''}">
                    <button type="button"
                            class="page-link js-history-page-btn"
                            data-page="${p}"
                            ${isActive ? 'aria-current="page"' : ''}
                            aria-label="Halaman ${p}">${p}</button>
                </li>
            `;
        }
        listEl.innerHTML = html;
    }

    function renderLogs() {
        const recentBody = document.getElementById('recentLogsTableBody');
        const recentMobile = document.getElementById('recentLogsMobileList');
        const fullBody = document.getElementById('fullHistoryTableBody');
        const fullMobile = document.getElementById('fullHistoryMobileList');

        if (recentBody && recentMobile) {
            const topRows = state.logs.slice(0, 5);
            recentBody.innerHTML = buildLogTableRowsHtml(topRows);
            recentMobile.innerHTML = buildLogMobileCardsHtml(topRows);
        }

        if (fullBody && fullMobile) {
            const filterEl = document.getElementById('historyStatusFilter');
            const filterVal = filterEl ? filterEl.value : 'all';
            const filtered = filterVal === 'all'
                ? state.logs
                : state.logs.filter((r) => r.status === filterVal);

            const totalItems = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / state.historyPerPage));
            state.historyPage = clamp(state.historyPage, 1, totalPages);

            const startIdx = (state.historyPage - 1) * state.historyPerPage;
            const pageRows = filtered.slice(startIdx, startIdx + state.historyPerPage);

            const countChip = document.getElementById('fullHistoryCountChip');
            if (countChip) {
                countChip.textContent = `${totalItems} Entri`;
            }

            if (pageRows.length === 0) {
                fullBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data log untuk status ini.</td></tr>';
                fullMobile.innerHTML = '<div class="ds-mobile-log-card text-center text-muted py-3">Tidak ada data log untuk status ini.</div>';
            } else {
                fullBody.innerHTML = buildLogTableRowsHtml(pageRows);
                fullMobile.innerHTML = buildLogMobileCardsHtml(pageRows);
            }

            renderHistoryPagination(totalItems, totalPages);
        }
    }

    /* ----------------------------------------------------------------------
       Live Simulation Tick
       ---------------------------------------------------------------------- */
    function tickSimulation() {
        if (!state.simulationRunning || !state.current.connected) {
            return;
        }

        if (state.scenario === 'warning') {
            state.current.temp = Number(clamp(state.current.temp + (Math.random() > 0.5 ? 0.1 : -0.1), 38.2, 38.7).toFixed(1));
            state.current.humidity = clamp(state.current.humidity + (Math.random() > 0.5 ? 1 : -1), 50, 54);
            state.current.ammonia = clamp(state.current.ammonia + (Math.random() > 0.5 ? 1 : -1), 25, 31);
        } else {
            const tempDelta = (Math.random() - 0.5) * 0.2;
            const humDelta = Math.round((Math.random() - 0.5) * 2);
            const ammDelta = Math.round((Math.random() - 0.5) * 2);

            state.current.temp = Number(clamp(state.current.temp + tempDelta, 37.2, 37.8).toFixed(1));
            state.current.humidity = clamp(state.current.humidity + humDelta, 62, 68);
            state.current.ammonia = clamp(state.current.ammonia + ammDelta, 10, 15);
        }

        state.current.wifiSignal = clamp(state.current.wifiSignal + Math.round((Math.random() - 0.5) * 4), 80, 96);
        state.current.uptimeSeconds += 4;
        state.current.lastUpdated = new Date();

        // Update 1h chart series with live reading
        const series1h = state.seriesByPeriod['1h'];
        if (series1h) {
            series1h.labels.shift();
            series1h.labels.push(formatTimeWithSeconds(state.current.lastUpdated));
            series1h.temps.shift();
            series1h.temps.push(state.current.temp);
            series1h.hums.shift();
            series1h.hums.push(state.current.humidity);
            series1h.amms.shift();
            series1h.amms.push(state.current.ammonia);

            if (state.activePeriod === '1h') {
                refreshHistoryCharts();
            }
        }

        // Prepend latest reading to logs (keep max 20 entries)
        const evalRes = evaluateParameters();
        const logStatus = evalRes.overall.level === 'normal'
            ? 'Normal'
            : (evalRes.overall.level === 'warning' ? 'Peringatan' : 'Tidak Stabil');

        state.logs.unshift({
            time: formatDateTime(state.current.lastUpdated),
            temp: state.current.temp,
            hum: state.current.humidity,
            amm: state.current.ammonia,
            status: logStatus
        });
        if (state.logs.length > 45) {
            state.logs.pop();
        }

        renderAll();
    }

    /* ----------------------------------------------------------------------
       Event Bindings & Interactive Controls
       ---------------------------------------------------------------------- */
    function initSidebarToggle() {
        const btn = document.getElementById('sidebarCollapseBtn');
        if (!btn) {
            return;
        }

        try {
            const saved = localStorage.getItem(STORAGE_KEY_SIDEBAR);
            if (saved === 'collapsed' && window.innerWidth >= 992) {
                document.body.classList.add('is-sidebar-collapsed');
            } else if (saved === 'expanded' && window.innerWidth >= 768 && window.innerWidth < 992) {
                document.body.classList.add('is-sidebar-expanded');
            }
        } catch (e) {
            // Ignore
        }

        btn.addEventListener('click', () => {
            if (window.innerWidth >= 992) {
                document.body.classList.toggle('is-sidebar-collapsed');
                try {
                    localStorage.setItem(
                        STORAGE_KEY_SIDEBAR,
                        document.body.classList.contains('is-sidebar-collapsed') ? 'collapsed' : 'expanded'
                    );
                } catch (e) { /* Ignore */ }
            } else if (window.innerWidth >= 768) {
                document.body.classList.toggle('is-sidebar-expanded');
            }

            setTimeout(() => {
                Object.values(state.charts).forEach((chart) => {
                    if (chart) {
                        chart.resize();
                    }
                });
            }, 240);
        });
    }

    function bindInteractions() {
        // Period filter buttons
        document.querySelectorAll('.ds-period-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.ds-period-btn').forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                state.activePeriod = btn.getAttribute('data-period') || '1h';
                refreshHistoryCharts();
            });
        });

        // Ping Device Button
        document.querySelectorAll('.js-ping-device').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (typeof Swal === 'undefined') {
                    return;
                }
                if (!state.current.connected) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Perangkat Tidak Merespons',
                        text: 'Simulasi ESP32 saat ini dalam status terputus. Klik badge ESP32 di navbar untuk menyambungkan kembali.',
                        confirmButtonColor: '#D15102'
                    });
                    return;
                }
                Swal.fire({
                    icon: 'success',
                    title: 'Koneksi ESP32 Stabil',
                    html: `Perangkat <strong>DS-INC01-ESP32</strong> merespons dalam <strong>24 ms</strong>.<br>Kekuatan sinyal Wi-Fi: <strong>${state.current.wifiSignal}%</strong> (Simulasi).`,
                    confirmButtonColor: '#D15102'
                });
            });
        });

        // Full History Filter, Numeric Pagination & CSV Preview Export
        const historyFilter = document.getElementById('historyStatusFilter');
        if (historyFilter) {
            historyFilter.addEventListener('change', () => {
                state.historyPage = 1;
                renderLogs();
            });
        }

        const paginationList = document.getElementById('historyPaginationList');
        if (paginationList) {
            paginationList.addEventListener('click', (e) => {
                const pageBtn = e.target.closest('.js-history-page-btn');
                if (!pageBtn) {
                    return;
                }
                const targetPage = Number(pageBtn.getAttribute('data-page'));
                if (targetPage >= 1) {
                    state.historyPage = targetPage;
                    renderLogs();
                }
            });
        }

        const exportBtn = document.getElementById('exportCsvPreviewBtn');
        if (exportBtn) {
            exportBtn.addEventListener('click', () => {
                const header = 'Waktu Pembacaan,Suhu (C),Kelembapan (%),Gas Amonia (ppm),Status\n';
                const rows = state.logs.map((r) => `"${r.time}",${r.temp},${r.hum},${r.amm},"${r.status}"`).join('\n');
                const blob = new Blob([header + rows], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', 'riwayat-sensor-inkubator-simulasi.csv');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'File CSV simulasi berhasil diunduh',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        }

        // Settings Form
        const settingsForm = document.getElementById('settingsForm');
        if (settingsForm) {
            const tempMinInput = document.getElementById('settingTempMin');
            const tempMaxInput = document.getElementById('settingTempMax');
            const humMinInput = document.getElementById('settingHumMin');
            const humMaxInput = document.getElementById('settingHumMax');
            const ammMaxInput = document.getElementById('settingAmmoniaMax');

            tempMinInput.value = state.thresholds.tempMin;
            tempMaxInput.value = state.thresholds.tempMax;
            humMinInput.value = state.thresholds.humMin;
            humMaxInput.value = state.thresholds.humMax;
            ammMaxInput.value = state.thresholds.ammoniaMax;

            settingsForm.addEventListener('submit', (e) => {
                e.preventDefault();
                state.thresholds = {
                    tempMin: parseFloat(tempMinInput.value) || DEFAULT_THRESHOLDS.tempMin,
                    tempMax: parseFloat(tempMaxInput.value) || DEFAULT_THRESHOLDS.tempMax,
                    humMin: parseInt(humMinInput.value, 10) || DEFAULT_THRESHOLDS.humMin,
                    humMax: parseInt(humMaxInput.value, 10) || DEFAULT_THRESHOLDS.humMax,
                    ammoniaMax: parseInt(ammMaxInput.value, 10) || DEFAULT_THRESHOLDS.ammoniaMax
                };
                saveThresholds(state.thresholds);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pengaturan Disimpan',
                        text: 'Ambang batas baru disimpan di penyimpanan lokal browser untuk preview UI.',
                        confirmButtonColor: '#D15102'
                    });
                }
            });

            const resetBtn = document.getElementById('resetSettingsBtn');
            if (resetBtn) {
                resetBtn.addEventListener('click', () => {
                    state.thresholds = { ...DEFAULT_THRESHOLDS };
                    saveThresholds(state.thresholds);
                    tempMinInput.value = DEFAULT_THRESHOLDS.tempMin;
                    tempMaxInput.value = DEFAULT_THRESHOLDS.tempMax;
                    humMinInput.value = DEFAULT_THRESHOLDS.humMin;
                    humMaxInput.value = DEFAULT_THRESHOLDS.humMax;
                    ammMaxInput.value = DEFAULT_THRESHOLDS.ammoniaMax;

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'info',
                            title: 'Pengaturan dikembalikan ke default',
                            showConfirmButton: false,
                            timer: 1800
                        });
                    }
                });
            }
        }

        // Logout Trigger
        document.querySelectorAll('.js-logout-trigger').forEach((btn) => {
            btn.addEventListener('click', () => {
                const logoutForm = document.getElementById('logoutForm');
                if (typeof Swal === 'undefined') {
                    if (logoutForm) {
                        logoutForm.submit();
                    }
                    return;
                }
                Swal.fire({
                    icon: 'question',
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin keluar dari sistem?',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#D15102',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {
                    if (result.isConfirmed && logoutForm) {
                        logoutForm.submit();
                    }
                });
            });
        });
    }

    /* ----------------------------------------------------------------------
       Bootstrap Initialization
       ---------------------------------------------------------------------- */
    document.addEventListener('DOMContentLoaded', () => {
        const loginSuccessMsg = document.body.getAttribute('data-login-success');
        if (loginSuccessMsg && typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: loginSuccessMsg,
                showConfirmButton: false,
                timer: 2600
            });
        }

        initSidebarToggle();
        initGauges();
        initHistoryCharts();
        bindInteractions();
        renderAll();

        setInterval(tickSimulation, 4000);
    });
})();
