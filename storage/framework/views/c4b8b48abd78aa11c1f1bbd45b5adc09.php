<!doctype html>
<html lang="hi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <base href="<?php echo e(asset('/')); ?>" />
    <title><?php echo $__env->yieldContent('title', 'Prakash Prabhaw News'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@200;300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/font/font.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/header/header.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/footer/footer.css')); ?>" />
    <?php echo $__env->yieldPushContent('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/animate.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/fancybox.css')); ?>" />
</head>

<body>

    <header>
        <!-- ऊपर की लाल पट्टी -->
        <div class="top-bar">
            <div class="container">
                <div class="promo">
                    <ul>
                        <li><a href="<?php echo e(route('Epaper')); ?>">ई-पेपर</a></li>
                        <li><a href="<?php echo e(route('become-repoter')); ?>">रिपोर्टर बनें</a></li>
                    </ul>
                </div>
                <div class="top-right">
                    <time datetime="2026-10-31">शनिवार, 31 अक्टूबर 2026</time>
                    <div class="social">
                        <a href="#" aria-label="फेसबुक">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor"
                                    d="M13.5 21v-8h2.7l.4-3.2h-3.1V7.8c0-.9.3-1.5 1.6-1.5h1.7V3.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2.3H7.5V13h2.8v8z" />
                            </svg>
                        </a>
                        <a href="#" aria-label="एक्स">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor"
                                    d="M17.8 3h3l-6.6 7.5L22 21h-6.1l-4.8-6.3L5.6 21h-3l7.1-8.1L2.2 3h6.2l4.3 5.7zm-1 16.2h1.7L7.3 4.7H5.5z" />
                            </svg>
                        </a>
                        <a href="#" aria-label="यूट्यूब">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor"
                                    d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- नीली पट्टी -->
        <div class="masthead">
            <div class="container">
                <button type="button" class="menu-btn" data-model=".ham-pop" aria-label="मेन्यू खोलें">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.6"
                        stroke-linecap="round">
                        <path d="M3 6h18M3 12h18M3 18h18" />
                    </svg>
                </button>

                <div class="logo">
                    <a href="<?php echo e(route('index')); ?>" aria-label="PPN NEWS - Prakash Prabhaw News">
                        <img src="assets/images/logo.gif" alt="" />
                    </a>
                </div>

                <nav class="nav-main" aria-label="मुख्य मेन्यू">
                    <ul class="nav-list">
                        <li><a href="<?php echo e(route('index')); ?>" class="active">होम</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">देश</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">विदेश</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">राजनीति</a></li>
                        <li class="has-sub">
                            <a href="<?php echo e(route('news-listing')); ?>">राज्य
                                <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor"
                                    stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 9l7 7 7-7" />
                                </svg>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?php echo e(route('news-listing')); ?>">उत्तर प्रदेश</a></li>
                                <li><a href="<?php echo e(route('news-listing')); ?>">मध्यप्रदेश</a></li>
                                <li><a href="<?php echo e(route('news-listing')); ?>">उत्तराखंड</a></li>
                            </ul>
                        </li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">मनोरंजन</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">खेल</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">क्राइम</a></li>
                        <li><a href="<?php echo e(route('categories')); ?>">सभी श्रेणियाँ</a></li>
                    </ul>
                </nav>

                <div class="actions">
                    <a href="<?php echo e(route('news-video-listing')); ?>" class="btn btn-outline-white">Live PPN</a>
                    <button type="button" class="btn btn-white" data-model=".login-pop">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4 20a8 8 0 0 1 16 0" />
                        </svg>
                        Login
                    </button>
                    <button type="button" class="search-btn" data-search-open aria-label="खबर खोजें">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                            stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M20 20l-3.5-3.5" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- महत्वपूर्ण खबर (marquee) -->
        <div class="marquee">
            <div class="container">
                <div class="marquee-wrap">
                    <div class="marquee-label">
                        <span class="marquee-dot"></span>
                        <span class="marquee-text">महत्वपूर्ण खबर</span>
                    </div>
                    <div class="marquee-box">
                        <div class="marquee-track">
                            <ul class="marquee-list">
                                <li>
                                    <a href="<?php echo e(route('news-detail')); ?>">उपमुख्यमंत्री ब्रजेश पाठक के विरुद्ध कथित आपत्तिजनक
                                        टिप्पणियों पर क्षेत्रवासियों ने जताई आपत्ति</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('news-detail')); ?>">शहर में आज से नई यातायात व्यवस्था लागू, प्रशासन ने जारी
                                        किए निर्देश</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('news-detail')); ?>">प्रदेश में अगले तीन दिन मौसम बदलने की संभावना, विभाग ने
                                        जारी की चेतावनी</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('news-detail')); ?>">किसानों के लिए नई योजना की घोषणा, ऑनलाइन आवेदन शुरू</a>
                                </li>
                            </ul>
                            <ul class="marquee-list" aria-hidden="true">
                                <li>
                                    <a href="<?php echo e(route('news-detail')); ?>" tabindex="-1">उपमुख्यमंत्री ब्रजेश पाठक के विरुद्ध कथित
                                        आपत्तिजनक
                                        टिप्पणियों पर क्षेत्रवासियों ने जताई आपत्ति</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('news-detail')); ?>" tabindex="-1">शहर में आज से नई यातायात व्यवस्था लागू,
                                        प्रशासन ने जारी
                                        किए निर्देश</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('news-detail')); ?>" tabindex="-1">प्रदेश में अगले तीन दिन मौसम बदलने की
                                        संभावना, विभाग ने
                                        जारी की चेतावनी</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('news-detail')); ?>" tabindex="-1">किसानों के लिए नई योजना की घोषणा, ऑनलाइन
                                        आवेदन शुरू</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search popup -->
        <div class="search-pop" aria-hidden="true">
            <div class="search-box" role="dialog" aria-label="खबर खोजें">
                <div class="search-form">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M20 20l-3.5-3.5" />
                    </svg>
                    <input type="search" class="search-input" placeholder="खबर खोजें" aria-label="खबर खोजें"
                        autocomplete="off" />
                    <button type="button" class="search-close" data-search-close aria-label="बंद करें">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>

                <div class="search-results" data-state="idle">
                    <p class="search-hint">खबर खोजने के लिए टाइप करें</p>
                    <span class="search-label">आपके लिए सुझाव</span>

                    <ul class="search-list">
                        <li class="search-item">
                            <a href="<?php echo e(route('news-detail')); ?>">
                                <span class="thumb"><img
                                        src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=300&q=80"
                                        alt="" loading="lazy" /></span>
                                <span class="text">
                                    <span class="cat">लखनऊ</span>
                                    <h4 class="title">
                                        लखनऊ में प्रशासन ने यातायात व्यवस्था को लेकर जारी किए नए
                                        निर्देश
                                    </h4>
                                    <span class="meta">
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M16 3v4M8 3v4M3 11h18" />
                                            </svg>
                                            <time datetime="2026-10-31">31 अक्टूबर 2026</time>
                                        </span>
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z" />
                                                <circle cx="12" cy="10" r="2.5" />
                                            </svg>
                                            <span>लखनऊ</span>
                                        </span>
                                    </span>
                                </span>
                                <svg class="go" viewBox="0 0 24 24" width="18" height="18" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </li>

                        <li class="search-item">
                            <a href="<?php echo e(route('news-detail')); ?>">
                                <span class="thumb"><img
                                        src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=300&q=80"
                                        alt="" loading="lazy" /></span>
                                <span class="text">
                                    <span class="cat">राजनीति</span>
                                    <h4 class="title">
                                        लखनऊ में नगर विकास को लेकर अहम बैठक, कई योजनाओं पर चर्चा
                                    </h4>
                                    <span class="meta">
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M16 3v4M8 3v4M3 11h18" />
                                            </svg>
                                            <time datetime="2026-10-31">31 अक्टूबर 2026</time>
                                        </span>
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z" />
                                                <circle cx="12" cy="10" r="2.5" />
                                            </svg>
                                            <span>लखनऊ</span>
                                        </span>
                                    </span>
                                </span>
                                <svg class="go" viewBox="0 0 24 24" width="18" height="18" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </li>

                        <li class="search-item">
                            <a href="<?php echo e(route('news-detail')); ?>">
                                <span class="thumb"><img
                                        src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=300&q=80"
                                        alt="" loading="lazy" /></span>
                                <span class="text">
                                    <span class="cat">टेक्नोलॉजी</span>
                                    <h4 class="title">
                                        लखनऊ में बढ़ेंगी डिजिटल सुविधाएं, कई इलाकों में नई तकनीकी
                                        सेवाएं
                                    </h4>
                                    <span class="meta">
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M16 3v4M8 3v4M3 11h18" />
                                            </svg>
                                            <time datetime="2026-10-31">31 अक्टूबर 2026</time>
                                        </span>
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z" />
                                                <circle cx="12" cy="10" r="2.5" />
                                            </svg>
                                            <span>लखनऊ</span>
                                        </span>
                                    </span>
                                </span>
                                <svg class="go" viewBox="0 0 24 24" width="18" height="18" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </li>

                        <li class="search-item">
                            <a href="<?php echo e(route('news-detail')); ?>">
                                <span class="thumb"><img
                                        src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=300&q=80"
                                        alt="" loading="lazy" /></span>
                                <span class="text">
                                    <span class="cat">बिजनेस</span>
                                    <h4 class="title">
                                        कारोबार और स्टार्टअप को बढ़ावा देने की तैयारी, युवाओं को
                                        मिलेंगे नए अवसर
                                    </h4>
                                    <span class="meta">
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M16 3v4M8 3v4M3 11h18" />
                                            </svg>
                                            <time datetime="2026-10-31">31 अक्टूबर 2026</time>
                                        </span>
                                    </span>
                                </span>
                                <svg class="go" viewBox="0 0 24 24" width="18" height="18" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </li>

                        <li class="search-item">
                            <a href="<?php echo e(route('news-detail')); ?>">
                                <span class="thumb"><img
                                        src="https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=300&q=80"
                                        alt="" loading="lazy" /></span>
                                <span class="text">
                                    <span class="cat">देश</span>
                                    <h4 class="title">
                                        देश में विकास की नई योजनाओं पर सरकार का जोर, कई राज्यों को
                                        मिले अहम प्रोजेक्ट
                                    </h4>
                                    <span class="meta">
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M16 3v4M8 3v4M3 11h18" />
                                            </svg>
                                            <time datetime="2026-10-31">31 अक्टूबर 2026</time>
                                        </span>
                                    </span>
                                </span>
                                <svg class="go" viewBox="0 0 24 24" width="18" height="18" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </li>

                        <li class="search-item">
                            <a href="<?php echo e(route('news-detail')); ?>">
                                <span class="thumb"><img
                                        src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=300&q=80"
                                        alt="" loading="lazy" /></span>
                                <span class="text">
                                    <span class="cat">मनोरंजन</span>
                                    <h4 class="title">
                                        सिनेमाघरों में लौटी रौनक, नई रिलीज फिल्मों ने बटोरी
                                        दर्शकों की भीड़
                                    </h4>
                                    <span class="meta">
                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M16 3v4M8 3v4M3 11h18" />
                                            </svg>
                                            <time datetime="2026-10-31">31 अक्टूबर 2026</time>
                                        </span>
                                    </span>
                                </span>
                                <svg class="go" viewBox="0 0 24 24" width="18" height="18" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer>
        <div class="container">
            <div class="ft-head">
                <a href="<?php echo e(route('index')); ?>" class="ft-logo" aria-label="प्रकाश प्रभाव न्यूज़">
                    <img src="assets/images/logo.gif" alt="प्रकाश प्रभाव न्यूज़" />
                </a>
                <nav class="ft-nav" aria-label="मुख्य मेन्यू">
                    <ul>
                        <li><a href="<?php echo e(route('index')); ?>">फ्रंट पेज</a></li>
                        <li><a href="<?php echo e(route('categories')); ?>">ताज़ा खबर</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">क्राइम</a></li>
                        <li><a href="<?php echo e(route('news-video-listing')); ?>">वीडियो</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">राज्य</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">विदेश</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">खेल</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">राजनीति</a></li>
                        <li><a href="<?php echo e(route('news-listing')); ?>">चुनाव</a></li>
                        <li><a href="<?php echo e(route('categories')); ?>">सभी श्रेणियाँ</a></li>
                    </ul>
                </nav>
            </div>

            <div class="ft-grid">
                <div class="ft-col ft-about">
                    <h5>हमारे बारे में</h5>
                    <p>
                        सच के साथ, हर खबर आप तक। देश, प्रदेश और दुनिया की हर बड़ी खबर सबसे
                        पहले।
                    </p>

                    <ul class="ft-contact">
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11m0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5">
                                </path>
                            </svg>
                            <span>प्रकाश प्रभाव न्यूज़, लखनऊ, उत्तर प्रदेश</span>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2">
                                </path>
                            </svg>
                            <a href="tel:+910000000000">+91 00000 00000</a>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" d="M3 6h18v12H3zm0 0l9 7 9-7"></path>
                            </svg>
                            <a href="mailto:news@prakashprabhaw.com">news@prakashprabhaw.com</a>
                        </li>
                    </ul>

                    <ul class="ft-social">
                        <li>
                            <a href="#" aria-label="Facebook">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="currentColor"
                                        d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.6c0-.9.3-1.6 1.6-1.6h1.7V4.1c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2.4H7.5v3.2h2.8V22z">
                                    </path>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" aria-label="Instagram">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                                    <path d="M0 0h16v16H0z" fill="none" />
                                    <path fill="currentColor"
                                        d="M8 0C5.829 0 5.556.01 4.703.048C3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7C.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297c.04.852.174 1.433.372 1.942c.205.526.478.972.923 1.417c.444.445.89.719 1.416.923c.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417c.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046c.78.035 1.204.166 1.486.275c.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485c.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598c-.28.11-.704.24-1.485.276c-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598a2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485c-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486c.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276c.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92a.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217a4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334a2.667 2.667 0 0 1 0-5.334" />
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" aria-label="X (Twitter)">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="currentColor"
                                        d="M18.9 2H22l-7.2 8.2L23.3 22h-6.6l-5.2-6.8L5.6 22H2.5l7.7-8.8L1.9 2h6.8l4.7 6.2zm-1.2 18h1.7L7.4 3.9H5.6z">
                                    </path>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" aria-label="YouTube">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="currentColor"
                                        d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8M10 15V9l5.2 3z">
                                    </path>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>

                <nav class="ft-col ft-company" aria-label="जरूरी लिंक">
                    <h5>जरूरी लिंक</h5>
                    <ul>
                        <li><a href="<?php echo e(route('about')); ?>">About Us</a></li>
                        <li><a href="<?php echo e(route('become-repoter')); ?>">Become a Reporter</a></li>
                        <li><a href="<?php echo e(route('contact')); ?>">Contact Us</a></li>
                        <li><a href="<?php echo e(route('about')); ?>">Our Team</a></li>
                        <li><a href="<?php echo e(route('Epaper')); ?>">E-Paper</a></li>
                        <li><a href="<?php echo e(route('blogs')); ?>">Blogs</a></li>
                        <li><a href="<?php echo e(route('news-video-listing')); ?>">Live TV</a></li>
                    </ul>
                </nav>

                <div class="ft-col ft-latest">
                    <h5>ताज़ा खबरें</h5>
                    <ul>
                        <li>
                            <a href="<?php echo e(route('news-detail')); ?>" class="thumb">
                                <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=240&h=180&q=80"
                                    alt="देश-दुनिया की बड़ी खबरें" loading="lazy" />
                            </a>
                            <div class="info">
                                <a href="<?php echo e(route('news-detail')); ?>" class="title">देश-दुनिया की बड़ी खबरों पर दिनभर की हर
                                    महत्वपूर्ण अपडेट</a>
                                <div class="meta">
                                    <span class="cat">देश</span><span class="date">31 अक्टूबर, 2026</span>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="<?php echo e(route('news-detail')); ?>" class="thumb">
                                <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=240&h=180&q=80"
                                    alt="साइबर ठगी से बचाव" loading="lazy" />
                            </a>
                            <div class="info">
                                <a href="<?php echo e(route('news-detail')); ?>" class="title">साइबर ठगी से बचने के लिए पुलिस ने जारी की जरूरी
                                    एडवाइजरी</a>
                                <div class="meta">
                                    <span class="cat">क्राइम</span><span class="date">31 अक्टूबर, 2026</span>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="<?php echo e(route('news-detail')); ?>" class="thumb">
                                <img src="https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=240&h=180&q=80"
                                    alt="मौसम और बारिश का अलर्ट" loading="lazy" />
                            </a>
                            <div class="info">
                                <a href="<?php echo e(route('news-detail')); ?>" class="title">कई राज्यों में मौसम बदलने के आसार, बारिश को
                                    लेकर अलर्ट</a>
                                <div class="meta">
                                    <span class="cat">राज्य</span><span class="date">30 अक्टूबर, 2026</span>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="ft-col ft-sub">
                    <h5>न्यूज़लेटर</h5>
                    <form class="ft-form" action="#" method="post">
                        <input type="email" name="email" placeholder="ईमेल पता" aria-label="ईमेल पता" required />
                        <button type="submit">
                            मुझे जोड़ें
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <label class="ft-check">
                            <input type="checkbox" required />
                            <span>मैंने <a href="<?php echo e(route('privacy-policy')); ?>">प्राइवेसी पॉलिसी</a> पढ़
                                ली है और स्वीकार करता/करती हूँ।</span>
                        </label>
                    </form>
                </div>
            </div>

            <div class="ft-bottom">
                <p>Copyright © 2026 Prakash Prabhaw News. - All Right Reserved</p>
                <ul>
                    <li><a href="terms-of-use.html">Terms of Use</a></li>
                    <li><a href="<?php echo e(route('privacy-policy')); ?>">Privacy Policy</a></li>
                    <li><a href="cookie-policy.html">Cookie Policy</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <nav class="m-nav" aria-label="मोबाइल नेविगेशन">
        <ul>
            <li class="active">
                <a href="<?php echo e(route('index')); ?>" aria-current="page">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 11l9-8 9 8" />
                        <path d="M5 10v10h14V10" />
                        <path d="M10 20v-6h4v6" />
                    </svg>
                    <span>होम</span>
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('categories')); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                    <span>ताज़ा खबर</span>
                </a>
            </li>
            <li class="m-live">
                <a href="<?php echo e(route('news-video-listing')); ?>" aria-label="Live PPN">
                    <span class="live-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="2.5" fill="currentColor" />
                            <path
                                d="M7.8 7.8a6 6 0 0 0 0 8.4M16.2 7.8a6 6 0 0 1 0 8.4M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14" />
                        </svg>
                    </span>
                    <span class="label">Live</span>
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('news-video-listing')); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="3" />
                        <path d="M10 9.5v5l4.5-2.5z" fill="currentColor" />
                    </svg>
                    <span>वीडियो</span>
                </a>
            </li>
            <li>
                <button type="button" data-model=".ham-pop" aria-label="मेन्यू खोलें">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h10" />
                    </svg>
                    <span>मेन्यू</span>
                </button>
            </li>
        </ul>
    </nav>

    <div class="overlay"></div>

    <div class="model ham-pop">
        <div class="model-body">
            <div class="ham-top">
                <a href="<?php echo e(route('index')); ?>" class="ham-logo" aria-label="PPN NEWS - Prakash Prabhaw News">
                    <img src="assets/images/logo.gif" alt="PPN NEWS" />
                </a>
                <button type="button" class="btn btn-primary close" aria-label="मेन्यू बंद करें">
                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>
            </div>

            <time class="ham-date" datetime="2026-10-08">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path d="M16 3v4M8 3v4M3 11h18" />
                </svg>
                गुरुवार, 08 अक्टूबर 2026
            </time>

            <div class="mid-list">
                <ul class="nav-list">
                    <li><a href="<?php echo e(route('index')); ?>" class="active">होम</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">देश</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">विदेश</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">राजनीति</a></li>
                    <li class="hasDropdown">
                        <div class="plu-ico"></div>
                        <a href="javascript:void(0);">राज्य</a>
                        <div class="dropdown-menu-ham">
                            <ul>
                                <li><a href="<?php echo e(route('news-listing')); ?>">उत्तर प्रदेश</a></li>
                                <li><a href="<?php echo e(route('news-listing')); ?>">मध्यप्रदेश</a></li>
                                <li><a href="<?php echo e(route('news-listing')); ?>">उत्तराखंड</a></li>
                            </ul>
                        </div>
                    </li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">मनोरंजन</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">खेल</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">क्राइम</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">हेल्थ</a></li>
                    <li><a href="<?php echo e(route('blogs')); ?>">साहित्य/लेख</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">टेक्नोलॉजी</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">एक्सीडेंट</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">खबरें हटके</a></li>
                    <li><a href="<?php echo e(route('categories')); ?>">ताज़ा खबर</a></li>
                    <li><a href="<?php echo e(route('news-listing')); ?>">चुनाव 2024</a></li>
                    <li><a href="<?php echo e(route('news-video-listing')); ?>">वीडियो</a></li>
                    <li><a href="<?php echo e(route('categories')); ?>">सभी श्रेणियाँ</a></li>
                </ul>
            </div>

            <div class="bottom-list">
                <div class="ham-actions">
                    <a href="javascript:void(0);" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                            <path d="M10 17l5-5-5-5" />
                            <path d="M15 12H3" />
                        </svg>
                        Sign In
                    </a>
                    <a href="<?php echo e(route('news-video-listing')); ?>" class="btn btn-outline-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="M7.8 7.8a6 6 0 0 0 0 8.4M16.2 7.8a6 6 0 0 1 0 8.4M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14" />
                        </svg>
                        Live PPN
                    </a>
                </div>

                <div class="ham-follow">
                    <span class="follow-text">फॉलो करें</span>
                    <div class="social-icons">
                        <a href="javascript:void(0);" title="Facebook" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor"
                                    d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z" />
                            </svg>
                        </a>
                        <a href="javascript:void(0);" title="X" aria-label="X">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor"
                                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                            </svg>
                        </a>
                        <a href="javascript:void(0);" title="Instagram" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor"
                                    d="M7.8 2h8.4A5.8 5.8 0 0 1 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8A5.8 5.8 0 0 1 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8A3.6 3.6 0 0 0 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6A3.6 3.6 0 0 0 16.4 4H7.6zm9.65 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6z" />
                            </svg>
                        </a>
                        <a href="javascript:void(0);" title="YouTube" aria-label="YouTube">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor"
                                    d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="model login-pop">
        <button class="close" type="button">
            <p>Close</p>
            <svg width="20" height="20" viewBox="0 0 26 26" fill="none">
                <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="black" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>

        <div class="model-body">
            <div class="pop-title">
                <h3>Welcome Back</h3>
                <p>
                    Login or create an account to read, comment and stay updated with
                    Prakash Prabhaw News.
                </p>
            </div>

            <!-- tabs: common tab JS -->
            <ul class="tab-nav">
                <li class="active" data-tab="pop-login">Login</li>
                <li data-tab="pop-register">Create Account</li>
            </ul>

            <div class="tab-nav-content">
                <!-- LOGIN -->
                <div class="tabs active" data-tab="pop-login">
                    <form class="form pop-form" action="#" method="post">
                        <div class="form-group">
                            <input type="email" id="popLoginEmail" name="email" placeholder=" " autocomplete="email"
                                required />
                            <label for="popLoginEmail">Email Address</label>
                        </div>

                        <div class="form-group">
                            <input type="password" id="popLoginPass" name="password" placeholder=" "
                                autocomplete="current-password" required />
                            <label for="popLoginPass">Password</label>
                        </div>

                        <div class="pop-options">
                            <label class="pop-check" for="popRemember">
                                <input type="checkbox" id="popRemember" name="remember" />
                                <span>Remember Me</span>
                            </label>
                            <a href="javascript:void(0);" class="pop-forgot">Forgot Password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary pop-submit">
                            Login
                        </button>
                    </form>
                </div>

                <!-- CREATE ACCOUNT -->
                <div class="tabs" data-tab="pop-register">
                    <form class="form pop-form" action="#" method="post">
                        <div class="form-group">
                            <input type="text" id="popRegName" name="name" placeholder=" " minlength="3"
                                autocomplete="name" required />
                            <label for="popRegName">Full Name</label>
                        </div>

                        <div class="form-group">
                            <input type="email" id="popRegEmail" name="email" placeholder=" " autocomplete="email"
                                required />
                            <label for="popRegEmail">Email Address</label>
                        </div>

                        <div class="form-group">
                            <input type="password" id="popRegPass" name="password" placeholder=" " minlength="8"
                                autocomplete="new-password" required />
                            <label for="popRegPass">Create Password</label>
                        </div>

                        <div class="form-group">
                            <input type="password" id="popRegConfirm" name="password_confirmation" placeholder=" "
                                minlength="8" autocomplete="new-password" required />
                            <label for="popRegConfirm">Confirm Password</label>
                        </div>

                        <button type="submit" class="btn btn-primary pop-submit">
                            Register Account
                        </button>

                        <p class="pop-note">
                            By continuing, you agree to our
                            <a href="terms-of-use.html">Terms &amp; Conditions</a>
                            and <a href="<?php echo e(route('privacy-policy')); ?>">Privacy Policy</a>.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-visible/1.2.0/jquery.visible.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.0/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="<?php echo e(asset('assets/js/animate.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/fancybox.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/function.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/layouts/app.blade.php ENDPATH**/ ?>