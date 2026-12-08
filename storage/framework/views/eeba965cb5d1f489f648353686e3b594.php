<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo app('translator')->get('messages.supplier_management'); ?> — <?php echo e(config("app.name")); ?></title>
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
        .filter-input::placeholder { color: var(--slate-400); }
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
        .mi-rose    { background: var(--rose-pale); color: var(--rose); }
        .mi-blue    { background: var(--sky-pale); color: var(--sky); }
        .mc-emerald { --mc: var(--emerald); }
        .mc-navy    { --mc: var(--navy); }
        .mc-amber   { --mc: var(--amber); }
        .mc-violet  { --mc: var(--violet); }
        .mc-rose    { --mc: var(--rose); }
        .mc-blue    { --mc: var(--sky); }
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

        /* Table */
        .tbl-wrap {
            overflow-x: auto;
            border-radius: var(--radius-sm);
            border: 1px solid #e5edf5;
        }
        table { width: 100%; border-collapse: collapse; font-size: .76rem; min-width: 1000px; }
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

        .cust-cell { display: flex; align-items: center; gap: .6rem; }
        .cust-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            flex-shrink: 0;
            background: var(--navy-light);
            color: var(--white);
            display: flex; align-items: center; justify-content: center;
            font-size: .78rem; font-weight: 700;
        }
        .cust-name { font-weight: 600; color: #164a78; font-size: .76rem; }
        .cust-loc { font-size: .68rem; color: var(--slate-500); }

        .num { font-variant-numeric: tabular-nums; font-weight: 500; }
        .num.fw6 { font-weight: 600; }

        /* Biz badges */
        .biz-badge {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            font-size: .68rem;
            font-weight: 700;
            padding: .22rem .55rem;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: .03em;
            white-space: nowrap;
        }
        .biz-badge.wholesale   { background: var(--sky-pale);     border-color: #7DD3FC; color: #0C4A6E; }
        .biz-badge.manufacturer { background: var(--emerald-pale); border-color: #86EFAC; color: #15803D; }
        .biz-badge.distributor  { background: var(--amber-pale);   border-color: #FCD34D; color: #92400E; }
        .biz-badge.retailer     { background: var(--violet-pale);  border-color: #E9D5FF; color: #6B21A8; }

        .credit-amt { font-family: var(--mono); font-weight: 500; color: var(--navy); font-size: .74rem; }
        .sales-amt  { font-family: var(--mono); font-weight: 500; color: var(--slate-700); font-size: .74rem; }

        /* Account badge */
        .account-badge {
            display: inline-flex; align-items: center;
            font-size: .68rem; font-weight: 600;
            padding: .22rem .55rem; border-radius: 5px;
            background: var(--slate-100);
            color: var(--slate-600);
            border: 1px solid var(--slate-200);
        }

        /* Action buttons */
        .action-cell { display: flex; gap: .28rem; justify-content: center; flex-wrap: wrap; }
        .act-btn {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            font-size: .78rem; font-weight: 600;
            padding: .35rem .7rem;
            border-radius: 6px; border: 1.5px solid;
            cursor: pointer; transition: all 0.15s;
            background: transparent;
        }
        .act-btn i { font-size: .72rem; }
        .act-btn:hover { transform: scale(1.05); }
        .act-btn-view   { border-color: var(--sky);  color: var(--sky); }
        .act-btn-view:hover   { background: var(--sky-pale);  transform: scale(1.05); }
        .act-btn-delete { border-color: var(--rose); color: var(--rose); }
        .act-btn-delete:hover { background: var(--rose-pale); transform: scale(1.05); }

        /* Empty state */
        .empty-state { text-align: center; padding: 2.5rem 1.5rem; color: var(--slate-400); }
        .empty-icon { font-size: 2.2rem; margin-bottom: .6rem; opacity: .35; color: var(--slate-400); }
        .empty-state-title { font-size: .9rem; font-weight: 600; color: var(--slate-600); margin-bottom: .4rem; }
        .empty-state p  { font-size: .78rem; color: var(--slate-400); margin-bottom: 1rem; }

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

        /* ── Modal ── */
        .modal-content { border: none; border-radius: var(--radius-sm); overflow: hidden; box-shadow: 0 10px 28px rgba(8, 61, 108, .13); }
        .modal-header {
            background: linear-gradient(120deg, #064b86, #0870bd);
            color: #fff; border-bottom: none; padding: .75rem .9rem;
        }
        .modal-header .modal-title { font-size: .96rem; font-weight: 700; color: #fff; margin: 0; }
        .modal-header .btn-close { filter: invert(1); opacity: .7; }
        .modal-header .btn-close:hover { opacity: 1; }
        .modal-body { padding: .9rem; font-size: .78rem; }
        .modal-footer { border-top: 1px solid #dce7f1; padding: .75rem .9rem; background: #fff; }

        .field { margin-bottom: 1rem; }
        .field:last-child { margin-bottom: 0; }
        .field-label {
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
        select.field-input {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%238da4bb' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3E/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.7rem center;
            padding-right: 2.25rem;
            cursor: pointer;
        }
        textarea.field-input { resize: vertical; min-height: 72px; }

        .modal-footer-custom {
            padding: .75rem .9rem;
            border-top: 1px solid #dce7f1;
            display: flex;
            justify-content: flex-end;
            gap: .5rem;
        }
        .btn-cancel {
            display: inline-flex;
            align-items: center; gap: .45rem;
            padding: .55rem .9rem;
            border-radius: var(--radius);
            border: 1px solid #d4e1ed;
            background: transparent;
            font-size: .78rem; color: var(--slate-600);
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit; letter-spacing: 0.01em;
        }
        .btn-cancel:hover { background: #eff6ff; border-color: #0b68b4; color: #0756a6; }
        .btn-submit {
            display: inline-flex;
            align-items: center; gap: .45rem;
            padding: .55rem .9rem;
            border-radius: var(--radius);
            border: none;
            background: var(--emerald); color: #fff;
            font-size: .8rem; font-weight: 600;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit; letter-spacing: 0.01em;
        }
        .btn-submit:hover { background: #056f58; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(7,134,107,.28); }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .wrap { padding: .8rem; }
            .pg-header { padding: .25rem 0 .7rem; }
            .filters-row { flex-direction: column; align-items: stretch; }
            .filter-actions { width: 100%; justify-content: flex-end; }
            .metrics-grid { grid-template-columns: 1fr; }
            table { min-width: 1000px; }
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeUp 0.45s ease both; }
    </style>
</head>
<body>
    <?php echo $__env->make("sidenav", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <main class="main-content">
        <div class="wrap">

            
            <div class="pg-header animate-in">
                <div class="pg-left">
                    <div class="header-icon"><i class="bi bi-truck"></i></div>
                    <div class="pg-title-text">
                        <h1><?php echo app('translator')->get('messages.supplier_management'); ?></h1>
                        <p><i class="bi bi-info-circle"></i> Manage supplier accounts</p>
                    </div>
                </div>
                <div class="pg-right">
                    <a href="<?php echo e(url('settings')); ?>" class="btn-header">
                        <i class="bi bi-plus-lg"></i> New Supplier
                    </a>
                </div>
            </div>

            
            <?php if(session('success')): ?>
            <div class="alert alert-success animate-in" style="animation-delay:.08s">
                <span><i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?></span>
                <button class="close-btn" onclick="this.closest('.alert').remove()">×</button>
            </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
            <div class="alert alert-danger animate-in" style="animation-delay:.08s">
                <span><i class="bi bi-exclamation-triangle-fill"></i> <?php echo e(session('error')); ?></span>
                <button class="close-btn" onclick="this.closest('.alert').remove()">×</button>
            </div>
            <?php endif; ?>

            
            <div class="filters-card animate-in" style="animation-delay:.08s">
                <form method="GET" action="<?php echo e(url('main-suppliers')); ?>" style="display:contents;">
                    <div class="filters-row">
                        
                        <div class="filter-group" style="flex:2; min-width:auto;">
                            <label class="filter-label">Search Suppliers</label>
                            <input type="search" id="searchInput" class="filter-ctrl"
                                placeholder="Name, contact, business type…"
                                name="search" value="<?php echo e($search ?? ''); ?>" autocomplete="off">
                        </div>

                        
                        <div class="filter-group" style="flex:1; min-width:auto;">
                            <label class="filter-label">Sort By</label>
                            <select id="sortBy" name="sort" class="filter-ctrl">
                                <option value="name" <?php echo e(($sort ?? 'name') == 'name' ? 'selected' : ''); ?>>Name (A-Z)</option>
                                <option value="sales" <?php echo e(($sort ?? 'name') == 'sales' ? 'selected' : ''); ?>>Total Sales</option>
                                <option value="date" <?php echo e(($sort ?? 'name') == 'date' ? 'selected' : ''); ?>>Member Since</option>
                                <option value="credit" <?php echo e(($sort ?? 'name') == 'credit' ? 'selected' : ''); ?>>Credit Limit</option>
                            </select>
                        </div>

                        
                        <div class="filter-group" style="flex:1; min-width:auto;">
                            <label class="filter-label">Business Type</label>
                            <select id="filterBusiness" name="business" class="filter-ctrl">
                                <option value="">All Types</option>
                                <option value="Wholesale" <?php echo e(($business ?? '') == 'Wholesale' ? 'selected' : ''); ?>>Wholesale</option>
                                <option value="Manufacturer" <?php echo e(($business ?? '') == 'Manufacturer' ? 'selected' : ''); ?>>Manufacturer</option>
                                <option value="Distributor" <?php echo e(($business ?? '') == 'Distributor' ? 'selected' : ''); ?>>Distributor</option>
                                <option value="Retailer" <?php echo e(($business ?? '') == 'Retailer' ? 'selected' : ''); ?>>Retailer</option>
                            </select>
                        </div>

                        
                        <div class="filter-actions">
                            <button type="submit" class="btn-filter">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <a href="<?php echo e(url('main-suppliers')); ?>" class="btn-reset">
                                <i class="bi bi-x"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            
            <?php
                $totalSuppliers = $fetch->count();
                $totalSales = $fetch->sum(fn($c) => $c->total_sales ?? 0);
                $totalCredit = $fetch->sum(fn($c) => $c->credit ?? 0);
                $wholesaleCount = $fetch->where('business_type', 'Wholesale')->count();
            ?>
            <div class="metrics-grid animate-in" style="animation-delay:.16s">
                <div class="metric-card mc-navy">
                    <div class="metric-inner">
                        <div class="stat-icon mi-navy"><i class="bi bi-truck"></i></div>
                        <div>
                            <div class="metric-label">Total Suppliers</div>
                            <div class="metric-value"><?php echo e($totalSuppliers); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-emerald">
                    <div class="metric-inner">
                        <div class="stat-icon mi-emerald"><i class="bi bi-cash-stack"></i></div>
                        <div>
                            <div class="metric-label">Total Sales</div>
                            <div class="metric-value">Tsh <?php echo e(number_format($totalSales)); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-rose">
                    <div class="metric-inner">
                        <div class="stat-icon mi-rose"><i class="bi bi-credit-card"></i></div>
                        <div>
                            <div class="metric-label">Credit Limit</div>
                            <div class="metric-value">Tsh <?php echo e(number_format($totalCredit)); ?></div>
                        </div>
                    </div>
                </div>
                <div class="metric-card mc-amber">
                    <div class="metric-inner">
                        <div class="stat-icon mi-amber"><i class="bi bi-building"></i></div>
                        <div>
                            <div class="metric-label">Wholesale</div>
                            <div class="metric-value"><?php echo e($wholesaleCount); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="panel animate-in" style="animation-delay:.24s">
                <div class="panel-head">
                    <div class="panel-head-left">
                        <div class="panel-head-icon"><i class="bi bi-table"></i></div>
                        <span class="panel-title">Supplier List</span>
                        <span class="shop-pill">
                            <i class="bi bi-truck"></i> <?php echo e($fetch->count()); ?> suppliers
                        </span>
                    </div>
                </div>

                <div class="tbl-wrap">
                    <?php if($fetch->isEmpty()): ?>
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-truck-fill"></i></div>
                        <div class="empty-state-title">No Suppliers Found</div>
                        <p>Add your first supplier to get started</p>
                        <button class="btn-header" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
                            <i class="bi bi-plus-lg"></i> Add New Supplier
                        </button>
                    </div>
                    <?php else: ?>
                    <table id="suppliersTable">
                        <thead>
                            <tr>
                                <th style="width:4%;">#</th>
                                <th style="width:18%;" class="sortable" data-sort="name">Name</th>
                                <th style="width:13%;">Location</th>
                                <th style="width:12%;" class="sortable" data-sort="business">Type</th>
                                <th style="width:12%;" class="sortable" data-sort="sales">Sales</th>
                                <th style="width:12%;" class="sortable" data-sort="credit">Credit</th>
                                <th style="width:15%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="suppliersBody">
                            <?php $__currentLoopData = $fetch; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $businessType = strtolower($vendor->business_type ?? 'retailer');
                                $bizClass = match($businessType) {
                                    'wholesale' => 'wholesale',
                                    'manufacturer' => 'manufacturer',
                                    'distributor' => 'distributor',
                                    default => 'retailer',
                                };
                                $initials = strtoupper(substr($vendor->name, 0, 1));
                                $parts = explode(' ', trim($vendor->name));
                                if (count($parts) > 1) $initials .= strtoupper(substr($parts[1], 0, 1));
                                $salesAmt = $vendor->total_sales ?? 0;
                                $creditAmt = $vendor->credit ?? 0;
                                $hasAccount = $vendor->account_id ?? false;
                            ?>
                            <tr class="supplier-row"
                                data-name="<?php echo e(strtolower($vendor->name)); ?>"
                                data-business="<?php echo e($businessType); ?>"
                                data-sales="<?php echo e($salesAmt); ?>"
                                data-credit="<?php echo e($creditAmt); ?>"
                                data-date="<?php echo e($vendor->created_at ?? ''); ?>"
                                data-account="<?php echo e($hasAccount ? $vendor->account_id : ''); ?>"
                                onclick="toggleDetail(<?php echo e($index); ?>)">
                                <td class="txt-muted"><?php echo e($index + 1); ?></td>
                                <td>
                                    <div class="cust-cell">
                                        <div class="cust-avatar"><?php echo e($initials); ?></div>
                                        <div>
                                            <div class="cust-name"><?php echo e($vendor->name); ?></div>
                                            <div class="cust-loc"><?php echo e($vendor->location ?? 'N/A'); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo e($vendor->location ?? 'N/A'); ?></td>
                                <td>
                                    <span class="biz-badge biz-badge-<?php echo e($bizClass); ?>"><?php echo e(ucfirst($businessType)); ?></span>
                                </td>
                                <td class="num sales-amt">Tsh <?php echo e(number_format($salesAmt)); ?></td>
                                <td class="num credit-amt">Tsh <?php echo e(number_format($creditAmt)); ?></td>
                                <td>
                                    <div class="action-cell">
                                        <button class="act-btn act-btn-view" title="View Details"
                                            data-bs-toggle="modal" data-bs-target="#supplierModal_<?php echo e($vendor->id); ?>">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="act-btn act-btn-delete" title="Delete"
                                            onclick="return confirm('Delete this supplier?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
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

    
    <?php $__currentLoopData = $fetch; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="supplierModal_<?php echo e($vendor->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo e($vendor->name); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="field">
                        <label class="field-label">Name</label>
                        <input type="text" class="field-input readonly" value="<?php echo e($vendor->name); ?>" readonly>
                    </div>
                    <div class="field">
                        <label class="field-label">Location</label>
                        <input type="text" class="field-input readonly" value="<?php echo e($vendor->location ?? 'N/A'); ?>" readonly>
                    </div>
                    <div class="field">
                        <label class="field-label">Business Type</label>
                        <select class="field-input" name="business_type" onchange="updateBusinessType(this, <?php echo e($vendor->id); ?>)">
                            <option value="Wholesale" <?php echo e(($vendor->business_type ?? 'Retailer') == 'Wholesale' ? 'selected' : ''); ?>>Wholesale</option>
                            <option value="Manufacturer" <?php echo e(($vendor->business_type ?? 'Retailer') == 'Manufacturer' ? 'selected' : ''); ?>>Manufacturer</option>
                            <option value="Distributor" <?php echo e(($vendor->business_type ?? 'Retailer') == 'Distributor' ? 'selected' : ''); ?>>Distributor</option>
                            <option value="Retailer" <?php echo e(($vendor->business_type ?? 'Retailer') == 'Retailer' ? 'selected' : ''); ?>>Retailer</option>
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label">Sales</label>
                        <div class="input-prefix-wrap">
                            <span class="input-prefix">Tsh</span>
                            <input type="text" class="field-input readonly" value="<?php echo e(number_format($vendor->total_sales ?? 0)); ?>" readonly>
                        </div>
                    </div>
                    <div class="field">
                        <label class="field-label">Credit Limit</label>
                        <div class="input-prefix-wrap">
                            <span class="input-prefix">Tsh</span>
                            <input type="text" class="field-input readonly" value="<?php echo e(number_format($vendor->credit ?? 0)); ?>" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                    <a href="<?php echo e(url('settings')); ?>" class="btn-submit">Edit Supplier</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ═════════════════════════════════════════════════════
    // Sorting
    // ═════════════════════════════════════════════════════
    let currentSort = { field: 'name', direction: 'asc' };
    
    document.querySelectorAll('.cust-tbl th.sortable, #suppliersTable th.sortable').forEach(header => {
        header.addEventListener('click', function() {
            const field = this.dataset.sort;
            
            if (currentSort.field === field) {
                currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.field = field;
                currentSort.direction = 'asc';
            }
            
            document.querySelectorAll('.cust-tbl th.sortable, #suppliersTable th.sortable').forEach(h => {
                h.classList.remove('sorted-asc', 'sorted-desc');
            });
            this.classList.add(currentSort.direction === 'asc' ? 'sorted-asc' : 'sorted-desc');
            
            sortTable();
        });
    });
    
    function sortTable() {
        const rows = Array.from(document.querySelectorAll('#suppliersBody .supplier-row'));
        
        rows.sort((a, b) => {
            let aVal = a.dataset[currentSort.field];
            let bVal = b.dataset[currentSort.field];
            
            if (currentSort.field === 'sales' || currentSort.field === 'credit') {
                aVal = parseFloat(aVal) || 0;
                bVal = parseFloat(bVal) || 0;
            } else if (currentSort.field === 'date') {
                aVal = new Date(aVal).getTime() || 0;
                bVal = new Date(bVal).getTime() || 0;
            } else {
                aVal = aVal.toLowerCase();
                bVal = bVal.toLowerCase();
            }
            
            if (aVal < bVal) return currentSort.direction === 'asc' ? -1 : 1;
            if (aVal > bVal) return currentSort.direction === 'asc' ? 1 : -1;
            return 0;
        });
        
        const tbody = document.getElementById('suppliersBody');
        tbody.innerHTML = '';
        rows.forEach((row, index) => {
            row.querySelector('td:first-child').textContent = index + 1;
            tbody.appendChild(row);
        });
    }
    
    // ═════════════════════════════════════════════════════
    // Filter
    // ═════════════════════════════════════════════════════
    document.getElementById('searchInput').addEventListener('keyup', filterTable);
    document.getElementById('sortBy').addEventListener('change', handleSortChange);
    document.getElementById('filterBusiness').addEventListener('change', filterTable);
    
    function filterTable() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const businessFilter = document.getElementById('filterBusiness').value.toLowerCase();
        const rows = document.querySelectorAll('#suppliersTable .supplier-row');

        rows.forEach(row => {
            const name = row.dataset.name;
            const business = row.dataset.business;
            const text = row.textContent.toLowerCase();

            const matchesSearch = text.includes(searchValue);
            const matchesBusiness = !businessFilter || business.includes(businessFilter);

            row.style.display = (matchesSearch && matchesBusiness) ? '' : 'none';
        });
    }
    
    function handleSortChange() {
        const sortValue = document.getElementById('sortBy').value;
        const fieldMap = {
            'name': 'name',
            'sales': 'sales',
            'date': 'date',
            'credit': 'credit'
        };
        
        currentSort.field = fieldMap[sortValue];
        currentSort.direction = 'asc';
        
        document.querySelectorAll('.cust-tbl th.sortable, #suppliersTable th.sortable').forEach(h => {
            h.classList.remove('sorted-asc', 'sorted-desc');
        });
        
        sortTable();
    }
    
    // ═════════════════════════════════════════════════════
    // Update Business Type via AJAX
    // ═════════════════════════════════════════════════════
    function updateBusinessType(select, supplierId) {
        const newType = select.value;
        
        const formData = new FormData();
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        formData.append('vendor_id', supplierId);
        formData.append('business_type', newType);
        
        fetch('<?php echo e(url("updateVendor")); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Optionally show a brief toast
                console.log('Business type updated to:', newType);
            } else {
                alert(data.message || 'Failed to update business type');
                select.value = select.dataset.original || 'Retailer';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to update business type');
            select.value = select.dataset.original || 'Retailer';
        });
    }
</script>
</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/main-suppliers.blade.php ENDPATH**/ ?>