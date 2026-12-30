

<?php $__env->startSection('title', 'E Paper | Prakash Prabhaw News'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/Epaper/Epaper.css')); ?>" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $editions = [
        ['2026-10-31', '31', 'आज का अंक', '1585829365295-ab7cd400c167'],
        ['2026-10-30', '30', 'मुख्य संस्करण', '1504711434969-e33886168f5c'],
        ['2026-10-29', '29', 'मुख्य संस्करण', '1495020689067-958852a7765e'],
        ['2026-10-28', '28', 'मुख्य संस्करण', '1476242906366-d8eb64c2f661'],
        ['2026-10-27', '27', 'मुख्य संस्करण', '1478760329108-5c3ed9d495a0'],
        ['2026-10-26', '26', 'मुख्य संस्करण', '1503694978374-8a2fa686963a'],
    ];
?>

    <section class="page-banner">
        <img class="banner-img" src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80" alt="Prakash Prabhaw News E-Paper" />
        <div class="container">
            <div class="banner-copy">
                <nav class="page-crumb" aria-label="Breadcrumb">
                    <ul>
                        <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
                        <li class="crumb-separator" aria-hidden="true">/</li>
                        <li><a href="<?php echo e(url('Epaper')); ?>" class="active" aria-current="page">E-Paper</a></li>
                    </ul>
                </nav>
                <h1>E-Paper</h1>
                <p>Read today's newspaper and explore previous editions of Prakash Prabhaw News.</p>
            </div>
        </div>
    </section>

    <section class="epaper-strip">
        <div class="container">
            <form class="form strip-form" action="<?php echo e(url('Epaper')); ?>" method="get" novalidate>
                <div class="strip-wrap">
                    <div class="filter-chips">
                        <a href="<?php echo e(url('Epaper')); ?>" class="chip active">सभी</a>
                        <a href="<?php echo e(url('Epaper')); ?>?range=1" class="chip">आज</a>
                        <a href="<?php echo e(url('Epaper')); ?>?range=3" class="chip">पिछले 3 दिन</a>
                        <a href="<?php echo e(url('Epaper')); ?>?range=7" class="chip">पिछले 7 दिन</a>
                    </div>
                    <div class="strip-fields">
                        <div class="form-group has-icon calender-icon">
                            <input type="date" name="from" id="fromDate" required />
                            <label for="fromDate">From Date</label>
                        </div>
                        <div class="form-group has-icon calender-icon">
                            <input type="date" name="to" id="toDate" required />
                            <label for="toDate">To Date</label>
                        </div>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="ep-btn solid">Apply</button>
                        <a href="<?php echo e(url('Epaper')); ?>" class="ep-btn line">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="epaper-secB">
        <div class="container">
            <div class="heading"><h3>आज का <span>ई-पेपर</span></h3></div>
            <div class="today-card">
                <div class="today-media">
                    <span class="today-label"><i class="fa-solid fa-newspaper" aria-hidden="true"></i> TODAY'S EDITION</span>
                    <a href="<?php echo e(url('epaper-view')); ?>" class="today-cover" aria-label="आज का ई-पेपर पढ़ें">
                        <img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=800&h=1067&q=80" alt="Prakash Prabhaw News आज का अंक" loading="lazy" />
                    </a>
                </div>
                <div class="today-text">
                    <span class="kicker">TODAY'S EDITION</span>
                    <h2>Prakash Prabhaw News – आज का अंक</h2>
                    <ul class="today-meta">
                        <li><i class="fa-regular fa-calendar-days" aria-hidden="true"></i> 31 अक्टूबर 2026</li>
                        <li><i class="fa-regular fa-newspaper" aria-hidden="true"></i> हिंदी समाचार पत्र</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> आज का संस्करण</li>
                    </ul>
                    <p>देश और दुनिया की ताज़ा खबरें, राजनीति, मनोरंजन, खेल और स्थानीय समाचार अब पढ़ें एक ही जगह। Prakash Prabhaw News का आज का डिजिटल संस्करण पढ़ें।</p>
                    <div class="today-actions">
                        <a href="<?php echo e(url('epaper-view')); ?>" class="ep-btn solid"><i class="fa-solid fa-book-open" aria-hidden="true"></i> पढ़ें पूरा ई-पेपर</a>
                        <a href="<?php echo e(asset('downloads/epaper-31-10-2026.pdf')); ?>" class="ep-btn line" download><i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> डाउनलोड PDF</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="epaper-secC">
        <div class="container">
            <div class="heading">
                <h3>पिछले <span>ई-पेपर</span></h3>
                <p>अपने पसंदीदा पुराने संस्करण पढ़ें और पिछले दिनों की प्रमुख खबरों से जुड़े रहें।</p>
            </div>
            <p class="edition-count">कुल <strong><?php echo e(count($editions)); ?></strong> संस्करण मिले</p>
            <div class="edition-grid">
                <?php $__currentLoopData = $editions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$date, $day, $name, $image]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="edition-card">
                        <a href="<?php echo e(url('epaper-view')); ?>?date=<?php echo e($date); ?>" class="edition-img" aria-label="<?php echo e($day); ?> अक्टूबर 2026 का ई-पेपर">
                            <img src="https://images.unsplash.com/photo-<?php echo e($image); ?>?auto=format&fit=crop&w=600&h=800&q=80" alt="Prakash Prabhaw News <?php echo e($day); ?> अक्टूबर 2026" loading="lazy" />
                        </a>
                        <div class="edition-body">
                            <span class="edition-date"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i><?php echo e($day); ?> अक्टूबर 2026</span>
                            <h4>Prakash Prabhaw News – <?php echo e($name); ?></h4>
                            <a href="<?php echo e(url('epaper-view')); ?>?date=<?php echo e($date); ?>" class="edition-link">Read E-Paper</a>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="edition-more">
                <a href="<?php echo e(url('epaper-archive')); ?>" class="ep-btn solid">View All Editions <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/Epaper.blade.php ENDPATH**/ ?>