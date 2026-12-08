<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo e(config("app.name")); ?> - <?php echo e(__('messages.sales_dashboard')); ?></title>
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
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
        .shop-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: .72rem;
            font-weight: 600;
            padding: .22rem .55rem;
            background: #edf3f9;
            color: var(--slate-500);
            border-radius: 20px;
            margin-left: auto;
        }

        .panel-search {
            display: flex;
            align-items: center;
            gap: .4rem;
            position: relative;
            flex-shrink: 0;
            min-width: 200px;
        }
        .panel-search i {
            position: absolute;
            left: .7rem;
            color: var(--slate-400);
            font-size: .8rem;
            pointer-events: none;
        }
        .panel-search .search-input {
            width: 100%;
            padding: .5rem .7rem .5rem 2.1rem;
            border: 1px solid #d4e1ed;
            border-radius: var(--radius-sm);
            background: #fff;
            font-size: .72rem;
            color: var(--slate-800);
            outline: none;
            font-family: inherit;
        }
        .panel-search .search-input:focus {
            border-color: #0b68b4;
            box-shadow: 0 0 0 3px rgba(11,104,180,.09);
        }
        .panel-search .search-input::placeholder { color: var(--slate-400); }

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

        /* Status badges */
        .badge-ok   { background: var(--emerald-pale); color: var(--emerald); padding: .22rem .55rem; border-radius: 20px; font-size: .68rem; font-weight: 700; letter-spacing: .03em; }
        .badge-over { background: var(--amber-pale); color: var(--amber); padding: .22rem .55rem; border-radius: 20px; font-size: .68rem; font-weight: 700; letter-spacing: .03em; }
        .badge-bad  { background: var(--rose-pale); color: var(--rose); padding: .22rem .55rem; border-radius: 20px; font-size: .68rem; font-weight: 700; letter-spacing: .03em; }

        .txt-green { color: var(--emerald); font-weight: 600; }
        .txt-red   { color: var(--rose); font-weight: 600; }
        .txt-muted { color: var(--slate-500); }

        /* Action buttons */
        .action-cell { display: flex; gap: .28rem; justify-content: center; flex-wrap: wrap; }
        .action-icon-btn {
            width: 28px;
            height: 27px;
            border-radius: 5px;
            border: 0;
            color: #fff !important;
            background: #0870bd !important;
            font-size: .75rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .action-icon-btn.view   { background: var(--sky) !important; }
        .action-icon-btn.delete { background: var(--rose) !important; }
        .action-icon-btn.track  { background: var(--info) !important; }
        .action-icon-btn:hover { background: #064f91 !important; transform: translateY(-1px); }
        .action-icon-btn.delete:hover { background: var(--rose) !important; }
        .action-icon-btn.track:hover { background: #7c3aed !important; }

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

        /* ── Modal ── */
        .modal-content {
            border: none;
            border-radius: var(--radius-sm);
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(8, 61, 108, .13);
        }
        .modal-header {
            background: linear-gradient(120deg, #064b86, #0870bd);
            color: #fff;
            border-bottom: none;
            padding: .75rem .9rem;
        }
        .modal-header .modal-title { font-size: .96rem; font-weight: 700; color: #fff; margin: 0; }
        .modal-header .btn-close { filter: invert(1); opacity: .7; }
        .modal-header .btn-close:hover { opacity: 1; }
        .modal-body { padding: .9rem; font-size: .78rem; }
        .modal-footer { border-top: 1px solid #dce7f1; padding: .75rem .9rem; background: #fff; }

        .field { margin-bottom: 1rem; }
        .field:last-child { margin-bottom: 0; }
        .field-label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--slate-500);
            margin-bottom: .4rem;
        }
        .field-label .req { color: var(--rose); }
        .field-input {
            width: 100%;
            padding: .58rem .8rem .58rem 2.35rem;
            border: 1px solid #d4e1ed;
            border-radius: var(--radius);
            font-size: .78rem;
            color: var(--slate-800);
            background: #fff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            font-family: inherit;
        }
        .field-input:focus {
            border-color: #0b68b4;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(11,104,180,.09);
        }
        .field-input::placeholder { color: var(--slate-400); }
        .field-input.readonly { background: #f8fbfe; color: var(--slate-500); }
        select.field-input {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%238da4bb' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3E/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.7rem center;
            padding-right: 2.25rem;
            cursor: pointer;
        }

        .modal-footer-custom {
            padding: .75rem .9rem;
            border-top: 1px solid #dce7f1;
            display: flex;
            justify-content: flex-end;
            gap: .5rem;
        }
        .btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .55rem .9rem;
            border-radius: var(--radius);
            border: 1px solid #d4e1ed;
            background: transparent;
            font-size: .78rem;
            color: var(--slate-600);
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
            letter-spacing: 0.01em;
        }
        .btn-cancel:hover { background: #eff6ff; border-color: #0b68b4; color: #0756a6; }
        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .55rem .9rem;
            border-radius: var(--radius);
            border: none;
            background: var(--emerald);
            color: #fff;
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
            letter-spacing: 0.01em;
        }
        .btn-submit:hover { background: #056f58; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(7,134,107,.28); }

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
                        <h1><?php echo e(__('messages.sales_dashboard')); ?></h1>
                        <p><?php echo e(__('messages.track_and_analyze_sales')); ?></p>
                    </div>
                </div>
                <div class="pg-right">
                    <a href="<?php echo e(route('sales.export', ['selectedDate' => request('selectedDate'), 'from_date' => request('from_date'), 'to_date' => request('to_date'), 'shop_id' => request('shop_id')])); ?>" class="btn-header">
                        <i class="bi bi-download"></i> <?php echo e(__('messages.excel_report')); ?>

                    </a>
                    <a href="<?php echo e(url('sales')); ?>" class="btn-header-outline">
                        <i class="bi bi-arrow-left"></i> <?php echo e(__('messages.back')); ?>

                    </a>
                </div>
            </div>

            
            <div class="filters-card">
                <form class="top-filter-bar" action="<?php echo e(route('saleDate')); ?>" method="post" style="display:contents;">
                    <?php echo csrf_field(); ?>
                    <div class="filters-row">
                        <?php if(isset($allShops) && count($allShops) > 1): ?>
                        <div class="filter-group">
                            <label class="filter-label"><?php echo e(__('messages.shop')); ?></label>
                            <select name="shop_id" class="filter-ctrl" onchange="this.form.submit()">
                                <?php $__currentLoopData = $allShops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($shop['id']); ?>" <?php echo e((getCurrentShopId() == $shop['id'] ? 'selected' : '')); ?>>
                                    <?php echo e($shop['name']); ?> (<?php echo e($shop['location'] ?? __('messages.na')); ?>)
                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <div class="filter-group">
                            <label class="filter-label"><?php echo e(__('messages.from')); ?></label>
                            <input type="date" name="from_date" class="filter-ctrl" value="<?php echo e($fromDate ?? ''); ?>" max="<?php echo e(date('Y-m-d')); ?>">
                        </div>
                        <div class="filter-group">
                            <label class="filter-label"><?php echo e(__('messages.to')); ?></label>
                            <input type="date" name="to_date" class="filter-ctrl" value="<?php echo e($toDate ?? ''); ?>" max="<?php echo e(date('Y-m-d')); ?>">
                        </div>
                        <div class="filter-group">
                            <label class="filter-label"><?php echo e(__('messages.single_date')); ?></label>
                            <input type="date" name="selectedDate" class="filter-ctrl" value="<?php echo e($selectedDate ?? ''); ?>" max="<?php echo e(date('Y-m-d')); ?>">
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn-filter">
                                <i class="bi bi-funnel"></i> <?php echo e(__('messages.apply_filter')); ?>

                            </button>
                            <a href="<?php echo e(url('sales')); ?>" class="btn-reset">
                                <i class="bi bi-x"></i> <?php echo e(__('messages.reset')); ?>

                            </a>
                        </div>
                    </div>
                </form>
            </div>

            
            <div class="metrics-grid">
                <div class="metric-card mc-navy">
                    <div class="metric-inner">
                        <div class="metric-icon mi-navy"><i class="bi bi-currency-exchange"></i></div>
                        <div>
                            <div class="metric-label"><?php echo e(__('messages.total_sales')); ?></div>
                            <div class="metric-value">Tsh <?php echo e(number_format($Tsale)); ?></div>
                            <div class="metric-sub"><?php echo e(__('messages.dashboard_this_month')); ?>: Tsh <?php echo e(number_format($Msale)); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-amber">
                    <div class="metric-inner">
                        <div class="metric-icon mi-amber"><i class="bi bi-tag"></i></div>
                        <div>
                            <div class="metric-label"><?php echo e(__('messages.total_discount')); ?></div>
                            <div class="metric-value">Tsh <?php echo e(number_format($Tdiscount)); ?></div>
                            <div class="metric-sub"><?php echo e(__('messages.dashboard_this_month')); ?>: Tsh <?php echo e(number_format($Mdiscount)); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-violet">
                    <div class="metric-inner">
                        <div class="metric-icon mi-violet"><i class="bi bi-exclamation-triangle"></i></div>
                        <div>
                            <div class="metric-label"><?php echo e(__('messages.total_debt')); ?></div>
                            <div class="metric-value"><?php echo e(number_format($Tdebt)); ?></div>
                            <div class="metric-sub"><?php echo e(__('messages.dashboard_this_month')); ?>: <?php echo e(number_format($Mdebt)); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-emerald">
                    <div class="metric-inner">
                        <div class="metric-icon mi-emerald"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <div class="metric-label"><?php echo e(__('messages.total_profit')); ?></div>
                            <div class="metric-value">Tsh <?php echo e(number_format($TNetProfit)); ?></div>
                            <div class="metric-sub"><?php echo e(__('messages.dashboard_this_month')); ?>: Tsh <?php echo e(number_format($MoNetProfit)); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-head-left">
                        <div class="panel-head-icon"><i class="bi bi-table"></i></div>
                        <span class="panel-title"><?php echo e(__('messages.sales_list')); ?></span>
                        <span class="shop-pill"><?php echo e(count($sales)); ?> <?php echo e(__('messages.records')); ?></span>
                    </div>
                    <div class="panel-search">
                        <i class="bi bi-search"></i>
                        <input type="search" id="searchInput" placeholder="<?php echo e(__('messages.search_sales_placeholder')); ?>" class="search-input">
                    </div>
                </div>

                <div class="tbl-wrap">
                    <?php if($sales->isEmpty()): ?>
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                        <h4><?php echo e(__('messages.no_sales_found')); ?></h4>
                        <p><?php echo e(__('messages.sales_transactions_will_appear')); ?></p>
                    </div>
                    <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th style="width:4%;">#</th>
                                <th><?php echo e(__('messages.date')); ?></th>
                                <th><?php echo e(__('messages.sales_id')); ?></th>
                                <th><?php echo e(__('messages.customer')); ?></th>
                                <th><?php echo e(__('messages.sales_agent')); ?></th>
                                <th><?php echo e(__('messages.status')); ?></th>
                                <th style="width:8%;" class="text-center"><?php echo e(__('messages.col_qty')); ?></th>
                                <th style="width:12%;" class="text-right"><?php echo e(__('messages.paid')); ?></th>
                                <th style="width:12%;" class="text-right"><?php echo e(__('messages.credit')); ?></th>
                                <th style="width:12%;" class="text-right"><?php echo e(__('messages.bank')); ?></th>
                                <th style="width:12%;" class="text-right"><?php echo e(__('messages.total')); ?></th>
                                <th style="width:12%;" class="text-right"><?php echo e(__('messages.actions')); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                if($sale->status == 'Debt') {
                                    $statusClass = 'badge-bad';
                                    $statusIcon = 'bi-exclamation-circle';
                                    $statusText = __('messages.credit');
                                } else if($sale->status == 'Return') {
                                    $statusClass = 'badge-over';
                                    $statusIcon = 'bi-arrow-return-left';
                                    $statusText = __('messages.returned');
                                } else {
                                    $statusClass = 'badge-ok';
                                    $statusIcon = 'bi-check-circle';
                                    $statusText = $sale->transactionType ?? __('messages.cash_status');
                                }

                                if($sale->status == 'Return') {
                                    $rowTotal = $sale->totalReturn ?: ($sale->totalPrice ?? 0);
                                } else {
                                    $rowTotal = ($sale->totalPaid ?? 0) + ($sale->totalCredit ?? 0) + ($sale->totalBank ?? 0);
                                }
                            ?>
                            <tr>
                                <td class="text-center"><?php echo e($index + 1); ?></td>
                                <td class="date-val"><?php echo e(date('M d, Y', strtotime($sale->created_at))); ?></td>
                                <td><span class="fw-bold"><?php echo e($sale->salesName); ?></span></td>
                                <td class="cust-name"><?php echo e($sale->cName); ?></td>
                                <td><?php echo e($sale->served_by); ?></td>
                                <td><span class="<?php echo e($statusClass); ?>"><?php echo e($statusText); ?></span></td>
                                <td class="text-center"><span class="amount-val"><?php echo e(number_format($sale->totalQuantity ?? 0)); ?></span></td>
                                <td class="text-right"><span class="amount-val">Tsh <?php echo e(number_format($sale->totalPaid ?? 0)); ?></span></td>
                                <td class="text-right"><span class="amount-val">Tsh <?php echo e(number_format($sale->totalCredit ?? 0)); ?></span></td>
                                <td class="text-right"><span class="amount-val">Tsh <?php echo e(number_format($sale->totalBank ?? 0)); ?></span></td>
                                <td class="text-right"><span class="amount-val fw-bold">Tsh <?php echo e(number_format($rowTotal)); ?></span></td>
                                <td class="text-right">
                                    <div class="action-cell">
                                        <button type="button" class="action-icon-btn track"
                                                onclick="copyAndTrack('<?php echo e($sale->salesName); ?>')"
                                                title="<?php echo e(__('messages.track_this_sale')); ?>">
                                            <i class="bi bi-diagram-3"></i>
                                        </button>
                                        <form method="post" style="display:inline-block;" formaction="/viewSales">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="account" value="<?php echo e($sale->account); ?>">
                                            <input type="hidden" name="sales_id" value="<?php echo e($sale->sales_id); ?>">
                                            <button type="submit" class="action-icon-btn view" title="<?php echo e(__('messages.view_sale')); ?>">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </form>
                                        <form method="post" style="display:inline-block;" formaction="/undoSales" onsubmit="return confirm('<?php echo e(__('messages.undo_sale_confirm')); ?>');">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="salesName" value="<?php echo e($sale->salesName); ?>">
                                            <button type="submit" class="action-icon-btn delete" title="<?php echo e(__('messages.undo_sale')); ?>">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyAndTrack(salesName) {
            navigator.clipboard.writeText(salesName).then(function() {
                window.location.href = '/track-sale?sales_name=' + encodeURIComponent(salesName);
            }).catch(function() {
                window.location.href = '/track-sale?sales_name=' + encodeURIComponent(salesName);
            });
        }

        $(document).ready(function() {
            $('#searchInput').on('keyup', function() {
                const value = $(this).val().toLowerCase();
                $('tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/sales.blade.php ENDPATH**/ ?>