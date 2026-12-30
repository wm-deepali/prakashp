

<?php $__env->startSection('title', 'All News Listing | Prakash Prabhaw News'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/all-listing/all-listing.css')); ?>" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

      <section class="all-secA other-banner">
        <div class="container">
          <div class="cat-head">
            <div class="cat-info">
              <span class="cat-kicker">एक्सप्लोर</span>
              <h1>सभी श्रेणियाँ</h1>
              <p>
                राजनीति, प्रदेश, खेल, मनोरंजन, बिजनेस और टेक्नोलॉजी तक — अपनी
                पसंद की श्रेणी चुनें और सीधे उसकी ताज़ा खबरों तक पहुँचें।
              </p>
            </div>
            <div class="cat-stat">
              <strong>24</strong>
              <span>श्रेणियाँ</span>
            </div>
          </div>
        </div>
      </section>

      <section class="all-secB">
        <form class="all-bar form" action="" method="get">
          <div class="container">
            <div class="bar-inner">
              <ul class="group-tabs" data-group-tabs>
                <li>
                  <a href="javascript:void(0);" class="active" data-group="all"
                    >सभी</a
                  >
                </li>
                <li>
                  <a href="javascript:void(0);" data-group="news"
                    >देश और राजनीति</a
                  >
                </li>
                <li>
                  <a href="javascript:void(0);" data-group="state"
                    >प्रदेश और शहर</a
                  >
                </li>
                <li>
                  <a href="javascript:void(0);" data-group="fun"
                    >खेल और मनोरंजन</a
                  >
                </li>
                <li>
                  <a href="javascript:void(0);" data-group="life"
                    >बिजनेस और जीवनशैली</a
                  >
                </li>
              </ul>

              <div class="bar-tools">
                <div class="cat-search">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      d="M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-4-4"
                    ></path>
                  </svg>
                  <input
                    type="search"
                    name="q"
                    placeholder="श्रेणी खोजें, जैसे खेल"
                    aria-label="श्रेणी खोजें"
                  />
                </div>

                <div class="filter-wrap" data-filter>
                  <button
                    type="button"
                    class="filter-btn"
                    data-filter-btn
                    aria-expanded="false"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        d="M4 6h16M7 12h10M10 18h4"
                      ></path>
                    </svg>
                    फ़िल्टर और क्रम
                    <!-- backend: sirf tab render karo jab filter laga ho -->
                    <span class="count" data-filter-count>2</span>
                  </button>

                  <div class="filter-pop">
                    <div class="pop-head">
                      <strong>खबरें छाँटें</strong>
                      <button
                        type="button"
                        aria-label="बंद करें"
                        data-filter-close
                      >
                        &times;
                      </button>
                    </div>

                    <div class="f-field">
                      <label class="f-title" for="f-sort">क्रम</label>
                      <div class="form-group">
                        <select name="sort" id="f-sort">
                          <option value="popular" selected>
                            सबसे लोकप्रिय
                          </option>
                          <option value="latest">हाल में अपडेट</option>
                          <option value="count">सबसे ज्यादा खबरें</option>
                          <option value="az">अ से ज्ञ</option>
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
                      <label class="f-title" for="f-region"
                        >खबरों का क्षेत्र</label
                      >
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
                        खबरें दिखाएँ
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
              <li><a href="javascript:void(0);">#चुनाव 2027</a></li>
              <li><a href="javascript:void(0);">#यूपी बजट</a></li>
              <li><a href="javascript:void(0);">#भर्ती अपडेट</a></li>
              <li><a href="javascript:void(0);">#मौसम अलर्ट</a></li>
              <li><a href="javascript:void(0);">#क्रिकेट</a></li>
              <li><a href="javascript:void(0);">#शेयर बाज़ार</a></li>
            </ul>
          </div>
        </div>

        <div class="top-cats">
          <div class="container">
            <div class="sec-head">
              <div class="heading">
                <h3>प्रमुख <span>श्रेणियाँ</span></h3>
              </div>
              <a href="javascript:void(0);" class="view-all"
                >सबसे ज्यादा पढ़ी गई</a
              >
            </div>
            <div class="swiper-wrap">
              <div class="swiper fourSlider top-slider">
                <div class="swiper-wrapper">
                  <article class="swiper-slide top-card">
                    <a href="news-listing.html" class="img">
                      <img
                        src="https://picsum.photos/id/1011/600/760"
                        alt="राजनीति"
                        loading="lazy"
                      />
                      <span class="cover-copy"
                        ><small>248 खबरें</small><strong>राजनीति</strong></span
                      >
                    </a>
                  </article>
                  <article class="swiper-slide top-card">
                    <a href="news-listing.html" class="img">
                      <img
                        src="https://picsum.photos/id/1025/600/760"
                        alt="उत्तर प्रदेश"
                        loading="lazy"
                      />
                      <span class="cover-copy"
                        ><small>312 खबरें</small
                        ><strong>उत्तर प्रदेश</strong></span
                      >
                    </a>
                  </article>
                  <article class="swiper-slide top-card">
                    <a href="news-listing.html" class="img">
                      <img
                        src="https://picsum.photos/id/1043/600/760"
                        alt="क्राइम"
                        loading="lazy"
                      />
                      <span class="cover-copy"
                        ><small>187 खबरें</small><strong>क्राइम</strong></span
                      >
                    </a>
                  </article>
                  <article class="swiper-slide top-card">
                    <a href="news-listing.html" class="img">
                      <img
                        src="https://picsum.photos/id/1062/600/760"
                        alt="खेल"
                        loading="lazy"
                      />
                      <span class="cover-copy"
                        ><small>164 खबरें</small><strong>खेल</strong></span
                      >
                    </a>
                  </article>
                  <article class="swiper-slide top-card">
                    <a href="news-listing.html" class="img">
                      <img
                        src="https://picsum.photos/id/1074/600/760"
                        alt="मनोरंजन"
                        loading="lazy"
                      />
                      <span class="cover-copy"
                        ><small>142 खबरें</small><strong>मनोरंजन</strong></span
                      >
                    </a>
                  </article>
                  <article class="swiper-slide top-card">
                    <a href="news-listing.html" class="img">
                      <img
                        src="https://picsum.photos/id/1084/600/760"
                        alt="बिजनेस"
                        loading="lazy"
                      />
                      <span class="cover-copy"
                        ><small>128 खबरें</small><strong>बिजनेस</strong></span
                      >
                    </a>
                  </article>
                </div>
              </div>
              <div class="swiper-button">
                <button
                  type="button"
                  class="btn-prev"
                  aria-label="Previous slide"
                >
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.5"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M15 5l-7 7 7 7"
                    ></path>
                  </svg>
                </button>
                <button type="button" class="btn-next" aria-label="Next slide">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.5"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 5l7 7-7 7"
                    ></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="container">
          <div class="result-head">
            <p class="result-count">
              कुल <strong data-result-total>16</strong> श्रेणियाँ
            </p>

            <!-- backend: tabhi render karo jab koi filter laga ho -->
            <div class="active-filters" data-active-filters>
              <span class="filter-tag"
                >इस हफ्ते
                <button
                  type="button"
                  aria-label="फ़िल्टर हटाएं"
                  data-chip-remove
                >
                  &times;
                </button>
              </span>
              <span class="filter-tag"
                >लखनऊ
                <button
                  type="button"
                  aria-label="फ़िल्टर हटाएं"
                  data-chip-remove
                >
                  &times;
                </button>
              </span>
              <button type="button" class="clear-all" data-chip-clear>
                सभी हटाएं
              </button>
            </div>
          </div>

          <div class="cat-groups" data-cat-list data-view="grid">
            <div class="cat-group" data-group="news">
              <div class="group-head">
                <h2>देश और राजनीति</h2>
                <span class="group-count">4 श्रेणियाँ</span>
              </div>
              <div class="swiper-wrap">
                <div class="swiper fourSlider cat-slider">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1015/700/467"
                          alt="राजनीति"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">248 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">राजनीति</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">सरकार</a></li>
                          <li><a href="news-listing.html">चुनाव</a></li>
                          <li><a href="news-listing.html">नीति</a></li>
                          <li><a href="news-listing.html">बयान</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>विधानसभा सत्र से पहले सर्वदलीय
                          बैठक, बजट पर बनी सहमति</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1016/700/467"
                          alt="देश"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">205 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">देश</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">राष्ट्रीय</a></li>
                          <li><a href="news-listing.html">रेलवे</a></li>
                          <li><a href="news-listing.html">मौसम</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>त्योहारी सीजन में रेलवे चलाएगा 200
                          से ज्यादा विशेष ट्रेनें</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1018/700/467"
                          alt="विदेश"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">96 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">विदेश</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">अंतरराष्ट्रीय</a></li>
                          <li><a href="news-listing.html">कूटनीति</a></li>
                          <li>
                            <a href="news-listing.html">प्रवासी भारतीय</a>
                          </li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>भारत और यूरोपीय संघ के बीच व्यापार
                          वार्ता का नया दौर शुरू</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1019/700/467"
                          alt="चुनाव"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">132 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">चुनाव</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">विधानसभा</a></li>
                          <li><a href="news-listing.html">MLC चुनाव</a></li>
                          <li><a href="news-listing.html">पंचायत</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>MLC चुनाव प्रचार का अंतिम दिन, सभी
                          दलों ने झोंकी ताकत</a
                        >
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <div class="cat-group" data-group="state">
              <div class="group-head">
                <h2>प्रदेश और शहर</h2>
                <span class="group-count">4 श्रेणियाँ</span>
              </div>
              <div class="swiper-wrap">
                <div class="swiper fourSlider cat-slider">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1020/700/467"
                          alt="उत्तर प्रदेश"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">312 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">उत्तर प्रदेश</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">लखनऊ</a></li>
                          <li><a href="news-listing.html">कानपुर</a></li>
                          <li><a href="news-listing.html">वाराणसी</a></li>
                          <li><a href="news-listing.html">प्रयागराज</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>यूपी में दो IPS अधिकारियों के
                          तबादले, प्रशासनिक फेरबदल</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1021/700/467"
                          alt="लखनऊ"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">174 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">लखनऊ</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">नगर निगम</a></li>
                          <li><a href="news-listing.html">यातायात</a></li>
                          <li><a href="news-listing.html">बिजली</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>लखनऊ के कई इलाकों में बिजली आपूर्ति
                          सुधारने की तैयारी</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1022/700/467"
                          alt="मध्यप्रदेश"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">88 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">मध्यप्रदेश</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">भोपाल</a></li>
                          <li><a href="news-listing.html">इंदौर</a></li>
                          <li><a href="news-listing.html">ग्वालियर</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>इंदौर में नई मेट्रो लाइन का ट्रायल
                          रन अगले हफ्ते से</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1024/700/467"
                          alt="उत्तराखंड"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">74 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">उत्तराखंड</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">देहरादून</a></li>
                          <li><a href="news-listing.html">हरिद्वार</a></li>
                          <li><a href="news-listing.html">चारधाम</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>चारधाम यात्रा मार्ग पर बर्फबारी,
                          प्रशासन ने जारी की एडवाइजरी</a
                        >
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <div class="gad" data-ad>
              <div class="gad-bar">
                <span class="gad-label">विज्ञापन</span>
                <button
                  type="button"
                  class="gad-close"
                  aria-label="विज्ञापन बंद करें"
                  data-ad-close
                >
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.5"
                      stroke-linecap="round"
                      d="M6 6l12 12M18 6L6 18"
                    ></path>
                  </svg>
                </button>
              </div>
              <a
                href="javascript:void(0);"
                class="gad-link"
                rel="sponsored noopener"
              >
                <img
                  src="assets/images/ads2.jpg"
                  alt="Advertisement"
                  loading="lazy"
                />
              </a>
            </div>

            <div class="cat-group" data-group="fun">
              <div class="group-head">
                <h2>खेल और मनोरंजन</h2>
                <span class="group-count">4 श्रेणियाँ</span>
              </div>
              <div class="swiper-wrap">
                <div class="swiper fourSlider cat-slider">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1035/700/467"
                          alt="खेल"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">164 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">खेल</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">क्रिकेट</a></li>
                          <li><a href="news-listing.html">हॉकी</a></li>
                          <li><a href="news-listing.html">कबड्डी</a></li>
                          <li><a href="news-listing.html">फुटबॉल</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>भारतीय टीम की रणनीति पर कप्तान का
                          बयान, सीरीज़ से पहले अभ्यास तेज</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1036/700/467"
                          alt="मनोरंजन"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">142 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">मनोरंजन</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">बॉलीवुड</a></li>
                          <li><a href="news-listing.html">ओटीटी</a></li>
                          <li><a href="news-listing.html">संगीत</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>दिवाली पर रिलीज होंगी तीन बड़ी
                          फिल्में, एडवांस बुकिंग शुरू</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1037/700/467"
                          alt="क्राइम"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">187 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">क्राइम</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">साइबर क्राइम</a></li>
                          <li><a href="news-listing.html">पुलिस</a></li>
                          <li><a href="news-listing.html">कोर्ट</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>साइबर ठगी के मामले में पुलिस की
                          कार्रवाई, लोगों से सतर्क रहने की अपील</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-video-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1039/700/467"
                          alt="वीडियो"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">96 वीडियो</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-video-listing.html">वीडियो</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-video-listing.html">वायरल</a></li>
                          <li>
                            <a href="news-video-listing.html">खास बातचीत</a>
                          </li>
                          <li>
                            <a href="news-video-listing.html">विश्लेषण</a>
                          </li>
                        </ul>
                        <a href="news-video-detail.html" class="latest"
                          ><span>ताज़ा</span>आज की बड़ी खबरें: देश और प्रदेश की
                          प्रमुख हलचल पर एक नजर</a
                        >
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <div class="cat-group" data-group="life">
              <div class="group-head">
                <h2>बिजनेस और जीवनशैली</h2>
                <span class="group-count">4 श्रेणियाँ</span>
              </div>
              <div class="swiper-wrap">
                <div class="swiper fourSlider cat-slider">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1040/700/467"
                          alt="बिजनेस"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">128 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">बिजनेस</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">शेयर बाज़ार</a></li>
                          <li><a href="news-listing.html">स्टार्टअप</a></li>
                          <li><a href="news-listing.html">ऑटो</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>सेंसेक्स ने फिर छुआ नया रिकॉर्ड,
                          निवेशकों में उत्साह</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1041/700/467"
                          alt="टेक्नोलॉजी"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">110 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">टेक्नोलॉजी</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">मोबाइल</a></li>
                          <li><a href="news-listing.html">AI</a></li>
                          <li><a href="news-listing.html">गैजेट्स</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>नए स्मार्टफोन में AI फीचर्स की
                          भरमार, कीमत ने किया चौंकाया</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1042/700/467"
                          alt="शिक्षा और रोजगार"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">156 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3>
                          <a href="news-listing.html">शिक्षा और रोजगार</a>
                        </h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">भर्ती</a></li>
                          <li><a href="news-listing.html">रिजल्ट</a></li>
                          <li><a href="news-listing.html">परीक्षा</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>12,405 सहायक शिक्षक पदों के लिए
                          आवेदन की तारीख बढ़ी</a
                        >
                      </div>
                    </article>
                    <article class="swiper-slide cat-card">
                      <a href="news-listing.html" class="img">
                        <img
                          src="https://picsum.photos/id/1044/700/467"
                          alt="स्वास्थ्य"
                          width="700"
                          height="467"
                          loading="lazy"
                        />
                        <span class="count">92 खबरें</span>
                      </a>
                      <div class="card-body">
                        <h3><a href="news-listing.html">स्वास्थ्य</a></h3>
                        <ul class="sub-links">
                          <li><a href="news-listing.html">फिटनेस</a></li>
                          <li><a href="news-listing.html">आयुर्वेद</a></li>
                          <li><a href="news-listing.html">अस्पताल</a></li>
                        </ul>
                        <a href="news-detail.html" class="latest"
                          ><span>ताज़ा</span>बदलते मौसम में बढ़ रहे वायरल बुखार
                          के मामले, डॉक्टरों की सलाह</a
                        >
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- EMPTY STATE (JS: result 0 ho to hidden hat jata hai) -->
          <div class="empty-state" hidden>
            <h3>कोई श्रेणी नहीं मिली</h3>
            <p>इस नाम की कोई श्रेणी उपलब्ध नहीं है। कृपया दूसरा शब्द खोजें।</p>
            <a href="?" class="btn btn-primary">सभी श्रेणियाँ देखें</a>
          </div>
        </div>
      </section>

      <section class="all-secC">
        <div class="container">
          <div class="sec-head">
            <div class="heading">
              <h3>श्रेणी की <span>ताज़ा खबरें</span></h3>
            </div>
            <ul class="tab-nav">
              <li data-tab="1" class="active">राजनीति</li>
              <li data-tab="2">खेल</li>
              <li data-tab="3">बिजनेस</li>
            </ul>
          </div>

          <div class="tab-nav-content">
            <div class="tabs active" data-tab="1">
              <div class="swiper-wrap">
                <div class="swiper fourSlider news-slider">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1050/700/467"
                          alt="बजट सत्र"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">राजनीति</span>
                        <h4>
                          <a href="news-detail.html"
                            ><span class="story-exclusive">एक्सक्लूसिव</span>बजट
                            सत्र में विपक्ष की रणनीति तय, कई मुद्दों पर घेरने की
                            तैयारी</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">न्यूज़ डेस्क</span
                          ><span class="date">30 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1051/700/467"
                          alt="कैबिनेट बैठक"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">सरकार</span>
                        <h4>
                          <a href="news-detail.html"
                            >कैबिनेट बैठक में किसानों और युवाओं के लिए कई अहम
                            फैसलों को मंजूरी</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">लखनऊ डेस्क</span
                          ><span class="date">30 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1052/700/467"
                          alt="चुनाव आयोग"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">चुनाव</span>
                        <h4>
                          <a href="news-detail.html"
                            >मतदाता सूची के पुनरीक्षण का काम शुरू, घर-घर जाकर
                            होगा सत्यापन</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">भारत डेस्क</span
                          ><span class="date">29 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1053/700/467"
                          alt="विश्लेषण"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">विश्लेषण</span>
                        <h4>
                          <a href="news-detail.html"
                            >यूपी की राजनीति में बदल रहे समीकरण, 2027 से पहले
                            किसे मिलेगा फायदा</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">PPN डेस्क</span
                          ><span class="date">29 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="more-wrap">
                <a href="news-listing.html" class="btn btn-outline-primary"
                  >राजनीति की सभी खबरें</a
                >
              </div>
            </div>

            <div class="tabs" data-tab="2">
              <div class="swiper-wrap">
                <div class="swiper fourSlider news-slider">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1054/700/467"
                          alt="क्रिकेट"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">क्रिकेट</span>
                        <h4>
                          <a href="news-detail.html"
                            >टीम इंडिया ने सीरीज़ पर जमाया कब्जा, गेंदबाजों ने
                            किया कमाल</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">स्पोर्ट्स डेस्क</span
                          ><span class="date">30 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1055/700/467"
                          alt="हॉकी"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">हॉकी</span>
                        <h4>
                          <a href="news-detail.html"
                            >राष्ट्रीय हॉकी चैंपियनशिप में उत्तर प्रदेश की टीम
                            फाइनल में पहुँची</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">स्पोर्ट्स डेस्क</span
                          ><span class="date">29 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1056/700/467"
                          alt="कबड्डी"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">कबड्डी</span>
                        <h4>
                          <a href="news-detail.html"
                            >प्रो कबड्डी लीग में रोमांचक मुकाबला, आखिरी सेकंड
                            में पलटा मैच</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">स्पोर्ट्स डेस्क</span
                          ><span class="date">29 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1057/700/467"
                          alt="खिलाड़ी"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">खेल</span>
                        <h4>
                          <a href="news-detail.html"
                            >ग्रामीण प्रतिभाओं को मंच, लखनऊ में खेल महाकुंभ का
                            आयोजन</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">लखनऊ डेस्क</span
                          ><span class="date">28 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="more-wrap">
                <a href="news-listing.html" class="btn btn-outline-primary"
                  >खेल की सभी खबरें</a
                >
              </div>
            </div>

            <div class="tabs" data-tab="3">
              <div class="swiper-wrap">
                <div class="swiper fourSlider news-slider">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1058/700/467"
                          alt="शेयर बाज़ार"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">शेयर बाज़ार</span>
                        <h4>
                          <a href="news-detail.html"
                            >बाज़ार में तेज़ी का दौर जारी, बैंकिंग और आईटी
                            शेयरों में उछाल</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">बिजनेस डेस्क</span
                          ><span class="date">30 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1059/700/467"
                          alt="स्टार्टअप"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">स्टार्टअप</span>
                        <h4>
                          <a href="news-detail.html"
                            >छोटे शहरों के स्टार्टअप को मिली बड़ी फंडिंग,
                            बढ़ेंगे रोजगार के अवसर</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">बिजनेस डेस्क</span
                          ><span class="date">29 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1060/700/467"
                          alt="सोना चांदी"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">कमोडिटी</span>
                        <h4>
                          <a href="news-detail.html"
                            >त्योहारी मांग से सोने-चांदी के दाम चढ़े, जानें आज
                            का भाव</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">बिजनेस डेस्क</span
                          ><span class="date">29 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                    <article class="swiper-slide mini-card">
                      <a href="news-detail.html" class="img"
                        ><img
                          src="https://picsum.photos/id/1061/700/467"
                          alt="ऑटो"
                      /></a>
                      <div class="mini-body">
                        <span class="story-cat">ऑटो</span>
                        <h4>
                          <a href="news-detail.html"
                            >इलेक्ट्रिक वाहनों की बिक्री में रिकॉर्ड बढ़ोतरी,
                            सब्सिडी बनी वजह</a
                          >
                        </h4>
                        <div class="meta">
                          <span class="name">ऑटो डेस्क</span
                          ><span class="date">28 अक्टूबर, 2026</span>
                        </div>
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="more-wrap">
                <a href="news-listing.html" class="btn btn-outline-primary"
                  >बिजनेस की सभी खबरें</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="all-secD">
        <div class="container">
          <div class="sec-head">
            <div class="heading">
              <h3>अक्षर के अनुसार <span>खोजें</span></h3>
            </div>
            <a href="javascript:void(0);" class="view-all">पूरी सूची</a>
          </div>

          <div class="az-wrap">
            <ul class="az-list">
              <li><a href="news-listing.html">अपराध</a></li>
              <li><a href="news-listing.html">उत्तर प्रदेश</a></li>
              <li><a href="news-listing.html">उत्तराखंड</a></li>
              <li><a href="news-listing.html">कानपुर</a></li>
              <li><a href="news-listing.html">क्रिकेट</a></li>
              <li><a href="news-listing.html">क्राइम</a></li>
              <li><a href="news-listing.html">खेल</a></li>
              <li><a href="news-listing.html">चुनाव</a></li>
              <li><a href="news-listing.html">टेक्नोलॉजी</a></li>
              <li><a href="news-listing.html">देश</a></li>
              <li><a href="news-listing.html">प्रयागराज</a></li>
              <li><a href="news-listing.html">बिजनेस</a></li>
              <li><a href="news-listing.html">मध्यप्रदेश</a></li>
              <li><a href="news-listing.html">मनोरंजन</a></li>
              <li><a href="news-listing.html">राजनीति</a></li>
              <li><a href="news-listing.html">रोजगार</a></li>
              <li><a href="news-listing.html">लखनऊ</a></li>
              <li><a href="news-listing.html">वाराणसी</a></li>
              <li><a href="news-listing.html">विदेश</a></li>
              <li><a href="news-listing.html">शिक्षा</a></li>
              <li><a href="news-listing.html">स्वास्थ्य</a></li>
            </ul>

            <div class="pick-box">
              <h3>अपनी पसंद की खबरें पाएं</h3>
              <p>
                श्रेणियाँ चुनें, हम सिर्फ वही खबरें आपके इनबॉक्स में भेजेंगे।
              </p>
              <form class="form" action="javascript:void(0);" method="post">
                <ul class="pick-list">
                  <li>
                    <label
                      ><input
                        type="checkbox"
                        name="cats[]"
                        value="politics"
                        checked
                      /><span>राजनीति</span></label
                    >
                  </li>
                  <li>
                    <label
                      ><input
                        type="checkbox"
                        name="cats[]"
                        value="up"
                        checked
                      /><span>उत्तर प्रदेश</span></label
                    >
                  </li>
                  <li>
                    <label
                      ><input
                        type="checkbox"
                        name="cats[]"
                        value="sports"
                      /><span>खेल</span></label
                    >
                  </li>
                  <li>
                    <label
                      ><input
                        type="checkbox"
                        name="cats[]"
                        value="business"
                      /><span>बिजनेस</span></label
                    >
                  </li>
                  <li>
                    <label
                      ><input type="checkbox" name="cats[]" value="jobs" /><span
                        >रोजगार</span
                      ></label
                    >
                  </li>
                </ul>
                <div class="form-group">
                  <input
                    type="email"
                    id="pick-email"
                    name="email"
                    placeholder=" "
                    required
                  />
                  <label for="pick-email">ईमेल पता</label>
                </div>
                <div class="sbmt-grp">
                  <button type="submit" class="btn btn-primary">
                    सब्सक्राइब करें
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>

      <section class="all-secE">
        <div class="container">
          <div class="sec-head">
            <div class="heading">
              <h3>सभी <span>वीडियो</span></h3>
            </div>
            <ul class="tab-nav">
              <li data-tab="1" class="active">ताज़ा वीडियो</li>
              <li data-tab="2">बयान</li>
              <li data-tab="3">विश्लेषण</li>
            </ul>
          </div>

          <div class="tab-nav-content">
            <div class="tabs active" data-tab="1">
              <div class="swiper-wrap">
                <div class="swiper gridSlider video-grid">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/18/700/467"
                          alt="राजनीति की बड़ी खबरें"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">6:30</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >आज की बड़ी खबरें: देश और प्रदेश की राजनीति पर एक
                          नजर</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">8 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/19/700/467"
                          alt="विकास योजनाओं पर बैठक"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">8:05</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >विकास योजनाओं को लेकर अहम बैठक, अधिकारियों ने तैयार
                          की कार्ययोजना</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">8 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/20/700/467"
                          alt="जनप्रतिनिधियों की बैठक"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">4:40</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >जनप्रतिनिधियों ने उठाए शहर से जुड़े कई अहम मुद्दे,
                          प्रशासन ने दिया भरोसा</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">7 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/21/700/467"
                          alt="खास बातचीत"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">10:15</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >खास बातचीत: शहर के विकास और आने वाली योजनाओं पर क्या
                          बोले जनप्रतिनिधि</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">6 अक्टूबर 2026</span>
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="more-wrap">
                <a
                  href="news-video-listing.html"
                  class="btn btn-outline-primary"
                >
                  More videos
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                  >
                    <path
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M5 12h14M13 6l6 6-6 6"
                    ></path>
                  </svg>
                </a>
              </div>
            </div>

            <div class="tabs" data-tab="2">
              <div class="swiper-wrap">
                <div class="swiper gridSlider video-grid">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/22/700/467"
                          alt="बयान"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">3:12</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >सरकार की नई योजनाओं पर अधिकारियों का बयान, आम लोगों
                          को मिलेगा सीधा लाभ</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">8 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/24/700/467"
                          alt="बयान"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">2:45</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >शहर की समस्याओं पर जनप्रतिनिधियों का बयान, जल्द
                          समाधान का आश्वासन</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">7 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/25/700/467"
                          alt="बयान"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">4:02</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >युवाओं के रोजगार पर बड़ा बयान, प्रशिक्षण कार्यक्रम की
                          घोषणा</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">7 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/26/700/467"
                          alt="बयान"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">3:30</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >व्यापारियों की मांगों पर प्रशासन का जवाब, बाजारों में
                          मिलेगी नई सुविधा</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">6 अक्टूबर 2026</span>
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="more-wrap">
                <a
                  href="news-video-listing.html"
                  class="btn btn-outline-primary"
                >
                  More videos
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                  >
                    <path
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M5 12h14M13 6l6 6-6 6"
                    ></path>
                  </svg>
                </a>
              </div>
            </div>

            <div class="tabs" data-tab="3">
              <div class="swiper-wrap">
                <div class="swiper gridSlider video-grid">
                  <div class="swiper-wrapper">
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/27/700/467"
                          alt="विश्लेषण"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">9:20</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >विश्लेषण: उत्तर प्रदेश की राजनीति में बदल रहे समीकरण,
                          क्या कहते हैं जानकार</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">8 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/28/700/467"
                          alt="विश्लेषण"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">7:48</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >विश्लेषण: स्मार्ट सिटी योजना से शहर को क्या मिला और
                          कितना काम बाकी</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">7 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/29/700/467"
                          alt="विश्लेषण"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">6:10</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >विश्लेषण: छोटे कारोबारियों के लिए नई पहल का असर कितना
                          होगा</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">6 अक्टूबर 2026</span>
                      </div>
                    </article>
                    <article class="swiper-slide video-card">
                      <a href="news-video-detail.html" class="img">
                        <img
                          src="https://picsum.photos/id/30/700/467"
                          alt="विश्लेषण"
                        />
                        <span class="play-btn"></span
                        ><span class="duration">5:55</span>
                      </a>
                      <h4>
                        <a href="news-video-detail.html"
                          >विश्लेषण: युवाओं और रोजगार पर सरकार की नई रणनीति के
                          मायने</a
                        >
                      </h4>
                      <div class="meta">
                        <span class="name">PPN डेस्क</span
                        ><span class="date">6 अक्टूबर 2026</span>
                      </div>
                    </article>
                  </div>
                </div>
                <div class="swiper-button">
                  <button
                    type="button"
                    class="btn-prev"
                    aria-label="Previous slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 5l-7 7 7 7"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="btn-next"
                    aria-label="Next slide"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 5l7 7-7 7"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="more-wrap">
                <a
                  href="news-video-listing.html"
                  class="btn btn-outline-primary"
                >
                  More videos
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                  >
                    <path
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M5 12h14M13 6l6 6-6 6"
                    ></path>
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
  

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

     <script>
      (function () {
        var root = document.querySelector(".all-secB");
        if (!root) return;

        var list = root.querySelector("[data-cat-list]");
        var groups = [].slice.call(list.querySelectorAll(".cat-group"));
        var ad = list.querySelector("[data-ad]");
        var empty = root.querySelector(".empty-state");
        var total = root.querySelector("[data-result-total]");
        var search = root.querySelector('input[name="q"]');
        var sortSel = root.querySelector('select[name="sort"]');
        var tabs = [].slice.call(root.querySelectorAll("[data-group-tabs] a"));
        var viewBtns = [].slice.call(root.querySelectorAll("[data-view-btn]"));
        var filter = root.querySelector("[data-filter]");
        var group = "all";

        function num(c) {
          return parseInt(
            (c.querySelector(".count").textContent.match(/\d+/) || [0])[0],
            10,
          );
        }
        function name(c) {
          return c.querySelector("h3").textContent.trim();
        }

        groups.forEach(function (g) {
          [].forEach.call(g.querySelectorAll(".cat-card"), function (c, i) {
            c.dataset.order = i;
          });
        });

        function apply() {
          var q = search.value.trim().toLowerCase();
          var mode = sortSel ? sortSel.value : "popular";
          var shown = 0;

          groups.forEach(function (g) {
            var grid = g.querySelector(".cat-grid");
            var cards = [].slice.call(grid.querySelectorAll(".cat-card"));

            cards.sort(function (a, b) {
              if (mode === "count") return num(b) - num(a);
              if (mode === "az") return name(a).localeCompare(name(b), "hi");
              return a.dataset.order - b.dataset.order;
            });

            var visible = 0;
            cards.forEach(function (c) {
              grid.appendChild(c);
              var hit = !q || c.textContent.toLowerCase().indexOf(q) > -1;
              c.hidden = !hit;
              if (hit) visible++;
            });

            var show =
              (group === "all" || g.dataset.group === group) && visible > 0;
            g.hidden = !show;
            if (show) shown += visible;
          });

          if (ad) ad.hidden = group !== "all" || !!q;
          if (empty) empty.hidden = shown > 0;
          if (total) total.textContent = shown;
        }

        tabs.forEach(function (t) {
          t.addEventListener("click", function () {
            tabs.forEach(function (x) {
              x.classList.remove("active");
            });
            t.classList.add("active");
            group = t.dataset.group;
            apply();
          });
        });

        search.addEventListener("input", apply);
        search.addEventListener("keydown", function (e) {
          if (e.key === "Enter") e.preventDefault();
        });
        if (sortSel) sortSel.addEventListener("change", apply);

        viewBtns.forEach(function (b) {
          b.addEventListener("click", function () {
            viewBtns.forEach(function (x) {
              x.classList.remove("active");
              x.setAttribute("aria-pressed", "false");
            });
            b.classList.add("active");
            b.setAttribute("aria-pressed", "true");
            list.setAttribute("data-view", b.dataset.viewBtn);
          });
        });

        // filter popover
        if (filter) {
          var fbtn = filter.querySelector("[data-filter-btn]");
          function setOpen(v) {
            filter.classList.toggle("open", v);
            fbtn.setAttribute("aria-expanded", v);
          }
          fbtn.addEventListener("click", function () {
            setOpen(!filter.classList.contains("open"));
          });
          filter
            .querySelector("[data-filter-close]")
            .addEventListener("click", function () {
              setOpen(false);
            });
          document.addEventListener("click", function (e) {
            if (!filter.contains(e.target)) setOpen(false);
          });
        }

        // active filter chips
        var chipsWrap = root.querySelector("[data-active-filters]");
        if (chipsWrap) {
          chipsWrap.addEventListener("click", function (e) {
            if (e.target.closest("[data-chip-remove]")) {
              e.target.closest(".filter-tag").remove();
              if (!chipsWrap.querySelector(".filter-tag")) chipsWrap.remove();
            }
            if (e.target.closest("[data-chip-clear]")) chipsWrap.remove();
          });
        }

        apply();
      })();
    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/categories.blade.php ENDPATH**/ ?>