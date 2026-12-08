<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Comparison - <?php echo e(config("app.name")); ?></title>
    <?php echo $__env->make('links', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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
            --sky:          #0874c5;
            --sky-pale:     #e8f3ff;
            --slate-50:     #f5f9fd;
            --slate-100:    #edf3f9;
            --slate-200:    #dce7f1;
            --slate-300:    #c5d5e5;
            --slate-400:    #8da4bb;
            --slate-500:    #607b96;
            --slate-600:    #45627e;
            --slate-800:    #183a5a;
            --white:        #ffffff;
            --font:         'Sora', system-ui, sans-serif;
            --mono:         'JetBrains Mono', monospace;
            --r: 8px; --r-lg: 12px; --r-xl: 16px;
        }

        body {
            background: #f3f7fb;
            color: var(--slate-800);
            min-height: 100vh;
            font-family: var(--font);
            font-size: 14px;
            line-height: 1.6;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--slate-300); border-radius: 10px; }

        .wrap { padding: 1.1rem 1.25rem 1.5rem; max-width: 1800px; margin: 0 auto; }

        .pg-header {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-mid) 100%);
            border-radius: var(--r-xl);
            padding: 1rem 1.5rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 8px 32px rgba(11, 30, 61, 0.25);
            color: var(--white);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pg-left { display: flex; align-items: center; gap: 10px; position: relative; z-index: 1; }
        .header-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; background: rgba(245,158,11,0.2); border: 1px solid rgba(245,158,11,0.35);
            color: var(--amber);
            flex-shrink: 0;
        }
        .pg-title { color: var(--white); font-size: 1.35rem; font-weight: 700; margin: 0; letter-spacing: -0.01em; }
        .pg-title span { color: var(--amber); }
        .pg-title-text p  { font-size: .78rem; color: rgba(255,255,255,0.8); font-weight: 400; letter-spacing: 0.01em; margin-top: 1px; }
        .pg-right { display: flex; gap: 8px; align-items: center; position: relative; z-index: 1; flex-wrap: wrap; }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 0.5rem 1rem;
            border-radius: var(--r);
            border: 1.5px solid rgba(255,255,255,0.4);
            background: rgba(255,255,255,0.1);
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.25); color: var(--white); border-color: var(--white); }

        .filters-card {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--r-lg);
            box-shadow: 0 2px 7px rgba(8, 61, 108, .045);
            padding: .8rem .95rem;
            margin-bottom: 1rem;
        }
        .filters-row {
            display: flex;
            gap: .7rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .filter-group { flex: 1; min-width: 150px; }
        .filter-label {
            display: block;
            font-size: .72rem;
            font-weight: 600;
            color: var(--slate-500);
            margin-bottom: .25rem;
            text-transform: uppercase;
            letter-spacing: .02em;
        }
        .filter-input {
            width: 100%;
            padding: .5rem .7rem;
            border: 1px solid #d4e1ed;
            border-radius: var(--r);
            font-size: .8rem;
            background: #fff;
            font-family: inherit;
        }
        .filter-input:focus { outline: none; border-color: var(--navy-light); }

        .btn-compare {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .58rem 1.1rem;
            font-size: .78rem;
            font-weight: 600;
            background: var(--navy);
            color: #fff;
            border: 1px solid var(--navy);
            border-radius: var(--r);
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-compare:hover { background: var(--navy-light); }
        .btn-compare:disabled { opacity: .5; cursor: not-allowed; }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: .8rem;
            margin-bottom: 1rem;
        }
        .summary-card {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--r-lg);
            padding: .85rem 1rem;
            box-shadow: 0 2px 7px rgba(8, 61, 108, .045);
        }
        .summary-card .label {
            font-size: .7rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            letter-spacing: .03em;
            margin-bottom: .3rem;
        }
        .summary-card .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--navy);
            font-variant-numeric: tabular-nums;
        }
        .summary-card .value.match { color: var(--emerald); }
        .summary-card .value.different { color: var(--amber); }
        .summary-card .value.missing { color: var(--rose); }

        .alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .7rem .9rem;
            border-radius: var(--r);
            margin-bottom: .85rem;
            font-size: .78rem;
            font-weight: 500;
        }
        .alert-success { background: var(--emerald-pale); color: #056f58; border-left: 3px solid var(--emerald); }
        .alert-danger  { background: var(--rose-pale);    color: #c9314a; border-left: 3px solid var(--rose); }
        .alert-info    { background: var(--violet-pale); color: #5b21b6; border-left: 3px solid var(--violet); }
        .close-btn { background: none; border: none; cursor: pointer; color: inherit; font-size: 1.05rem; opacity: .6; line-height: 1; }
        .close-btn:hover { opacity: 1; }

        .table-panel {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--r-lg);
            box-shadow: 0 2px 7px rgba(8, 61, 108, .045);
            overflow: hidden;
            margin-bottom: 1rem;
            display: none;
        }
        .table-panel.visible { display: block; }
        .table-scroll { overflow-x: auto; }
        table.compare-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .78rem;
        }
        table.compare-table thead th {
            background: var(--slate-50);
            color: var(--slate-500);
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: .75rem .85rem;
            border-bottom: 2px solid #dce7f1;
            text-align: left;
            white-space: nowrap;
        }
        table.compare-table tbody td {
            padding: .75rem .85rem;
            border-bottom: 1px solid #ecf0f5;
            vertical-align: middle;
            color: var(--slate-800);
        }
        table.compare-table tbody tr:hover td { background: #f8fafc; }
        table.compare-table tbody tr:last-child td { border-bottom: none; }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-size: .7rem;
            font-weight: 600;
            padding: .2rem .6rem;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: .02em;
        }
        .status-match { background: var(--emerald-pale); color: #056f58; }
        .status-different { background: #fef3c7; color: #92400e; }
        .status-missing-main { background: var(--rose-pale); color: #c9314a; }
        .status-missing-local { background: var(--violet-pale); color: #5b21b6; }

        .diff-positive { color: var(--emerald); font-weight: 600; }
        .diff-negative { color: var(--rose); font-weight: 600; }
        .diff-zero { color: var(--slate-500); }

        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--slate-400);
        }
        .empty-state i { font-size: 3.5rem; display: block; margin-bottom: 1rem; opacity: .25; }
        .empty-state-title { font-size: 1.1rem; font-weight: 600; color: var(--slate-600); margin-bottom: .4rem; }
        .empty-state p { font-size: .9rem; max-width: 420px; margin: 0 auto 1.5rem; line-height: 1.6; }

        .mono { font-family: var(--mono); font-size: .78rem; }

        .api-status-bar {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .5rem .9rem;
            background: var(--slate-100);
            border-radius: var(--r);
            font-size: .75rem;
            font-weight: 500;
            color: var(--slate-600);
            margin-bottom: .5rem;
        }
        .status-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--slate-400);
        }
        .status-dot.loading { background: var(--amber); animation: pulse 1.5s infinite; }
        .status-dot.success { background: var(--emerald); }
        .status-dot.error { background: var(--rose); }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

        .result-box {
            padding: 0 1.25rem 1rem;
        }
    </style>
</head>
<body>
    <?php echo $__env->make('sidenav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<main class="main-content">
    <div class="wrap">

        <div class="pg-header">
            <div class="pg-left">
                <div class="header-icon"><i class="bi bi-check2-square"></i></div>
                <div class="pg-title-wrap">
                    <h1 class="pg-title">Supplier Comparison <span>Local vs MainStore</span></h1>
                    <p class="pg-subtitle">Compare your local supplier credits against MainStore API supplier credits summary.</p>
                </div>
            </div>
            <div class="pg-right">
                <a href="/supplier-debts" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Supplier Debts</a>
            </div>
        </div>

        <div class="filters-card">
            <div class="filters-row">
                <div class="filter-group">
                    <label class="filter-label">API From</label>
                    <input type="date" id="apiFromDate" class="filter-input" value="<?php echo e($dateFrom); ?>">
                </div>
                <div class="filter-group">
                    <label class="filter-label">API To</label>
                    <input type="date" id="apiToDate" class="filter-input" value="<?php echo e($dateTo); ?>">
                </div>
                <div class="filter-group">
                    <label class="filter-label">Shop</label>
                    <select id="comparisonShop" class="filter-input">
                        <option value="">All shops</option>
                        <?php $__currentLoopData = $shops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $shopId = is_object($shop) ? ($shop->id ?? null) : (is_array($shop) ? ($shop['id'] ?? null) : $shop);
                                $shopName = is_object($shop) ? ($shop->name ?? 'Shop') : (is_array($shop) ? ($shop['name'] ?? 'Shop') : 'Shop');
                            ?>
                            <option value="<?php echo e($shopId); ?>" <?php echo e($shopId == $selectedShopId ? 'selected' : ''); ?>><?php echo e($shopName); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Supplier</label>
                    <select id="comparisonSupplier" class="filter-input">
                        <option value="">All suppliers</option>
                        <?php $__currentLoopData = $allSuppliers ?? $localSuppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $sid = is_object($s) ? ($s->id ?? null) : (isset($s['supplier_id']) ? $s['supplier_id'] : null);
                                $sname = is_object($s) ? ($s->name ?? '') : (isset($s['supplier_name']) ? $s['supplier_name'] : '');
                            ?>
                            <option value="<?php echo e($sid); ?>" <?php echo e($sid == (request('supplier_id') ?? '') ? 'selected' : ''); ?>><?php echo e($sname); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button class="btn-compare" id="compareBtn">
                    <i class="bi bi-arrow-repeat"></i> Compare with MainStore
                </button>
            </div>
            <div id="apiStatus" class="api-status-bar" style="display:none;margin-top:.75rem;">
                <div class="status-dot" id="statusDot"></div>
                <span id="statusText">Fetching from MainStore...</span>
            </div>
        </div>

        <div id="resultAlert" class="alert alert-info" style="display:none;"></div>

        <div class="summary-grid" id="summaryGrid" style="display:none;">
            <div class="summary-card">
                <div class="label">Total Suppliers</div>
                <div class="value" id="totalSuppliers">0</div>
            </div>
            <div class="summary-card">
                <div class="label">Matched</div>
                <div class="value match" id="matchedCount">0</div>
            </div>
            <div class="summary-card">
                <div class="label">Different</div>
                <div class="value different" id="differentCount">0</div>
            </div>
            <div class="summary-card">
                <div class="label">Missing in MainStore</div>
                <div class="value missing" id="missingMainCount">0</div>
            </div>
            <div class="summary-card">
                <div class="label">Missing in Local</div>
                <div class="value missing" id="missingLocalCount">0</div>
            </div>
        </div>

        <div class="table-panel" id="tablePanel">
            <div class="table-scroll">
                <table class="compare-table" id="comparisonTable">
                    <thead>
                        <tr>
                            <th>Supplier ID</th>
                            <th>Supplier Name</th>
                            <th class="num">Local Credit Received</th>
                            <th class="num">Local Paid</th>
                            <th class="num">Local Remaining</th>
                            <th class="num">MainStore Credit Received</th>
                            <th class="num">MainStore Paid</th>
                            <th class="num">MainStore Remaining</th>
                            <th class="num">Diff Credit</th>
                            <th class="num">Diff Paid</th>
                            <th class="num">Diff Remaining</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="comparisonTableBody"></tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const compareBtn = document.getElementById('compareBtn');
    const apiStatus = document.getElementById('apiStatus');
    const statusDot = document.getElementById('statusDot');
    const statusText = document.getElementById('statusText');
    const summaryGrid = document.getElementById('summaryGrid');
    const tablePanel = document.getElementById('tablePanel');
    const resultAlert = document.getElementById('resultAlert');
    const tableBody = document.getElementById('comparisonTableBody');

    // Local suppliers already rendered from Blade (fallback data when API not compared yet)
    const localSuppliers = <?php echo json_encode($localSuppliers ?? [], 15, 512) ?>;

    function showAlert(msg, type = 'info') {
        resultAlert.className = 'alert alert-' + type;
        resultAlert.textContent = msg;
        resultAlert.style.display = 'flex';
    }

    function hideAlert() {
        resultAlert.style.display = 'none';
    }

    compareBtn.addEventListener('click', async function () {
        const from = document.getElementById('apiFromDate').value;
        const to = document.getElementById('apiToDate').value;
        const shop = document.getElementById('comparisonShop').value;
        const supplier = document.getElementById('comparisonSupplier').value;

        hideAlert();
        summaryGrid.style.display = 'none';
        tablePanel.classList.remove('visible');

        compareBtn.disabled = true;
        const originalText = compareBtn.innerHTML;
        compareBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Comparing...';

        apiStatus.style.display = 'flex';
        statusDot.className = 'status-dot loading';
        statusText.textContent = 'Fetching supplier credits from MainStore...';

        try {
            const params = new URLSearchParams();
            if (from) params.append('start_date', from);
            if (to) params.append('end_date', to);
            if (supplier) params.append('supplier_id', supplier);

            // Fetch MainStore API supplier credits via the Laravel proxy
            const apiResp = await fetch('/mainstore/supplier-credits?' + params.toString(), {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            const apiData = await apiResp.json();

            if (!apiResp.ok || apiData.status !== 'success') {
                throw new Error(apiData.error || 'MainStore API request failed');
            }

            const mainStoreSuppliers = apiData.data && apiData.data.suppliers ? apiData.data.suppliers : [];

            // Build lookup maps from MainStore data (matched by supplier_id)
            const mainById = {};
            mainStoreSuppliers.forEach(s => {
                const id = String(s.supplier_id);
                if (!mainById[id]) {
                    mainById[id] = s;
                }
            });

            // Build local supplier map from Blade data
            const localById = {};
            (localSuppliers || []).forEach(s => {
                const id = String(s.supplier_id);
                if (!localById[id]) {
                    localById[id] = s;
                }
            });

            // Collect all supplier IDs from both sides
            const allIds = new Set([...Object.keys(localById), ...Object.keys(mainById)]);

            const comparison = [];
            allIds.forEach(id => {
                const local = localById[id] || null;
                const main = mainById[id] || null;

                const localCredit = local ? parseFloat(local.credit_received || 0) : 0;
                const localPaid = local ? parseFloat(local.paid || 0) : 0;
                const localRemaining = local ? parseFloat(local.remaining || 0) : 0;

                const mainCredit = main ? parseFloat(main.credit_received || 0) : 0;
                const mainPaid = main ? parseFloat(main.paid || 0) : 0;
                const mainRemaining = main ? parseFloat(main.remaining || 0) : 0;

                const diffCredit = mainCredit - localCredit;
                const diffPaid = mainPaid - localPaid;
                const diffRemaining = mainRemaining - localRemaining;

                let status = 'MATCH';
                if (!local) {
                    status = 'MISSING-LOCAL';
                } else if (!main) {
                    status = 'MISSING-MAIN';
                } else if (Math.abs(diffCredit) > 0.01 || Math.abs(diffPaid) > 0.01 || Math.abs(diffRemaining) > 0.01) {
                    status = 'DIFFERENT';
                }

                comparison.push({
                    supplier_id: id,
                    supplier_name: (local ? local.supplier_name : (main ? main.supplier_name : '')),
                    localCredit, localPaid, localRemaining,
                    mainCredit, mainPaid, mainRemaining,
                    diffCredit, diffPaid, diffRemaining,
                    status,
                    hasLocal: !!local,
                    hasMain: !!main,
                });
            });

            // Sort: matched first, then different, then missing
            comparison.sort((a, b) => {
                const order = { MATCH: 0, DIFFERENT: 1, 'MISSING-MAIN': 2, 'MISSING-LOCAL': 3 };
                return (order[a.status] || 0) - (order[b.status] || 0);
            });

            // Render summary
            const total = comparison.length;
            const matched = comparison.filter(c => c.status === 'MATCH').length;
            const different = comparison.filter(c => c.status === 'DIFFERENT').length;
            const missingMain = comparison.filter(c => c.status === 'MISSING-MAIN').length;
            const missingLocal = comparison.filter(c => c.status === 'MISSING-LOCAL').length;

            document.getElementById('totalSuppliers').textContent = total;
            document.getElementById('matchedCount').textContent = matched;
            document.getElementById('differentCount').textContent = different;
            document.getElementById('missingMainCount').textContent = missingMain;
            document.getElementById('missingLocalCount').textContent = missingLocal;

            // Render table
            tableBody.innerHTML = comparison.map(c => {
                const diffClass = (v) => {
                    if (Math.abs(v) < 0.01) return 'diff-zero';
                    return v > 0 ? 'diff-positive' : 'diff-negative';
                };
                const statusClass = {
                    MATCH: 'status-match',
                    DIFFERENT: 'status-different',
                    'MISSING-MAIN': 'status-missing-main',
                    'MISSING-LOCAL': 'status-missing-local',
                }[c.status] || 'status-match';

                const statusLabel = {
                    MATCH: 'Match',
                    DIFFERENT: 'Different',
                    'MISSING-MAIN': 'Missing in MainStore',
                    'MISSING-LOCAL': 'Missing in Local',
                }[c.status] || 'Match';

                const fmt = (v) => v.toFixed(2);

                return `<tr>
                    <td><span class="mono">${c.supplier_id}</span></td>
                    <td>${c.supplier_name}</td>
                    <td class="num ${diffClass(0)}">${c.hasLocal ? fmt(c.localCredit) : '—'}</td>
                    <td class="num ${diffClass(0)}">${c.hasLocal ? fmt(c.localPaid) : '—'}</td>
                    <td class="num ${diffClass(0)}">${c.hasLocal ? fmt(c.localRemaining) : '—'}</td>
                    <td class="num ${diffClass(0)}">${c.hasMain ? fmt(c.mainCredit) : '—'}</td>
                    <td class="num ${diffClass(0)}">${c.hasMain ? fmt(c.mainPaid) : '—'}</td>
                    <td class="num ${diffClass(0)}">${c.hasMain ? fmt(c.mainRemaining) : '—'}</td>
                    <td class="num ${diffClass(c.diffCredit)}">${c.hasLocal && c.hasMain ? fmt(c.diffCredit) : '—'}</td>
                    <td class="num ${diffClass(c.diffPaid)}">${c.hasLocal && c.hasMain ? fmt(c.diffPaid) : '—'}</td>
                    <td class="num ${diffClass(c.diffRemaining)}">${c.hasLocal && c.hasMain ? fmt(c.diffRemaining) : '—'}</td>
                    <td><span class="status-badge ${statusClass}">${statusLabel}</span></td>
                </tr>`;
            }).join('');

            summaryGrid.style.display = 'grid';
            tablePanel.classList.add('visible');

            statusDot.className = 'status-dot success';
            statusText.textContent = `Comparison completed: ${total} suppliers, ${matched} matched, ${different} different, ${missingMain} missing in MainStore, ${missingLocal} missing in local`;

            showAlert(`Compared ${total} supplier(s): ${matched} matched, ${different} different, ${missingMain} only in local, ${missingLocal} only in MainStore.`, 'success');

        } catch (e) {
            statusDot.className = 'status-dot error';
            statusText.textContent = 'Error: ' + e.message;
            showAlert('Comparison failed: ' + e.message, 'danger');
        } finally {
            compareBtn.disabled = false;
            compareBtn.innerHTML = originalText;
        }
    });
</script>
</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/supplier-comparison.blade.php ENDPATH**/ ?>