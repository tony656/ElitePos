<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config("app.name")); ?> - <?php echo app('translator')->get('messages.view_returns_page_title'); ?></title>
    <?php echo $__env->make("links", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* =========================================================
           KESSY POS BLUE THEME — main-returns
           Existing Blade markup, IDs, forms and JavaScript retained.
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

            --r:    6px;
            --r-lg: 8px;
            --shadow-sm: 0 2px 8px rgba(8,61,108,.06);
            --shadow-md: 0 5px 16px rgba(8,61,108,.09);
            --shadow-lg: 0 10px 28px rgba(8,61,108,.13);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f3f7fb;
            color: var(--slate-800);
            min-height: 100vh;
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--slate-300); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--slate-400); }

        .main-wrap {
            max-width: 1800px;
            margin: 0 auto;
            padding: 1.1rem 1.25rem 1.5rem;
        }

        /* Page header — flat white strip */
        .pg-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            background: transparent;
            border: 0;
            border-radius: 0;
            padding: .25rem 0 .9rem;
            margin-bottom: .55rem;
            box-shadow: none;
        }

        .pg-title {
            color: #064b86;
            font-size: 1.42rem;
            font-weight: 700;
            letter-spacing: -.35px;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        .pg-title span { color: #0871c2; }

        .pg-title-icon {
            width: 40px; height: 40px;
            background: #e8f2fc;
            border: 1px solid #cfe2f5;
            border-radius: var(--r-lg);
            display: flex; align-items: center; justify-content: center;
            color: #0866b2;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .hbtn-primary {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: #0866b2;
            color: #fff;
            font-weight: 600;
            font-size: .75rem;
            padding: .5rem .8rem;
            border-radius: var(--r);
            border: 1px solid #0866b2;
            text-decoration: none;
            transition: all 0.18s;
            box-shadow: 0 3px 8px rgba(8,102,178,.18);
            letter-spacing: .01em;
        }
        .hbtn-primary i { font-size: .82rem; }
        .hbtn-primary:hover {
            background: #064f91;
            border-color: #064f91;
            transform: translateY(-1px);
            color: #fff;
        }

        /* Alerts */
        .alert-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            padding: .7rem .9rem;
            border-radius: var(--r-lg);
            font-size: .78rem;
            font-weight: 500;
            margin-bottom: .85rem;
        }
        .alert-success {
            background: var(--emerald-pale);
            border-left: 3px solid var(--emerald);
            color: #056f58;
        }
        .alert-error {
            background: var(--rose-pale);
            border-left: 3px solid var(--rose);
            color: #c9314a;
        }

        /* Returns panel */
        .returns-panel {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--r-lg);
            box-shadow: 0 2px 7px rgba(8,61,108,.045);
            overflow: hidden;
            height: calc(100vh - 220px);
            display: flex;
            flex-direction: column;
        }

        .panel-head {
            background: #fff;
            border-bottom: 1px solid #dce7f1;
            padding: .65rem .9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: .6rem;
        }

        .panel-title-row {
            display: flex; align-items: center; gap: .55rem;
            flex-wrap: wrap;
        }

        .toggle-btn {
            display: inline-flex; align-items: center; gap: .35rem;
            font-size: .72rem;
            font-weight: 600;
            padding: .4rem .7rem;
            border-radius: var(--r);
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            letter-spacing: .01em;
        }
        .toggle-btn i { font-size: .78rem; }
        .toggle-btn:hover { transform: translateY(-1px); }
        .toggle-btn.tbtn-ghost { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.2); }
        .toggle-btn.tbtn-ghost:hover { background: rgba(255,255,255,.2); }

        .panel-title {
            font-size: .78rem;
            font-weight: 500;
            color: rgba(255,255,255,.85);
            margin: 0;
            display: flex; align-items: center; gap: .35rem;
        }
        .panel-title i { font-size: .82rem; color: #b8dcff; }

        .tbtn {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-family: 'DM Sans', sans-serif;
            font-size: .72rem;
            font-weight: 600;
            padding: .4rem .7rem;
            border-radius: var(--r);
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            letter-spacing: .01em;
        }
        .tbtn i { font-size: .78rem; }
        .tbtn:hover { transform: translateY(-1px); }

        .tbtn-success  { background: var(--emerald); color: #fff; border-color: var(--emerald); }
        .tbtn-success:hover { background: #056f58; border-color: #056f58; }
        .tbtn-primary  { background: #0866b2; color: #fff; border-color: #0866b2; }
        .tbtn-primary:hover { background: #064f91; border-color: #064f91; }
        .tbtn-warning  { background: #eaf4ff; color: #0756a6; border-color: #cfe2f5; }
        .tbtn-warning:hover { background: #0756a6; color: #fff; border-color: #0756a6; }
        .tbtn-danger   { background: var(--rose-pale); color: #c9314a; border-color: #f5b8c2; }
        .tbtn-danger:hover { background: var(--rose); color: #fff; border-color: var(--rose); }
        .tbtn-info     { background: #e8f3ff; color: #07569b; border-color: #cfe2f5; }
        .tbtn-info:hover { background: #07569b; color: #fff; border-color: #07569b; }
        .tbtn-ghost    { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.2); }
        .tbtn-ghost:hover { background: rgba(255,255,255,.2); }

        /* Filter row inside panel-head */
        .filter-row {
            display: flex; align-items: center; gap: .55rem; flex-wrap: wrap;
        }
        .filter-row label {
            font-size: .66rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            letter-spacing: .06em;
            white-space: nowrap;
            margin: 0;
        }
        .filter-row input,
        .filter-row select {
            font-family: 'DM Sans', sans-serif;
            font-size: .76rem;
            padding: .35rem .6rem;
            border: 1px solid #d4e1ed;
            border-radius: var(--r);
            background: #fff;
            outline: none;
            color: var(--slate-800);
            transition: border-color .18s, box-shadow .18s;
            appearance: none;
        }
        .filter-row select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%238da4bb' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3E/svg%3E");
            background-repeat: no-repeat;
            background-position: right .55rem center;
            padding-right: 1.8rem;
            cursor: pointer;
        }
        .filter-row input:focus,
        .filter-row select:focus {
            border-color: #0b68b4;
            box-shadow: 0 0 0 3px rgba(11,104,180,.09);
        }

        /* Panel body */
        .panel-body {
            flex: 1;
            overflow-y: auto;
            display: none;
        }
        .panel-body.visible { display: block; }

        /* Summary bar */
        .summary-bar {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: .65rem .9rem;
            background: #f5f9fd;
            border-bottom: 1px solid #dce7f1;
            flex-wrap: wrap;
        }

        .summary-grid {
            display: flex; gap: 1.5rem; flex-wrap: wrap;
        }
        .summary-item {
            display: flex; flex-direction: column; gap: .1rem;
        }
        .summary-label {
            font-size: .62rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .summary-value {
            font-family: 'DM Mono', monospace;
            font-size: .85rem;
            font-weight: 600;
            color: #084b87;
            font-variant-numeric: tabular-nums;
        }
        .summary-note {
            margin-top: .75rem;
            font-size: .78rem; color: var(--slate-500);
            display: flex; align-items: center; gap: .35rem;
        }

        /* Table */
        .table-wrap { overflow-y: auto; }

        table.returns-tbl { width: 100%; border-collapse: collapse; font-size: .74rem; }
        table.returns-tbl thead th {
            background: #07569b;
            color: #fff;
            font-size: .66rem;
            font-weight: 600;
            text-transform: none;
            letter-spacing: .015em;
            padding: .62rem .68rem;
            border: 1px solid rgba(255,255,255,.13);
            position: sticky;
            top: 0;
            z-index: 5;
            text-align: left;
            white-space: nowrap;
        }
        table.returns-tbl tbody td {
            padding: .52rem .68rem;
            border: 1px solid #e5edf5;
            vertical-align: middle;
            color: #244866;
        }
        table.returns-tbl tbody tr:nth-child(even) td { background: #f8fbfe; }
        table.returns-tbl tbody tr:hover td { background: #edf6ff; }

        .prod-name { font-weight: 600; color: #164a78; font-size: .76rem; }
        .qty-val {
            font-family: 'DM Mono', monospace;
            font-weight: 500; color: #31516e; font-size: .72rem;
        }
        .price-val {
            font-family: 'DM Mono', monospace;
            font-weight: 500; color: #31516e; font-size: .72rem;
        }
        .total-val {
            font-family: 'DM Mono', monospace;
            font-weight: 600; color: #084b87; font-size: .72rem;
        }

        /* Badges */
        .pay-badge {
            display: inline-flex; align-items: center;
            font-size: .68rem; font-weight: 700;
            padding: .22rem .55rem; border-radius: 20px;
            text-transform: uppercase; letter-spacing: .01em;
            white-space: nowrap;
        }
        .pay-badge.credit { background: var(--amber-pale); color: #07569b; }
        .pay-badge.cash   { background: var(--emerald-pale); color: #056f58; }

        .status-badge {
            display: inline-flex; align-items: center;
            font-size: .68rem; font-weight: 700;
            padding: .22rem .55rem; border-radius: 20px;
            letter-spacing: .01em;
            white-space: nowrap;
        }
        .status-badge.pending  { background: var(--slate-100);    color: var(--slate-600); }
        .status-badge.returned { background: var(--violet-pale);  color: var(--violet); }
        .status-badge.approved { background: var(--emerald-pale); color: #056f58; }

        /* Action buttons */
        .act-btn {
            width: 27px;
            height: 26px;
            border-radius: 5px;
            border: 1px solid;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
            background: #fff;
            font-size: .72rem;
            font-family: inherit;
        }
        .act-btn i { font-size: .72rem; }
        .act-btn:hover { transform: translateY(-1px); }
        .act-btn-approve { background: var(--emerald-pale); color: #056f58; border-color: #b8e5d5; }
        .act-btn-approve:hover { background: var(--emerald); color: #fff; border-color: var(--emerald); }
        .act-btn-reject { background: var(--rose-pale); color: #c9314a; border-color: #f5b8c2; }
        .act-btn-reject:hover { background: var(--rose); color: #fff; border-color: var(--rose); }
        .act-btn-delete { background: var(--rose-pale); color: #c9314a; border-color: #f5b8c2; }
        .act-btn-delete:hover { background: var(--rose); color: #fff; border-color: var(--rose); }

        /* Empty state */
        .empty-state { text-align: center; padding: 3rem 1rem; color: var(--slate-400); }
        .empty-state i { font-size: 2.2rem; margin-bottom: .65rem; display: block; opacity: .35; }
        .empty-state-title { font-size: .78rem; font-weight: 600; color: var(--slate-600); margin-bottom: .4rem; }
        .empty-state p { font-size: .78rem; }

        /* Responsive */
        @media (max-width: 768px) {
            .main-wrap { padding: .8rem; }
            .pg-header { padding: .75rem 1rem; margin-bottom: .7rem; }
            .pg-title { font-size: 1.2rem; }
            .panel-head { padding: .55rem .75rem; }
            .filter-row { width: 100%; }
            .summary-bar { gap: 1rem; padding: .5rem .75rem; }
            .summary-value { font-size: .78rem; }
            .table-wrap { max-height: none; }
        }
    </style>
</head>
<body>

    <?php echo $__env->make("sidenav", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <main class="main-content">
        <div class="main-wrap">

            
            <div class="pg-header">
                <div class="pg-title">
                    <div class="pg-title-icon"><i class="bi bi-box-seam-fill"></i></div>
                    <?php echo e(__('messages.view_returns_page_header')); ?>

                </div>
                <a href="<?php echo e(url('make-return')); ?>" class="hbtn-primary">
                    <i class="bi bi-plus-circle"></i> <?php echo e(__('messages.new_return')); ?>

                </a>
            </div>

            
            <?php if(session('success')): ?>
            <div class="alert-box alert-success">
                <span><i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
            <div class="alert-box alert-error">
                <span><i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            
            <div class="returns-panel">
                <div class="panel-head">
                    <div class="panel-title-row">
                        <button type="button" class="toggle-btn tbtn-ghost" onclick="toggleTableData()" id="toggleBtn">
                            <i class="bi bi-plus-lg" id="toggleIcon"></i>
                            <span id="toggleText">Show</span>
                        </button>
                        <div class="panel-title">
                            <i class="bi bi-arrow-return-left"></i> Returns List
                        </div>
                    </div>

                    <form method="GET" action="<?php echo e(url('view-returns')); ?>" class="filter-row">
                        <label for="from_date">From</label>
                        <input type="date" name="from_date" onchange="this.form.submit()" id="from_date"
                            value="<?php echo e($fromDate); ?>" max="<?php echo e(date('Y-m-d')); ?>">

                        <label for="to_date">To</label>
                        <input type="date" name="to_date" onchange="this.form.submit()" id="to_date"
                            value="<?php echo e($toDate); ?>" max="<?php echo e(date('Y-m-d')); ?>">

                        <label for="status">Status</label>
                        <select name="status" onchange="this.form.submit()" id="status">
                            <option value="all" <?php echo e($statusFilter == 'all' ? 'selected' : ''); ?>>All</option>
                            <option value="Pending" <?php echo e($statusFilter == 'Pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="Approved" <?php echo e($statusFilter == 'Approved' ? 'selected' : ''); ?>>Approved</option>
                            <option value="Returned" <?php echo e($statusFilter == 'Returned' ? 'selected' : ''); ?>>Returned</option>
                        </select>
                    </form>
                </div>

                <div class="panel-body" id="returnsBody">
                    <?php
                        $totalQty = $products->sum('quantity');
                        $totalValue = $products->sum(function($p){ return ($p->quantity ?? 0) * ($p->price ?? 0); });
                    ?>

                    
                    <div class="summary-bar">
                        <div class="summary-grid">
                            <div class="summary-item">
                                <div class="summary-label">Total Returns</div>
                                <div class="summary-value"><?php echo e(number_format($products->count())); ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-label">Total Quantity</div>
                                <div class="summary-value"><?php echo e(number_format($totalQty)); ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-label">Total Value</div>
                                <div class="summary-value">Tsh <?php echo e(number_format($totalValue, 2)); ?></div>
                            </div>
                        </div>
                        <div class="summary-note">
                            <i class="bi bi-info-circle"></i>
                            Pending returns require admin approval before stock is deducted. Approved/Returned returns have already reduced inventory.
                        </div>
                    </div>

                    
                    <div class="table-wrap">
                        <table class="returns-tbl">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Cost</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Supplier</th>
                                    <th>From</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $supName = DB::table('vendors')->where('id', $item->supplier)->value('name');
                                    $from = DB::table('users')->where('id', $item->account)->value('name');
                                ?>
                                <tr id="row-<?php echo e($item->productId); ?>">
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><?php echo e(date('M d, Y', strtotime($item->created_at))); ?></td>
                                    <td><div class="prod-name"><?php echo e($item->productName); ?></div></td>
                                    <td><span class="qty-val"><?php echo e(number_format($item->quantity)); ?></span></td>
                                    <td><span class="price-val">Tsh <?php echo e(number_format($item->price, 2)); ?></span></td>
                                    <td><span class="total-val">Tsh <?php echo e(number_format($item->price * $item->quantity, 2)); ?></span></td>
                                    <td>
                                        <?php $status = strtolower(trim($item->status ?? 'returned')); ?>
                                        <?php if($item->isDebt = 1): ?>
                                            <span class="pay-badge credit">Credit</span>
                                        <?php else: ?>
                                            <span class="pay-badge cash">Cash</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><i class="bi bi-person"></i> <?php echo e($supName ?? 'Unknown'); ?></td>
                                    <td><i class="bi bi-person-check"></i> <?php echo e($from ?? 'Unknown'); ?></td>
                                    <td>
                                        <?php $status = strtolower(trim($item->status ?? 'returned')); ?>
                                        <?php if($status == 'pending'): ?>
                                            <span class="status-badge pending">Pending</span>
                                        <?php elseif($status == 'approved'): ?>
                                            <span class="status-badge approved">Approved</span>
                                        <?php else: ?>
                                            <span class="status-badge returned">Returned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php $status = strtolower(trim($item->status ?? 'returned')); ?>
                                        <?php if($status == 'pending'): ?>
                                            <form method="post" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="return_id" value="<?php echo e($item->id); ?>">
                                                <button formaction="<?php echo e(url('return/approve')); ?>"
                                                    class="act-btn act-btn-approve" title="Approve return"
                                                    onclick="return confirm('Approve this return? Stock will be deducted.')">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form method="post" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="return_id" value="<?php echo e($item->id); ?>">
                                                <button formaction="<?php echo e(url('return/reject')); ?>"
                                                    class="act-btn act-btn-reject" title="Reject return"
                                                    onclick="return confirm('Reject this return? No stock will be deducted.')">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="post" style="display:inline;">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="product_id" value="<?php echo e($item->productId); ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button formaction="<?php echo e(url('dltrestock')); ?>"
                                                class="act-btn act-btn-delete" title="Delete"
                                                onclick="return confirm('Delete this return record?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="11">
                                        <div class="empty-state">
                                            <i class="bi bi-arrow-return-left"></i>
                                            <div class="empty-state-title">No Returns Found</div>
                                            <p>No returns found for the selected date range</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

<script>
const STORAGE_KEY = 'returnsTableVisible';

document.addEventListener('DOMContentLoaded', function() {
    const saved = localStorage.getItem(STORAGE_KEY);
    const isVisible = saved === 'true';
    updateToggleState(isVisible);
});

function toggleTableData() {
    const tbody = document.getElementById('returnsBody');
    const isCurrentlyHidden = !tbody.classList.contains('visible');
    localStorage.setItem(STORAGE_KEY, isCurrentlyHidden ? 'true' : 'false');
    updateToggleState(isCurrentlyHidden);
}

function updateToggleState(show) {
    const tbody = document.getElementById('returnsBody');
    const icon = document.getElementById('toggleIcon');
    const text = document.getElementById('toggleText');

    if (show) {
        tbody.classList.add('visible');
        icon.className = 'bi bi-dash-lg';
        text.textContent = 'Hide';
    } else {
        tbody.classList.remove('visible');
        icon.className = 'bi bi-plus-lg';
        text.textContent = 'Show';
    }
}
</script>

</body>
</html>
<?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/main-returns.blade.php ENDPATH**/ ?>