<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config("app.name")); ?> — <?php echo app('translator')->get('messages.make_return_page_title'); ?></title>
    <?php echo $__env->make('links', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* ── CSS Variables ── */
        :root {
            --primary-dark:     #06477F;
            --primary-mid:      #07569A;
            --primary-light:    #0873C1;
            --accent:           var(--theme-primary, #0B68B2);
            --accent-dark:      #07569A;
            --accent-pale:      #E5F1FC;
            --success:          #0A9B70;
            --success-pale:     #E7F7F1;
            --danger:           #E34255;
            --danger-pale:      #FDECEF;
            --info:             #7546D8;
            --info-pale:        #F0EAFE;
            --fuchsia:          #C026D3;
            --fuchsia-pale:     #F8EAFB;
            --sky:              #087FC4;
            --sky-pale:         #E8F5FD;
            --gray-50:          #F7FAFE;
            --gray-100:         #EFF4F9;
            --gray-200:         #DFE8F1;
            --gray-300:         #CBD8E5;
            --gray-400:         #91A4B8;
            --gray-500:         #647B91;
            --gray-600:         #496176;
            --gray-700:         #304B63;
            --gray-800:         #1C3852;
            --gray-900:         #102D47;
            --white:            #FFFFFF;
            --shadow-sm:        0 1px 4px rgba(10,55,95,.06);
            --shadow-md:        0 4px 14px rgba(10,55,95,.08);
            --shadow-lg:        0 8px 24px rgba(10,55,95,.12);
            --radius:           9px;
            --radius-sm:        7px;
            --radius-xs:        5px;
            --transition:       all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: #F1F5FA;
            color: #183A58;
            min-height: 100vh;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            font-size: 13px;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--gray-100); border-radius: 4px; }
        ::-webkit-scrollbar-thumb { background: var(--gray-300); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gray-400); }

        /* ── Main Wrapper ── */
        .main-wrap {
            max-width: 1920px;
            margin: 0 auto;
            padding: 1.25rem 1.5rem;
        }

        @media (max-width: 768px) {
            .main-wrap { padding: 0.75rem; }
        }

        /* ── Page Header ── */
        .page-header {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-light) 100%);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.25rem;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -5%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(11, 104, 178, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .page-header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .page-header-icon {
            width: 48px;
            height: 48px;
            background: rgba(11, 104, 178, 0.15);
            border: 1.5px solid rgba(11, 104, 178, 0.3);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .page-title {
            color: var(--white);
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.3px;
        }

        .page-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            margin: 0;
        }

        .page-header-actions {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .btn-header {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.45rem 1rem;
            border-radius: var(--radius-sm);
            border: 1.5px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.06);
            color: rgba(255, 255, 255, 0.85);
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-family: inherit;
        }

        .btn-header:hover {
            background: rgba(255, 255, 255, 0.14);
            color: var(--white);
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        .btn-header i { font-size: 1rem; }

        /* ── Alerts ── */
        .alert-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.8rem 1.25rem;
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
            animation: slideDown 0.35s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: var(--success-pale);
            border-left: 4px solid var(--success);
            color: #065F46;
        }

        .alert-danger {
            background: var(--danger-pale);
            border-left: 4px solid var(--danger);
            color: #9F1239;
        }

        .alert-bar i { font-size: 1.1rem; margin-right: 0.4rem; }

        .alert-close {
            background: none;
            border: none;
            font-size: 1.25rem;
            cursor: pointer;
            color: inherit;
            opacity: 0.5;
            padding: 0 0.25rem;
            transition: var(--transition);
            line-height: 1;
        }

        .alert-close:hover { opacity: 1; }

        /* ── Warning Banner ── */
        .warn-banner {
            background: var(--danger-pale);
            border-left: 3px solid var(--danger);
            border-radius: var(--radius-sm);
            padding: 0.8rem 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }
        .warn-banner i { color: var(--danger); font-size: 1.1rem; margin-top: 2px; flex-shrink: 0; }
        .warn-banner strong { color: var(--danger); font-size: 0.875rem; display: block; margin-bottom: 0.1rem; }
        .warn-banner small { font-size: 0.78rem; color: var(--gray-600); }

        /* ── Layout Grid ── */
        .layout-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 1rem;
            height: calc(100vh - 175px);
            min-height: 520px;
        }
        @media (max-width: 1100px) { .layout-grid { grid-template-columns: 1fr; height: auto; } }

        /* ── Panel ── */
        .panel {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .panel-header {
            background: var(--primary-dark);
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 600;
            flex-shrink: 0;
        }

        .panel-header-left {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .panel-header i { color: var(--accent); font-size: 1rem; }

        /* ── Search Section ── */
        .search-section {
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .search-row {
            display: flex;
            gap: 0.6rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-row .field {
            flex: 1;
            min-width: 120px;
        }

        .search-row .field:last-child {
            flex: 2;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .field-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray-500);
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .field-label i { color: var(--primary-light); font-size: 0.75rem; }

        .field-input {
            width: 100%;
            font-size: 0.85rem;
            padding: 0.45rem 0.7rem;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm);
            background: var(--white);
            color: var(--gray-800);
            outline: none;
            transition: var(--transition);
            font-family: inherit;
        }

        .field-input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(26, 58, 107, 0.08);
        }

        .field-input::placeholder { color: var(--gray-400); }

        select.field-input {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%2394A3B8' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3E/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.7rem center;
            padding-right: 2rem;
        }

        .shop-select-inline {
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.45rem 2rem 0.45rem 0.7rem;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm);
            background: var(--white);
            color: var(--primary-dark);
            cursor: pointer;
            outline: none;
            min-width: 150px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%234361EE' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3E/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.6rem center;
            transition: var(--transition);
            font-family: inherit;
        }

        .shop-select-inline:hover { border-color: var(--primary-light); }
        .shop-select-inline:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(26, 58, 107, 0.08);
        }

        .shop-select-inline option {
            font-size: 0.85rem;
            padding: 0.4rem;
            color: var(--gray-800);
            background: var(--white);
        }

        /* ── Search Wrapper (with icon) ── */
        .search-wrapper {
            position: relative;
            flex: 1;
        }

        .search-wrapper .search-icon {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 0.9rem;
            pointer-events: none;
        }

        .search-wrapper input {
            width: 100%;
            padding: 0.45rem 0.7rem 0.45rem 2.2rem;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm);
            background: var(--gray-50);
            font-size: 0.85rem;
            color: var(--gray-800);
            outline: none;
            transition: var(--transition);
            font-family: inherit;
        }

        .search-wrapper input:focus {
            border-color: var(--primary-light);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26, 58, 107, 0.08);
        }

        .search-wrapper input::placeholder { color: var(--gray-400); }

        /* ── Dropdown ── */
        .dropdown {
            position: absolute;
            top: calc(100% + 4px);
            left: 1rem;
            right: 1rem;
            background: var(--white);
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-lg);
            z-index: 1000;
            display: none;
            flex-direction: column;
            max-height: 320px;
            overflow: hidden;
            animation: dropIn 0.18s ease;
        }

        .dropdown.open { display: flex; }

        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dd-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.55rem 0.85rem;
            border-bottom: 1px solid var(--gray-200);
            background: var(--gray-50);
            flex-shrink: 0;
        }

        .dd-header-label { font-size: 0.78rem; font-weight: 700; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.04em; }
        .dd-count {
            background: var(--primary-dark); color: var(--white);
            font-size: 0.72rem; font-weight: 700;
            padding: 0.15rem 0.5rem; border-radius: 20px;
        }
        .dd-list { overflow-y: auto; flex: 1; }

        .prod-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.6rem 0.9rem;
            border-bottom: 1px solid var(--gray-100);
            cursor: pointer;
            transition: background 0.12s, transform 0.1s;
            user-select: none;
        }
        .prod-item:last-child { border-bottom: none; }
        .prod-item:hover { background: #EDF6FE; transform: translateX(2px); }

        .prod-info {}
        .prod-name { font-weight: 600; color: var(--primary-dark); font-size: 0.875rem; margin-bottom: 0.2rem; }
        .prod-meta {
            display: flex;
            gap: 0.75rem;
            font-size: 0.74rem; color: var(--gray-500);
            font-family: 'DM Mono', monospace;
        }
        .prod-meta span { display: flex; align-items: center; gap: 0.25rem; }

        .prod-add-btn {
            width: 26px; height: 26px;
            background: var(--primary-light);
            color: var(--white);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
            transition: background 0.15s, transform 0.12s;
        }
        .prod-item:hover .prod-add-btn { background: var(--accent); color: var(--primary-dark); transform: scale(1.1); }

        /* ── Cart area ── */
        .cart-wrap {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding-top: 0.5rem;
        }

        .cart-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.55rem 1rem;
            border-bottom: 1px solid var(--gray-200);
            flex-shrink: 0;
        }

        .cart-head-label {
            font-size: 0.78rem; font-weight: 700;
            color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.04em;
            display: flex; align-items: center; gap: 0.4rem;
        }
        .cart-head-label i { color: var(--accent); }
        .cart-badge {
            background: var(--accent); color: var(--primary-dark);
            font-size: 0.72rem; font-weight: 700;
            padding: 0.15rem 0.55rem; border-radius: 20px;
        }

        .cart-scroll {
            flex: 1; overflow-y: auto;
        }

        /* ── Cart table ── */
        table.cart-tbl {
            width: 100%; border-collapse: collapse;
            font-size: 0.825rem;
            min-width: 600px;
        }
        table.cart-tbl thead th {
            background: var(--gray-50);
            color: var(--gray-500);
            font-size: 0.7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em;
            padding: 0.5rem 0.7rem;
            border-bottom: 2px solid var(--gray-200);
            position: sticky; top: 0; z-index: 5;
            white-space: nowrap;
        }
        table.cart-tbl tbody td {
            padding: 0.45rem 0.7rem;
            border-bottom: 1px solid var(--gray-100);
            vertical-align: middle;
        }
        table.cart-tbl tbody tr:hover td { background: #F8FAFF; }

        .cart-prod-name {
            font-weight: 600; color: var(--primary-dark);
            max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }

        .tbl-input {
            font-family: 'DM Mono', monospace;
            font-size: 0.78rem;
            width: 100%; padding: 0.28rem 0.45rem;
            border: 1.5px solid var(--gray-200);
            border-radius: 5px;
            background: var(--white);
            color: var(--gray-800);
            text-align: center;
            outline: none;
            transition: border-color 0.15s;
            min-width: 56px;
        }
        .tbl-input:focus { border-color: var(--primary-light); background: #EEF3FF; }

        .del-btn {
            width: 28px; height: 28px;
            background: var(--danger-pale); color: var(--danger);
            border: none; border-radius: 6px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.82rem;
            transition: background 0.15s, transform 0.12s;
        }
        .del-btn:hover { background: var(--danger); color: var(--white); transform: scale(1.08); }

        /* ── Empty state ── */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1rem;
            text-align: center;
            color: var(--gray-400);
        }
        .empty-state i { font-size: 2rem; margin-bottom: 0.6rem; opacity: 0.5; }
        .empty-state-title { font-size: 0.9rem; font-weight: 600; margin-bottom: 0.3rem; color: var(--gray-500); }
        .empty-state p { font-size: 0.8rem; margin: 0; }

        /* ── Right panel sections ── */
        .rp-section {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid var(--gray-200);
            flex-shrink: 0;
        }
        .rp-section:last-child { border-bottom: none; }

        .rp-section-title {
            font-size: 0.73rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.06em;
            color: var(--gray-400);
            margin-bottom: 0.7rem;
            display: flex; align-items: center; gap: 0.4rem;
        }
        .rp-section-title i { color: var(--accent); font-size: 0.85rem; }

        /* ── Form fields ── */
        .field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; }
        @media (max-width: 500px) { .field-grid { grid-template-columns: 1fr; } }
        .field-full { grid-column: 1 / -1; }

        .field { display: flex; flex-direction: column; gap: 0.25rem; }
        .field-label {
            font-size: 0.77rem; font-weight: 600;
            color: var(--gray-600);
            display: flex; align-items: center; gap: 0.3rem;
        }
        .field-label i { color: var(--primary-light); font-size: 0.8rem; }

        .field-input {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            padding: 0.48rem 0.7rem;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm);
            background: var(--white);
            color: var(--gray-800);
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
            appearance: none;
        }
        .field-input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(26, 58, 107, 0.1);
        }
        select.field-input { cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%2394A3B8' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3E/svg%3E"); background-repeat: no-repeat; background-position: right 0.7rem center; padding-right: 2rem; }

        .field-hint { font-size: 0.72rem; color: var(--gray-400); margin-top: 0.1rem; }

        /* ── Summary ── */
        .summary-rows { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 0.85rem; }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
        }
        .sum-label { color: var(--gray-600); font-weight: 500; }
        .sum-value { font-family: 'DM Mono', monospace; font-weight: 500; color: var(--gray-800); }

        .total-card {
            background: linear-gradient(115deg, var(--primary-dark), var(--primary-light));
            border-radius: var(--radius-sm);
            padding: 0.9rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .total-card-label { color: rgba(255,255,255,0.6); font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; }
        .total-card-amount {
            font-family: 'DM Mono', monospace;
            font-size: 1.2rem; font-weight: 500;
            color: var(--white);
        }
        .total-card-currency { font-size: 0.75rem; color: rgba(255,255,255,0.45); margin-right: 3px; }

        /* ── Action buttons ── */
        .action-btns { display: grid; grid-template-columns: 1fr 2fr; gap: 0.6rem; margin-top: 0.85rem; }

        .abtn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.6rem;
            border-radius: var(--radius-sm);
            border: none;
            cursor: pointer;
            transition: filter 0.15s, transform 0.12s, box-shadow 0.15s;
        }
        .abtn:hover { filter: brightness(0.92); transform: translateY(-1px); }
        .abtn:active { transform: translateY(0); }

        .abtn-clear {
            background: var(--gray-100);
            color: var(--gray-700);
            border: 1.5px solid var(--gray-200);
        }
        .abtn-clear:hover { background: var(--gray-200); filter: none; }
        .abtn-save {
            background: var(--accent);
            color: var(--primary-dark);
            box-shadow: 0 3px 12px rgba(11, 104, 178, 0.3);
        }
        .abtn-save:hover { box-shadow: 0 5px 18px rgba(11, 104, 178, 0.4); filter: none; transform: translateY(-1px); }
        .abtn-save:disabled { background: var(--gray-300); color: var(--gray-500); box-shadow: none; cursor: not-allowed; transform: none; }

        /* ── Toast ── */
        .toast-stack {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .toast-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: var(--white);
            border-radius: var(--radius-sm);
            box-shadow: 0 4px 20px rgba(10, 55, 95, 0.16);
            padding: 0.7rem 1rem;
            min-width: 260px;
            max-width: 340px;
            font-size: 0.875rem;
            font-weight: 500;
            opacity: 0;
            transform: translateX(20px);
            transition: opacity 0.25s, transform 0.25s;
        }
        .toast-item.visible { opacity: 1; transform: translateX(0); }
        .toast-item.toast-success { border-left: 4px solid var(--success); }
        .toast-item.toast-error   { border-left: 4px solid var(--danger); }
        .toast-item .t-icon { font-size: 1.05rem; flex-shrink: 0; }
        .toast-item.toast-success .t-icon { color: var(--success); }
        .toast-item.toast-error .t-icon { color: var(--danger); }

        /* ── Responsive ── */
        @media (max-width: 1100px) {
            .layout-grid { grid-template-columns: 1fr; height: auto; }
        }
        @media (max-width: 768px) {
            .main-wrap { padding: 0.75rem; }
            .page-header { padding: 0.75rem 1rem; }
            .panel-header { padding: 0.6rem 0.9rem; font-size: 0.8rem; }
            .search-section { padding: 0.6rem 0.9rem; }
            .cart-head { padding: 0.4rem 0.9rem; }
            .toast-stack { right: 0.5rem; left: 0.5rem; }
            .toast-item { max-width: 100%; }
        }

        /* ── Utilities ── */
        .d-flex { display: flex; }
        .align-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-1 { gap: 0.4rem; }
        .gap-2 { gap: 0.8rem; }
        .flex-wrap { flex-wrap: wrap; }
        .w-100 { width: 100%; }
        .mt-1 { margin-top: 0.5rem; }
        .mb-1 { margin-bottom: 0.5rem; }
        .text-muted { color: var(--gray-500); }
        .text-danger { color: var(--danger); }
        .text-success { color: var(--success); }
        .position-relative { position: relative; }

    </style>
