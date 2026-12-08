<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config("app.name")); ?> — Banking Partners</title>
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
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
            margin-bottom: 1.75rem;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 1.4rem 1.5rem;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.25s;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: var(--stat-color);
            border-radius: 14px 14px 0 0;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, var(--stat-bg) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(30%, -30%);
            pointer-events: none;
            opacity: 0.5;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--stat-color);
        }

        .stat-card.navy    { --stat-color: var(--navy);    --stat-bg: rgba(11,30,61,0.06); }
        .stat-card.emerald { --stat-color: var(--emerald); --stat-bg: rgba(5,150,105,0.08); }
        .stat-card.sky     { --stat-color: var(--sky);     --stat-bg: rgba(2,132,199,0.08); }
        .stat-card.amber   { --stat-color: var(--amber);   --stat-bg: rgba(245,158,11,0.08); }

        .stat-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .stat-info { flex: 1; }
        .stat-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--slate-400);
            margin-bottom: 0.5rem;
        }
        .stat-value {
            font-size: 1.85rem;
            font-weight: 600;
            color: var(--navy);
            line-height: 1.15;
            letter-spacing: -0.75px;
            font-variant-numeric: tabular-nums;
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; flex-shrink: 0;
            background: var(--stat-bg);
            color: var(--stat-color);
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
            gap: .6rem;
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

        /* Action buttons */
        .action-cell { display: flex; gap: .28rem; justify-content: center; flex-wrap: wrap; }
        .act-btn {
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
        .act-btn.view   { background: var(--sky) !important; }
        .act-btn.add    { background: var(--emerald) !important; }
        .act-btn.delete { background: var(--rose) !important; }
        .act-btn:hover { background: #064f91 !important; transform: translateY(-1px); }
        .act-btn.delete:hover { background: var(--rose) !important; }
        .act-btn.add:hover { background: #056f58 !important; }

        /* Empty state */
        .empty-state { text-align: center; padding: 2.5rem 1.5rem; color: var(--slate-400); }
        .empty-icon { font-size: 2.2rem; margin-bottom: .6rem; opacity: .35; color: var(--slate-400); }
        .empty-state-title { font-size: .9rem; font-weight: 600; color: var(--slate-600); margin-bottom: .4rem; }
        .empty-state p  { font-size: .78rem; color: var(--slate-400); }

        /* ── Tabs ── */
        .tab-shell {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--radius-sm);
            box-shadow: 0 2px 7px rgba(8, 61, 108, .045);
            overflow: hidden;
            margin-bottom: .8rem;
        }
        .tab-nav {
            display: flex;
            border-bottom: 1px solid #dce7f1;
            background: #fff;
        }
        .tab-btn {
            display: flex;
            align-items: center;
            gap: .5rem;
            padding: .6rem 1rem;
            background: transparent;
            border: none;
            font-family: var(--font);
            font-size: .78rem;
            font-weight: 600;
            color: var(--slate-500);
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .tab-btn i { font-size: .8rem; }
        .tab-btn.active {
            color: #0756a6;
            background: #eaf4ff;
            font-weight: 700;
            border-bottom: 3px solid #0756a6;
        }
        .tab-btn.active .tab-count { background: #0756a6; color: #fff; }
        .tab-count {
            font-size: .68rem;
            font-weight: 700;
            padding: .15rem .4rem;
            border-radius: 20px;
            background: var(--slate-100);
            color: var(--slate-600);
        }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }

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

        /* ── Search & partner cells ── */
        .search-wrap {
            position: relative;
        }
        .search-wrap i {
            position: absolute;
            left: .7rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--slate-400);
            font-size: .85rem;
            pointer-events: none;
        }
        .search-input {
            width: 100%;
            padding: .55rem .7rem .55rem 2.1rem;
            border: 1px solid #d4e1ed;
            border-radius: var(--radius);
            background: #fff;
            font-size: .78rem;
            color: var(--slate-800);
            outline: none;
            font-family: inherit;
        }
        .search-input:focus {
            border-color: #0b68b4;
            box-shadow: 0 0 0 3px rgba(11,104,180,.09);
        }
        .search-input::placeholder { color: var(--slate-400); }

        .partner-cell { display: flex; align-items: center; gap: .6rem; }
        .partner-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            flex-shrink: 0;
            background: var(--navy-light);
            color: var(--white);
            display: flex; align-items: center; justify-content: center;
            font-size: .78rem; font-weight: 700;
        }
        .partner-name { font-weight: 600; color: #164a78; font-size: .76rem; }
        .partner-addr { font-size: .68rem; color: var(--slate-500); }

        .acct-bank { font-weight: 600; color: var(--navy); font-size: .74rem; }
        .acct-num { font-family: var(--mono); font-size: .72rem; color: var(--slate-700); }
        .no-acct { font-size: .72rem; color: var(--slate-400); font-style: italic; }

        .badge-primary { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .5rem; border-radius: 20px; font-size: .68rem; font-weight: 700; background: var(--emerald-pale); color: var(--emerald); white-space: nowrap; }
        .badge-add { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .5rem; border-radius: 20px; font-size: .68rem; font-weight: 700; background: var(--slate-100); color: var(--slate-600); white-space: nowrap; }

        /* ── Expand row / sub-table ── */
        .expand-row { display: none; }
        .expand-row.open { display: table-row; }
        .expand-cell { padding: 0 !important; }
        .expand-inner { padding: .75rem 1rem; background: var(--slate-50); border-top: 1.5px solid #dce7f1; }
        .expand-title { font-size: .7rem; font-weight: 700; color: var(--navy); margin-bottom: .5rem; display: flex; align-items: center; gap: .4rem; }
        .expand-inner i { color: var(--amber); font-size: .8rem; }

        .sub-tbl { width: 100%; border-collapse: collapse; font-size: .72rem; }
        .sub-tbl thead th {
            background: #07569b; color: #fff; font-size: .64rem; font-weight: 600;
            letter-spacing: .015em; padding: .5rem .65rem; border-bottom: 2px solid rgba(255,255,255,.13);
            white-space: nowrap; text-align: left;
        }
        .sub-tbl tbody td { padding: .45rem .65rem; border-bottom: 1px solid #e5edf5; color: var(--slate-800); vertical-align: middle; }
        .sub-tbl tbody tr:last-child td { border-bottom: none; }
        .sub-tbl tbody tr:hover td { background: #edf6ff; }
        .sub-tbl-wrap { overflow-x: auto; border-radius: var(--radius-sm); border: 1px solid #dce7f1; overflow: hidden; }
        .sub-tbl td code { font-family: var(--mono); font-size: .68rem; background: rgba(8,61,108,.06); padding: .15rem .5rem; border-radius: 4px; }
        .sub-tbl td:last-child { text-align: right; }
        .sub-tbl thead th:last-child { text-align: right; }

        /* ── Modal tabs ── */
        .modal-tab-nav {
            display: flex;
            background: var(--slate-50);
            border: 1px solid #dce7f1;
            border-radius: var(--radius-sm);
            overflow: hidden;
            margin-bottom: .75rem;
        }
        .modal-tab-btn {
            flex: 1;
            padding: .5rem;
            background: transparent;
            border: none;
            font-family: var(--font);
            font-size: .72rem;
            font-weight: 500;
            color: var(--slate-500);
            cursor: pointer;
            transition: all 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
        }
        .modal-tab-btn i { font-size: .78rem; }
        .modal-tab-btn.active { background: var(--navy); color: #fff; }
        .modal-tab-btn:hover:not(.active) { color: var(--slate-700); background: #eff6ff; }
        .modal-tab-pane { display: none; }
        .modal-tab-pane.active { display: block; }

        /* ── Modal fields ── */
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: .65rem; }
        @media (max-width: 560px) { .field-row { grid-template-columns: 1fr; } }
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

        .modal-divider { height: 1px; background: var(--slate-200); border: none; margin: 1rem 0; }
        .modal-section-label {
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--slate-500);
            margin-bottom: 10px;
        }

        /* ── Primary checkbox ── */
        .check-row {
            display: flex;
            align-items: flex-start;
            gap: .5rem;
            padding: .5rem .75rem;
            background: var(--slate-50);
            border: 1px solid #dce7f1;
            border-radius: var(--radius-sm);
        }
        .check-box {
            width: 16px; height: 16px;
            border-radius: 4px;
            border: 1.5px solid var(--slate-300);
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            flex-shrink: 0;
            margin-top: 2px;
            transition: all 0.15s;
        }
        .check-box:checked {
            background: var(--emerald);
            border-color: var(--emerald);
            background-image: url("data:image/svg+xml,%3Csvg width='10' height='8' viewBox='0 0 10 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 3.5L4 6.5L9 1' stroke='%230B1E3D' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
        }
        .check-label { font-size: .72rem; font-weight: 500; color: var(--slate-700); cursor: pointer; }
        .check-label small { display: block; font-size: .68rem; color: var(--slate-400); font-weight: 400; margin-top: 1px; }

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

            
            <?php if(session('success')): ?>
            <div class="alert alert-success">
                <span><i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?></span>
                <button class="close-btn" onclick="this.closest('.alert').remove()">×</button>
            </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
            <div class="alert alert-danger">
                <span><i class="bi bi-exclamation-triangle-fill"></i> <?php echo e(session('error')); ?></span>
                <button class="close-btn" onclick="this.closest('.alert').remove()">×</button>
            </div>
            <?php endif; ?>

            
            <div class="pg-header animate-in">
                <div class="pg-left">
                    <div class="header-icon"><i class="bi bi-bank2"></i></div>
                    <div class="pg-title-text">
                        <h1>Banking Partners</h1>
                        <p>Manage suppliers and beneficiary bank accounts</p>
                    </div>
                </div>
                <div class="pg-right">
                    <?php if(canUser("add_banking_supplier") || canUser("add_banking_beneficiary")): ?>
                    <button class="btn-header" data-bs-toggle="modal" data-bs-target="#addPartnerModal">
                        <i class="bi bi-plus-lg"></i> Add Partner
                    </button>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="stats-grid animate-in" style="animation-delay:.08s">
                <div class="stat-card navy">
                    <div class="stat-row">
                        <div class="stat-info">
                            <div class="stat-label"><?php echo e(__('messages.suppliers')); ?></div>
                            <div class="stat-value"><?php echo e($suppliers->count()); ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-building"></i></div>
                    </div>
                </div>
                <div class="stat-card sky">
                    <div class="stat-row">
                        <div class="stat-info">
                            <div class="stat-label">Beneficiaries</div>
                            <div class="stat-value"><?php echo e($beneficiaries->count()); ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-people"></i></div>
                    </div>
                </div>
                <div class="stat-card emerald">
                    <div class="stat-row">
                        <div class="stat-info">
                            <div class="stat-label">Total accounts</div>
                            <div class="stat-value"><?php echo e($suppliers->sum(fn($s) => $s->accounts->count()) + $beneficiaries->sum(fn($b) => $b->accounts->count())); ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-credit-card"></i></div>
                    </div>
                </div>
                <div class="stat-card amber">
                    <div class="stat-row">
                        <div class="stat-info">
                            <div class="stat-label">Primary accounts</div>
                            <div class="stat-value"><?php echo e($suppliers->sum(fn($s) => $s->accounts->where('is_primary',true)->count()) + $beneficiaries->sum(fn($b) => $b->accounts->where('is_primary',true)->count())); ?></div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-star"></i></div>
                    </div>
                </div>
            </div>

            
            <div class="tab-shell animate-in" style="animation-delay:.16s">
                <div class="tab-nav">
                    <button class="tab-btn active" onclick="switchTab('suppliers', this)">
                        <i class="bi bi-building"></i> Suppliers
                        <span class="tab-count"><?php echo e($suppliers->count()); ?></span>
                    </button>
                    <button class="tab-btn" onclick="switchTab('beneficiaries', this)">
                        <i class="bi bi-people"></i> Beneficiaries
                        <span class="tab-count"><?php echo e($beneficiaries->count()); ?></span>
                    </button>
                </div>

                
                <div id="tab-suppliers" class="tab-pane active">
                    <div class="panel-head">
                        <div class="panel-head-left">
                            <div class="panel-head-icon"><i class="bi bi-table"></i></div>
                            <span class="panel-title">Supplier Directory</span>
                        </div>
                        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                            <div class="search-wrap">
                                <i class="bi bi-search"></i>
                                <input type="text" class="search-input" placeholder="Search suppliers…"
                                       oninput="filterTable(this, 'suppliersBody')">
                            </div>
                            <form method="GET" action="" style="display:flex; gap:0; align-items:center;">
                                <select name="shop_id" class="filter-ctrl" style="width:auto; padding-left:10px;" onchange="this.form.submit()">
                                    <option value="">All shops</option>
                                    <?php $__currentLoopData = $shops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($shop['id']); ?>" <?php echo e((isset($shopId) && $shopId == $shop['id']) ? 'selected' : ''); ?>><?php echo e($shop['name']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </form>
                        </div>
                    </div>
                    <div class="tbl-wrap">
                        <?php if($suppliers->isEmpty()): ?>
                        <div class="empty-state">
                            <i class="bi bi-building"></i>
                            <h4>No banking suppliers yet</h4>
                            <p>Add your first banking supplier to get started</p>
                            <?php if(canUser("add_banking_supplier")): ?>
                            <button class="btn-header" data-bs-toggle="modal" data-bs-target="#addPartnerModal">
                                <i class="bi bi-plus-lg"></i> Add Supplier
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th width="4%">#</th>
                                    <th>Partner</th>
                                    <th>Primary account</th>
                                    <th>Accounts</th>
                                    <th style="text-align:right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="suppliersBody">
                                <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $initials = strtoupper(substr($supplier->name,0,1));
                                    $parts    = explode(' ', trim($supplier->name));
                                    if(count($parts)>1) $initials .= strtoupper(substr($parts[1],0,1));
                                    $primary  = $supplier->accounts->where('is_primary',true)->first();
                                ?>
                                <tr data-search="<?php echo e(strtolower($supplier->name)); ?>">
                                    <td style="font-size:11.5px; color:var(--slate-400); font-family:var(--mono);"><?php echo e($i+1); ?></td>
                                    <td>
                                        <div class="partner-cell">
                                            <div class="partner-avatar"><?php echo e($initials); ?></div>
                                            <div>
                                                <div class="partner-name"><?php echo e($supplier->name); ?></div>
                                                <?php if($supplier->address): ?>
                                                <div class="partner-addr"><?php echo e($supplier->address); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($primary): ?>
                                        <div class="acct-bank"><?php echo e($primary->bank_name); ?></div>
                                        <div class="acct-num"><?php echo e($primary->account_number); ?></div>
                                        <?php else: ?>
                                        <span class="no-acct">No primary account</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($supplier->accounts->count() > 0): ?>
                                        <button class="act-btn ab-accts" onclick="toggleExpand('sup-<?php echo e($supplier->id); ?>')" title="View accounts" style="width:auto; padding:0 10px; border-radius:20px; font-size:11.5px; font-weight:600; gap:5px; display:inline-flex;">
                                            <i class="bi bi-credit-card"></i> <?php echo e($supplier->accounts->count()); ?>

                                        </button>
                                        <?php else: ?>
                                        <span style="font-size:12px; color:var(--slate-300);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <?php if(canUser("edit_banking_supplier")): ?>
                                            <button class="act-btn ab-edit" data-bs-toggle="modal" data-bs-target="#editSupplier<?php echo e($supplier->id); ?>" title="Edit"><i class="bi bi-pencil"></i></button>
                                            <?php endif; ?>
                                            <?php if(canUser("add_banking_supplier")): ?>
                                            <button class="act-btn ab-add" data-bs-toggle="modal" data-bs-target="#addAccount<?php echo e($supplier->id); ?>-supplier" title="Add account"><i class="bi bi-plus-circle"></i></button>
                                            <?php endif; ?>
                                            <?php if(canUser("delete_banking_supplier")): ?>
                                            <form action="/banking-supplier/delete/<?php echo e($supplier->id); ?>" method="POST" style="display:contents;" onsubmit="return confirm('Delete this supplier?');">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="act-btn ab-del" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>

                                
                                <?php if($supplier->accounts->count() > 0): ?>
                                <tr class="expand-row" id="sup-<?php echo e($supplier->id); ?>">
                                    <td colspan="5" class="expand-cell">
                                        <div class="expand-inner">
                                            <div class="expand-title"><i class="bi bi-credit-card" style="color:var(--amber);"></i> Bank accounts — <?php echo e($supplier->name); ?></div>
                                            <div class="sub-tbl-wrap">
                                                <table class="sub-tbl">
                                                    <thead>
                                                        <tr>
                                                            <th>Status</th>
                                                            <th>Bank</th>
                                                            <th>Account #</th>
                                                            <th>Branch</th>
                                                            <th>SWIFT</th>
                                                            <th>Contact</th>
                                                            <th style="text-align:right;">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $__currentLoopData = $supplier->accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td>
                                                                <?php if($account->is_primary): ?>
                                                                    <span class="badge-primary"><i class="bi bi-star-fill"></i> Primary</span>
                                                                <?php else: ?>
                                                                    <span class="badge-add">Additional</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td style="font-weight:600;"><?php echo e($account->bank_name); ?></td>
                                                            <td><code><?php echo e($account->account_number); ?></code></td>
                                                            <td style="color:var(--slate-500);"><?php echo e($account->branch ?? '—'); ?></td>
                                                            <td style="color:var(--slate-500); font-family:var(--mono); font-size:11.5px;"><?php echo e($account->swift_code ?? '—'); ?></td>
                                                            <td style="color:var(--slate-500);"><?php echo e($account->contact ?? '—'); ?></td>
                                                            <td style="text-align:right;">
                                                                <div class="action-btns">
                                                                    <?php if(canUser("edit_banking_supplier")): ?>
                                                                    <button class="act-btn ab-edit" data-bs-toggle="modal" data-bs-target="#editAccount<?php echo e($account->id); ?>" title="Edit"><i class="bi bi-pencil"></i></button>
                                                                    <?php endif; ?>
                                                                    <?php if(!$account->is_primary && canUser("delete_banking_supplier")): ?>
                                                                    <form action="/banking-supplier/account/delete/<?php echo e($account->id); ?>" method="POST" style="display:contents;" onsubmit="return confirm('Delete this account?');">
                                                                        <?php echo csrf_field(); ?>
                                                                        <button type="submit" class="act-btn ab-del" title="Delete"><i class="bi bi-trash"></i></button>
                                                                    </form>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div id="tab-beneficiaries" class="tab-pane">
                    <div class="panel-head">
                        <div class="panel-head-left">
                            <div class="panel-head-icon"><i class="bi bi-table"></i></div>
                            <span class="panel-title">Beneficiary Directory</span>
                        </div>
                        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                            <div class="search-wrap">
                                <i class="bi bi-search"></i>
                                <input type="text" class="search-input" placeholder="Search beneficiaries…"
                                       oninput="filterTable(this, 'beneficiariesBody')">
                            </div>
                            <form method="GET" action="" style="display:flex; gap:0; align-items:center;">
                                <select name="shop_id" class="filter-ctrl" style="width:auto; padding-left:10px;" onchange="this.form.submit()">
                                    <option value="">All shops</option>
                                    <?php $__currentLoopData = $shops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($shop['id']); ?>" <?php echo e((isset($shopId) && $shopId == $shop['id']) ? 'selected' : ''); ?>><?php echo e($shop['name']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </form>
                        </div>
                    </div>
                    <div class="tbl-wrap">
                        <?php if($beneficiaries->isEmpty()): ?>
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <h4>No banking beneficiaries yet</h4>
                            <p>Add your first banking beneficiary to get started</p>
                            <?php if(canUser("add_banking_beneficiary")): ?>
                            <button class="btn-header" data-bs-toggle="modal" data-bs-target="#addPartnerModal">
                                <i class="bi bi-plus-lg"></i> Add Beneficiary
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th width="4%">#</th>
                                    <th>Partner</th>
                                    <th>Primary account</th>
                                    <th>Accounts</th>
                                    <th style="text-align:right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="beneficiariesBody">
                                <?php $__currentLoopData = $beneficiaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $beneficiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $initials = strtoupper(substr($beneficiary->name,0,1));
                                    $parts    = explode(' ', trim($beneficiary->name));
                                    if(count($parts)>1) $initials .= strtoupper(substr($parts[1],0,1));
                                    $primary  = $beneficiary->accounts->where('is_primary',true)->first();
                                ?>
                                <tr data-search="<?php echo e(strtolower($beneficiary->name)); ?>">
                                    <td style="font-size:11.5px; color:var(--slate-400); font-family:var(--mono);"><?php echo e($i+1); ?></td>
                                    <td>
                                        <div class="partner-cell">
                                            <div class="partner-avatar" style="background:var(--sky);"><?php echo e($initials); ?></div>
                                            <div>
                                                <div class="partner-name"><?php echo e($beneficiary->name); ?></div>
                                                <?php if($beneficiary->address): ?>
                                                <div class="partner-addr"><?php echo e($beneficiary->address); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($primary): ?>
                                        <div class="acct-bank"><?php echo e($primary->bank_name); ?></div>
                                        <div class="acct-num"><?php echo e($primary->account_number); ?></div>
                                        <?php else: ?>
                                        <span class="no-acct">No primary account</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($beneficiary->accounts->count() > 0): ?>
                                        <button class="act-btn ab-accts" onclick="toggleExpand('ben-<?php echo e($beneficiary->id); ?>')" title="View accounts" style="width:auto; padding:0 10px; border-radius:20px; font-size:11.5px; font-weight:600; gap:5px; display:inline-flex;">
                                            <i class="bi bi-credit-card"></i> <?php echo e($beneficiary->accounts->count()); ?>

                                        </button>
                                        <?php else: ?>
                                        <span style="font-size:12px; color:var(--slate-300);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <?php if(canUser("edit_banking_beneficiary")): ?>
                                            <button class="act-btn ab-edit" data-bs-toggle="modal" data-bs-target="#editBeneficiary<?php echo e($beneficiary->id); ?>" title="Edit"><i class="bi bi-pencil"></i></button>
                                            <?php endif; ?>
                                            <?php if(canUser("add_banking_beneficiary")): ?>
                                            <button class="act-btn ab-add" data-bs-toggle="modal" data-bs-target="#addAccount<?php echo e($beneficiary->id); ?>-beneficiary" title="Add account"><i class="bi bi-plus-circle"></i></button>
                                            <?php endif; ?>
                                            <?php if(canUser("delete_banking_beneficiary")): ?>
                                            <form action="/banking-beneficiary/delete/<?php echo e($beneficiary->id); ?>" method="POST" style="display:contents;" onsubmit="return confirm('Delete this beneficiary?');">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="act-btn ab-del" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>

                                
                                <?php if($beneficiary->accounts->count() > 0): ?>
                                <tr class="expand-row" id="ben-<?php echo e($beneficiary->id); ?>">
                                    <td colspan="5" class="expand-cell">
                                        <div class="expand-inner">
                                            <div class="expand-title"><i class="bi bi-credit-card" style="color:var(--sky);"></i> Bank accounts — <?php echo e($beneficiary->name); ?></div>
                                            <div class="sub-tbl-wrap">
                                                <table class="sub-tbl">
                                                    <thead>
                                                        <tr>
                                                            <th>Status</th>
                                                            <th>Bank</th>
                                                            <th>Account #</th>
                                                            <th>Branch</th>
                                                            <th>SWIFT</th>
                                                            <th>Contact</th>
                                                            <th style="text-align:right;">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $__currentLoopData = $beneficiary->accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td>
                                                                <?php if($account->is_primary): ?>
                                                                    <span class="badge-primary"><i class="bi bi-star-fill"></i> Primary</span>
                                                                <?php else: ?>
                                                                    <span class="badge-add">Additional</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td style="font-weight:600;"><?php echo e($account->bank_name); ?></td>
                                                            <td><code><?php echo e($account->account_number); ?></code></td>
                                                            <td style="color:var(--slate-500);"><?php echo e($account->branch ?? '—'); ?></td>
                                                            <td style="color:var(--slate-500); font-family:var(--mono); font-size:11.5px;"><?php echo e($account->swift_code ?? '—'); ?></td>
                                                            <td style="color:var(--slate-500);"><?php echo e($account->contact ?? '—'); ?></td>
                                                            <td style="text-align:right;">
                                                                <div class="action-btns">
                                                                    <?php if(canUser("edit_banking_beneficiary")): ?>
                                                                    <button class="act-btn ab-edit" data-bs-toggle="modal" data-bs-target="#editAccount<?php echo e($account->id); ?>" title="Edit"><i class="bi bi-pencil"></i></button>
                                                                    <?php endif; ?>
                                                                    <?php if(!$account->is_primary && canUser("delete_banking_beneficiary")): ?>
                                                                    <form action="/banking-beneficiary/account/delete/<?php echo e($account->id); ?>" method="POST" style="display:contents;" onsubmit="return confirm('Delete this account?');">
                                                                        <?php echo csrf_field(); ?>
                                                                        <button type="submit" class="act-btn ab-del" title="Delete"><i class="bi bi-trash"></i></button>
                                                                    </form>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </main>

    
    <?php if(canUser("add_banking_supplier") || canUser("add_banking_beneficiary")): ?>
    <div class="modal fade" id="addPartnerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header-left">
                        <div class="modal-header-icon"><i class="bi bi-plus-lg"></i></div>
                        <h5>Add Banking Partner</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-tab-nav">
                        <button class="modal-tab-btn active" onclick="switchModalTab('add-supplier', this)">
                            <i class="bi bi-building"></i> Supplier
                        </button>
                        <button class="modal-tab-btn" onclick="switchModalTab('add-beneficiary', this)">
                            <i class="bi bi-people"></i> Beneficiary
                        </button>
                    </div>

                    
                    <div id="add-supplier" class="modal-tab-pane active">
                        <form action="/banking-supplier/store" method="post">
                            <?php echo csrf_field(); ?>
                            <div class="modal-section-label">Basic information</div>
                            <div class="field-row" style="margin-bottom:12px;">
                                <div class="field"><label class="field-label">Name <span class="req">*</span></label><input type="text" class="field-input" name="name" placeholder="Supplier name" required></div>
                                <div class="field"><label class="field-label">Contact</label><input type="text" class="field-input" name="contact" placeholder="Phone or email"></div>
                            </div>
                            <div class="field" style="margin-bottom:12px;"><label class="field-label">Address</label><input type="text" class="field-input" name="address" placeholder="Physical address"></div>
                            <hr class="modal-divider">
                            <div class="modal-section-label">Primary bank account</div>
                            <div class="field-row" style="margin-bottom:12px;">
                                <div class="field"><label class="field-label">Bank name <span class="req">*</span></label><input type="text" class="field-input" name="bank_name" placeholder="e.g. CRDB Bank" required></div>
                                <div class="field"><label class="field-label">Account number <span class="req">*</span></label><input type="text" class="field-input" name="account_number" placeholder="Account number" required></div>
                            </div>
                            <div class="field-row" style="margin-bottom:12px;">
                                <div class="field"><label class="field-label">Branch</label><input type="text" class="field-input" name="branch" placeholder="Branch (optional)"></div>
                                <div class="field"><label class="field-label">SWIFT code</label><input type="text" class="field-input" name="swift_code" placeholder="SWIFT code (optional)"></div>
                            </div>
                            <div class="field" style="margin-bottom:12px;"><label class="field-label">Description</label><textarea class="field-input" name="description" placeholder="Additional notes (optional)"></textarea></div>
                            <div class="modal-footer-custom" style="padding:0; border:none; margin-top:1rem;">
                                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn-submit"><i class="bi bi-save-fill"></i> Save supplier</button>
                            </div>
                        </form>
                    </div>

                    
                    <div id="add-beneficiary" class="modal-tab-pane">
                        <form action="/banking-beneficiary/store" method="post">
                            <?php echo csrf_field(); ?>
                            <div class="modal-section-label">Basic information</div>
                            <div class="field-row" style="margin-bottom:12px;">
                                <div class="field"><label class="field-label">Name <span class="req">*</span></label><input type="text" class="field-input" name="name" placeholder="Beneficiary name" required></div>
                                <div class="field"><label class="field-label">Contact</label><input type="text" class="field-input" name="contact" placeholder="Phone or email"></div>
                            </div>
                            <div class="field" style="margin-bottom:12px;"><label class="field-label">Address</label><input type="text" class="field-input" name="address" placeholder="Physical address"></div>
                            <hr class="modal-divider">
                            <div class="modal-section-label">Primary bank account</div>
                            <div class="field-row" style="margin-bottom:12px;">
                                <div class="field"><label class="field-label">Bank name <span class="req">*</span></label><input type="text" class="field-input" name="bank_name" placeholder="e.g. CRDB Bank" required></div>
                                <div class="field"><label class="field-label">Account number <span class="req">*</span></label><input type="text" class="field-input" name="account_number" placeholder="Account number" required></div>
                            </div>
                            <div class="field-row" style="margin-bottom:12px;">
                                <div class="field"><label class="field-label">Branch</label><input type="text" class="field-input" name="branch" placeholder="Branch (optional)"></div>
                                <div class="field"><label class="field-label">SWIFT code</label><input type="text" class="field-input" name="swift_code" placeholder="SWIFT code (optional)"></div>
                            </div>
                            <div class="field" style="margin-bottom:12px;"><label class="field-label">Description</label><textarea class="field-input" name="description" placeholder="Additional notes (optional)"></textarea></div>
                            <div class="modal-footer-custom" style="padding:0; border:none; margin-top:1rem;">
                                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn-submit"><i class="bi bi-save-fill"></i> Save beneficiary</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    
    <?php if(canUser("edit_banking_supplier")): ?>
    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="editSupplier<?php echo e($supplier->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header-left">
                        <div class="modal-header-icon"><i class="bi bi-pencil-fill"></i></div>
                        <h5>Edit Supplier</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/banking-supplier/update/<?php echo e($supplier->id); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Name <span class="req">*</span></label><input type="text" class="field-input" name="name" value="<?php echo e($supplier->name); ?>" required></div>
                            <div class="field"><label class="field-label">Contact</label><input type="text" class="field-input" name="contact" value="<?php echo e($supplier->contact); ?>"></div>
                        </div>
                        <div class="field" style="margin-bottom:12px;"><label class="field-label">Address</label><input type="text" class="field-input" name="address" value="<?php echo e($supplier->address); ?>"></div>
                        <div class="field"><label class="field-label">Description</label><textarea class="field-input" name="description"><?php echo e($supplier->description); ?></textarea></div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit"><i class="bi bi-save-fill"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    
    <?php if(canUser("edit_banking_beneficiary")): ?>
    <?php $__currentLoopData = $beneficiaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beneficiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="editBeneficiary<?php echo e($beneficiary->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header-left">
                        <div class="modal-header-icon"><i class="bi bi-pencil-fill"></i></div>
                        <h5>Edit Beneficiary</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/banking-beneficiary/update/<?php echo e($beneficiary->id); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Name <span class="req">*</span></label><input type="text" class="field-input" name="name" value="<?php echo e($beneficiary->name); ?>" required></div>
                            <div class="field"><label class="field-label">Contact</label><input type="text" class="field-input" name="contact" value="<?php echo e($beneficiary->contact); ?>"></div>
                        </div>
                        <div class="field" style="margin-bottom:12px;"><label class="field-label">Address</label><input type="text" class="field-input" name="address" value="<?php echo e($beneficiary->address); ?>"></div>
                        <div class="field"><label class="field-label">Description</label><textarea class="field-input" name="description"><?php echo e($beneficiary->description); ?></textarea></div>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit"><i class="bi bi-save-fill"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    
    <?php if(canUser("add_banking_supplier")): ?>
    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="addAccount<?php echo e($supplier->id); ?>-supplier" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header-left">
                        <div class="modal-header-icon"><i class="bi bi-plus-lg"></i></div>
                        <h5>Add Bank Account — <?php echo e($supplier->name); ?></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/banking-supplier/account/store/<?php echo e($supplier->id); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Bank name <span class="req">*</span></label><input type="text" class="field-input" name="bank_name" placeholder="e.g. CRDB Bank" required></div>
                            <div class="field"><label class="field-label">Account number <span class="req">*</span></label><input type="text" class="field-input" name="account_number" placeholder="Account number" required></div>
                        </div>
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Branch</label><input type="text" class="field-input" name="branch" placeholder="Branch (optional)"></div>
                            <div class="field"><label class="field-label">SWIFT code</label><input type="text" class="field-input" name="swift_code" placeholder="SWIFT code (optional)"></div>
                        </div>
                        <div class="field"><label class="field-label">Contact</label><input type="text" class="field-input" name="contact" placeholder="Contact person"></div>
                        <div class="field"><label class="field-label">Address</label><input type="text" class="field-input" name="address" placeholder="Branch address (optional)"></div>
                        <div class="field"><label class="field-label">Description</label><textarea class="field-input" name="description" placeholder="Additional notes (optional)"></textarea></div>
                        <label class="check-row">
                            <input type="checkbox" class="check-box" name="is_primary" value="1">
                            <span class="check-label">Set as primary account<small>This account will be used as the default for transfers</small></span>
                        </label>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit"><i class="bi bi-save-fill"></i> Add account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <?php if(canUser("add_banking_beneficiary")): ?>
    <?php $__currentLoopData = $beneficiaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beneficiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="addAccount<?php echo e($beneficiary->id); ?>-beneficiary" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header-left">
                        <div class="modal-header-icon"><i class="bi bi-plus-lg"></i></div>
                        <h5>Add Bank Account — <?php echo e($beneficiary->name); ?></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/banking-beneficiary/account/store/<?php echo e($beneficiary->id); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Bank name <span class="req">*</span></label><input type="text" class="field-input" name="bank_name" placeholder="e.g. CRDB Bank" required></div>
                            <div class="field"><label class="field-label">Account number <span class="req">*</span></label><input type="text" class="field-input" name="account_number" placeholder="Account number" required></div>
                        </div>
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Branch</label><input type="text" class="field-input" name="branch" placeholder="Branch (optional)"></div>
                            <div class="field"><label class="field-label">SWIFT code</label><input type="text" class="field-input" name="swift_code" placeholder="SWIFT code (optional)"></div>
                        </div>
                        <div class="field"><label class="field-label">Contact</label><input type="text" class="field-input" name="contact" placeholder="Contact person"></div>
                        <div class="field"><label class="field-label">Address</label><input type="text" class="field-input" name="address" placeholder="Branch address (optional)"></div>
                        <div class="field"><label class="field-label">Description</label><textarea class="field-input" name="description" placeholder="Additional notes (optional)"></textarea></div>
                        <label class="check-row">
                            <input type="checkbox" class="check-box" name="is_primary" value="1">
                            <span class="check-label">Set as primary account<small>This account will be used as the default for transfers</small></span>
                        </label>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit"><i class="bi bi-save-fill"></i> Add account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    
    <?php if(canUser("edit_banking_supplier") || canUser("edit_banking_beneficiary")): ?>
    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $supplier->accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="editAccount<?php echo e($account->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header-left">
                        <div class="modal-header-icon"><i class="bi bi-credit-card-fill"></i></div>
                        <h5>Edit Account — <?php echo e($supplier->name); ?></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/banking-supplier/account/update/<?php echo e($account->id); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Bank name <span class="req">*</span></label><input type="text" class="field-input" name="bank_name" value="<?php echo e($account->bank_name); ?>" required></div>
                            <div class="field"><label class="field-label">Account number <span class="req">*</span></label><input type="text" class="field-input" name="account_number" value="<?php echo e($account->account_number); ?>" required></div>
                        </div>
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Branch</label><input type="text" class="field-input" name="branch" value="<?php echo e($account->branch); ?>"></div>
                            <div class="field"><label class="field-label">SWIFT code</label><input type="text" class="field-input" name="swift_code" value="<?php echo e($account->swift_code); ?>"></div>
                        </div>
                        <div class="field"><label class="field-label">Contact</label><input type="text" class="field-input" name="contact" value="<?php echo e($account->contact); ?>"></div>
                        <label class="check-row">
                            <input type="checkbox" class="check-box" name="is_primary" value="1" <?php echo e($account->is_primary ? 'checked' : ''); ?>>
                            <span class="check-label">Set as primary account<small>This account will be used as the default for transfers</small></span>
                        </label>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit"><i class="bi bi-save-fill"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php $__currentLoopData = $beneficiaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beneficiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $beneficiary->accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="editAccount<?php echo e($account->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header-left">
                        <div class="modal-header-icon"><i class="bi bi-credit-card-fill"></i></div>
                        <h5>Edit Account — <?php echo e($beneficiary->name); ?></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/banking-beneficiary/account/update/<?php echo e($account->id); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Bank name <span class="req">*</span></label><input type="text" class="field-input" name="bank_name" value="<?php echo e($account->bank_name); ?>" required></div>
                            <div class="field"><label class="field-label">Account number <span class="req">*</span></label><input type="text" class="field-input" name="account_number" value="<?php echo e($account->account_number); ?>" required></div>
                        </div>
                        <div class="field-row" style="margin-bottom:12px;">
                            <div class="field"><label class="field-label">Branch</label><input type="text" class="field-input" name="branch" value="<?php echo e($account->branch); ?>"></div>
                            <div class="field"><label class="field-label">SWIFT code</label><input type="text" class="field-input" name="swift_code" value="<?php echo e($account->swift_code); ?>"></div>
                        </div>
                        <div class="field"><label class="field-label">Contact</label><input type="text" class="field-input" name="contact" value="<?php echo e($account->contact); ?>"></div>
                        <label class="check-row">
                            <input type="checkbox" class="check-box" name="is_primary" value="1" <?php echo e($account->is_primary ? 'checked' : ''); ?>>
                            <span class="check-label">Set as primary account<small>This account will be used as the default for transfers</small></span>
                        </label>
                    </div>
                    <div class="modal-footer-custom">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit"><i class="bi bi-save-fill"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* ── Tab switching ── */
        function switchTab(id, el) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('tab-' + id).classList.add('active');
        }

        /* ── Modal inner tabs ── */
        function switchModalTab(id, el) {
            el.closest('.modal-body').querySelectorAll('.modal-tab-btn').forEach(b => b.classList.remove('active'));
            el.closest('.modal-body').querySelectorAll('.modal-tab-pane').forEach(p => p.classList.remove('active'));
            el.classList.add('active');
            document.getElementById(id).classList.add('active');
        }

        /* ── Accounts expand toggle ── */
        function toggleExpand(id) {
            const row = document.getElementById(id);
            if (!row) return;
            const isOpen = row.classList.contains('open');
            document.querySelectorAll('.expand-row.open').forEach(r => r.classList.remove('open'));
            if (!isOpen) row.classList.add('open');
        }

        /* ── Table search filter ── */
        function filterTable(input, tbodyId) {
            const q = input.value.toLowerCase().trim();
            document.querySelectorAll('#' + tbodyId + ' tr[data-search]').forEach(row => {
                const match = !q || row.dataset.search.includes(q);
                row.style.display = match ? '' : 'none';
                /* Also hide/show expand row */
                const next = row.nextElementSibling;
                if (next && next.classList.contains('expand-row')) {
                    next.style.display = match ? '' : 'none';
                }
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/banking-partners.blade.php ENDPATH**/ ?>