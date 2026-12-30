

<?php $__env->startSection('title', 'News Video Listing | Prakash Prabhaw News'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/video-listing/listing.css')); ?>" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <section class="vall-secA other-banner">
        <div class="container">
            <div class="cat-head">
                <div class="cat-info">
                    <span class="cat-kicker">वीडियो</span>
                    <h1>सभी वीडियो</h1>
                    <p>
                        देश और प्रदेश की राजनीति से जुड़े ताज़ा वीडियो, बयान, बैठकें और
                        विश्लेषण एक ही जगह।
                    </p>
                </div>
                <div class="cat-stat">
                    <strong>248</strong>
                    <span>कुल वीडियो</span>
                </div>
            </div>
        </div>
    </section>

    <section class="vall-secB">
        <form class="vall-bar form" action="" method="get">
            <div class="container">
                <div class="bar-inner">
                    <ul class="group-tabs" data-group-tabs>
                        <li>
                            <a href="javascript:void(0);" class="active" data-group="all">सभी</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" data-group="govt">सरकार</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" data-group="dev">विकास</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" data-group="stmt">बयान</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" data-group="analysis">विश्लेषण</a>
                        </li>
                    </ul>

                    <div class="bar-tools">
                        <div class="cat-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    d="M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-4-4"></path>
                            </svg>
                            <input type="search" name="q" placeholder="श्रेणी खोजें, जैसे खेल" aria-label="श्रेणी खोजें" />
                        </div>

                        <div class="filter-wrap" data-filter>
                            <button type="button" class="filter-btn" data-filter-btn aria-expanded="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        d="M4 6h16M7 12h10M10 18h4"></path>
                                </svg>
                                फ़िल्टर और क्रम
                                <!-- backend: sirf tab render karo jab filter laga ho -->
                                <span class="count" data-filter-count>2</span>
                            </button>

                            <div class="filter-pop">
                                <div class="pop-head">
                                    <strong>वीडियो छाँटें</strong>
                                    <button type="button" aria-label="बंद करें" data-filter-close>
                                        &times;
                                    </button>
                                </div>

                                <div class="f-field">
                                    <label class="f-title" for="f-sort">वीडियो का क्रम</label>
                                    <div class="form-group">
                                        <select name="sort" id="f-sort">
                                            <option value="latest" selected>
                                                ताज़ा वीडियो पहले
                                            </option>
                                            <option value="popular">सबसे ज्यादा देखे गए</option>
                                            <option value="oldest">पुराने वीडियो पहले</option>
                                            <option value="exclusive">
                                                एक्सक्लूसिव वीडियो पहले
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="f-field">
                                    <label class="f-title" for="f-duration">वीडियो की अवधि</label>
                                    <div class="form-group">
                                        <select name="duration" id="f-duration">
                                            <option value="" selected>कोई भी अवधि</option>
                                            <option value="short">3 मिनट से कम</option>
                                            <option value="medium">3 से 6 मिनट</option>
                                            <option value="long">6 मिनट से ज्यादा</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="f-field">
                                    <label class="f-title" for="f-period">समय अवधि</label>
                                    <div class="form-group">
                                        <select name="period" id="f-period">
                                            <option value="" selected>किसी भी समय</option>
                                            <option value="today">आज</option>
                                            <option value="yesterday">कल</option>
                                            <option value="week">पिछले 7 दिन</option>
                                            <option value="month">पिछले 30 दिन</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="f-field">
                                    <label class="f-title" for="f-region">वीडियो का क्षेत्र</label>
                                    <div class="form-group">
                                        <select name="region" id="f-region">
                                            <option value="" selected>सभी क्षेत्र</option>
                                            <option value="lucknow">लखनऊ</option>
                                            <option value="kanpur">कानपुर</option>
                                            <option value="varanasi">वाराणसी</option>
                                            <option value="prayagraj">प्रयागराज</option>
                                            <option value="up">उत्तर प्रदेश</option>
                                            <option value="national">राष्ट्रीय</option>
                                            <option value="international">अंतरराष्ट्रीय</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="pop-foot">
                                    <a href="?" class="btn btn-outline-primary">रीसेट करें</a>
                                    <button type="submit" class="btn btn-primary">
                                        वीडियो दिखाएँ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="container">
            <div class="quick-jump">
                <span class="qj-label">अभी चर्चा में</span>
                <ul class="qj-list">
                    <li><a href="javascript:void(0);">#विधानसभा</a></li>
                    <li><a href="javascript:void(0);">#बजट</a></li>
                    <li><a href="javascript:void(0);">#स्मार्ट सिटी</a></li>
                    <li><a href="javascript:void(0);">#रोजगार</a></li>
                    <li><a href="javascript:void(0);">#चुनाव 2027</a></li>
                </ul>
            </div>
        </div>

        <div class="container">
            <div class="result-head">
                <p class="result-count">
                    कुल <strong data-result-total>248</strong> वीडियो
                </p>

                <!-- backend: tabhi render karo jab koi filter laga ho -->
                <div class="active-filters" data-active-filters>
                    <span class="filter-tag">इस हफ्ते
                        <button type="button" aria-label="फ़िल्टर हटाएं" data-chip-remove>
                            &times;
                        </button>
                    </span>
                    <span class="filter-tag">लखनऊ
                        <button type="button" aria-label="फ़िल्टर हटाएं" data-chip-remove>
                            &times;
                        </button>
                    </span>
                    <button type="button" class="clear-all" data-chip-clear>
                        सभी हटाएं
                    </button>
                </div>
            </div>

            <div class="cat-groups" data-cat-list data-view="grid">
                <div class="cat-group" data-group="govt">
                    <div class="group-head">
                        <h2>सरकार</h2>
                    </div>
                    <div class="swiper-wrap">
                        <div class="swiper fourSlider cat-slider">
                            <div class="swiper-wrapper">
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/11/700/467" alt="सरकार की नई योजनाएं" width="700"
                                            height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">4:12</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">सरकार</span>
                                        <h3>
                                            <a href="news-video-detail.html">सरकार की नई योजनाओं को लेकर चर्चा, आम लोगों को
                                                राहत
                                                देने पर जोर</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/41/60/60" alt="लखनऊ डेस्क" />
                                            <span class="name">लखनऊ डेस्क</span>
                                            <span class="date">8 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/22/700/467" alt="बयान" width="700" height="467"
                                            loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">3:12</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">सरकार</span>
                                        <h3>
                                            <a href="news-video-detail.html">सरकार की नई योजनाओं पर अधिकारियों का बयान, आम
                                                लोगों
                                                को मिलेगा सीधा लाभ</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">8 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/31/700/467" alt="देश में विकास की नई योजनाएं"
                                            width="700" height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">5:10</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">सरकार</span>
                                        <h3>
                                            <a href="news-video-detail.html">देश में विकास की नई योजनाओं पर सरकार का जोर, कई
                                                राज्यों को मिले अहम प्रोजेक्ट</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/46/60/60" alt="भारत डेस्क" />
                                            <span class="name">भारत डेस्क</span>
                                            <span class="date">8 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/26/700/467" alt="बयान" width="700" height="467"
                                            loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">3:30</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">सरकार</span>
                                        <h3>
                                            <a href="news-video-detail.html">व्यापारियों की मांगों पर प्रशासन का जवाब,
                                                बाजारों
                                                में मिलेगी नई सुविधा</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">6 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="swiper-button">
                            <button type="button" class="btn-prev" aria-label="Previous slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M15 5l-7 7 7 7"></path>
                                </svg>
                            </button>
                            <button type="button" class="btn-next" aria-label="Next slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="cat-group" data-group="dev">
                    <div class="group-head">
                        <h2>विकास</h2>
                    </div>
                    <div class="swiper-wrap">
                        <div class="swiper fourSlider cat-slider">
                            <div class="swiper-wrapper">
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/12/700/467" alt="युवाओं और रोजगार की पहल"
                                            width="700" height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">3:48</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">विकास</span>
                                        <h3>
                                            <a href="news-video-detail.html">युवाओं और रोजगार को लेकर नई पहल, प्रशिक्षण के
                                                साथ
                                                अवसर देने की तैयारी</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/42/60/60" alt="सिटी डेस्क" />
                                            <span class="name">सिटी डेस्क</span>
                                            <span class="date">8 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/13/700/467" alt="विकास कार्यों की समीक्षा"
                                            width="700" height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">4:12</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">विकास</span>
                                        <h3>
                                            <a href="news-video-detail.html">विकास कार्यों की समीक्षा, अधिकारियों को समय पर
                                                काम
                                                पूरा करने के निर्देश</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">7 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/17/700/467" alt="नगर विकास बैठक" width="700"
                                            height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">7:15</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">विकास</span>
                                        <h3>
                                            <a href="news-video-detail.html"><span
                                                    class="story-exclusive">एक्सक्लूसिव</span>नगर
                                                विकास को लेकर अहम बैठक, कई योजनाओं पर अधिकारियों ने
                                                की चर्चा</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/40/60/60" alt="न्यूज़ डेस्क" />
                                            <span class="name">न्यूज़ डेस्क</span>
                                            <span class="date">5 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/34/700/467" alt="शहरों में विकास" width="700"
                                            height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">6:20</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">विकास</span>
                                        <h3>
                                            <a href="news-video-detail.html"><span
                                                    class="story-exclusive">एक्सक्लूसिव</span>प्रमुख शहरों में विकास कार्यों
                                                को मिली नई रफ्तार</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/46/60/60" alt="भारत डेस्क" />
                                            <span class="name">भारत डेस्क</span>
                                            <span class="date">7 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="swiper-button">
                            <button type="button" class="btn-prev" aria-label="Previous slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M15 5l-7 7 7 7"></path>
                                </svg>
                            </button>
                            <button type="button" class="btn-next" aria-label="Next slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gad" data-ad>
                    <div class="gad-bar">
                        <span class="gad-label">विज्ञापन</span>
                        <button type="button" class="gad-close" aria-label="विज्ञापन बंद करें" data-ad-close>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    d="M6 6l12 12M18 6L6 18"></path>
                            </svg>
                        </button>
                    </div>
                    <a href="javascript:void(0);" class="gad-link" rel="sponsored noopener">
                        <img src="assets/images/ads2.jpg" alt="Advertisement" loading="lazy" />
                    </a>
                </div>

                <div class="cat-group" data-group="stmt">
                    <div class="group-head">
                        <h2>बयान</h2>
                    </div>
                    <div class="swiper-wrap">
                        <div class="swiper fourSlider cat-slider">
                            <div class="swiper-wrapper">
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/24/700/467" alt="बयान" width="700" height="467"
                                            loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">2:45</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">बयान</span>
                                        <h3>
                                            <a href="news-video-detail.html">शहर की समस्याओं पर जनप्रतिनिधियों का बयान, जल्द
                                                समाधान का आश्वासन</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">7 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/25/700/467" alt="बयान" width="700" height="467"
                                            loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">4:02</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">बयान</span>
                                        <h3>
                                            <a href="news-video-detail.html">युवाओं के रोजगार पर बड़ा बयान, प्रशिक्षण
                                                कार्यक्रम
                                                की घोषणा</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">7 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/14/700/467" alt="जनप्रतिनिधियों की बैठक"
                                            width="700" height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">6:05</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">राजनीति</span>
                                        <h3>
                                            <a href="news-video-detail.html"><span
                                                    class="story-exclusive">एक्सक्लूसिव</span>जनप्रतिनिधियों और अधिकारियों
                                                की बैठक, शहर की प्रमुख
                                                समस्याओं पर मंथन</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/40/60/60" alt="न्यूज़ डेस्क" />
                                            <span class="name">न्यूज़ डेस्क</span>
                                            <span class="date">7 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/20/700/467" alt="जनप्रतिनिधियों की बैठक"
                                            width="700" height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">4:40</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">बयान</span>
                                        <h3>
                                            <a href="news-video-detail.html">जनप्रतिनिधियों ने उठाए शहर से जुड़े कई अहम
                                                मुद्दे,
                                                प्रशासन ने दिया भरोसा</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">7 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="swiper-button">
                            <button type="button" class="btn-prev" aria-label="Previous slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M15 5l-7 7 7 7"></path>
                                </svg>
                            </button>
                            <button type="button" class="btn-next" aria-label="Next slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="cat-group" data-group="analysis">
                    <div class="group-head">
                        <h2>विश्लेषण</h2>
                    </div>
                    <div class="swiper-wrap">
                        <div class="swiper fourSlider cat-slider">
                            <div class="swiper-wrapper">
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/27/700/467" alt="विश्लेषण" width="700"
                                            height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">9:20</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">विश्लेषण</span>
                                        <h3>
                                            <a href="news-video-detail.html">विश्लेषण: उत्तर प्रदेश की राजनीति में बदल रहे
                                                समीकरण, क्या कहते हैं जानकार</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">8 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/28/700/467" alt="विश्लेषण" width="700"
                                            height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">7:48</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">विश्लेषण</span>
                                        <h3>
                                            <a href="news-video-detail.html">विश्लेषण: स्मार्ट सिटी योजना से शहर को क्या
                                                मिला और
                                                कितना काम बाकी</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">7 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/29/700/467" alt="विश्लेषण" width="700"
                                            height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">6:10</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">विश्लेषण</span>
                                        <h3>
                                            <a href="news-video-detail.html">विश्लेषण: छोटे कारोबारियों के लिए नई पहल का असर
                                                कितना होगा</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/43/60/60" alt="PPN डेस्क" />
                                            <span class="name">PPN डेस्क</span>
                                            <span class="date">6 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="swiper-slide cat-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/15/700/467" alt="स्मार्ट सिटी सुविधाएं"
                                            width="700" height="467" loading="lazy" />
                                        <span class="play-btn"></span>
                                        <span class="duration">6:48</span>
                                    </a>
                                    <div class="card-body">
                                        <span class="story-cat">विश्लेषण</span>
                                        <h3>
                                            <a href="news-video-detail.html">स्मार्ट सिटी सुविधाओं का विस्तार, कई इलाकों में
                                                नई
                                                तकनीक का इस्तेमाल</a>
                                        </h3>
                                        <div class="author">
                                            <img src="https://picsum.photos/id/45/60/60" alt="टेक डेस्क" />
                                            <span class="name">टेक डेस्क</span>
                                            <span class="date">6 अक्टूबर, 2026</span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="swiper-button">
                            <button type="button" class="btn-prev" aria-label="Previous slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M15 5l-7 7 7 7"></path>
                                </svg>
                            </button>
                            <button type="button" class="btn-next" aria-label="Next slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- EMPTY STATE (JS: result 0 ho to hidden hat jata hai) -->
            <div class="empty-state" hidden>
                <h3>कोई वीडियो नहीं मिला</h3>
                <p>
                    इन फ़िल्टर के साथ कोई वीडियो उपलब्ध नहीं है। कुछ फ़िल्टर हटाकर
                    दोबारा देखें।
                </p>
                <a href="?" class="btn btn-primary">सभी फ़िल्टर हटाएं</a>
            </div>
        </div>
    </section>

    <section class="vall-secC">
        <div class="container">
            <div class="sec-head">
                <div class="heading">
                    <h3>ट्रेंडिंग <span>वीडियो</span></h3>
                </div>
                <ul class="tab-nav">
                    <li data-tab="1" class="active">सबसे ज्यादा देखे गए</li>
                    <li data-tab="2">हाल में जुड़े</li>
                    <li data-tab="3">खास बातचीत</li>
                </ul>
            </div>

            <div class="tab-nav-content">
                <div class="tabs active" data-tab="1">
                    <div class="swiper-wrap">
                        <div class="swiper gridSlider video-grid">
                            <div class="swiper-wrapper">
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/18/700/467" alt="राजनीति की बड़ी खबरें" />
                                        <span class="play-btn"></span><span class="duration">6:30</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">आज की बड़ी खबरें: देश और प्रदेश की राजनीति पर एक
                                            नजर</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">8 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/19/700/467" alt="विकास योजनाओं पर बैठक" />
                                        <span class="play-btn"></span><span class="duration">8:05</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">विकास योजनाओं को लेकर अहम बैठक, अधिकारियों ने तैयार
                                            की कार्ययोजना</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">8 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/20/700/467" alt="जनप्रतिनिधियों की बैठक" />
                                        <span class="play-btn"></span><span class="duration">4:40</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">जनप्रतिनिधियों ने उठाए शहर से जुड़े कई अहम मुद्दे,
                                            प्रशासन ने दिया भरोसा</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">7 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/21/700/467" alt="खास बातचीत" />
                                        <span class="play-btn"></span><span class="duration">10:15</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">खास बातचीत: शहर के विकास और आने वाली योजनाओं पर
                                            क्या
                                            बोले जनप्रतिनिधि</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">6 अक्टूबर 2026</span>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="swiper-button">
                            <button type="button" class="btn-prev" aria-label="Previous slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M15 5l-7 7 7 7"></path>
                                </svg>
                            </button>
                            <button type="button" class="btn-next" aria-label="Next slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="tabs" data-tab="2">
                    <div class="swiper-wrap">
                        <div class="swiper gridSlider video-grid">
                            <div class="swiper-wrapper">
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/22/700/467" alt="बयान" />
                                        <span class="play-btn"></span><span class="duration">3:12</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">सरकार की नई योजनाओं पर अधिकारियों का बयान, आम लोगों
                                            को मिलेगा सीधा लाभ</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">8 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/24/700/467" alt="बयान" />
                                        <span class="play-btn"></span><span class="duration">2:45</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">शहर की समस्याओं पर जनप्रतिनिधियों का बयान, जल्द
                                            समाधान का आश्वासन</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">7 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/25/700/467" alt="बयान" />
                                        <span class="play-btn"></span><span class="duration">4:02</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">युवाओं के रोजगार पर बड़ा बयान, प्रशिक्षण कार्यक्रम
                                            की
                                            घोषणा</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">7 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/26/700/467" alt="बयान" />
                                        <span class="play-btn"></span><span class="duration">3:30</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">व्यापारियों की मांगों पर प्रशासन का जवाब, बाजारों
                                            में
                                            मिलेगी नई सुविधा</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">6 अक्टूबर 2026</span>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="swiper-button">
                            <button type="button" class="btn-prev" aria-label="Previous slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M15 5l-7 7 7 7"></path>
                                </svg>
                            </button>
                            <button type="button" class="btn-next" aria-label="Next slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="tabs" data-tab="3">
                    <div class="swiper-wrap">
                        <div class="swiper gridSlider video-grid">
                            <div class="swiper-wrapper">
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/27/700/467" alt="विश्लेषण" />
                                        <span class="play-btn"></span><span class="duration">9:20</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">विश्लेषण: उत्तर प्रदेश की राजनीति में बदल रहे
                                            समीकरण,
                                            क्या कहते हैं जानकार</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">8 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/28/700/467" alt="विश्लेषण" />
                                        <span class="play-btn"></span><span class="duration">7:48</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">विश्लेषण: स्मार्ट सिटी योजना से शहर को क्या मिला और
                                            कितना काम बाकी</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">7 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/29/700/467" alt="विश्लेषण" />
                                        <span class="play-btn"></span><span class="duration">6:10</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">विश्लेषण: छोटे कारोबारियों के लिए नई पहल का असर
                                            कितना
                                            होगा</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">6 अक्टूबर 2026</span>
                                    </div>
                                </article>
                                <article class="swiper-slide video-card">
                                    <a href="news-video-detail.html" class="img" aria-label="वीडियो देखें">
                                        <img src="https://picsum.photos/id/30/700/467" alt="विश्लेषण" />
                                        <span class="play-btn"></span><span class="duration">5:55</span>
                                    </a>
                                    <h4>
                                        <a href="news-video-detail.html">विश्लेषण: युवाओं और रोजगार पर सरकार की नई रणनीति के
                                            मायने</a>
                                    </h4>
                                    <div class="meta">
                                        <span class="name">PPN डेस्क</span><span class="date">6 अक्टूबर 2026</span>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="swiper-button">
                            <button type="button" class="btn-prev" aria-label="Previous slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M15 5l-7 7 7 7"></path>
                                </svg>
                            </button>
                            <button type="button" class="btn-next" aria-label="Next slide">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var wrap = document.querySelector("[data-filter]");
            if (wrap) {
                var btn = wrap.querySelector("[data-filter-btn]");
                var setOpen = function (open) {
                    wrap.classList.toggle("open", open);
                    btn.setAttribute("aria-expanded", open ? "true" : "false");
                };
                btn.addEventListener("click", function () { setOpen(!wrap.classList.contains("open")); });
                wrap.querySelector("[data-filter-close]").addEventListener("click", function () { setOpen(false); });
                document.addEventListener("click", function (e) {
                    if (!document.contains(e.target)) return;
                    if (!e.target.closest("[data-filter]")) setOpen(false);
                });
                document.addEventListener("keydown", function (e) { if (e.key === "Escape") setOpen(false); });
            }

            var list = document.querySelector("[data-news-list]");
            var viewBtns = document.querySelectorAll("[data-view-btn]");
            viewBtns.forEach(function (b) {
                b.addEventListener("click", function () {
                    list.setAttribute("data-view", b.getAttribute("data-view-btn"));
                    viewBtns.forEach(function (x) {
                        var on = x === b;
                        x.classList.toggle("active", on);
                        x.setAttribute("aria-pressed", on ? "true" : "false");
                    });
                });
            });

            var box = document.querySelector("[data-active-filters]");
            var badge = document.querySelector("[data-filter-count]");
            if (box) {
                box.addEventListener("click", function (e) {
                    var rm = e.target.closest("[data-chip-remove]");
                    var all = e.target.closest("[data-chip-clear]");
                    if (!rm && !all) return;
                    if (rm) rm.closest(".filter-tag").remove();
                    if (all) box.querySelectorAll(".filter-tag").forEach(function (t) { t.remove(); });
                    var left = box.querySelectorAll(".filter-tag").length;
                    if (badge) badge.textContent = left || "";
                    if (!left) box.remove();
                });
            }
        })();
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/news-video-listing.blade.php ENDPATH**/ ?>