<?php
    $user = Auth::user();
    $getName = $getName ?? null;
    $profileSrc = null;
    if (!empty($user->userImg)) {
        $profileSrc = asset('/public/images/' . $user->userImg);
    } elseif (!empty($user->photo)) {
        $profileSrc = asset('/public/images/' . $user->photo);
    }
    $initials = strtoupper(substr($user->name ?? 'U', 0, 1));

    // ── Dashboard stats (fallbacks keep this safe if not passed from controller) ──
    $totalProducts   = $totalProducts   ?? 0;
    $dailySales      = $dailySales      ?? 0;
    $monthlySales    = $monthlySales    ?? 0;

    // Chart data — pass $dailySeries / $monthlySeries from controller, or fallback to empty
    $dailyLabels     = $dailyLabels     ?? ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
    $dailyValues     = $dailyValues     ?? [0,0,0,0,0,0,0];
    $monthlyLabels   = $monthlyLabels   ?? ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    $monthlyValues   = $monthlyValues   ?? [0,0,0,0,0,0,0,0,0,0,0,0];

    // Sanitize: force any negative value to 0 so the chart never dips below the axis
    $dailyValues     = array_map(fn($v) => max(0, (float) $v), $dailyValues);
    $monthlyValues   = array_map(fn($v) => max(0, (float) $v), $monthlyValues);
?>

