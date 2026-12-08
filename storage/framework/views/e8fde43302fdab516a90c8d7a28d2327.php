<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo e(config("app.name")); ?> - Product Details</title>
    <?php echo $__env->make("links", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* =========================================================
           KESSY POS BLUE THEME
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
            --font-main:    'DM Sans', sans-serif;
            --font-mono:    'DM Mono', monospace;
            --r:    6px;
            --r-lg: 8px;
            --shadow-sm: 0 2px 8px rgba(8,61,108,.06);
            --shadow-md: 0 5px 16px rgba(8,61,108,.09);
            --shadow-lg: 0 10px 28px rgba(8,61,108,.13);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            background: #f3f7fb;
            color: var(--slate-800);
            font-family: var(--font-main);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--slate-300); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--slate-400); }

        /* ── Layout ── */
        .page-wrapper { display: flex; min-height: 100vh; }

        .page-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            margin-left: var(--sidebar-width);
        }
        .sidebar.collapsed ~ .page-main { margin-left: var(--sidebar-collapsed); }

        /* ── Top bar: flat white strip like other pages ── */
        .topbar {
            background: transparent;
            border: 0;
            padding: .25rem 1.25rem .9rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
            gap: .85rem;
            flex-wrap: wrap;
        }

        .breadcrumb-trail {
            display: flex;
            align-items: center;
            gap: .35rem;
            font-size: .74rem;
            color: var(--slate-500);
            font-weight: 500;
        }
        .breadcrumb-trail i { font-size: .65rem; color: var(--slate-400); }
        .breadcrumb-trail a {
            color: var(--slate-500);
            text-decoration: none;
            transition: color 0.15s;
        }
        .breadcrumb-trail a:hover { color: #0756a6; }
        .breadcrumb-trail .current {
            color: #064b86;
            font-weight: 700;
            font-size: 1.42rem;
            letter-spacing: -.35px;
            margin-left: .15rem;
        }

        .topbar-actions { display: flex; align-items: center; gap: .5rem; }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .5rem .8rem;
            border: 1px solid #d4e1ed;
            border-radius: var(--r);
            background: #fff;
            color: #42617e;
            font-size: .75rem;
            font-weight: 600;
            font-family: var(--font-main);
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
            letter-spacing: .01em;
        }
        .btn-outline i { font-size: .82rem; }
        .btn-outline:hover {
            border-color: #0b68b4;
            background: #eff6ff;
            color: #0756a6;
            transform: translateY(-1px);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .5rem .8rem;
            border: 1px solid #0866b2;
            border-radius: var(--r);
            background: #0866b2;
            color: #fff;
            font-size: .75rem;
            font-weight: 600;
            font-family: var(--font-main);
            cursor: pointer;
            transition: all .15s;
            letter-spacing: .01em;
            box-shadow: 0 3px 8px rgba(8,102,178,.18);
        }
        .btn-primary i { font-size: .82rem; }
        .btn-primary:hover {
            background: #064f91;
            border-color: #064f91;
            transform: translateY(-1px);
        }

        /* ── Page content ── */
        .page-content {
            padding: .25rem 1.25rem 1.5rem;
            overflow-y: auto;
            flex: 1;
        }

        /* ── Hero card: blue gradient, compact ── */
        .hero-card {
            background: linear-gradient(120deg, #064b86 0%, #0870bd 100%);
            border-radius: var(--r-lg);
            padding: 1.1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1.1rem;
            margin-bottom: .85rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(8,61,108,.18);
        }
        .hero-card::before {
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
        .hero-card::after {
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

        .product-avatar {
            width: 72px;
            height: 72px;
            border-radius: var(--r-lg);
            background: rgba(255,255,255,.15);
            border: 1.5px solid rgba(255,255,255,.25);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        .product-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-avatar .avatar-placeholder {
            font-size: 1.4rem;
            color: rgba(255,255,255,.55);
        }

        .hero-body { flex: 1; min-width: 0; position: relative; z-index: 1; }

        .hero-category-badge {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            color: #fff;
            font-size: .62rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 99px;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: .3rem;
            backdrop-filter: blur(4px);
        }
        .hero-category-badge i { font-size: .58rem; }

        .hero-name {
            font-size: 1.35rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: .1rem;
            letter-spacing: -.35px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hero-sub {
            font-size: .74rem;
            color: rgba(255,255,255,.65);
        }
        .hero-sub .code {
            font-family: var(--font-mono);
            font-size: .68rem;
            color: rgba(255,255,255,.45);
            margin-left: .35rem;
        }

        .hero-prices {
            display: flex;
            gap: 1.6rem;
            margin-top: .75rem;
            flex-wrap: wrap;
        }

        .price-group .plabel {
            font-size: .62rem;
            color: rgba(255,255,255,.55);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 1px;
        }
        .price-group .pval {
            font-family: var(--font-mono);
            font-size: .92rem;
            font-weight: 700;
            color: #fff;
        }
        .price-group .pval.highlight { color: #b8dcff; }

        .hero-side {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: .4rem;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        /* ── Stock badge ── */
        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .28rem .7rem;
            border-radius: 20px;
            font-size: .68rem;
            font-weight: 700;
            font-family: var(--font-main);
            border: 1px solid;
            letter-spacing: .01em;
        }
        .stock-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }
        .stock-badge.in-stock  { background: var(--emerald-pale); color: #056f58; border-color: #b8e5d5; }
        .stock-badge.low-stock { background: var(--amber-pale);   color: #07569b; border-color: #cfe2f5; }
        .stock-badge.out-stock { background: var(--rose-pale);    color: #c9314a; border-color: #f5b8c2; }
        .stock-badge.in-stock  .dot { background: var(--emerald); }
        .stock-badge.low-stock .dot { background: #0b68b4; }
        .stock-badge.out-stock .dot { background: var(--rose); }

        .hero-updated {
            font-size: .66rem;
            color: rgba(255,255,255,.45);
            font-family: var(--font-mono);
        }
        .hero-updated i { font-size: .62rem; }

        /* ── Stats row ── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: .7rem;
            margin-bottom: .85rem;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--r-lg);
            padding: .8rem .95rem;
            box-shadow: 0 2px 7px rgba(8,61,108,.045);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: #cfe0ef;
        }

        .stat-icon-wrap {
            width: 33px;
            height: 33px;
            border-radius: var(--r);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: .55rem;
            font-size: .92rem;
        }
        .stat-icon-wrap.sky     { background: var(--sky-pale);     color: var(--sky); }
        .stat-icon-wrap.amber   { background: var(--amber-pale);   color: #0756a6; }
        .stat-icon-wrap.emerald { background: var(--emerald-pale); color: var(--emerald); }
        .stat-icon-wrap.rose    { background: var(--rose-pale);    color: var(--rose); }

        .stat-label {
            font-size: .64rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--slate-500);
            margin-bottom: 2px;
        }
        .stat-value {
            font-size: 1.15rem;
            font-weight: 700;
            color: #084b87;
            font-variant-numeric: tabular-nums;
            letter-spacing: -.3px;
            line-height: 1.1;
        }
        .stat-sub {
            font-size: .68rem;
            color: var(--slate-400);
            margin-top: 2px;
        }

        /* ── Section title ── */
        .section-title {
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--slate-500);
            margin: .85rem 0 .55rem;
            display: flex;
            align-items: center;
            gap: .55rem;
        }
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #dce7f1;
        }

        /* ── Detail grid ── */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: var(--white);
            border: 1px solid #dce7f1;
            border-radius: var(--r-lg);
            overflow: hidden;
            margin-bottom: .85rem;
        }

        .detail-cell {
            padding: .7rem .9rem;
            border-right: 1px solid #e5edf5;
            border-bottom: 1px solid #e5edf5;
        }
        .detail-cell:nth-child(3n)        { border-right: none; }
        .detail-cell:nth-last-child(-n+3) { border-bottom: none; }

        .dc-label {
            font-size: .62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--slate-500);
            margin-bottom: 3px;
        }
        .dc-value {
            font-size: .78rem;
            font-weight: 600;
            color: #244866;
        }
        .dc-value.mono  { font-family: var(--font-mono); font-size: .74rem; color: var(--violet); }
        .dc-value.price { font-family: var(--font-mono); color: #084b87; }

        /* ── Description card ── */
        .desc-card {
            background: var(--white);
            border: 1px solid #dce7f1;
            border-top: 3px solid #0b68b4;
            border-radius: var(--r-lg);
            padding: .9rem 1.1rem;
            margin-bottom: .85rem;
        }
        .desc-text {
            font-size: .78rem;
            color: var(--slate-600);
            line-height: 1.75;
            margin: 0;
        }

        /* ── Modal overrides ── */
        .modal-header {
            background: linear-gradient(120deg, #064b86, #0870bd) !important;
            color: #fff !important;
            border-bottom: none !important;
            border-radius: var(--r-lg) var(--r-lg) 0 0 !important;
            padding: .9rem 1.2rem !important;
        }
        .modal-title {
            font-size: .92rem !important;
            font-weight: 700 !important;
            letter-spacing: -.2px;
            display: flex;
            align-items: center;
        }
        .modal-title i { font-size: .95rem; }
        .modal-content {
            border-radius: var(--r-lg) !important;
            border: none !important;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        .modal-body { padding: 1.2rem !important; }

        .form-section-label {
            font-size: .66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--slate-500);
            margin: .9rem 0 .6rem;
            display: flex;
            align-items: center;
            gap: .35rem;
        }
        .form-section-label i { color: #0866b2; font-size: .68rem; }
        .form-section-label:first-child { margin-top: 0; }

        .form-divider {
            height: 1px;
            background: #dce7f1;
            margin: .9rem 0;
        }

        .form-label {
            font-size: .66rem !important;
            font-weight: 700 !important;
            color: var(--slate-500) !important;
            text-transform: uppercase !important;
            letter-spacing: .06em !important;
            margin-bottom: .35rem !important;
        }

        .form-control, .form-select {
            border: 1px solid #d4e1ed !important;
            border-radius: var(--r) !important;
            background: #fff !important;
            color: var(--slate-800) !important;
            font-size: .76rem !important;
            font-family: var(--font-main) !important;
            padding: .45rem .65rem !important;
            transition: border-color 0.15s, box-shadow 0.15s !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0b68b4 !important;
            box-shadow: 0 0 0 3px rgba(11,104,180,.09) !important;
        }
        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%238da4bb' d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right .65rem center !important;
            padding-right: 1.9rem !important;
        }

        .price-input-wrap { position: relative; }
        .price-input-wrap .currency-prefix {
            position: absolute;
            left: .65rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: .62rem;
            font-weight: 700;
            color: var(--slate-400);
            pointer-events: none;
            z-index: 1;
            letter-spacing: .04em;
        }
        .price-input-wrap .form-control {
            padding-left: 2.35rem !important;
            font-family: var(--font-mono) !important;
        }

        .btn-save {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            width: 100%;
            padding: .6rem;
            background: #0866b2;
            color: #fff;
            border: 1px solid #0866b2;
            border-radius: var(--r);
            font-size: .78rem;
            font-weight: 600;
            font-family: var(--font-main);
            cursor: pointer;
            transition: all .15s;
            margin-top: .55rem;
            box-shadow: 0 3px 8px rgba(8,102,178,.18);
        }
        .btn-save:hover {
            background: #064f91;
            border-color: #064f91;
            transform: translateY(-1px);
        }

        .img-preview-block {
            display: flex;
            align-items: center;
            gap: .75rem;
            background: #f5f9fd;
            border: 1px solid #dce7f1;
            border-radius: var(--r-lg);
            padding: .65rem .8rem;
            margin-bottom: .85rem;
        }
        .img-preview-thumb {
            width: 48px;
            height: 48px;
            border-radius: var(--r);
            border: 1px solid #cfe2f5;
            overflow: hidden;
            flex-shrink: 0;
        }
        .img-preview-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .detail-grid { grid-template-columns: repeat(2, 1fr); }
            .detail-cell:nth-child(3n)        { border-right: 1px solid #e5edf5; }
            .detail-cell:nth-last-child(-n+3) { border-bottom: 1px solid #e5edf5; }
            .detail-cell:nth-child(2n)        { border-right: none; }
            .detail-cell:nth-last-child(-n+2) { border-bottom: none; }
            .hero-prices { gap: 1.1rem; }
        }

        @media (max-width: 768px) {
            .topbar { padding: .25rem .8rem .7rem; }
            .breadcrumb-trail .current { font-size: 1.2rem; }
            .page-content { padding: .25rem .8rem 1rem; }
            .hero-card { padding: .9rem 1rem; }
            .hero-name { font-size: 1.15rem; }
            .product-avatar { width: 60px; height: 60px; }
        }

        @media (max-width: 640px) {
            .hero-card { flex-direction: column; align-items: flex-start; gap: .85rem; }
            .hero-side { align-items: flex-start; width: 100%; }
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .detail-grid { grid-template-columns: 1fr; }
            .detail-cell { border-right: none !important; border-bottom: 1px solid #e5edf5 !important; }
            .detail-cell:last-child { border-bottom: none !important; }
            .hero-prices { flex-wrap: wrap; gap: .85rem; }
            .topbar-actions { width: 100%; }
            .btn-outline, .btn-primary { flex: 1; justify-content: center; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <?php echo $__env->make("sidenav", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <main class="page-main">

        
        <div class="topbar">
            <nav class="breadcrumb-trail" aria-label="breadcrumb">
                <a href="products">Products</a>
                <i class="bi bi-chevron-right"></i>
                <span class="current">Product Details</span>
            </nav>
            <div class="topbar-actions">
                <a href="products" class="btn-outline">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
                <button class="btn-primary" data-bs-toggle="modal" data-bs-target="#editProduct">
                    <i class="bi bi-pencil-square"></i> Edit Product
                </button>
            </div>
        </div>

        <div class="page-content">

            
            <div class="hero-card">
                <div class="product-avatar">
                    <?php if($products->img ?? ''): ?>
                        <img src="<?php echo e(asset('/public/images/' . $products->img ?? '')); ?>" alt="<?php echo e($products->name01); ?>">
                    <?php else: ?>
                        <span class="avatar-placeholder"><i class="bi bi-box-seam"></i></span>
                    <?php endif; ?>
                </div>

                <div class="hero-body">
                    <div class="hero-category-badge">
                        <i class="bi bi-tag-fill"></i>
                        <?php echo e($products->category ?? ''); ?>

                    </div>
                    <div class="hero-name"><?php echo e($products->name01 ?? ''); ?></div>
                    <div class="hero-sub">
                        <?php echo e($products->name02 ?? ''); ?>

                        <span class="code">· <?php echo e($products->code ?? ''); ?></span>
                    </div>

                    <div class="hero-prices">
                        <div class="price-group">
                            <div class="plabel">Selling Price</div>
                            <div class="pval highlight">
                                <?php echo e($products->sPrice == null ? 'Not Set' : 'Tsh ' . number_format($products->sPrice)); ?>

                            </div>
                        </div>
                        <div class="price-group">
                            <div class="plabel">Cost Price</div>
                            <div class="pval">
                                <?php echo e($products->bPrice == null ? 'Not Set' : 'Tsh ' . number_format($products->bPrice)); ?>

                            </div>
                        </div>
                        <div class="price-group">
                            <div class="plabel">Wholesale</div>
                            <div class="pval">
                                <?php echo e($products->wholesale == null ? 'Not Set' : 'Tsh ' . number_format($products->wholesale)); ?>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-side">
                    <?php
                        if ($products->quantity <= 0) {
                            $stockClass = 'out-stock';
                            $stockLabel = 'Out of Stock';
                        } elseif ($products->quantity < 10) {
                            $stockClass = 'low-stock';
                            $stockLabel = 'Low Stock';
                        } else {
                            $stockClass = 'in-stock';
                            $stockLabel = 'In Stock';
                        }
                    ?>
                    <div class="stock-badge <?php echo e($stockClass); ?>">
                        <span class="dot"></span>
                        <?php echo e($stockLabel); ?>

                    </div>
                    <div class="hero-updated">
                        <i class="bi bi-clock"></i>
                        <?php echo e($products->stock ?? ''); ?>

                    </div>
                </div>
            </div>

            
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon-wrap sky">
                        <i class="bi bi-boxes"></i>
                    </div>
                    <div class="stat-label">Quantity</div>
                    <div class="stat-value"><?php echo e($products->quantity); ?></div>
                    <div class="stat-sub"><?php echo e($products->unit); ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-wrap amber">
                        <i class="bi bi-percent"></i>
                    </div>
                    <div class="stat-label">Discount</div>
                    <div class="stat-value"><?php echo e($products->discount ?? '0'); ?>%</div>
                    <div class="stat-sub">applied</div>
                </div>

                <?php
                    $margin = null;
                    if ($products->sPrice && $products->bPrice && $products->sPrice > 0) {
                        $margin = round((($products->sPrice - $products->bPrice) / $products->sPrice) * 100);
                    }
                ?>
                <div class="stat-card">
                    <div class="stat-icon-wrap emerald">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="stat-label">Gross Margin</div>
                    <div class="stat-value"><?php echo e($margin !== null ? $margin . '%' : 'N/A'); ?></div>
                    <div class="stat-sub">on selling price</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-wrap rose">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <div class="stat-label">Expires</div>
                    <div class="stat-value" style="font-size:.9rem;"><?php echo e($products->expire ?? '—'); ?></div>
                    <div class="stat-sub">best before</div>
                </div>
            </div>

            
            <div class="section-title">Product Information</div>
            <div class="detail-grid">
                <div class="detail-cell">
                    <div class="dc-label">Product Name</div>
                    <div class="dc-value"><?php echo e($products->name01); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Brand / Manufacturer</div>
                    <div class="dc-value"><?php echo e($products->name02); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Product Code</div>
                    <div class="dc-value mono"><?php echo e($products->product_id); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Category</div>
                    <div class="dc-value"><?php echo e($products->category); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Unit Measurement</div>
                    <div class="dc-value"><?php echo e($products->unit); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Quantity in Stock</div>
                    <div class="dc-value"><?php echo e($products->quantity); ?> <?php echo e($products->unit); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Wholesale Price</div>
                    <div class="dc-value price">Tsh <?php echo e(number_format($products->wholesale)); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Cost Price</div>
                    <div class="dc-value price">
                        <?php echo e($products->bPrice == null ? 'Not Set' : 'Tsh ' . number_format($products->bPrice)); ?>

                    </div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Selling Price</div>
                    <div class="dc-value price">
                        <?php echo e($products->sPrice == null ? 'Not Set' : 'Tsh ' . number_format($products->sPrice)); ?>

                    </div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Supplier</div>
                    <div class="dc-value"><?php echo e($products->supplier ?? '—'); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Expiry Date</div>
                    <div class="dc-value"><?php echo e($products->expire ?? 'Not specified'); ?></div>
                </div>
                <div class="detail-cell">
                    <div class="dc-label">Discount</div>
                    <div class="dc-value"><?php echo e($products->discount ?? '0'); ?>%</div>
                </div>
            </div>

            
            <div class="section-title">Description</div>
            <div class="desc-card">
                <p class="desc-text">
                    <?php echo e($products->description ?? 'No description available for this product.'); ?>

                </p>
            </div>

        </div>
    </main>
</div>


<div class="modal fade" id="editProduct" tabindex="-1" aria-labelledby="editProductLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editProductLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Product Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="updateProducts" method="post" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id" value="<?php echo e($products->product_id); ?>">

                    
                    <div class="form-section-label">
                        <i class="bi bi-image"></i> Product Image
                    </div>
                    <div class="img-preview-block">
                        <div class="img-preview-thumb">
                            <img src="<?php echo e(asset('/public/images/' . $products->img)); ?>" alt="Current Image">
                        </div>
                        <div style="flex:1;">
                            <label class="form-label mb-1">Replace Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <div style="font-size:.66rem; color:var(--slate-400); margin-top:3px;">
                                Current image will be replaced on upload.
                            </div>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    
                    <div class="form-section-label">
                        <i class="bi bi-info-circle"></i> Basic Info
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name01" value="<?php echo e($products->name01); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Product Id (Do not edit)</label>
                            <input type="text" class="form-control" name="product_id2" value="<?php echo e($products->product_id); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Brand / Manufacturer</label>
                            <input type="text" class="form-control" name="name02" value="<?php echo e($products->name02); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select" required>
                                <option value="<?php echo e($products->category); ?>" selected><?php echo e($products->category); ?></option>
                                <option value="Foods">Foods</option>
                                <option value="Drinks">Drinks</option>
                                <option value="Furniture">Furniture</option>
                                <option value="devices">Electronic Devices</option>
                                <option value="Farming">Farming</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit Measurement</label>
                            <select name="unit" class="form-select" required>
                                <option value="<?php echo e($products->unit); ?>" selected><?php echo e($products->unit); ?></option>
                                <option value="carton">Carton</option>
                                <option value="pieces">Pieces</option>
                                <option value="Kg">Kilogram (Kg)</option>
                                <option value="liter">Liter</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" name="quantity" value="<?php echo e($products->quantity); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Discount (%)</label>
                            <input type="number" class="form-control" name="discount" value="<?php echo e($products->discount); ?>" required>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    
                    <div class="form-section-label">
                        <i class="bi bi-currency-dollar"></i> Pricing (Tsh.)
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Cost Price</label>
                            <div class="price-input-wrap">
                                <span class="currency-prefix">Tsh</span>
                                <input type="number" step="0.01" class="form-control" name="bPrice" value="<?php echo e($products->bPrice); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Selling Price</label>
                            <div class="price-input-wrap">
                                <span class="currency-prefix">Tsh</span>
                                <input type="number" step="0.01" class="form-control" name="sPrice" value="<?php echo e($products->sPrice); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Wholesale Price</label>
                            <div class="price-input-wrap">
                                <span class="currency-prefix">Tsh</span>
                                <input type="number" step="0.01" class="form-control" name="wholesale" value="<?php echo e($products->wholesale); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    
                    <div class="form-section-label">
                        <i class="bi bi-three-dots"></i> Other Details
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Expiry Date</label>
                            <input type="month" class="form-control" name="expiry" value="<?php echo e($products->expire); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <input type="text" class="form-control" name="supplier" value="<?php echo e($products->supplier ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo e($products->description); ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn-save">
                        <i class="bi bi-check2-circle"></i> Save Changes
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('#editProduct form');
        if (form) {
            form.addEventListener('submit', function (e) {
                const sPrice = parseFloat(document.querySelector('[name="sPrice"]').value);
                const bPrice = parseFloat(document.querySelector('[name="bPrice"]').value);
                if (bPrice && sPrice < bPrice) {
                    e.preventDefault();
                    alert('Selling price cannot be lower than cost price!');
                }
            });
        }
    });
</script>
<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>
</html><?php /**PATH C:\Users\HomePC\Music\leruma pos\resources\views/viewProduct.blade.php ENDPATH**/ ?>