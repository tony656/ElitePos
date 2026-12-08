<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo app('translator')->get('messages.main_store_report'); ?> — <?php echo e(config("app.name")); ?></title>
    <?php echo $__env->make("links", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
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
            --mono:         'DM Mono', monospace;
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

        .header-left { display: flex; align-items: center; gap: 10px; position: relative; z-index: 1; }

        .header-icon {
            width: 30px; height: 30px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; background: rgba(8,75,135,0.08); color: var(--navy-light);
            flex-shrink: 0;
        }

        .header-eyebrow {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--slate-500);
            margin-bottom: 1px;
        }

        .header-title h1 {
            font-size: 1.42rem;
            font-weight: 700;
            color: #064b86;
            letter-spacing: -0.35px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }
        .header-title h1 span { color: #0871c2; }
        .header-title p {
            font-size: .78rem;
            color: #647f99;
            font-weight: 400;
            letter-spacing: 0.01em;
            margin-top: 1px;
        }

        .btn-print {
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
        .btn-print:hover {
            background: #064f91;
            border-color: #064f91;
            color: #fff;
            transform: translateY(-1px);
        }

        /* ── Filter card ── */
        .filter-card {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--radius-sm);
            box-shadow: 0 2px 7px rgba(8, 61, 108, .045);
            padding: .8rem .95rem;
            margin-bottom: .8rem;
        }

        .filter-row {
            display: flex;
            gap: .7rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 140px;
        }

        .filter-label {
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--slate-500);
            margin-bottom: .4rem;
            display: block;
        }

        .filter-input {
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

        .filter-input:focus {
            border-color: #0b68b4;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(11,104,180,.09);
        }

        .filter-input::placeholder { color: var(--slate-400); }

        select.filter-input {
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
        .btn-filter:hover:not(:disabled) {
            background: #064f91;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(8,102,178,.25);
        }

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
        .btn-reset:hover {
            background: #eff6ff;
            border-color: #0b68b4;
            color: #0756a6;
        }

        /* ── Stats grid ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .7rem;
            margin-bottom: .85rem;
        }
        @media (max-width: 900px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 480px) { .stats-grid { grid-template-columns: 1fr; } }

        .stat-card {
            background: var(--white);
            border: 1px solid #dce8f3;
            border-radius: var(--radius);
            padding: .8rem .95rem;
            box-shadow: none;
            animation: none;
        }
        .stat-card::before { display: none; }
        .stat-card::after { width: 90px; height: 90px; opacity: .25; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .stat-inner {
            display: flex;
            align-items: center;
            gap: .8rem;
        }
        .stat-icon {
            width: 30px;
            height: 30px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
            flex-shrink: 0;
        }
        .mi-navy    { background: rgba(8,75,135,0.08); color: var(--navy-light); }
        .mi-emerald { background: var(--emerald-pale); color: var(--emerald); }
        .mi-rose    { background: var(--rose-pale); color: var(--rose); }
        .mi-amber   { background: var(--amber-pale); color: var(--amber); }
        .mc-navy    { --mc: var(--navy); }
        .mc-emerald { --mc: var(--emerald); }
        .mc-rose    { --mc: var(--rose); }
        .mc-amber   { --mc: var(--amber); }
        .stat-label {
            font-size: .68rem;
            font-weight: 700;
            color: #59748f;
            text-transform: none;
            letter-spacing: 0;
            margin-bottom: .18rem;
        }
        .stat-value {
            font-family: var(--font);
            font-size: 1.45rem;
            color: #084b87;
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -.35px;
        }
        .stat-sub {
            font-size: 10px;
            color: var(--slate-400);
            margin-top: 2px;
        }

        /* ── Panel ── */
        .panel {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--radius-sm);
            box-shadow: 0 2px 7px rgba(8, 61, 108, .045);
            overflow: hidden;
        }
        .panel-header {
            padding: .75rem .9rem;
            background: #fff;
            border-bottom: 1px solid #dce7f1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
            flex-wrap: wrap;
        }
        .panel-header-left { display: flex; align-items: center; gap: .6rem; }
        .panel-header-icon {
            width: 30px;
            height: 30px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; background: rgba(8,75,135,0.08); color: var(--navy-light);
            flex-shrink: 0;
        }
        .panel-title {
            font-size: .96rem;
            font-weight: 700;
            color: #084b87;
            margin: 0;
        }
        .panel-title::before {
            content: '';
            width: 3px;
            height: 17px;
            background: #0b68b4;
            border-radius: 2px;
            display: inline-block;
            margin-right: .4rem;
        }
        .tx-count {
            font-size: .7rem;
            color: var(--slate-500);
            background: #edf3f9;
            padding: .1rem .5rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-toggle-all {
            font-size: .72rem;
            font-weight: 600;
            color: #0756a6;
            background: transparent;
            border: 1px solid #d4e1ed;
            padding: .4rem .8rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
        }
        .btn-toggle-all:hover {
            background: #eff6ff;
            border-color: #0b68b4;
            color: #0756a6;
        }

        /* ── Table ── */
        .table-responsive {
            overflow-x: auto;
            border-radius: var(--radius-sm);
            border: 1px solid #e5edf5;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .76rem;
            min-width: 1000px;
        }

        .data-table thead th {
            background: #07569b;
            color: #fff;
            font-size: .66rem;
            font-weight: 600;
            text-transform: none;
            letter-spacing: .015em;
            padding: .62rem .68rem;
            border: 1px solid rgba(255,255,255,.13);
            white-space: nowrap;
            text-align: left;
            position: sticky;
            top: 0;
            z-index: 5;
        }

        .data-table tbody tr.main-row {
            border-bottom: 1px solid #e5edf5;
            transition: background 0.15s;
        }

        .data-table tbody tr.main-row:hover { background: #edf6ff; }

        .data-table tbody td {
            padding: .52rem .68rem;
            font-size: .74rem;
            vertical-align: middle;
            color: #244866;
        }
        .data-table tbody td:first-child { text-align: left; padding-left: 1.25rem; }
        .data-table tbody td:last-child { padding-right: 1.25rem; }

        .mono { font-family: var(--mono); font-size: .78rem; }

        .cell-date {
            font-size: .7rem;
            color: var(--slate-500);
            white-space: nowrap;
            font-weight: 500;
        }

        .cell-shop { text-align: left !important; min-width: 120px; }
        .cell-shop strong { display: block; font-weight: 600; color: var(--slate-800); font-size: .8rem; }
        .cell-shop span { font-size: .6rem; color: var(--slate-400); }

        .cell-value { font-weight: 600; font-family: var(--mono); font-size: .75rem; }
        .cell-value-num { font-family: var(--mono); font-size: .72rem; font-weight: 500; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: .2rem;
            padding: .15rem .5rem;
            border-radius: 6px;
            font-size: .6rem;
            font-weight: 600;
            letter-spacing: .02em;
            white-space: nowrap;
        }
        .badge-credit { background: var(--rose-pale); color: var(--rose); }
        .badge-cash   { background: var(--emerald-pale); color: var(--emerald); }
        .badge-pending { background: var(--amber-pale); color: #92400E; }
        .badge-approved { background: var(--emerald-pale); color: var(--emerald); }
        .badge-settled { background: var(--emerald-pale); color: var(--emerald); }

        /* Row expand button */
        .btn-expand {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            font-size: .6rem;
            font-weight: 500;
            color: var(--slate-500);
            background: var(--slate-100);
            border: 1px solid #d4e1ed;
            padding: .2rem .6rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .btn-expand:hover { background: #e5edf5; color: var(--slate-600); }
        .btn-expand.active { background: rgba(8,104,178,0.08); border-color: rgba(8,104,178,.2); color: #0756a6; }

        .expand-icon { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); display: inline-block; font-size: .7rem; }
        .btn-expand.active .expand-icon { transform: rotate(180deg); }

        .expand-label { font-size: .6rem; }

        /* ── Details sub-row ── */
        .details-row td { padding: 0; border: none; }
        .details-inner { overflow: hidden; max-height: 0; transition: max-height 0.4s cubic-bezier(0.4,0,0.2,1); }
        .details-inner.open { max-height: 600px; }

        .details-body {
            background: #FAFBFD;
            border-top: 1px dashed #dce7f1;
            border-bottom: 1px solid #dce7f1;
            padding: .75rem 1.25rem 1rem;
        }

        .details-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: .6rem;
        }

        .details-title {
            font-size: .7rem;
            font-weight: 700;
            color: var(--slate-600);
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .details-count {
            font-size: .6rem;
            color: var(--slate-400);
            background: var(--white);
            border: 1px solid #dce7f1;
            padding: .1rem .4rem;
            border-radius: var(--radius-sm);
        }

        .sub-table { width: 100%; border-collapse: collapse; font-size: .75rem; }
        .sub-table thead th {
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--slate-500);
            padding: .35rem .6rem;
            text-align: left;
            border-bottom: 1px solid #dce7f1;
            background: #fff;
        }
        .sub-table tbody tr { transition: background 0.1s; }
        .sub-table tbody tr:hover { background: #fff; }
        .sub-table tbody td {
            padding: .4rem .6rem;
            font-size: .7rem;
            color: var(--slate-700);
            border-bottom: 1px solid #e5edf5;
            vertical-align: middle;
        }
        .sub-table tbody tr:last-child td { border-bottom: none; }
        .sub-table-wrap { background: var(--white); border: 1px solid #dce7f1; border-radius: var(--radius-sm); overflow: hidden; }
        .sub-table .mono { font-size: .68rem; }

        /* ── Footer totals ── */
        .tfoot-row td {
            padding: .7rem 1.25rem;
            background: linear-gradient(135deg, var(--slate-50) 0%, #F0F4F8 100%);
            border-top: 2px solid #dce7f1;
            font-weight: 600;
            font-size: .75rem;
        }
        .tfoot-label {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: var(--slate-500);
        }

        /* ── Status indicators ── */
        .status-dot {
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            margin-right: 4px;
        }
        .status-dot.approved { background: var(--emerald); }
        .status-dot.pending { background: var(--amber); }
        .status-dot.credit { background: var(--rose); }
        .status-dot.settled { background: var(--emerald); }

        /* ── Empty state ── */
        .empty-state { text-align: center; padding: 2.5rem 1.5rem; color: var(--slate-400); }
        .empty-state i { font-size: 2.2rem; margin-bottom: .6rem; opacity: .35; color: var(--slate-400); }
        .empty-state p { font-size: .78rem; font-weight: 600; color: var(--slate-600); }
        .empty-state small { font-size: .75rem; color: var(--slate-400); }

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
        .alert-danger  { background: var(--rose-pale); color: #c9314a; border-left: 3px solid var(--rose); }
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

        /* ── Responsive ── */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .wrap { padding: .8rem; }
            .pg-header { flex-direction: column; gap: 1rem; text-align: center; }
            .stats-grid { grid-template-columns: 1fr; }
            .data-table { font-size: .65rem; }
            .data-table thead th { font-size: .55rem; padding: .4rem .4rem; }
            .data-table tbody td { padding: .4rem .4rem; font-size: .65rem; }
            .cell-shop strong { font-size: .7rem; }
            .cell-value { font-size: .65rem; }
        }

        /* ── Print ── */
        @media print {
            .sidebar, .pg-header, .filter-card, .btn-print, .btn-expand, .btn-toggle-all { display: none !important; }
            main { margin: 0 !important; padding: 0 !important; }
            .panel { box-shadow: none; }
            .details-inner { max-height: none !important; }
            .data-table thead th { background: #f5f5f5 !important; }
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeUp 0.45s ease both; }

        /* Compact number formatting */
        .compact-num { font-family: var(--mono); font-size: .72rem; font-weight: 500; }
    </style>
</head>
<body>
    <?php echo $__env->make("sidenav", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <main class="main-content">
        <div class="wrap">

            <!-- ── Header ── -->
            <div class="pg-header animate-in">
                <div class="header-left">
                    <div class="header-icon"><i class="bi bi-building-fill"></i></div>
                    <div class="header-title">
                        <div class="header-eyebrow"><?php echo app('translator')->get('messages.account_id_outgoing'); ?></div>
                        <h1><?php echo app('translator')->get('messages.main_store_report'); ?></h1>
                        <p><i class="bi bi-arrow-right-circle-fill"></i> <?php echo app('translator')->get('messages.stock_transfers_to_shops'); ?></p>
                    </div>
                </div>
                <button class="btn-print" onclick="window.print()">
                    <i class="bi bi-printer-fill"></i> <?php echo app('translator')->get('messages.print'); ?>
                </button>
            </div>

            <!-- ── Alerts ── -->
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

            <!-- ── Filters ── -->
            <form method="GET" action="<?php echo e(url('mainStoreReport')); ?>" class="filter-card animate-in" style="animation-delay:.08s">
                <div class="filter-row">
                    <div class="filter-group">
                        <label class="filter-label"><i class="bi bi-calendar3"></i> <?php echo app('translator')->get('messages.from_date'); ?></label>
                        <input type="date" name="date_from" class="filter-input" value="<?php echo e($dateFrom); ?>">
                    </div>
                    <div class="filter-group">
                        <label class="filter-label"><i class="bi bi-calendar3"></i> <?php echo app('translator')->get('messages.to_date'); ?></label>
                        <input type="date" name="date_to" class="filter-input" value="<?php echo e($dateTo); ?>">
                    </div>
                    <div class="filter-group">
                        <label class="filter-label"><i class="bi bi-search"></i> Search</label>
                        <input type="text" name="search" class="filter-input" placeholder="Search shop or item..." value="<?php echo e($search ?? ''); ?>" id="reportSearch">
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">
                            <i class="bi bi-funnel-fill"></i> <?php echo app('translator')->get('messages.apply_filter'); ?>
                        </button>
                        <a href="<?php echo e(url('main-store-report')); ?>" class="btn-reset">
                            <i class="bi bi-arrow-counterclockwise"></i> <?php echo app('translator')->get('messages.reset'); ?>
                        </a>
                    </div>
                </div>
            </form>

            <!-- ── Stats ── -->
            <div class="stats-grid animate-in" style="animation-delay:.16s">
                <div class="stat-card mc-navy">
                    <div class="stat-inner">
                        <div class="stat-icon mi-navy"><i class="bi bi-coin"></i></div>
                        <div>
                            <div class="stat-label"><?php echo app('translator')->get('messages.total_requested'); ?></div>
                            <div class="stat-value">Tsh <?php echo e(number_format($grandTotals->value)); ?></div>
                            <div class="stat-sub"><i class="bi bi-box-seam"></i> <?php echo app('translator')->get('messages.all_requests'); ?></div>
                        </div>
                    </div>
                </div>
                <div class="stat-card mc-emerald">
                    <div class="stat-inner">
                        <div class="stat-icon mi-emerald"><i class="bi bi-check-circle"></i></div>
                        <div>
                            <div class="stat-label"><?php echo app('translator')->get('messages.approved_value'); ?></div>
                            <div class="stat-value">Tsh <?php echo e(number_format($grandTotals->approved)); ?></div>
                            <div class="stat-sub"><i class="bi bi-graph-up-arrow"></i> <?php echo app('translator')->get('messages.processed'); ?></div>
                        </div>
                    </div>
                </div>
                <div class="stat-card mc-rose">
                    <div class="stat-inner">
                        <div class="stat-icon mi-rose"><i class="bi bi-credit-card"></i></div>
                        <div>
                            <div class="stat-label"><?php echo app('translator')->get('messages.total_credit'); ?></div>
                            <div class="stat-value">Tsh <?php echo e(number_format($grandTotals->credit)); ?></div>
                            <div class="stat-sub"><i class="bi bi-hourglass-split"></i> <?php echo app('translator')->get('messages.pending_payments'); ?></div>
                        </div>
                    </div>
                </div>
                <div class="stat-card mc-amber">
                    <div class="stat-inner">
                        <div class="stat-icon mi-amber"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <div class="stat-label"><?php echo app('translator')->get('messages.pending_approval'); ?></div>
                            <div class="stat-value">Tsh <?php echo e(number_format($grandTotals->value - $grandTotals->approved)); ?></div>
                            <div class="stat-sub"><i class="bi bi-exclamation-circle"></i> <?php echo app('translator')->get('messages.awaiting'); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Main Table ── -->
            <div class="panel animate-in" style="animation-delay:.24s">
                <div class="panel-header">
                    <div class="panel-header-left">
                        <div class="panel-header-icon"><i class="bi bi-table"></i></div>
                        <span class="panel-title">
                            <?php echo app('translator')->get('messages.daily_transfer_logs'); ?>
                            <span class="tx-count"><?php echo e(count($reportRows)); ?> <?php echo app('translator')->get('messages.transactions'); ?></span>
                        </span>
                    </div>
                    <button class="btn-toggle-all" id="toggleAllBtn" type="button" onclick="toggleAll()">
                        <i class="bi bi-chevron-expand"></i> <span id="toggleAllLabel"><?php echo app('translator')->get('messages.expand_all'); ?></span>
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="data-table" id="mainTable">
                        <thead>
                            <tr>
                                <th style="min-width:75px;"><?php echo app('translator')->get('messages.date'); ?></th>
                                <th style="min-width:130px;text-align:left;"><?php echo app('translator')->get('messages.shop'); ?></th>
                                <th style="min-width:55px;">Items</th>
                                <th style="min-width:85px;">Total</th>
                                <th style="min-width:85px;">Approved</th>
                                <th style="min-width:70px;">Rec. Qty</th>
                                <th style="min-width:75px;">Rec. Val</th>
                                <th style="min-width:55px;">Diff Qty</th>
                                <th style="min-width:70px;">Diff Val</th>
                                <th style="min-width:75px;">Credit</th>
                                <th style="min-width:70px;">Cash</th>
                                <th style="min-width:70px;">Sold</th>
                                <th style="min-width:70px;">Payment</th>
                                <th style="min-width:70px;">Return</th>
                                <th style="min-width:85px;">Difference</th>
                                <th style="min-width:60px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $reportRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <!-- Main Row -->
                            <tr class="main-row">
                                <td class="cell-date"><i class="bi bi-calendar3" style="color:var(--slate-300); margin-right:.2rem;font-size:0.6rem;"></i><?php echo e(date('M-d-Y', strtotime($row->date))); ?></td>
                                <td class="cell-shop"><strong><?php echo e($row->shop_name); ?></strong><span>#<?php echo e($row->shop_id); ?></span></td>
                                <td class="cell-value-num"><?php echo e(number_format($row->total_qty)); ?></td>
                                <td class="cell-value" style="color:var(--slate-800);">Tsh <?php echo e(number_format($row->total_value)); ?></td>
                                <td class="cell-value" style="color:var(--emerald);">Tsh <?php echo e(number_format($row->approved_request_value)); ?></td>
                                <td class="cell-value-num"><?php echo e(number_format($row->approved_receiving_qty)); ?></td>
                                <td class="cell-value" style="color:var(--slate-700);">Tsh <?php echo e(number_format($row->approved_receiving_value)); ?></td>
                                <td class="cell-value-num" style="color:var(--rose);"><?php echo e(number_format($row->approved_qty_diff)); ?></td>
                                <td class="cell-value" style="color:var(--rose);">Tsh <?php echo e(number_format($row->approved_value_diff)); ?></td>
                                <td class="cell-value" style="color:var(--rose);">Tsh <?php echo e(number_format($row->credit_value)); ?></td>
                                <td class="cell-value" style="color:var(--sky);">Tsh <?php echo e(number_format($row->cash_value)); ?></td>
                                <td class="cell-value" style="color:var(--sky);">Tsh <?php echo e(number_format(($row->shop_total_sales + $row->shop_discount) - $row->returned_value)); ?></td>
                                <td class="cell-value" style="color:var(--slate-700);">Tsh <?php echo e(number_format($row->paidcash_value)); ?></td>
                                <td class="cell-value" style="color:var(--slate-700);">Tsh <?php echo e(number_format($row->returned_value)); ?></td>
                                <td class="cell-value" style="color:var(--rose);font-size:0.7rem;">
                                    <?php if(($row->credit_value - $row->paidcash_value) == 0): ?>
                                        <span class="badge badge-settled"><span class="status-dot settled"></span>Settled</span>
                                    <?php else: ?>
                                        Tsh <?php echo e(number_format( $row->credit_value - $row->paidcash_value )); ?>

                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn-expand" type="button" onclick="toggleRow(this, 'details-<?php echo e($loop->index); ?>')" title="<?php echo app('translator')->get('messages.toggle_item_details'); ?>">
                                        <span class="expand-icon"><i class="bi bi-chevron-down"></i></span><span class="expand-label"><?php echo app('translator')->get('messages.details'); ?></span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Details Row -->
                            <tr class="details-row">
                                <td colspan="16">
                                    <div class="details-inner" id="details-<?php echo e($loop->index); ?>">
                                        <div class="details-body">
                                            <div class="details-header">
                                                <div class="details-title">
                                                    <i class="bi bi-receipt"></i> <?php echo app('translator')->get('messages.item_breakdown'); ?>
                                                    <span class="details-count"><?php echo e(count($row->items)); ?> <?php echo app('translator')->get('messages.items'); ?></span>
                                                </div>
                                            </div>
                                            <div class="sub-table-wrap">
                                                <table class="sub-table">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:45%;">Product Name</th>
                                                            <th style="width:15%;">Qty</th>
                                                            <th style="width:20%;">Unit Price</th>
                                                            <th style="width:20%;">Subtotal</th>
                                                            <th style="width:20%;">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $__currentLoopData = $row->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php $theName = DB::table('products')->where('product_id', $item->productId)->value('name01'); ?>
                                                        <tr>
                                                            <td style="font-weight:500;font-size:0.7rem;"><?php echo e($theName ?? 'N/A'); ?></td>
                                                            <td class="mono"><?php echo e(number_format($item->quantity)); ?></td>
                                                            <td class="mono">Tsh <?php echo e(number_format($item->price)); ?></td>
                                                            <td class="mono" style="font-weight:600;">Tsh <?php echo e(number_format($item->totalPrice)); ?></td>
                                                            <td>
                                                                <?php if($item->status == 'Approved'): ?>
                                                                    <span class="badge badge-approved"><span class="status-dot approved"></span>Approved</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-pending"><span class="status-dot pending"></span>Pending</span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="16">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <p><?php echo app('translator')->get('messages.no_requests_found'); ?></p>
                                        <small><?php echo app('translator')->get('messages.try_adjusting_date_filter'); ?></small>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>

                            <?php if(!empty($reportRows)): ?>
                            <tfoot>
                                <tr class="tfoot-row">
                                    <td colspan="3" style="text-align:right;padding-right:1.5rem;">
                                        <span class="tfoot-label"><?php echo app('translator')->get('messages.grand_totals'); ?></span>
                                    </td>
                                    <td class="mono" style="color:var(--slate-800);font-weight:700;">Tsh <?php echo e(number_format($grandTotals->value)); ?></td>
                                    <td class="mono" style="color:var(--emerald);font-weight:700;">Tsh <?php echo e(number_format($grandTotals->approved)); ?></td>
                                    <td colspan="4" style="text-align:center;color:var(--slate-400);font-size:0.65rem;">—</td>
                                    <td class="mono" style="color:var(--rose);font-weight:700;">Tsh <?php echo e(number_format($grandTotals->credit)); ?></td>
                                    <td colspan="6" style="text-align:center;color:var(--slate-400);font-size:0.65rem;">—</td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    /* ── Per-row toggle ── */
    function toggleRow(btn, id) {
        const panel = document.getElementById(id);
        const isOpen = panel.classList.contains('open');
        panel.classList.toggle('open', !isOpen);
        btn.classList.toggle('active', !isOpen);
        const label = btn.querySelector('.expand-label');
        if (label) label.textContent = isOpen ? 'Details' : 'Hide';
        syncToggleAllLabel();
    }

    /* ── Expand / Collapse All ── */
    let allExpanded = false;

    function toggleAll() {
        allExpanded = !allExpanded;
        document.querySelectorAll('.details-inner').forEach(panel => panel.classList.toggle('open', allExpanded));
        document.querySelectorAll('.btn-expand').forEach(btn => {
            btn.classList.toggle('active', allExpanded);
            const label = btn.querySelector('.expand-label');
            if (label) label.textContent = allExpanded ? 'Hide' : 'Details';
        });
        const lbl = document.getElementById('toggleAllLabel');
        if (lbl) lbl.textContent = allExpanded ? 'Collapse All' : 'Expand All';
        const icon = document.querySelector('#toggleAllBtn i');
        if (icon) icon.className = allExpanded ? 'bi bi-chevron-contract' : 'bi bi-chevron-expand';
    }

    /* Keep "Expand All" label in sync when rows toggled individually */
    function syncToggleAllLabel() {
        const panels = document.querySelectorAll('.details-inner');
        const openCount = document.querySelectorAll('.details-inner.open').length;
        allExpanded = (openCount === panels.length && panels.length > 0);
        const lbl = document.getElementById('toggleAllLabel');
        if (lbl) lbl.textContent = allExpanded ? 'Collapse All' : 'Expand All';
        const icon = document.querySelector('#toggleAllBtn i');
        if (icon) icon.className = allExpanded ? 'bi bi-chevron-contract' : 'bi bi-chevron-expand';
    }

    /* ── Staggered entrance for stat cards ── */
    document.querySelectorAll('.stat-card').forEach((card, i) => {
        card.style.animationDelay = `${0.18 + i * 0.06}s`;
        card.classList.add('animate-in');
        card.style.opacity = '0';
    });

    /* ── Search filter ── */
    const searchInput = document.getElementById('reportSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const term = this.value.trim().toLowerCase();
            document.querySelectorAll('#mainTable tbody tr.main-row').forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
            document.querySelectorAll('#mainTable tbody tr.details-row').forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }
</script>
</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/mainStoreReport.blade.php ENDPATH**/ ?>