<style>
    /* =========================================================
       KESSY POS BLUE THEME — Dashboard blocks
       ========================================================= */
    :root {
        --navy:         #084b87;
        --navy-mid:     #0756a6;
        --navy-light:   #0b66b2;
        --amber:        #0b65b1;
        --amber-pale:   #e8f2fc;
        --emerald:      #07866b;
        --emerald-pale: #e5f7f1;
        --rose:         #e5485d;
        --rose-pale:    #fff0f1;
        --violet:       #7844d6;
        --violet-pale:  #f1ebff;
        --slate-50:     #f5f9fd;
        --slate-100:    #edf3f9;
        --slate-200:    #dce7f1;
        --slate-300:    #c5d5e5;
        --slate-400:    #8da4bb;
        --slate-500:    #607b96;
        --slate-600:    #45627e;
        --slate-700:    #2d4c69;
        --slate-800:    #183a5a;
        --white:        #ffffff;
        --r:    6px;
        --r-lg: 8px;
        --shadow-sm: 0 2px 8px rgba(8,61,108,.06);
        --shadow-md: 0 5px 16px rgba(8,61,108,.09);
        --shadow-lg: 0 10px 28px rgba(8,61,108,.13);
    }

    /* ── Welcome Banner ── */
    .dash-hero {
        background: linear-gradient(120deg, #064b86 0%, #0870bd 100%);
        border-radius: var(--r-lg);
        padding: 1.1rem 1.25rem;
        margin-bottom: .85rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(8,61,108,.18);
    }
    .dash-hero::before {
        content: '';
        position: absolute;
        top: -60%;
        right: -8%;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,.08) 0%, transparent 70%);
        pointer-events: none;
    }
    .dash-hero::after {
        content: '';
        position: absolute;
        bottom: -50%;
        left: 25%;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,.04) 0%, transparent 70%);
        pointer-events: none;
    }
    .dash-hero-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        position: relative;
        z-index: 1;
    }
    .dash-hero-left {
        display: flex;
        align-items: center;
        gap: .9rem;
        min-width: 0;
    }
    .dash-avatar {
        width: 64px;
        height: 64px;
        border-radius: var(--r-lg);
        background: rgba(255,255,255,.15);
        border: 1.5px solid rgba(255,255,255,.25);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
        color: #fff;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1;
    }
    .dash-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .dash-welcome {
        color: rgba(255,255,255,.85);
        font-size: .72rem;
        font-weight: 500;
        letter-spacing: .04em;
        margin-bottom: .15rem;
    }
    .dash-name {
        color: #fff;
        font-size: 1.35rem;
        font-weight: 700;
        letter-spacing: -.35px;
        margin: 0 0 .3rem;
    }
    .dash-role {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        background: rgba(255,255,255,.15);
        color: #fff;
        padding: .22rem .7rem;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 600;
        backdrop-filter: blur(4px);
    }
    .dash-role i { font-size: .72rem; }
    .dash-shop {
        color: rgba(255,255,255,.75);
        font-size: .72rem;
        margin-top: .35rem;
    }
    .dash-shop i { font-size: .68rem; margin-right: .25rem; }

    .dash-hero-right {
        text-align: right;
        color: #fff;
    }
    .dash-date {
        color: rgba(255,255,255,.7);
        font-size: .7rem;
        font-weight: 500;
        margin-bottom: .15rem;
    }
    .dash-date i { font-size: .68rem; margin-right: .25rem; }
    .dash-clock {
        font-family: 'DM Mono', monospace;
        font-size: 1.35rem;
        font-weight: 700;
        letter-spacing: .04em;
        color: #fff;
    }

    /* ── Stat cards ── */
    .dash-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .7rem;
        margin-bottom: .85rem;
    }
    @media (max-width: 900px) {
        .dash-stats { grid-template-columns: repeat(2, minmax(0,1fr)); }
        .dash-stats .stat-card:last-child { grid-column: span 2; }
    }
    @media (max-width: 600px) {
        .dash-stats { grid-template-columns: 1fr; }
        .dash-stats .stat-card:last-child { grid-column: auto; }
    }

    .stat-card {
        background: var(--white);
        border: 1px solid #dce7f1;
        border-radius: var(--r-lg);
        padding: .8rem .95rem;
        box-shadow: 0 2px 7px rgba(8,61,108,.045);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        min-height: 88px;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: #cfe0ef;
    }
    .stat-card.blue    { background: #eff6ff; }
    .stat-card.emerald { background: #effaf6; }
    .stat-card.violet  { background: #f1f5ff; }

    .stat-info { flex: 1; min-width: 0; }
    .stat-label {
        font-size: .68rem;
        font-weight: 600;
        color: #59748f;
        margin-bottom: .18rem;
    }
    .stat-value {
        font-family: 'DM Sans', sans-serif;
        font-size: 1.45rem;
        font-weight: 700;
        color: #084b87;
        letter-spacing: -.35px;
        line-height: 1.12;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .stat-trend {
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        font-size: .66rem;
        color: #6b849c;
        margin-top: .22rem;
    }
    .stat-trend i { font-size: .62rem; }
    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .stat-icon.blue    { background: #0866b2; }
    .stat-icon.emerald { background: var(--emerald); }
    .stat-icon.violet  { background: #7146cf; }

    /* ── Chart card ── */
    .dash-chart-card {
        background: var(--white);
        border: 1px solid #dce7f1;
        border-radius: var(--r-lg);
        box-shadow: 0 2px 7px rgba(8,61,108,.045);
        overflow: hidden;
        margin-bottom: .85rem;
    }
    .dash-chart-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .75rem .9rem;
        border-bottom: 1px solid #dce7f1;
        flex-wrap: wrap;
        gap: .6rem;
    }
    .dash-chart-title {
        display: flex;
        align-items: center;
        gap: .45rem;
        font-size: .96rem;
        font-weight: 700;
        color: var(--navy);
        letter-spacing: -.2px;
    }
    .dash-chart-title::before {
        content: '';
        width: 3px;
        height: 17px;
        background: #0b68b4;
        border-radius: 2px;
        display: inline-block;
    }
    .chart-toggle {
        display: flex;
        gap: .3rem;
        background: #f5f9fd;
        padding: 3px;
        border-radius: var(--r);
        border: 1px solid #dce7f1;
    }
    .chart-toggle button {
        border: none;
        background: transparent;
        color: #607b96;
        font-family: inherit;
        font-size: .72rem;
        font-weight: 600;
        padding: .3rem .7rem;
        border-radius: 5px;
        cursor: pointer;
        transition: all .15s;
    }
    .chart-toggle button:hover { color: #0756a6; }
    .chart-toggle button.active {
        background: #0866b2;
        color: #fff;
        box-shadow: 0 2px 6px rgba(8,102,178,.25);
    }
    .dash-chart-body {
        padding: .9rem;
        position: relative;
        height: 340px;
    }
    @media (max-width: 600px) {
        .dash-chart-body { height: 260px; }
    }

    /* Time-of-day helpers for hero */
    @media (max-width: 768px) {
        .dash-hero { padding: .9rem 1rem; }
        .dash-hero-inner { gap: .75rem; }
        .dash-hero-right { text-align: left; width: 100%; }
        .dash-name { font-size: 1.15rem; }
        .dash-avatar { width: 54px; height: 54px; font-size: 1.1rem; }
        .dash-clock { font-size: 1.15rem; }
    }
</style>

<div class="row mb-2">
    <div class="col-12">
        <!-- ═══════════════ Welcome Banner ═══════════════ -->
        <div class="dash-hero">
            <div class="dash-hero-inner">
                <div class="dash-hero-left">
                    <div class="dash-avatar">
                        <?php if($profileSrc): ?>
                            <img src="<?php echo e($profileSrc); ?>" alt="<?php echo e($user->name); ?>">
                        <?php else: ?>
                            <?php echo e($initials); ?>

                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="dash-welcome">Welcome back 👋</div>
                        <h2 class="dash-name"><?php echo e($user->name); ?></h2>
                        <span class="dash-role">
                            <i class="bi bi-shield-check"></i> <?php echo e($user->levelStatus); ?>

                        </span>
                        <?php if(!empty($getName->bName)): ?>
                            <div class="dash-shop">
                                <i class="bi bi-shop"></i> <?php echo e($getName->bName); ?>

                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="dash-hero-right">
                    <p class="dash-date">
                        <i class="bi bi-calendar3"></i><?php echo e(date('l, F j, Y')); ?>

                    </p>
                    <span id="dashboardTime" class="dash-clock">00:00:00</span>
                </div>
            </div>
        </div>

        <!-- ═══════════════ Stat Cards ═══════════════ -->
        <div class="dash-stats">
            <div class="stat-card blue">
                <div class="stat-info">
                    <div class="stat-label">Total Products</div>
                    <div class="stat-value"><?php echo e(number_format($totalProducts)); ?></div>
                    <div class="stat-trend"><i class="bi bi-box-seam"></i> Active catalog</div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-box-seam-fill"></i></div>
            </div>

            <div class="stat-card emerald">
                <div class="stat-info">
                    <div class="stat-label">Daily Sales</div>
                    <div class="stat-value">Tsh <?php echo e(number_format($dailySales, 2)); ?></div>
                    <div class="stat-trend"><i class="bi bi-arrow-up"></i> Today</div>
                </div>
                <div class="stat-icon emerald"><i class="bi bi-graph-up-arrow"></i></div>
            </div>

            <div class="stat-card violet">
                <div class="stat-info">
                    <div class="stat-label">Monthly Sales</div>
                    <div class="stat-value">Tsh <?php echo e(number_format($monthlySales, 2)); ?></div>
                    <div class="stat-trend"><i class="bi bi-calendar-month"></i> <?php echo e(date('F Y')); ?></div>
                </div>
                <div class="stat-icon violet"><i class="bi bi-bar-chart-fill"></i></div>
            </div>
        </div>

        <!-- ═══════════════ Line Chart ═══════════════ -->
        <div class="dash-chart-card">
            <div class="dash-chart-head">
                <div class="dash-chart-title">Sales Overview</div>
                <div class="chart-toggle" role="group" aria-label="Chart range">
                    <button type="button" id="btnDaily" class="active">Daily</button>
                    <button type="button" id="btnMonthly">Monthly</button>
                </div>
            </div>
            <div class="dash-chart-body">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    // ── Live clock (preserved from original) ──
    document.addEventListener('DOMContentLoaded', function () {
        function updateDashboardTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const el = document.getElementById('dashboardTime');
            if (el) el.textContent = `${hours}:${minutes}:${seconds}`;
        }
        updateDashboardTime();
        setInterval(updateDashboardTime, 1000);
    });

    // ── Sales Chart ──
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('salesChart');
        if (!canvas || typeof Chart === 'undefined') return;

        // Sanitize: floor negatives to 0 so nothing is plotted below the axis
        const clampPos = (arr) => (arr || []).map(v => Math.max(0, Number(v) || 0));

        const dailyLabels = <?php echo json_encode($dailyLabels, 15, 512) ?>;
        const dailyValues = clampPos(<?php echo json_encode($dailyValues, 15, 512) ?>);
        const monthlyLabels = <?php echo json_encode($monthlyLabels, 15, 512) ?>;
        const monthlyValues = clampPos(<?php echo json_encode($monthlyValues, 15, 512) ?>);

        // Format numbers as Tsh
        const fmtTsh = (v) => 'Tsh ' + Number(v || 0).toLocaleString();

        const ctx = canvas.getContext('2d');

        // Gradient fill under the line
        function makeGradient(context) {
            const g = context.createLinearGradient(0, 0, 0, 340);
            g.addColorStop(0, 'rgba(8, 102, 178, 0.20)');
            g.addColorStop(1, 'rgba(8, 102, 178, 0.01)');
            return g;
        }

        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'Sales',
                    data: dailyValues,
                    borderColor: '#0866b2',
                    backgroundColor: makeGradient(ctx),
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#0866b2',
                    pointBorderWidth: 2,
                    pointHoverBackgroundColor: '#0866b2',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0b1e3d',
                        titleColor: '#fff',
                        bodyColor: '#dce7f1',
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: (ctx) => fmtTsh(ctx.parsed.y)
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            color: '#607b96',
                            font: { size: 11, family: 'DM Sans' }
                        }
                    },
                    y: {
                        beginAtZero: true,          // axis starts at 0
                        min: 0,                     // hard floor — no negative ticks
                        grace: '5%',                // small headroom above the max
                        grid: {
                            color: 'rgba(220, 231, 241, 0.6)',
                            drawBorder: false
                        },
                        border: { display: false },
                        ticks: {
                            color: '#607b96',
                            font: { size: 11, family: 'DM Sans' },
                            // Never render a negative tick label
                            callback: (v) => {
                                if (v < 0) return '';
                                if (v >= 1000000) return (v / 1000000).toFixed(1) + 'M';
                                if (v >= 1000) return (v / 1000).toFixed(0) + 'k';
                                return v;
                            }
                        }
                    }
                }
            }
        });

        // ── Daily / Monthly toggle ──
        const btnDaily = document.getElementById('btnDaily');
        const btnMonthly = document.getElementById('btnMonthly');

        function setMode(mode) {
            if (mode === 'daily') {
                chart.data.labels = dailyLabels;
                chart.data.datasets[0].data = dailyValues;
                btnDaily.classList.add('active');
                btnMonthly.classList.remove('active');
            } else {
                chart.data.labels = monthlyLabels;
                chart.data.datasets[0].data = monthlyValues;
                btnMonthly.classList.add('active');
                btnDaily.classList.remove('active');
            }
            chart.update();
        }

        if (btnDaily) btnDaily.addEventListener('click', () => setMode('daily'));
        if (btnMonthly) btnMonthly.addEventListener('click', () => setMode('monthly'));
    });
</script><?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/dashboard.blade.php ENDPATH**/ ?>