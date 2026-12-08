<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo e(__('messages.shop_daily_item_report')); ?> — <?php echo e(date('F d, Y', strtotime($fromDate ?? date('Y-m-d')))); ?> to <?php echo e(date('F d, Y', strtotime($toDate ?? date('Y-m-d')))); ?></title>
    <?php echo $__env->make("links", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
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
            --fuchsia:      #c026a8;
            --fuchsia-pale: #fceafa;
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
            --font:         'DM Sans', system-ui, sans-serif;
            --radius:       8px;
            --radius-sm:    6px;
            --shadow-sm:    0 2px 8px rgba(8, 61, 108, .06);
            --shadow-md:    0 5px 16px rgba(8, 61, 108, .09);
            --shadow-lg:    0 10px 28px rgba(8, 61, 108, .13);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font);
            background: #f3f7fb;
            color: var(--slate-800);
            min-height: 100vh;
            font-size: 14px;
            line-height: 1.6;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--slate-300); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--slate-400); }

        .wrap { padding: 1.1rem 1.25rem 1.5rem; max-width: 1800px; margin: 0 auto; }

        /* ── Page header ── */
        .pg-header {
            background: transparent;
            border: 0;
            border-radius: 0;
            padding: .25rem 0 .9rem;
            margin-bottom: .55rem;
            box-shadow: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            position: relative;
            overflow: visible;
        }
        .pg-header::before, .pg-header::after { display: none; }

        .pg-left { display: flex; align-items: center; gap: 10px; position: relative; z-index: 1; }
        .header-icon {
            width: 30px; height: 30px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; background: rgba(8,75,135,0.08); color: var(--navy-light);
            flex-shrink: 0;
        }
        .pg-title-text h1 { font-size: 1.42rem; font-weight: 700; color: #064b86; letter-spacing: -0.35px; margin: 0; display: flex; align-items: center; gap: 0.35rem; }
        .pg-title-text h1 span { color: #0871c2; }
        .pg-title-text p  { font-size: .78rem; color: #647f99; font-weight: 400; letter-spacing: 0.01em; margin-top: 1px; }
        .pg-right { display: flex; gap: 8px; align-items: center; position: relative; z-index: 1; flex-wrap: wrap; }

        /* ── Alerts ── */
        .alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .7rem .9rem;
            border-radius: var(--radius);
            margin-bottom: .85rem;
            font-size: .78rem;
            font-weight: 500;
        }
        .alert-success { background: var(--emerald-pale); color: #056f58; border-left: 3px solid var(--emerald); }
        .alert-danger  { background: var(--rose-pale);    color: #c9314a; border-left: 3px solid var(--rose); }
        .close-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: inherit;
            font-size: 1.05rem;
            opacity: 0.6;
            line-height: 1;
            font-family: inherit;
        }
        .close-btn:hover { opacity: 1; }

        /* ── Buttons ── */
        .btn-header {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: .58rem 1rem;
            font-size: .78rem;
            font-weight: 600;
            background: #0866b2;
            color: #fff;
            border: 1px solid #0866b2;
            border-radius: var(--radius);
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 3px 8px rgba(8, 102, 178, .18);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 0.01em;
        }
        .btn-header:hover { background: #064f91; border-color: #064f91; color: #fff; transform: translateY(-1px); }
        .btn-header:active { transform: translateY(0); }
        .btn-header-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: .58rem 1rem;
            font-size: .78rem;
            font-weight: 600;
            background: transparent;
            color: var(--slate-600);
            border: 1px solid #d4e1ed;
            border-radius: var(--radius);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 0.01em;
        }
        .btn-header-outline:hover { background: #eff6ff; border-color: #0b68b4; color: #0756a6; }

        /* ── Filters ── */
        .filters-card {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--radius-sm);
            box-shadow: 0 2px 7px rgba(8, 61, 108, .045);
            padding: .8rem .95rem;
            margin-bottom: .8rem;
        }
        .filters-row {
            display: flex;
            gap: .7rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .filter-group { flex: 1; min-width: 140px; }
        .filter-label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--slate-500);
            margin-bottom: .4rem;
        }
        .filter-ctrl {
            width: 100%;
            font-family: var(--font);
            font-size: .78rem;
            padding: .58rem .8rem .58rem 2.35rem;
            border: 1px solid #d4e1ed;
            border-radius: var(--radius);
            background: #fff;
            color: var(--slate-800);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            font-family: inherit;
        }
        .filter-ctrl:focus {
            border-color: #0b68b4;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(11,104,180,.09);
        }
        select.filter-ctrl {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%238da4bb' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3E/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.7rem center;
            padding-right: 2.25rem;
            cursor: pointer;
        }
        .filter-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            padding-bottom: 1px;
            flex-shrink: 0;
        }
        .btn-filter {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: .55rem .9rem;
            border: none;
            border-radius: var(--radius);
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
            letter-spacing: 0.01em;
            background: #0866b2;
            color: #fff;
        }
        .btn-filter:hover:not(:disabled) { background: #064f91; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(8,102,178,.25); }
        .btn-reset {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: .55rem .9rem;
            border-radius: var(--radius);
            border: 1px solid #d4e1ed;
            background: transparent;
            font-family: inherit;
            font-size: .78rem;
            color: var(--slate-600);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-reset:hover { background: #eff6ff; border-color: #0b68b4; color: #0756a6; }

        /* ── Metrics ── */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .7rem;
            margin-bottom: .85rem;
        }
        @media (max-width: 900px) { .metrics-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 480px) { .metrics-grid { grid-template-columns: 1fr; } }

        .metric-card {
            background: var(--white);
            border: 1px solid #dce8f3;
            border-radius: var(--radius);
            padding: .8rem .95rem;
            box-shadow: none;
            animation: none;
        }
        .metric-card::before { display: none; }
        .metric-card::after { width: 90px; height: 90px; opacity: .25; }
        .metric-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .metric-inner { display: flex; align-items: center; gap: .8rem; }
        .metric-icon {
            width: 30px; height: 30px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; flex-shrink: 0;
        }
        .mi-emerald { background: var(--emerald-pale); color: var(--emerald); }
        .mi-navy    { background: rgba(8,75,135,0.08); color: var(--navy-light); }
        .mi-amber   { background: var(--amber-pale); color: var(--amber); }
        .mi-violet  { background: var(--violet-pale); color: var(--violet); }
        .mc-emerald { --mc: var(--emerald); }
        .mc-navy    { --mc: var(--navy); }
        .mc-amber   { --mc: var(--amber); }
        .mc-violet  { --mc: var(--violet); }
        .metric-label {
            font-size: .68rem;
            font-weight: 700;
            color: #59748f;
            text-transform: none;
            letter-spacing: 0;
            margin-bottom: .18rem;
        }
        .metric-value {
            font-family: var(--font);
            font-size: 1.45rem;
            color: #084b87;
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -.35px;
        }
        .metric-sub {
            font-size: 10px;
            color: var(--slate-400);
            margin-top: 2px;
        }

        /* ── Panel / Table ── */
        .panel {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--radius-sm);
            box-shadow: 0 2px 7px rgba(8, 61, 108, .045);
            overflow: hidden;
        }
        .panel-head {
            padding: .75rem .9rem;
            background: #fff;
            border-bottom: 1px solid #dce7f1;
        }
        .panel-head-left { display: flex; align-items: center; gap: .6rem; }
        .panel-head-icon {
            width: 30px; height: 30px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; background: rgba(8,75,135,0.08); color: var(--navy-light);
            flex-shrink: 0;
        }
        .panel-title { font-size: .96rem; font-weight: 700; color: #084b87; margin: 0; }
        .panel-title::before {
            content: '';
            width: 3px; height: 17px;
            background: #0b68b4;
            border-radius: 2px;
            display: inline-block;
            margin-right: .4rem;
        }

        /* Table */
        .tbl-wrap {
            overflow-x: auto;
            border-radius: var(--radius-sm);
            border: 1px solid #e5edf5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .76rem;
            min-width: 1000px;
        }
        thead th {
            background: #07569b;
            color: #fff;
            font-size: .66rem;
            font-weight: 600;
            letter-spacing: .015em;
            padding: .62rem .68rem;
            border: 1px solid rgba(255,255,255,.13);
            white-space: nowrap;
            text-align: left;
        }
        thead th:last-child { text-align: right; }
        tbody td {
            padding: .52rem .68rem;
            border: 1px solid #e5edf5;
            color: #244866;
            font-size: .74rem;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) td { background: #f8fbfe; }
        tbody tr:hover td { background: #edf6ff; }
        td.text-right { text-align: right; }
        td.text-center { text-align: center; }

        .date-val { font-size: .74rem; color: #31516e; font-variant-numeric: tabular-nums; }
        .cust-name { font-weight: 600; color: #164a78; font-size: .76rem; }

        .amount-val { font-weight: 700; color: var(--navy); font-variant-numeric: tabular-nums; font-size: .74rem; }

        /* Shop group row */
        .shop-group-row td {
            background: #edf6ff !important;
            font-weight: 600;
            color: #064b86;
            text-transform: uppercase;
            letter-spacing: .04em;
            font-size: .7rem;
            padding: .6rem .68rem;
        }

        /* Status badges */
        .badge-ok   { background: var(--emerald-pale); color: var(--emerald); padding: .22rem .55rem; border-radius: 20px; font-size: .68rem; font-weight: 700; letter-spacing: .03em; }
        .badge-over { background: var(--amber-pale); color: var(--amber); padding: .22rem .55rem; border-radius: 20px; font-size: .68rem; font-weight: 700; letter-spacing: .03em; }
        .badge-bad  { background: var(--rose-pale); color: var(--rose); padding: .22rem .55rem; border-radius: 20px; font-size: .68rem; font-weight: 700; letter-spacing: .03em; }

        .txt-green { color: var(--emerald); font-weight: 600; }
        .txt-red   { color: var(--rose); font-weight: 600; }
        .txt-muted { color: var(--slate-500); }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 2.5rem 1.5rem;
            border: 1px dashed #c5d5e5;
            border-radius: var(--radius-sm);
            background: #f8fbfe;
            margin: 1rem;
        }
        .empty-icon { font-size: 2.2rem; margin-bottom: .6rem; opacity: .35; color: var(--slate-400); }
        .empty-state h4 { font-size: .9rem; font-weight: 600; color: var(--slate-600); margin-bottom: 4px; }
        .empty-state p  { font-size: .78rem; color: var(--slate-400); }

        @media (max-width: 768px) {
            .wrap { padding: .8rem; }
            .pg-header { padding: .25rem 0 .7rem; }
            .filters-row { flex-direction: column; align-items: stretch; }
            .filter-actions { width: 100%; justify-content: flex-end; }
            .metrics-grid { grid-template-columns: 1fr; }
            table { min-width: 800px; }
        }
    </style>
</head>
<body>
    <?php echo $__env->make("sidenav", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <main class="main-content">

        
        <?php if(session('success')): ?>
        <div class="alert alert-success">
            <span><?php echo e(session('success')); ?></span>
            <button class="close-btn" onclick="this.closest('.alert').remove()">×</button>
        </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <span><?php echo e(session('error')); ?></span>
            <button class="close-btn" onclick="this.closest('.alert').remove()">×</button>
        </div>
        <?php endif; ?>

        <div class="wrap">

            
            <div class="pg-header">
                <div class="pg-left">
                    <div class="header-icon"><i class="bi bi-bar-chart-fill"></i></div>
                    <div class="pg-title-text">
                        <h1>Shop Daily Item Report</h1>
                        <p>Requested, received and sold items per shop — <?php echo e(date('F d, Y', strtotime($fromDate ?? date('Y-m-d')))); ?> to <?php echo e(date('F d, Y', strtotime($toDate ?? date('Y-m-d')))); ?></p>
                    </div>
                </div>
                <div class="pg-right">
                    <a href="<?php echo e(url('shopDailyItemReport')); ?>" class="btn-header-outline">
                        <i class="bi bi-x"></i> Reset
                    </a>
                </div>
            </div>

            
            <div class="filters-card">
                <form method="GET" action="<?php echo e(url('shop-daily-item-report')); ?>">
                    <div class="filters-row">
                        <div class="filter-group">
                            <label class="filter-label">Shop</label>
                            <select name="shop" class="filter-ctrl" onchange="this.form.submit()" required>
                                <option value="">All Shops</option>
                                <option value="all" <?php echo e($shopFilter === 'all' ? 'selected' : ''); ?>>All Shops</option>
                                <?php $__currentLoopData = $allShops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($shop['id']); ?>" <?php echo e($shopFilter == $shop['id'] ? 'selected' : ''); ?>>
                                    <?php echo e($shop['name']); ?>

                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label class="filter-label">From</label>
                            <input type="date" name="from_date" class="filter-ctrl" value="<?php echo e($fromDate ?? date('Y-m-d')); ?>" max="<?php echo e(date('Y-m-d')); ?>">
                        </div>
                        <div class="filter-group">
                            <label class="filter-label">To</label>
                            <input type="date" name="to_date" class="filter-ctrl" value="<?php echo e($toDate ?? date('Y-m-d')); ?>" max="<?php echo e(date('Y-m-d')); ?>">
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn-filter">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <a href="<?php echo e(url('shopDailyItemReport')); ?>" class="btn-reset">
                                <i class="bi bi-x"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            
            <div class="metrics-grid">
                <div class="metric-card mc-navy">
                    <div class="metric-inner">
                        <div class="metric-icon mi-navy"><i class="bi bi-box-arrow-up-right"></i></div>
                        <div>
                            <div class="metric-label">Total Requested Qty</div>
                            <div class="metric-value"><?php echo e(number_format($grandTotals['requestedQty'])); ?></div>
                            <div class="metric-sub">Value: Tsh <?php echo e(number_format($grandTotals['requestValue'], 2)); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-emerald">
                    <div class="metric-inner">
                        <div class="metric-icon mi-emerald"><i class="bi bi-box-arrow-in-right"></i></div>
                        <div>
                            <div class="metric-label">Total Received Qty</div>
                            <div class="metric-value"><?php echo e(number_format($grandTotals['receivedQty'])); ?></div>
                            <div class="metric-sub">Value: Tsh <?php echo e(number_format($grandTotals['receivedValue'], 2)); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-amber">
                    <div class="metric-inner">
                        <div class="metric-icon mi-amber"><i class="bi bi-cash-stack"></i></div>
                        <div>
                            <div class="metric-label">Total Sold Qty</div>
                            <div class="metric-value"><?php echo e(number_format($grandTotals['soldQty'])); ?></div>
                            <div class="metric-sub">Value: Tsh <?php echo e(number_format($grandTotals['soldValue'], 2)); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-violet">
                    <div class="metric-inner">
                        <div class="metric-icon mi-violet"><i class="bi bi-arrow-down-up"></i></div>
                        <div>
                            <div class="metric-label">Net Difference</div>
                            <div class="metric-value"><?php echo e(number_format($grandTotals['receivedValue'] - $grandTotals['requestValue'] + $grandTotals['soldValue'] - $grandTotals['receivedValue'] - ($grandTotals['discountValue'] ?? 0), 2)); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-head-left">
                        <div class="panel-head-icon"><i class="bi bi-table"></i></div>
                        <span class="panel-title">Daily Item Summary</span>
                    </div>
                        <span class="shop-pill">
                            <i class="bi bi-shop"></i> <?php echo e($shopFilter === 'all' ? 'All Shops' : ($shopNameMap[$shopFilter] ?? $shopFilter)); ?>

                        </span>
                </div>

                <div class="tbl-wrap">
                    <?php if(empty($reportRows)): ?>
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                        <h4>No Data Found</h4>
                        <p>There are no requested, received, or sold items from <?php echo e(date('F d, Y', strtotime($fromDate ?? date('Y-m-d')))); ?> to <?php echo e(date('F d, Y', strtotime($toDate ?? date('Y-m-d')))); ?>.</p>
                    </div>
                    <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th style="width:4%;">#</th>
                                <th>Product</th>
                                <th style="width:8%;" class="text-center">Req. Qty</th>
                                <th style="width:8%;" class="text-center">Rec. Qty</th>
                                <th style="width:9%;" class="text-right">Diff Rec/Req</th>
                                <th style="width:8%;" class="text-center">Sold Qty</th>
                                <th style="width:9%;" class="text-right">Diff Sold/Rec</th>
                                <th style="width:12%;" class="text-right">Req. amount</th>
                                <th style="width:12%;" class="text-right">Rec. amount</th>
                                <th style="width:12%;" class="text-right">Total Sales</th>
                                <th style="width:10%;" class="text-right">Discount</th>
                                <th style="width:10%;" class="text-right">Offer</th>
                                <th style="width:12%;" class="text-right">Diff Val</th>
                                <th style="width:14%;" class="text-right">Mark</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $index = 1; $prevShopId = null; $shopSubtotals = ['requestedQty'=>0,'receivedQty'=>0,'soldQty'=>0,'requestValue'=>0,'receivedValue'=>0,'soldValue'=>0,'discountValue'=>0,'offerValue'=>0]; ?>
                            <?php $__currentLoopData = $reportRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $shopId = $row['shopId'];
                                    $isNewShop = $prevShopId !== null && $shopId !== $prevShopId;
                                    if ($isNewShop) {
                                        echo '<tr class="shop-group-row"><td colspan="6" style="text-align:left;">Subtotal — ' . ($shopNameMap[$prevShopId] ?? 'Unknown') . '</td>';
                                        echo '<td class="text-right">' . number_format($shopSubtotals['receivedQty'] - $shopSubtotals['requestedQty']) . '</td>';
                                        echo '<td class="text-right">' . number_format($shopSubtotals['soldQty'] - $shopSubtotals['receivedQty']) . '</td>';
                                        echo '<td class="text-right" style="color:var(--navy);">Tsh ' . number_format($shopSubtotals['requestValue'], 2) . '</td>';
                                        echo '<td class="text-right" style="color:var(--emerald);">Tsh ' . number_format($shopSubtotals['receivedValue'], 2) . '</td>';
                                        echo '<td class="text-right" style="color:var(--amber);">Tsh ' . number_format($shopSubtotals['soldValue'], 2) . '</td>';
                                        echo '<td class="text-right">Tsh ' . number_format($shopSubtotals['discountValue'], 2) . '</td>';
                                        echo '<td class="text-right">Tsh ' . number_format($shopSubtotals['offerValue'], 2) . '</td>';
                                        $d = $shopSubtotals['receivedValue'] - $shopSubtotals['requestValue'] + $shopSubtotals['soldValue'] - $shopSubtotals['receivedValue'] - $shopSubtotals['discountValue'];
                                        echo '<td class="text-right" style="color:' . ($d >= 0 ? 'var(--emerald)' : 'var(--rose)') . ';">Tsh ' . number_format($d, 2) . '</td>';
                                        echo '<td class="text-right"></td>';
                                        echo '</tr>';
                                        $shopSubtotals = ['requestedQty'=>0,'receivedQty'=>0,'soldQty'=>0,'requestValue'=>0,'receivedValue'=>0,'soldValue'=>0,'discountValue'=>0,'offerValue'=>0];
                                    }
                                    $prevShopId = $shopId;
                                    $shopSubtotals['requestedQty'] += $row['requestedQty'];
                                    $shopSubtotals['receivedQty'] += $row['receivedQty'];
                                    $shopSubtotals['soldQty'] += $row['soldQty'];
                                    $shopSubtotals['requestValue'] += $row['requestValue'];
                                    $shopSubtotals['receivedValue'] += $row['receivedValue'];
                                    $shopSubtotals['soldValue'] += $row['soldValue'];
                                    $shopSubtotals['discountValue'] += $row['discountValue'] ?? 0;
                                    $shopSubtotals['offerValue'] += $row['offerValue'] ?? 0;

                                    $diffRecReq = $row['diffRecReq'] ?? 0;
                                    $diffSoldRec = $row['diffSoldRec'] ?? 0;
                                    $diffValRecReq = $row['diffValRecReq'] ?? 0;
                                    $diffValSoldRec = $row['diffValSoldRec'] ?? 0;
                                    $discountVal = $row['discountValue'] ?? 0;
                                    $offerVal = $row['offerValue'] ?? 0;
                                    $netDiffVal = $diffValRecReq + $diffValSoldRec + $discountVal + $offerVal;

                                    $badges = '';
                                    foreach (($row['markStatus'] ?? []) as $status) {
                                        switch ($status) {
                                            case 'received_not_requested':
                                                $badges .= '<span class="badge badge-bad" style="margin:1px;">Rec w/o Req</span> ';
                                                break;
                                            case 'sold_without_request':
                                                $badges .= '<span class="badge badge-bad" style="margin:1px;">Sold w/o Req</span> ';
                                                break;
                                            case 'sold_without_receiving':
                                                $badges .= '<span class="badge badge-bad" style="margin:1px;">Sold w/o Rec</span> ';
                                                break;
                                            case 'over_sold':
                                                $badges .= '<span class="badge badge-over" style="margin:1px;">Over Sold</span> ';
                                                break;
                                            case 'over_received':
                                                $badges .= '<span class="badge badge-over" style="margin:1px;">Over Rec</span> ';
                                                break;
                                            case 'under_received':
                                                $badges .= '<span class="badge badge-over" style="margin:1px;">Under Rec</span> ';
                                                break;
                                            default:
                                                $badges .= '<span class="badge badge-ok" style="margin:1px;">Balanced</span> ';
                                        }
                                    }
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo e($index++); ?></td>
                                    <td><?php echo e($row['productName']); ?></td>
                                    <td class="text-center"><?php echo e(number_format($row['requestedQty'])); ?></td>
                                    <td class="text-center"><?php echo e(number_format($row['receivedQty'])); ?></td>
                                    <td class="text-right" style="color:<?php echo e($diffRecReq >= 0 ? 'var(--emerald)' : 'var(--rose)'); ?>;"><?php echo e($diffRecReq > 0 ? '+' : ''); ?><?php echo e(number_format($diffRecReq)); ?></td>
                                    <td class="text-center"><?php echo e(number_format($row['soldQty'])); ?></td>
                                    <td class="text-right" style="color:<?php echo e($diffSoldRec >= 0 ? 'var(--emerald)' : 'var(--rose)'); ?>;"><?php echo e($diffSoldRec > 0 ? '+' : ''); ?><?php echo e(number_format($diffSoldRec)); ?></td>
                                    <td class="text-right" style="color:var(--navy);">Tsh <?php echo e(number_format($row['requestValue'], 2)); ?></td>
                                    <td class="text-right" style="color:var(--emerald);">Tsh <?php echo e(number_format($row['receivedValue'], 2)); ?></td>
                                    <td class="text-right" style="color:var(--amber);">Tsh <?php echo e(number_format($row['soldValue'], 2)); ?></td>
                                    <td class="text-right">Tsh <?php echo e(number_format($discountVal, 2)); ?></td>
                                    <td class="text-right" style="color:var(--navy);">Tsh <?php echo e(number_format($offerVal, 2)); ?></td>
                                    <td class="text-right" style="color:<?php echo e($netDiffVal >= 0 ? 'var(--emerald)' : 'var(--rose)'); ?>;"><?php echo e($netDiffVal > 0 ? '+' : ''); ?>Tsh <?php echo e(number_format($netDiffVal, 2)); ?></td>
                                    <td class="text-right"><?php echo $badges; ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($prevShopId !== null): ?>
                            <tr class="shop-group-row">
                                <td colspan="3" style="text-align:left;">Subtotal — <?php echo e($shopNameMap[$prevShopId] ?? 'Unknown'); ?></td>
                                <td class="text-center"><?php echo e(number_format($shopSubtotals['requestedQty'])); ?></td>
                                <td class="text-center"><?php echo e(number_format($shopSubtotals['receivedQty'])); ?></td>
                                <td class="text-center"><?php echo e(number_format($shopSubtotals['soldQty'])); ?></td>
                                <td class="text-right"><?php echo e(number_format($shopSubtotals['receivedQty'] - $shopSubtotals['requestedQty'])); ?></td>
                                <td class="text-right"><?php echo e(number_format($shopSubtotals['soldQty'] - $shopSubtotals['receivedQty'])); ?></td>
                                <td class="text-right" style="color:var(--navy);">Tsh <?php echo e(number_format($shopSubtotals['requestValue'], 2)); ?></td>
                                <td class="text-right" style="color:var(--emerald);">Tsh <?php echo e(number_format($shopSubtotals['receivedValue'], 2)); ?></td>
                                <td class="text-right" style="color:var(--amber);">Tsh <?php echo e(number_format($shopSubtotals['soldValue'], 2)); ?></td>
                                <td class="text-right">Tsh <?php echo e(number_format($shopSubtotals['discountValue'], 2)); ?></td>
                                <td class="text-right" style="color:var(--navy);">Tsh <?php echo e(number_format($shopSubtotals['offerValue'], 2)); ?></td>
                                <td class="text-right" style="color:<?php echo e(($shopSubtotals['receivedValue'] - $shopSubtotals['requestValue'] + $shopSubtotals['soldValue'] - $shopSubtotals['receivedValue'] - $shopSubtotals['discountValue']) >= 0 ? 'var(--emerald)' : 'var(--rose)'); ?>;">Tsh <?php echo e(number_format($shopSubtotals['receivedValue'] - $shopSubtotals['requestValue'] + $shopSubtotals['soldValue'] - $shopSubtotals['receivedValue'] + $shopSubtotals['discountValue'] + $shopSubtotals['offerValue'], 2)); ?></td>
                                <td class="text-right"></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align:left;">Grand Total</td>
                                <td class="text-center"><?php echo e(number_format($grandTotals['requestedQty'])); ?></td>
                                <td class="text-center"><?php echo e(number_format($grandTotals['receivedQty'])); ?></td>
                                <td class="text-center"><?php echo e(number_format($grandTotals['soldQty'])); ?></td>
                                <td class="text-right"><?php echo e(number_format($grandTotals['receivedQty'] - $grandTotals['requestedQty'])); ?></td>
                                <td class="text-right"><?php echo e(number_format($grandTotals['soldQty'] - $grandTotals['receivedQty'])); ?></td>
                                <td class="text-right" style="color:var(--navy);">Tsh <?php echo e(number_format($grandTotals['requestValue'], 2)); ?></td>
                                <td class="text-right" style="color:var(--emerald);">Tsh <?php echo e(number_format($grandTotals['receivedValue'], 2)); ?></td>
                                <td class="text-right" style="color:var(--amber);">Tsh <?php echo e(number_format($grandTotals['soldValue'], 2)); ?></td>
                                <td class="text-right">Tsh <?php echo e(number_format($grandTotals['discountValue'], 2)); ?></td>
                                <td class="text-right" style="color:var(--navy);">Tsh <?php echo e(number_format($grandTotals['offerValue'] ?? 0, 2)); ?></td>
                                <td class="text-right" style="color:<?php echo e(($grandTotals['receivedValue'] - $grandTotals['requestValue'] + $grandTotals['soldValue'] - $grandTotals['receivedValue'] - $grandTotals['discountValue']) >= 0 ? 'var(--emerald)' : 'var(--rose)'); ?>;">Tsh <?php echo e(number_format($grandTotals['receivedValue'] - $grandTotals['requestValue'] + $grandTotals['soldValue'] - $grandTotals['receivedValue'] + $grandTotals['discountValue'] + ($grandTotals['offerValue'] ?? 0), 2)); ?></td>
                                <td class="text-right"></td>
                            </tr>
                        </tfoot>
                    </table>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/shopDailyItemReport.blade.php ENDPATH**/ ?>