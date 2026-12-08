<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo app('translator')->get('messages.make_receiving'); ?></title>
    <?php echo $__env->make('links', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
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
        .toast-item.toast-error   .t-icon { color: var(--danger); }

        /* ── Responsive ── */
        @media (max-width: 1100px) {
            .layout-grid { grid-template-columns: 1fr; height: auto; }
        }
        @media (max-width: 768px) {
            .main-wrap { padding: 0.75rem; }
            .page-header { padding: 0.75rem 1rem; }
            .panel-header { padding: 0.6rem 0.9rem; font-size: 0.8rem; }
            .search-section { padding: 0.6rem 0.9rem; }
            .sidebar-section { padding: 0.6rem 0.9rem; }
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
                            <i class="bi bi-box-arrow-in-right"></i>
                        </div>
                        <div>
                            <h1 class="page-title"><?php echo app('translator')->get('messages.main_store_receiving_page_header'); ?></h1>
                            <p class="page-subtitle"><i class="bi bi-clock-history"></i> <?php echo e(now()->format('l, F d, Y')); ?></p>
                        </div>
                    </div>
                    <div class="page-header-actions">

                        <a href="<?php echo e(url('main-receivings')); ?>" class="btn-header">
                            <i class="bi bi-list-check"></i> <?php echo e(__('messages.view_receivings')); ?>

                        </a>
                        <a href="<?php echo e(url('main-return')); ?>" class="btn-header">
                            <i class="bi bi-arrow-return-left"></i> <?php echo e(__('messages.make_return')); ?>

                        </a>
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
                                <i class="bi bi-grid"></i> Select Products
                            </div>
                        </div>
                         <div class="row">
                            <div class="col-2">
                                <form action="/storeSession" method="post">
                            <?php echo csrf_field(); ?>
                                <div class="form-group" style="margin-bottom:0;">
                                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:6px;">
                                        <label class="form-label" style="margin-bottom:0;"><?php echo e(__('messages.select_shop')); ?></label>
                                    </div>
                                    <select class="shop-select-inline" name="shopId" id="shopId" onchange="this.form.submit()">
                                        <option value="">— <?php echo e(__('messages.choose_shop')); ?> —</option>
                                        <?php $__currentLoopData = $shops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($shop['id']); ?>"
                                                <?php echo e(((getCurrentShopId()) == $shop['id'] ) ? 'selected' : ''); ?>>
                                                <?php echo e($shop['name']); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                        </form>
                    </div>
                    <div class="col">
                        
                        <div class="search-section" id="searchWrap">
                            <div class="search-wrapper">
                                <i class="bi bi-search"></i>
                                <input type="text" class="field-input" id="productSearch"
                                    placeholder="Search products by name…" autocomplete="off">
                            </div>
                            
                            <div class="dropdown" id="productDropdown">
                                <div class="dd-header">
                                    <span class="dd-header-label">Results</span>
                                    <span class="dd-count" id="ddCount">0</span>
                                </div>
                                <div class="dd-list" id="ddList"></div>
                            </div>
                        </div>
                        </div></div>
                        
                        <div class="cart-wrap">
                            <div class="cart-head">
                                <span class="cart-head-label"><i class="bi bi-cart3"></i> Cart</span>
                                <span class="cart-badge" id="cartBadge">0</span>
                            </div>
                            <div class="cart-scroll" id="cartScroll">
                                <div id="cartContents">
                                    <div class="empty-state">
                                        <i class="bi bi-cart-x"></i>
                                        <div class="empty-state-title">Cart is empty</div>
                                        <p>Search for products and click to add them here</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="panel">
                        <div class="panel-header">
                            <i class="bi bi-receipt"></i> <?php echo e(__('messages.receiving_details')); ?>

                        </div>

                        
                        <div class="rp-section" style="flex:1; overflow-y:auto;">
                            <form id="orderForm" action="<?php echo e(route('process-receiving')); ?>" method="POST">
                                <?php echo csrf_field(); ?>

                                <div class="rp-section-title" style="margin-bottom:0.9rem;">
                                    <i class="bi bi-person-lines-fill"></i> Order Info
                                </div>

                                <div class="field-grid" style="margin-bottom:0.65rem;">
                                    <div class="field">
                                        <label class="field-label" for="supplier">
                                            <i class="bi bi-shop"></i> Supplier
                                        </label>
                                        <select name="supplier" id="supplier" class="field-input" required>
                                            <option value="" disabled selected>Select supplier</option>
                                            <?php $__currentLoopData = DB::table('vendors')->where('account', 7)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($vendor->id); ?>"><?php echo e($vendor->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label class="field-label" for="served">
                                            <i class="bi bi-person-check"></i> Allocation
                                        </label>
                                        <select name="served" id="served" class="field-input" required>
                                            <option value="" disabled selected>Select staff</option>
                                            <?php $__currentLoopData = DB::table('users')->where('account', 7)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($user->levelStatus != 'Admin'): ?>
                                                    <option value="<?php echo e($user->name); ?>"><?php echo e($user->name); ?> (<?php echo e($user->levelStatus); ?>)</option>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="field" style="margin-bottom:0.65rem;">
                                    <label class="field-label" for="transactionType">
                                        <i class="bi bi-credit-card"></i> Payment Type
                                    </label>
                                    <select name="transactionType" id="transactionType" class="field-input"
                                        onchange="applyTypeToAll(this.value)">
                                        <option value="Credit">Credit</option>
                                        <option value="Cash">Cash</option>
                                    </select>
                                </div>

                                <?php if(canUser('set_restock_date')): ?>
                                <div class="field">
                                    <label class="field-label" for="receivingDate">
                                        <i class="bi bi-calendar3"></i> <?php echo e(__('messages.receiving_date')); ?>

                                    </label>
                                    <input type="date" name="receivingDate" id="receivingDate"
                                        class="field-input" max="<?php echo e(date('Y-m-d')); ?>">
                                    <div class="field-hint">Leave blank to use today's date</div>
                                </div>
                                <?php endif; ?>

                            </form>
                        </div>

                        
                        <div class="rp-section">
                            <div class="rp-section-title">
                                <i class="bi bi-calculator"></i> Summary
                            </div>
                            <div class="summary-rows">
                                <div class="summary-row">
                                    <span class="sum-label">Products</span>
                                    <span class="sum-value" id="sumProducts">0</span>
                                </div>
                                <div class="summary-row">
                                    <span class="sum-label">Total Units</span>
                                    <span class="sum-value" id="sumUnits">0</span>
                                </div>
                                <div class="summary-row">
                                    <span class="sum-label">Subtotal</span>
                                    <span class="sum-value" id="sumSubtotal">Tsh 0.00</span>
                                </div>
                            </div>
                            <div class="total-card">
                                <div>
                                    <div class="total-card-label">Total Cost</div>
                                </div>
                                <div class="total-card-amount">
                                    <span class="total-card-currency">Tsh</span><span id="totalAmt">0.00</span>
                                </div>
                            </div>
                            <div class="action-btns">
                                <button type="button" class="abtn abtn-clear" id="clearCartBtn">
                                    <i class="bi bi-x-circle"></i> Clear
                                </button>
                                <button type="button" class="abtn abtn-save" id="submitBtn">
                                    <i class="bi bi-check-circle-fill"></i> <?php echo e(__('messages.save_receiving')); ?>

                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>

    
    <div class="toast-stack" id="toastStack"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
    // ═════════════════════════════════════════════════════
    // Shop change handler
    // ═════════════════════════════════════════════════════
    function changeShop(shopId) {
        if (!shopId) return;
        const url = new URL('<?php echo e(route("make-receiving")); ?>');
        url.searchParams.set('shop_id', shopId);
        window.location.href = url.toString();
    }

    // ═════════════════════════════════════════════════════
    // Data
    // ═════════════════════════════════════════════════════
    const allProducts = [
        <?php if(DB::table('products')->whereNotNull('name01')->where('name01','!=','')->where('account',session('selected_shop_id'))->count() > 0): ?>
            <?php $__currentLoopData = DB::table('products')->whereNotNull('name01')->where('name01','!=','')->where('account',session('selected_shop_id'))->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            {
                id:"<?php echo e($product->product_id); ?>",
                name:"<?php echo e(addslashes($product->name01)); ?>",
                cost:<?php echo e((float)($product->bPrice ?? 0)); ?>,
                wholesale:<?php echo e((float)($product->wholesale ?? 0)); ?>,
                retail:<?php echo e((float)($product->sPrice ?? 0)); ?>,
                stock:<?php echo e((int)($product->quantity ?? 0)); ?>

            },
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            { id:'demo1', name:'Sugar 1kg',  cost:2500,  wholesale:2800,  retail:3000,  stock:100 },
            { id:'demo2', name:'Rice 5kg',   cost:15000, wholesale:17000, retail:18000, stock:50  },
        <?php endif; ?>
    ];

    // ═════════════════════════════════════════════════════
    // State
    // ═════════════════════════════════════════════════════
    const CART_KEY = 'mkReceivingCart';
    const SET_KEY  = 'mkReceivingSet';

    let cart = [];
    let inCart = new Set();
    let lastTerm = '';

    // ═════════════════════════════════════════════════════
    // Storage
    // ═════════════════════════════════════════════════════
    function saveCart() {
        try {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
            localStorage.setItem(SET_KEY,  JSON.stringify([...inCart]));
        } catch(e) {}
    }
    function loadCart() {
        try {
            const c = localStorage.getItem(CART_KEY);
            const s = localStorage.getItem(SET_KEY);
            if (c) cart   = JSON.parse(c);
            if (s) inCart = new Set(JSON.parse(s));
        } catch(e) { cart = []; inCart = new Set(); }
    }
    function clearStorage() {
        localStorage.removeItem(CART_KEY);
        localStorage.removeItem(SET_KEY);
    }

    // ═════════════════════════════════════════════════════
    // Init
    // ═════════════════════════════════════════════════════
    document.addEventListener('DOMContentLoaded', () => {
        loadCart();
        renderCart();
        updateSummary();

        // Search
        const inp = document.getElementById('productSearch');
        inp.addEventListener('input', onSearch);
        inp.addEventListener('focus', () => { if (inp.value.trim()) onSearch({ target: inp }); });

        document.getElementById('clearCartBtn').addEventListener('click', clearCart);
        document.getElementById('submitBtn').addEventListener('click', submitOrder);

        // Close dropdown on outside click
        document.addEventListener('click', e => {
            const dd = document.getElementById('productDropdown');
            const wrap = document.getElementById('searchWrap');
            if (dd && !wrap.contains(e.target)) dd.classList.remove('open');
        });
    });

    // ═════════════════════════════════════════════════════
    // Search
    // ═════════════════════════════════════════════════════
    function onSearch(e) {
        const term = e.target.value.trim().toLowerCase();
        lastTerm = term;
        const dd  = document.getElementById('productDropdown');

        if (!term) { dd.classList.remove('open'); return; }

        const results = allProducts.filter(p => p && p.name && p.name.toLowerCase().includes(term) && !inCart.has(p.id));
        renderDropdown(results);
        dd.classList.add('open');
    }

    function clearSearch() {
        document.getElementById('productSearch').value = '';
        document.getElementById('productDropdown').classList.remove('open');
        lastTerm = '';
    }

    function renderDropdown(products) {
        const list  = document.getElementById('ddList');
        const count = document.getElementById('ddCount');
        count.textContent = products.length;

        if (!products.length) {
            list.innerHTML = `<div class="empty-state" style="padding:1.5rem;">
                <i class="bi bi-search"></i>
                <div class="empty-state-title">No results</div>
                <p>Try a different search term</p>
            </div>`;
            return;
        }

        list.innerHTML = products.map(p => `
            <div class="prod-item" onclick="addToCart('${p.id}')">
                <div class="prod-info">
                    <div class="prod-name">${p.name}</div>
                    <div class="prod-meta">
                        <span><i class="bi bi-tag-fill"></i> ${fmtMono(p.cost)}</span>
                        <span><i class="bi bi-box-seam"></i> ${p.stock}</span>
                    </div>
                </div>
                <div class="prod-add-btn"><i class="bi bi-plus-lg"></i></div>
            </div>
        `).join('');
    }

    // ═════════════════════════════════════════════════════
    // Cart operations
    // ═════════════════════════════════════════════════════
    function addToCart(id) {
        const p = allProducts.find(x => x.id === id);
        if (!p) return;

        if (inCart.has(id)) {
            const item = cart.find(x => x.productId === id);
            if (item) { item.quantity++; toast(`${p.name} — qty updated`, 'success'); }
        } else {
            cart.push({
                uid: Date.now() + id,
                productId: p.id,
                name: p.name,
                cost: p.cost,
                wholesale: p.wholesale,
                retail: p.retail,
                quantity: 1,
                type: document.getElementById('transactionType')?.value || 'Cash',
            });
            inCart.add(id);
            toast(`${p.name} added`, 'success');
        }

        saveCart();
        renderCart();
        updateSummary();
    }

    function removeFromCart(uid) {
        const item = cart.find(x => x.uid === uid);
        if (!item) return;
        cart = cart.filter(x => x.uid !== uid);
        inCart.delete(item.productId);
        saveCart();
        renderCart();
        updateSummary();
        if (lastTerm) onSearch({ target: { value: lastTerm } });
        toast(`${item.name} removed`, 'success');
    }

    function clearCart() {
        if (!cart.length) return;
        if (!confirm('Clear all products from cart?')) return;
        cart = []; inCart.clear();
        clearStorage();
        renderCart(); updateSummary();
        if (lastTerm) onSearch({ target: { value: lastTerm } });
        toast('Cart cleared', 'success');
    }

    function applyTypeToAll(val) { cart.forEach(i => i.type = val); saveCart(); }

    // ═════════════════════════════════════════════════════
    // Render cart
    // ═════════════════════════════════════════════════════
    function renderCart() {
        const el = document.getElementById('cartContents');
        document.getElementById('cartBadge').textContent = cart.length;

        if (!cart.length) {
            el.innerHTML = `<div class="empty-state">
                <i class="bi bi-cart-x"></i>
                <div class="empty-state-title">Cart is empty</div>
                <p>Search and click products to add them here</p>
            </div>`;
            return;
        }

        el.innerHTML = `<table class="cart-tbl">
            <thead>
                <tr>
                    <th style="width:28%">Product</th>
                    <th style="width:11%;text-align:center;">Qty</th>
                    <th style="width:16%;text-align:center;">Cost</th>
                    <th style="width:16%;text-align:center;">Selling</th>
                    <th style="width:13%;text-align:right;">Total</th>
                    <th style="width:5%;text-align:center;"></th>
                </tr>
            </thead>
            <tbody>
                ${cart.slice().reverse().map(item => `
                <tr id="row-${item.uid}">
                    <td><div class="cart-prod-name" title="${item.name}">${item.name}</div></td>
                    <td><input class="tbl-input" type="number" min="1" value="${item.quantity}"
                        oninput="setField('${item.uid}','quantity',this.value);updateSummary();saveCart()"></td>
                    <td><input class="tbl-input" type="number" step="0.01" value="${item.cost}"
                        oninput="setField('${item.uid}','cost',this.value);updateRowTotal('${item.uid}');updateSummary();saveCart()"></td>
      
                    <td><input class="tbl-input" type="number" step="0.01" value="${item.retail}"
                        oninput="setField('${item.uid}','retail',this.value);saveCart()"></td>
                    <td style="text-align:right;font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--primary-dark);font-weight:500;" id="rowTotal-${item.uid}">
                        ${fmtMono(item.cost * item.quantity)}
                    </td>
                    <td style="text-align:center;">
                        <button class="del-btn" onclick="removeFromCart('${item.uid}')" title="Remove">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>`).join('')}
            </tbody>
        </table>`;
    }

    function setField(uid, field, val) {
        const item = cart.find(x => x.uid === uid);
        if (!item) return;
        item[field] = field === 'quantity' ? (parseInt(val) || 1) : (parseFloat(val) || 0);
    }

    function updateRowTotal(uid) {
        const item = cart.find(x => x.uid === uid);
        const el   = document.getElementById('rowTotal-' + uid);
        if (item && el) el.textContent = fmtMono(item.cost * item.quantity);
    }

    // ═════════════════════════════════════════════════════
    // Summary
    // ═════════════════════════════════════════════════════
    function updateSummary() {
        let subtotal = 0, units = 0;
        cart.forEach(i => { subtotal += (i.cost || 0) * (i.quantity || 1); units += i.quantity; });

        document.getElementById('sumProducts').textContent = cart.length;
        document.getElementById('sumUnits').textContent    = units;
        document.getElementById('sumSubtotal').textContent = 'Tsh ' + subtotal.toLocaleString(undefined, { minimumFractionDigits: 2 });
        document.getElementById('totalAmt').textContent    = subtotal.toLocaleString(undefined, { minimumFractionDigits: 2 });
    }

    function fmtMono(n) { return n.toLocaleString(undefined, { minimumFractionDigits: 2 }); }

    // ═════════════════════════════════════════════════════
    // Submit
    // ═════════════════════════════════════════════════════
    function submitOrder() {
        const supplier = document.getElementById('supplier').value;
        const served   = document.getElementById('served').value;
        const dateEl   = document.getElementById('receivingDate');

        if (!cart.length)         { toast('Add at least one product to the cart.', 'error'); return; }
        if (!supplier || !served) { toast('Please select supplier and allocation.', 'error'); return; }

        const fd = new FormData();
        fd.append('_token', '<?php echo e(csrf_token()); ?>');
        fd.append('supplier', supplier);
        fd.append('served', served);
        if (dateEl?.value) fd.append('receivingDate', dateEl.value);

        cart.forEach(item => {
            fd.append('product_id[]',      item.productId);
            fd.append('quantity[]',         item.quantity);
            fd.append('bPrice[]',           item.cost);
            fd.append('wholesale[]',        item.wholesale);
            fd.append('sPrice[]',           item.retail);
            fd.append('transactionType[]',  item.type);
            fd.append('expiry[]',           '');
        });

        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving…';
        btn.disabled = true;

        fetch('<?php echo e(route("process-receiving")); ?>', {
            method: 'POST', body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.text())
        .then(() => {
            cart = []; inCart.clear(); clearStorage();
            renderCart(); updateSummary();
            document.getElementById('orderForm').reset();
            toast(<?php echo json_encode(__('messages.receiving_saved_successfully'), 15, 512) ?>, 'success');
            setTimeout(() => { window.location.href = '<?php echo e(url("view-receivings")); ?>'; }, 1600);
        })
        .catch(() => toast('Something went wrong. Please try again.', 'error'))
        .finally(() => {
            btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> <?php echo e(__('messages.save_receiving')); ?>';
            btn.disabled = false;
        });
    }

    // ═════════════════════════════════════════════════════
    // Toast
    // ═════════════════════════════════════════════════════
    function toast(msg, type = 'success') {
        const stack = document.getElementById('toastStack');
        const el = document.createElement('div');
        el.className = `toast-item toast-${type}`;
        el.innerHTML = `<i class="bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-x-circle-fill'} t-icon"></i><span>${msg}</span>`;
        stack.appendChild(el);
        requestAnimationFrame(() => { requestAnimationFrame(() => el.classList.add('visible')); });
        setTimeout(() => {
            el.classList.remove('visible');
            setTimeout(() => el.remove(), 280);
        }, 3000);
    }
    </script>
</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/main-receiving.blade.php ENDPATH**/ ?>