</head>
<body>
    <?php echo $__env->make('sidenav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <main class="main-content">
            <div class="main-wrap">

                
                <div class="page-header">
                    <div class="page-header-left">
                        <div class="page-header-icon">
                            <i class="bi bi-arrow-return-left"></i>
                        </div>
                        <div>
                            <h1 class="page-title"><?php echo app('translator')->get('messages.make_return_page_title'); ?></h1>
                            <p class="page-subtitle"><i class="bi bi-clock-history"></i> <?php echo e(now()->format('l, F d, Y')); ?></p>
                        </div>
                    </div>
                    <div class="page-header-actions">
                        <a href="<?php echo e(url('main-receiving')); ?>" class="btn-header">
                            <i class="bi bi-plus-circle-fill"></i> <?php echo e(__('messages.make_receiving')); ?>

                        </a>
                        <a href="<?php echo e(url('main-returns')); ?>" class="btn-header">
                            <i class="bi bi-list-check"></i> <?php echo e(__('messages.view_returns')); ?>

                        </a>
                    </div>
                </div>

                
                <div class="warn-banner">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong><?php echo e(__('messages.return_approval_note')); ?></strong>
                        <small><?php echo e(__('messages.return_stock_note')); ?></small>
                    </div>
                </div>

                
                <?php if(session('success')): ?>
                <div class="alert-bar alert-success">
                    <span><i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?></span>
                    <button class="alert-close" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
                </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                <div class="alert-bar alert-danger">
                    <span><i class="bi bi-exclamation-triangle-fill"></i> <?php echo e(session('error')); ?></span>
                    <button class="alert-close" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
                </div>
                <?php endif; ?>

                
                <div class="layout-grid">

                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-header-left">
                                <i class="bi bi-search"></i> Select Products to Return
                            </div>
                            <span style="font-size:0.7rem;color:rgba(255,255,255,0.5);"><i class="bi bi-cart-fill"></i> <span id="cartCount">0</span> items</span>
                        </div>

                        
                        <div class="search-section">
                            <div class="search-row">
                                
                                <div class="field" style="flex:0 0 auto; min-width:200px;">
                                    <label class="field-label" style="margin-bottom:0;"><?php echo e(__('messages.select_shop')); ?></label>
                                    <form action="<?php echo e(route('changeShop')); ?>" method="get" id="shopForm">
                                    <select class="shop-select-inline" name="shop_id" id="shopId" onchange="changeShop(this.value)">
                                        <option value="" disabled>Select shop</option>
                                        <?php $allShops = $allShops ?? []; ?>
                                        <?php $__currentLoopData = $allShops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($shop['id']); ?>" <?php echo e($shop['id'] == session('selected_shop_id') ? 'selected' : ''); ?>>
                                            <?php echo e($shop['name']); ?>

                                        </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    </form>
                                </div>

                                
                                <div class="search-wrapper" id="searchWrap">
                                    <i class="bi bi-search search-icon"></i>
                                    <input type="text" class="field-input" id="productSearch" placeholder="Search products by name…" autocomplete="off">

                                    
                                    <div class="dropdown" id="productListSection">
                                        <div class="dd-header">
                                            <span class="dd-header-label">Available products</span>
                                            <span class="dd-count" id="productCount">0</span>
                                        </div>
                                        <div class="dd-list" id="productList"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="cart-wrap">
                            <div class="cart-head">
                                <span class="cart-head-label"><i class="bi bi-cart3"></i> Products to Return</span>
                                <span class="cart-badge" id="cartBadge">0</span>
                            </div>
                            <div class="cart-scroll" id="cartItems">
                                <div class="empty-state">
                                    <i class="bi bi-arrow-return-left"></i>
                                    <div class="empty-state-title">No products added yet</div>
                                    <p>Search for products and click to add them here</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="panel">
                        <div class="panel-header">
                            <i class="bi bi-clipboard-check"></i> <?php echo e(__('messages.return_details')); ?>

                        </div>

                        
                        <div class="rp-section" style="flex:1; overflow-y:auto;">
                            <form id="orderForm" style="display:contents;">
                                <?php echo csrf_field(); ?>

                                <div class="rp-section-title" style="margin-bottom:0.9rem;">
                                    <i class="bi bi-person-lines-fill"></i> Order Info
                                </div>

                                <div class="field-grid" style="margin-bottom:0.65rem;">
                                    <div class="field">
                                        <label class="field-label" for="supplier">
                                            <i class="bi bi-shop"></i> Supplier
                                        </label>
                                        <select id="supplier" name="supplier" class="field-input" required>
                                            <option value="" disabled selected>Select supplier…</option>
                                            <?php $__currentLoopData = DB::table('vendors')->where('account', 7)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($vendor->id); ?>"><?php echo e($vendor->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label class="field-label" for="served">
                                            <i class="bi bi-person"></i> Processed by
                                        </label>
                                        <select id="served" name="served" class="field-input" required>
                                            <option value="" disabled selected>Select staff…</option>
                                            <?php $__currentLoopData = DB::table('users')->where('account', 7)->orderBy('name', 'asc')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($user->name); ?>"><?php echo e($user->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="field" style="margin-bottom:0.65rem;">
                                    <label class="field-label" for="reason">
                                        <i class="bi bi-chat-text"></i> Reason for return
                                    </label>
                                    <textarea id="reason" name="reason" class="field-input" placeholder="Specify the reason for return…" required></textarea>
                                </div>

                                <div class="field" style="margin-bottom:0.65rem;">
                                    <label class="field-label" for="transactionType">
                                        <i class="bi bi-credit-card"></i> Payment type
                                    </label>
                                    <select id="transactionType" name="transactionType" class="field-input">
                                        <option value="Cash">Cash</option>
                                        <option value="Credit">Credit</option>
                                    </select>
                                </div>

                                <div class="field">
                                    <label class="field-label" for="receivingDate">
                                        <i class="bi bi-calendar-check"></i> <?php echo e(__('messages.return_date')); ?>

                                    </label>
                                    <input type="date" id="receivingDate" name="receivingDate" class="field-input"
                                        value="<?php echo e(date('Y-m-d')); ?>" max="<?php echo e(date('Y-m-d')); ?>">
                                    <span class="field-hint"><i class="bi bi-info-circle"></i> Defaults to today</span>
                                </div>
                            </form>
                        </div>

                        
                        <div class="rp-section">
                            <div class="rp-section-title">
                                <i class="bi bi-calculator"></i> Summary
                            </div>
                            <div class="summary-rows">
                                <div class="summary-row">
                                    <span class="sum-label">Total items</span>
                                    <span class="sum-value" id="itemCount">0</span>
                                </div>
                                <div class="summary-row">
                                    <span class="sum-label">Products in cart</span>
                                    <span class="sum-value" id="cartCountSumm">0</span>
                                </div>
                            </div>
                            <div class="total-card">
                                <div>
                                    <div class="total-card-label">Total return value</div>
                                </div>
                                <div class="total-card-amount">
                                    <span class="total-card-currency">Tsh</span><span id="totalAmount">Tsh 0</span>
                                </div>
                            </div>
                            <div class="action-btns">
                                <button type="button" class="abtn abtn-clear" id="clearCartBtn">
                                    <i class="bi bi-x-circle"></i> Clear
                                </button>
                                <button type="button" class="abtn abtn-save" id="submitOrderBtn">
                                    <i class="bi bi-check-circle-fill"></i> Submit
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>

    
    <div class="toast-stack" id="toastContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // ══════════════════════════════════════════════════════
    // Shop change handler
    // ═════════════════════════════════════════════════════
    function changeShop(shopId) {
        if (!shopId) return;
        const url = new URL('<?php echo e(route("make-return")); ?>');
        url.searchParams.set('shop_id', shopId);
        window.location.href = url.toString();
    }

    // ═════════════════════════════════════════════════════
    // PRODUCT DATA FROM SERVER
    // ═════════════════════════════════════════════════════
    const allProducts = [
        <?php if(DB::table('products')->where('name01','!=','')->where('account',session('selected_shop_id'))->count() > 0): ?>
        <?php $__currentLoopData = DB::table('products')->where('name01','!=','')->where('account',session('selected_shop_id'))->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        {id:"<?php echo e($p->product_id); ?>",name:"<?php echo e(addslashes($p->name01)); ?>",cost:<?php echo e($p->bPrice??0); ?>,wholesale:<?php echo e($p->wholesale??0); ?>,retail:<?php echo e($p->sPrice??0); ?>,currentStock:<?php echo e($p->quantity??0); ?>},
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    ];

    // ═════════════════════════════════════════════════════
    // CART STATE MANAGEMENT
    // ═════════════════════════════════════════════════════
    const STORAGE_KEY = 'returnCartUser';
    let shoppingCart = [];

    function saveCart()  { localStorage.setItem(STORAGE_KEY, JSON.stringify(shoppingCart)); }
    function loadCart()  { try { const s = localStorage.getItem(STORAGE_KEY); if(s) shoppingCart = JSON.parse(s); } catch(e) { shoppingCart = []; } }
    function clearStoredCart() { localStorage.removeItem(STORAGE_KEY); }

    // ═════════════════════════════════════════════════════
    // PRODUCT SEARCH FUNCTIONALITY
    // ═════════════════════════════════════════════════════
    function initProductSearch() {
        const searchInput = document.getElementById('productSearch');
        const resultsDrop = document.getElementById('productListSection');

        if (!searchInput) {
            console.error('Search input not found');
            return;
        }

        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();

            if (searchTerm.length === 0) {
                resultsDrop.classList.remove('open');
                return;
            }

            const filteredProducts = allProducts.filter(product =>
                product.name && product.name.toLowerCase().includes(searchTerm)
            );

            displaySearchResults(filteredProducts);
            resultsDrop.classList.add('open');
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !resultsDrop.contains(e.target)) {
                resultsDrop.classList.remove('open');
            }
        });

        if (resultsDrop) {
            resultsDrop.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    }

    function displaySearchResults(products) {
        const productList = document.getElementById('productList');
        const productCount = document.getElementById('productCount');

        if (!productList) return;

        productCount.textContent = products.length;

        if (products.length === 0) {
            productList.innerHTML = '<div style="padding:1rem;text-align:center;color:var(--gray-400);">No products found</div>';
            return;
        }

        productList.innerHTML = products.map(product => {
            const safeName = escapeHtml(String(product.name));
            const cost = Number(product.cost).toLocaleString();
            const wholesale = Number(product.wholesale).toLocaleString();
            const retail = Number(product.retail).toLocaleString();
            const stock = Number(product.currentStock);

            return `
                <div class="prod-item" data-product-id="${product.id}">
                    <div class="prod-info">
                        <div class="prod-name">${safeName}</div>
                        <div class="prod-meta">
                            <span>💰 Cost: Tsh ${cost}</span>
                            <span>🏷️ Wholesale: Tsh ${wholesale}</span>
                            <span>🛍️ Retail: Tsh ${retail}</span>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div class="prod-item-stock">📦 Stock: ${stock}</div>
                        <button class="prod-add-btn" onclick="addToCart('${product.id}')">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            })
            .replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(c) {
                return c;
            });
    }

    // ═════════════════════════════════════════════════════
    // CART OPERATIONS
    // ═════════════════════════════════════════════════════
    window.addToCart = function(productId) {
        const product = allProducts.find(p => p.id === productId);

        if (!product) {
            showToast('Product not found!', 'error');
            return;
        }

        if (product.currentStock <= 0) {
            showToast(`Cannot return "${product.name}" - stock is empty!`, 'error');
            return;
        }

        const existingItem = shoppingCart.find(item => item.productId === productId);

        if (existingItem) {
            if (existingItem.quantity < product.currentStock) {
                existingItem.quantity++;
                saveCart();
                refreshCart();
                showToast(`Increased "${product.name}" quantity to ${existingItem.quantity}`, 'success');
            } else {
                showToast(`Cannot add more "${product.name}" - only ${product.currentStock} in stock!`, 'error');
            }
        } else {
            shoppingCart.push({
                cartId: Date.now() + Math.random().toString(36).substr(2, 9),
                productId: product.id,
                name: product.name,
                cost: product.cost,
                wholesale: product.wholesale,
                retail: product.retail,
                quantity: 1
            });
            saveCart();
            refreshCart();
            showToast(`"${product.name}" added to cart`, 'success');
        }

        const searchInput = document.getElementById('productSearch');
        const resultsDrop = document.getElementById('productListSection');
        if (searchInput) searchInput.value = '';
        if (resultsDrop) resultsDrop.classList.remove('open');
    };

    function removeFromCart(cartId) {
        const item = shoppingCart.find(x => x.cartId === cartId);
        if (item) {
            shoppingCart = shoppingCart.filter(x => x.cartId !== cartId);
            saveCart();
            refreshCart();
            showToast(`Removed "${item.name}" from cart`, 'success');
        }
    }

    function updateQuantity(cartId, newQuantity) {
        const item = shoppingCart.find(x => x.cartId === cartId);
        if (item) {
            const product = allProducts.find(p => p.id === item.productId);
            let quantity = parseInt(newQuantity) || 1;

            if (quantity < 1) quantity = 1;
            if (product && quantity > product.currentStock) {
                showToast(`Cannot exceed available stock (${product.currentStock})`, 'error');
                quantity = product.currentStock;
            }

            item.quantity = quantity;
            saveCart();
            refreshCart();
        }
    }

    function updatePrice(cartId, field, value) {
        const item = shoppingCart.find(x => x.cartId === cartId);
        if (item) {
            item[field] = parseFloat(value) || 0;
            saveCart();
            refreshSummary();
        }
    }

    function clearCart() {
        if (shoppingCart.length === 0) return;

        if (confirm(`Clear all ${shoppingCart.length} items from cart?`)) {
            shoppingCart = [];
            clearStoredCart();
            refreshCart();
            showToast('Cart cleared successfully', 'success');
        }
    }

    // ═════════════════════════════════════════════════════
    // UI REFRESH FUNCTIONS
    // ═════════════════════════════════════════════════════
    function refreshCart() {
        const cartContainer = document.getElementById('cartItems');

        if (!cartContainer) return;

        if (shoppingCart.length === 0) {
            cartContainer.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-arrow-return-left"></i>
                    <div class="empty-state-title">No products added yet</div>
                    <p>Search for products and click to add them here</p>
                </div>
            `;
            refreshSummary();
            updateCountPills();
            return;
        }

        cartContainer.innerHTML = `
            <table class="cart-tbl">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="width:70px">Qty</th>
                        <th>Cost</th>
                        <th>Wholesale</th>
                        <th>Retail</th>
                        <th style="width:40px; text-align:center;">Del</th>
                    </tr>
                </thead>
                <tbody>
                    ${shoppingCart.map(item => `
                        <tr>
                            <td data-label="Product" class="cart-prod-name">${escapeHtml(item.name)}</td>
                            <td data-label="Qty">
                                <input type="number" class="tbl-input" value="${item.quantity}" min="1"
                                       onchange="updateQuantity('${item.cartId}', this.value)">
                            </td>
                            <td data-label="Cost">
                                <input type="number" class="tbl-input" value="${item.cost}" step="0.01"
                                       onchange="updatePrice('${item.cartId}', 'cost', this.value)">
                            </td>
                            <td data-label="Wholesale">
                                <input type="number" class="tbl-input" value="${item.wholesale}" step="0.01"
                                       onchange="updatePrice('${item.cartId}', 'wholesale', this.value)">
                            </td>
                            <td data-label="Retail">
                                <input type="number" class="tbl-input" value="${item.retail}" step="0.01"
                                       onchange="updatePrice('${item.cartId}', 'retail', this.value)">
                            </td>
                            <td data-label="Delete" style="text-align:center;">
                                <button class="del-btn" onclick="removeFromCart('${item.cartId}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;

        refreshSummary();
        updateCountPills();
    }

    function refreshSummary() {
        let totalValue = 0;
        let totalItems = 0;

        shoppingCart.forEach(item => {
            totalValue += (item.cost || 0) * (item.quantity || 0);
            totalItems += item.quantity || 0;
        });

        const itemCountElem = document.getElementById('itemCount');
        const cartCountSummElem = document.getElementById('cartCountSumm');
        const totalAmountElem = document.getElementById('totalAmount');

        if (itemCountElem) itemCountElem.textContent = totalItems;
        if (cartCountSummElem) cartCountSummElem.textContent = shoppingCart.length;
        if (totalAmountElem) totalAmountElem.textContent = 'Tsh ' + Math.round(totalValue).toLocaleString();
    }

    function updateCountPills() {
        const cartCountElem = document.getElementById('cartCount');
        const cartBadgeElem = document.getElementById('cartBadge');
        if (cartCountElem) cartCountElem.textContent = shoppingCart.length;
        if (cartBadgeElem) cartBadgeElem.textContent = shoppingCart.length;
    }

    // ═════════════════════════════════════════════════════
    // SUBMIT ORDER
    // ═════════════════════════════════════════════════════
    function submitOrder() {
        const supplier = document.getElementById('supplier').value;
        const served = document.getElementById('served').value;
        const reason = document.getElementById('reason').value;
        const receivingDate = document.getElementById('receivingDate').value;
        const transactionType = document.getElementById('transactionType').value;

        if (shoppingCart.length === 0) {
            showToast('Please add products to cart first!', 'error');
            return;
        }

        if (!supplier) {
            showToast('Please select a supplier!', 'error');
            return;
        }

        if (!served) {
            showToast('Please select staff member!', 'error');
            return;
        }

        if (!reason || reason.trim() === '') {
            showToast('Please provide a reason for return!', 'error');
            return;
        }

        if (!confirm(`Submit return request for ${shoppingCart.length} product(s)?\n\nThis will be sent for admin approval.`)) {
            return;
        }

        const submitBtn = document.getElementById('submitOrderBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing…';
        submitBtn.disabled = true;

        const formData = new FormData();
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        formData.append('supplier', supplier);
        formData.append('served', served);
        formData.append('reason', reason);
        formData.append('receivingDate', receivingDate);
        formData.append('transactionType', transactionType);

        shoppingCart.forEach(item => {
            formData.append('product_id[]', item.productId);
            formData.append('quantity[]', item.quantity);
            formData.append('bPrice[]', item.cost);
            formData.append('wholesale[]', item.wholesale);
            formData.append('sPrice[]', item.retail);
            formData.append('transactionType[]', transactionType);
            formData.append('expiry[]', '');
        });

        fetch('<?php echo e(route("process-return")); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showToast(<?php echo json_encode(__('messages.return_request_submitted'), 15, 512) ?>, 'success');
                shoppingCart = [];
                clearStoredCart();
                refreshCart();
                document.getElementById('orderForm').reset();
                document.getElementById('receivingDate').value = '<?php echo e(date("Y-m-d")); ?>';
                setTimeout(() => {
                    window.location.href = '<?php echo e(url("view-returns")); ?>';
                }, 2000);
            } else {
                throw new Error(data.message || 'Submission failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('❌ Error processing return. Please try again.', 'error');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }

    // ═════════════════════════════════════════════════════
    // TOAST NOTIFICATIONS
    // ═════════════════════════════════════════════════════
    function showToast(message, type = 'success') {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast-item toast-${type}`;
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill';
        toast.innerHTML = `<i class="bi ${icon} t-icon"></i> ${escapeHtml(message)}`;

        container.appendChild(toast);
        requestAnimationFrame(() => { requestAnimationFrame(() => toast.classList.add('visible')); });
        setTimeout(() => {
            toast.classList.remove('visible');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // ═════════════════════════════════════════════════════
    // EVENT BINDINGS AND INITIALIZATION
    // ═════════════════════════════════════════════════════
    function bindEvents() {
        const clearCartBtn = document.getElementById('clearCartBtn');
        const submitBtn = document.getElementById('submitOrderBtn');

        if (clearCartBtn) {
            clearCartBtn.addEventListener('click', clearCart);
        }

        if (submitBtn) {
            submitBtn.addEventListener('click', submitOrder);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        console.log('Page loaded, initializing...');
        loadCart();
        bindEvents();
        refreshCart();
        initProductSearch();
        console.log('Available products for search:', allProducts.length);
    });
    </script>
</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/main-return.blade.php ENDPATH**/ ?>