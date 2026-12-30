

<?php $__env->startSection('title', 'News Listing | Prakash Prabhaw News'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/listing/listing.css')); ?>" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

   <section class="listing-secA other-banner">
        <div class="container">
          <div class="cat-head">
            <div class="cat-info">
              <span class="cat-kicker">श्रेणी</span>
              <h1>राजनीति</h1>
              <p>
                देश और प्रदेश की राजनीति से जुड़ी हर ताज़ा खबर, बैठकें, फैसले और
                विश्लेषण एक ही जगह।
              </p>
            </div>
            <div class="cat-stat">
              <strong>248</strong>
              <span>कुल खबरें</span>
            </div>
          </div>
        </div>
      </section>

      <section class="listing-secB">
        <form class="listing-bar form" action="" method="get">
          <div class="container">
            <div class="bar-inner">
              <ul class="sub-cats">
                <li><a href="javascript:void(0);" class="active">सभी</a></li>
                <li><a href="javascript:void(0);">सरकार</a></li>
                <li><a href="javascript:void(0);">चुनाव</a></li>
                <li><a href="javascript:void(0);">विकास</a></li>
                <li><a href="javascript:void(0);">नीति</a></li>
                <li><a href="javascript:void(0);">विश्लेषण</a></li>
                <li><a href="javascript:void(0);">बयान</a></li>
              </ul>

              <div class="bar-tools">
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
                      <label class="f-title" for="f-sort">खबरों का क्रम</label>
                      <div class="form-group">
                        <select name="sort" id="f-sort">
                          <option value="latest" selected>
                            ताज़ा खबरें पहले
                          </option>
                          <option value="popular">सबसे ज्यादा पढ़ी गई</option>
                          <option value="oldest">पुरानी खबरें पहले</option>
                          <option value="exclusive">
                            एक्सक्लूसिव खबरें पहले
                          </option>
                        </select>
                      </div>
                    </div>

                    <div class="f-field">
                      <label class="f-title" for="f-category"
                        >समाचार श्रेणी</label
                      >
                      <div class="form-group">
                        <select name="category" id="f-category">
                          <option value="" selected>सभी श्रेणियाँ</option>
                          <option value="politics">राजनीति</option>
                          <option value="uttar-pradesh">उत्तर प्रदेश</option>
                          <option value="crime">अपराध</option>
                          <option value="business">व्यापार</option>
                          <option value="education">शिक्षा</option>
                          <option value="sports">खेल</option>
                          <option value="entertainment">मनोरंजन</option>
                          <option value="technology">टेक्नोलॉजी</option>
                          <option value="health">स्वास्थ्य</option>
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

                <div class="view-toggle" role="group" aria-label="लेआउट बदलें">
                  <button
                    type="button"
                    class="active"
                    data-view-btn="list"
                    aria-pressed="true"
                    aria-label="लिस्ट व्यू"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        d="M4 6h16M4 12h16M4 18h16"
                      ></path>
                    </svg>
                  </button>
                  <button
                    type="button"
                    data-view-btn="grid"
                    aria-pressed="false"
                    aria-label="ग्रिड व्यू"
                  >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linejoin="round"
                        d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"
                      ></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </form>

        <div class="container">
          <div class="listing-wrap">
            <div class="listing-main">
              <div class="result-head">
                <p class="result-count">कुल <strong>248</strong> खबरें</p>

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

              <div class="news-list" data-news-list data-view="list">
                <article class="news-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/10/700/467"
                      alt="राजनीतिक गतिविधियां तेज"
                      width="700"
                      height="467"
                    />
                  </a>
                  <div class="card-body">
                    <span class="story-cat">राजनीति</span>
                    <h3>
                      <a href="news-detail.html"
                        ><span class="story-exclusive">एक्सक्लूसिव</span
                        >राजनीतिक गतिविधियां तेज, विकास योजनाओं को लेकर हुई अहम
                        बैठक</a
                      >
                    </h3>
                    <p>
                      शहर के विकास कार्यों और नई योजनाओं पर अधिकारियों और
                      जनप्रतिनिधियों के बीच लंबी चर्चा हुई।
                    </p>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/40/60/60"
                        alt="न्यूज़ डेस्क"
                      />
                      <span class="name">न्यूज़ डेस्क</span>
                      <span class="date">8 अक्टूबर, 2026</span>
                      <span class="read">5 मिनट पढ़ें</span>
                    </div>
                  </div>
                </article>

                <article class="news-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/11/700/467"
                      alt="सरकार की नई योजनाएं"
                      width="700"
                      height="467"
                      loading="lazy"
                    />
                  </a>
                  <div class="card-body">
                    <span class="story-cat">सरकार</span>
                    <h3>
                      <a href="news-detail.html"
                        >सरकार की नई योजनाओं को लेकर चर्चा, आम लोगों को राहत
                        देने पर जोर</a
                      >
                    </h3>
                    <p>
                      प्रदेश की नई योजनाओं का लाभ अंतिम व्यक्ति तक पहुंचाने के
                      लिए अधिकारियों ने कार्ययोजना तैयार की है।
                    </p>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/41/60/60"
                        alt="लखनऊ डेस्क"
                      />
                      <span class="name">लखनऊ डेस्क</span>
                      <span class="date">8 अक्टूबर, 2026</span>
                      <span class="read">4 मिनट पढ़ें</span>
                    </div>
                  </div>
                </article>

                <article class="news-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/12/700/467"
                      alt="युवाओं और रोजगार की पहल"
                      width="700"
                      height="467"
                      loading="lazy"
                    />
                  </a>
                  <div class="card-body">
                    <span class="story-cat">विकास</span>
                    <h3>
                      <a href="news-detail.html"
                        >युवाओं और रोजगार को लेकर नई पहल, प्रशिक्षण के साथ अवसर
                        देने की तैयारी</a
                      >
                    </h3>
                    <p>
                      कौशल विकास और प्रशिक्षण कार्यक्रमों के जरिए युवाओं को
                      रोजगार से जोड़ने पर फोकस रहेगा।
                    </p>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/42/60/60"
                        alt="सिटी डेस्क"
                      />
                      <span class="name">सिटी डेस्क</span>
                      <span class="date">8 अक्टूबर, 2026</span>
                      <span class="read">3 मिनट पढ़ें</span>
                    </div>
                  </div>
                </article>

                <article class="news-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/13/700/467"
                      alt="विकास कार्यों की समीक्षा"
                      width="700"
                      height="467"
                      loading="lazy"
                    />
                    <span class="badge">वीडियो</span>
                  </a>
                  <div class="card-body">
                    <span class="story-cat">विकास</span>
                    <h3>
                      <a href="news-detail.html"
                        >विकास कार्यों की समीक्षा, अधिकारियों को समय पर काम पूरा
                        करने के निर्देश</a
                      >
                    </h3>
                    <p>
                      चल रही परियोजनाओं की प्रगति देखी गई और देरी वाले कामों पर
                      जवाबदेही तय करने को कहा गया।
                    </p>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/43/60/60"
                        alt="PPN डेस्क"
                      />
                      <span class="name">PPN डेस्क</span>
                      <span class="date">7 अक्टूबर, 2026</span>
                    </div>
                  </div>
                </article>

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

                <article class="news-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/14/700/467"
                      alt="जनप्रतिनिधियों की बैठक"
                      width="700"
                      height="467"
                      loading="lazy"
                    />
                  </a>
                  <div class="card-body">
                    <span class="story-cat">राजनीति</span>
                    <h3>
                      <a href="news-detail.html"
                        ><span class="story-exclusive">एक्सक्लूसिव</span
                        >जनप्रतिनिधियों और अधिकारियों की बैठक, शहर की प्रमुख
                        समस्याओं पर मंथन</a
                      >
                    </h3>
                    <p>
                      जलभराव, यातायात और सफाई जैसे मुद्दों पर विस्तार से चर्चा
                      हुई और समयसीमा तय की गई।
                    </p>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/44/60/60"
                        alt="न्यूज़ डेस्क"
                      />
                      <span class="name">न्यूज़ डेस्क</span>
                      <span class="date">7 अक्टूबर, 2026</span>
                      <span class="read">4 मिनट पढ़ें</span>
                    </div>
                  </div>
                </article>

                <article class="news-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/15/700/467"
                      alt="स्मार्ट सिटी सुविधाएं"
                      width="700"
                      height="467"
                      loading="lazy"
                    />
                  </a>
                  <div class="card-body">
                    <span class="story-cat">विश्लेषण</span>
                    <h3>
                      <a href="news-detail.html"
                        >स्मार्ट सिटी सुविधाओं का विस्तार, कई इलाकों में नई
                        तकनीक का इस्तेमाल</a
                      >
                    </h3>
                    <p>
                      डिजिटल सेवाओं और निगरानी तंत्र के जरिए शहर प्रबंधन को आसान
                      बनाने की तैयारी है।
                    </p>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/45/60/60"
                        alt="टेक डेस्क"
                      />
                      <span class="name">टेक डेस्क</span>
                      <span class="date">6 अक्टूबर, 2026</span>
                      <span class="read">6 मिनट पढ़ें</span>
                    </div>
                  </div>
                </article>

                <article class="news-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/16/700/467"
                      alt="कारोबारियों के लिए पहल"
                      width="700"
                      height="467"
                      loading="lazy"
                    />
                  </a>
                  <div class="card-body">
                    <span class="story-cat">चुनाव</span>
                    <h3>
                      <a href="news-detail.html"
                        >छोटे कारोबारियों और स्थानीय व्यापारियों के लिए नई पहल
                        की तैयारी</a
                      >
                    </h3>
                    <p>
                      बाजारों की समस्याओं को देखते हुए प्रशासन जल्द नई सुविधा और
                      योजना की घोषणा कर सकता है।
                    </p>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/46/60/60"
                        alt="भारत डेस्क"
                      />
                      <span class="name">भारत डेस्क</span>
                      <span class="date">6 अक्टूबर, 2026</span>
                    </div>
                  </div>
                </article>

                <article class="news-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/17/700/467"
                      alt="नगर विकास बैठक"
                      width="700"
                      height="467"
                      loading="lazy"
                    />
                  </a>
                  <div class="card-body">
                    <span class="story-cat">विकास</span>
                    <h3>
                      <a href="news-detail.html"
                        ><span class="story-exclusive">एक्सक्लूसिव</span>नगर
                        विकास को लेकर अहम बैठक, कई योजनाओं पर अधिकारियों ने की
                        चर्चा</a
                      >
                    </h3>
                    <p>
                      शहर की प्रमुख परियोजनाओं की समीक्षा के साथ आगे की रणनीति
                      तय की गई।
                    </p>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/40/60/60"
                        alt="न्यूज़ डेस्क"
                      />
                      <span class="name">न्यूज़ डेस्क</span>
                      <span class="date">5 अक्टूबर, 2026</span>
                    </div>
                  </div>
                </article>
              </div>

              <div class="empty-state" hidden>
                <h3>कोई खबर नहीं मिली</h3>
                <p>
                  इन फ़िल्टर के साथ कोई खबर उपलब्ध नहीं है। कुछ फ़िल्टर हटाकर
                  दोबारा देखें।
                </p>
                <a href="?" class="btn btn-primary">सभी फ़िल्टर हटाएं</a>
              </div>

              <nav class="pagination" aria-label="Pagination">
                <ul>
                  <li>
                    <a
                      href="javascript:void(0);"
                      class="pg-prev"
                      aria-label="Previous page"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 1024 1024"
                      >
                        <path
                          fill="currentColor"
                          d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0"
                        ></path>
                      </svg>
                    </a>
                  </li>
                  <li>
                    <a
                      href="javascript:void(0);"
                      class="active"
                      aria-current="page"
                      >1</a
                    >
                  </li>
                  <li><a href="javascript:void(0);">2</a></li>
                  <li><a href="javascript:void(0);">3</a></li>
                  <li class="dots">...</li>
                  <li><a href="javascript:void(0);">24</a></li>
                  <li>
                    <a
                      href="javascript:void(0);"
                      class="pg-next"
                      aria-label="Next page"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 1024 1024"
                      >
                        <path
                          fill="currentColor"
                          d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0"
                        ></path>
                      </svg>
                    </a>
                  </li>
                </ul>
              </nav>
            </div>

            <aside class="listing-side">
              <div class="side-box">
                <h3 class="side-title">लोकप्रिय खबरें</h3>
                <ol class="popular-list">
                  <li>
                    <a href="news-detail.html" class="thumb">
                      <img
                        src="https://picsum.photos/id/1018/168/126"
                        alt=""
                        width="168"
                        height="126"
                        loading="lazy"
                      />
                    </a>
                    <div class="side-text">
                      <a href="news-detail.html" class="title"
                        >युवा भारत की नई सोच से बदल रही है देश की विकास
                        यात्रा</a
                      >
                      <span class="date">8 अक्टूबर, 2026</span>
                    </div>
                  </li>
                  <li>
                    <a href="news-detail.html" class="thumb">
                      <img
                        src="https://picsum.photos/id/1015/168/126"
                        alt=""
                        width="168"
                        height="126"
                        loading="lazy"
                      />
                    </a>
                    <div class="side-text">
                      <a href="news-detail.html" class="title"
                        ><span class="story-exclusive">एक्सक्लूसिव</span>स्मार्ट
                        सिटी सुविधाओं का विस्तार</a
                      >
                      <span class="date">8 अक्टूबर, 2026</span>
                    </div>
                  </li>
                  <li>
                    <a href="news-detail.html" class="thumb">
                      <img
                        src="https://picsum.photos/id/1016/168/126"
                        alt=""
                        width="168"
                        height="126"
                        loading="lazy"
                      />
                    </a>
                    <div class="side-text">
                      <a href="news-detail.html" class="title"
                        >डिजिटल बदलाव के साथ आगे बढ़ रहा है नया भारत</a
                      >
                      <span class="date">7 अक्टूबर, 2026</span>
                    </div>
                  </li>
                  <li>
                    <a href="news-detail.html" class="thumb">
                      <img
                        src="https://picsum.photos/id/1019/168/126"
                        alt=""
                        width="168"
                        height="126"
                        loading="lazy"
                      />
                    </a>
                    <div class="side-text">
                      <a href="news-detail.html" class="title"
                        >आधुनिक इंफ्रास्ट्रक्चर के साथ बदल रही है शहरों की
                        तस्वीर</a
                      >
                      <span class="date">7 अक्टूबर, 2026</span>
                    </div>
                  </li>
                  <li>
                    <a href="news-detail.html" class="thumb">
                      <img
                        src="https://picsum.photos/id/1020/168/126"
                        alt=""
                        width="168"
                        height="126"
                        loading="lazy"
                      />
                    </a>
                    <div class="side-text">
                      <a href="news-detail.html" class="title"
                        >महिला उद्यमियों की बढ़ती भागीदारी से मजबूत हो रही
                        अर्थव्यवस्था</a
                      >
                      <span class="date">6 अक्टूबर, 2026</span>
                    </div>
                  </li>
                </ol>
              </div>

              <div class="gad gad-side" data-ad>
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
                    src="https://picsum.photos/id/36/300/100"
                    alt="Advertisement"
                    width="300"
                    height="100"
                    loading="lazy"
                  />
                </a>
              </div>

              <div class="side-box">
                <h3 class="side-title">ट्रेंडिंग टॉपिक</h3>
                <ul class="tag-list">
                  <li><a href="javascript:void(0);">विधानसभा</a></li>
                  <li><a href="javascript:void(0);">बजट</a></li>
                  <li><a href="javascript:void(0);">स्मार्ट सिटी</a></li>
                  <li><a href="javascript:void(0);">रोजगार</a></li>
                  <li><a href="javascript:void(0);">चुनाव 2027</a></li>
                </ul>
              </div>

              <div class="side-box subscribe-box">
                <h3 class="side-title">सब्सक्राइब करें</h3>
                <p>
                  देश और प्रदेश की प्रमुख खबरें हर सुबह सीधे अपने इनबॉक्स में
                  पाएं।
                </p>
                <form class="form" action="javascript:void(0);" method="post">
                  <div class="form-group">
                    <input
                      type="email"
                      id="sub-email"
                      name="email"
                      placeholder=" "
                      required
                    />
                    <label for="sub-email">ईमेल पता</label>
                  </div>
                  <div class="sbmt-grp">
                    <button type="submit" class="btn btn-primary">
                      सब्सक्राइब करें
                    </button>
                  </div>
                </form>
              </div>
            </aside>
          </div>
        </div>
      </section>

      <section class="listing-secC">
        <div class="container">
          <div class="sec-head">
            <div class="heading">
              <h3>राजनीति <span>वीडियो</span></h3>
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

      <section class="listing-secD">
        <div class="container">
          <div class="sec-head">
            <div class="heading">
              <h3>संबंधित <span>खबरें</span></h3>
            </div>
            <a href="javascript:void(0);" class="view-all">सभी खबरें</a>
          </div>

          <div class="swiper-wrap">
            <div class="swiper fourSlider related-grid">
              <div class="swiper-wrapper">
                <article class="swiper-slide related-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/31/700/467"
                      alt="देश में विकास की नई योजनाएं"
                    />
                  </a>
                  <div class="related-body">
                    <span class="story-cat">देश</span>
                    <h4>
                      <a href="news-detail.html"
                        >देश में विकास की नई योजनाओं पर सरकार का जोर, कई राज्यों
                        को मिले अहम प्रोजेक्ट</a
                      >
                    </h4>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/40/60/60"
                        alt="भारत डेस्क"
                      />
                      <span class="name">भारत डेस्क</span>
                      <span class="date">8 अक्टूबर, 2026</span>
                    </div>
                  </div>
                </article>
                <article class="swiper-slide related-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/32/700/467"
                      alt="परिवहन परियोजनाएं"
                    />
                  </a>
                  <div class="related-body">
                    <span class="story-cat">इंफ्रास्ट्रक्चर</span>
                    <h4>
                      <a href="news-detail.html"
                        >देश के कई हिस्सों में तेज होगा विकास का काम, नई
                        परियोजनाओं से बदलेगी तस्वीर</a
                      >
                    </h4>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/41/60/60"
                        alt="राष्ट्रीय डेस्क"
                      />
                      <span class="name">राष्ट्रीय डेस्क</span>
                      <span class="date">8 अक्टूबर, 2026</span>
                    </div>
                  </div>
                </article>
                <article class="swiper-slide related-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/33/700/467"
                      alt="बदलते शहर"
                    />
                  </a>
                  <div class="related-body">
                    <span class="story-cat">शहर</span>
                    <h4>
                      <a href="news-detail.html"
                        >तेजी से बदल रहे देश के शहर, आधुनिक सुविधाओं से बढ़ रही
                        रफ्तार</a
                      >
                    </h4>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/42/60/60"
                        alt="देश डेस्क"
                      />
                      <span class="name">देश डेस्क</span>
                      <span class="date">7 अक्टूबर, 2026</span>
                    </div>
                  </div>
                </article>
                <article class="swiper-slide related-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/34/700/467"
                      alt="शहरों में विकास"
                    />
                  </a>
                  <div class="related-body">
                    <span class="story-cat">विकास</span>
                    <h4>
                      <a href="news-detail.html"
                        ><span class="story-exclusive">एक्सक्लूसिव</span>प्रमुख
                        शहरों में विकास कार्यों को मिली नई रफ्तार</a
                      >
                    </h4>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/43/60/60"
                        alt="भारत डेस्क"
                      />
                      <span class="name">भारत डेस्क</span>
                      <span class="date">7 अक्टूबर, 2026</span>
                    </div>
                  </div>
                </article>
                <article class="swiper-slide related-card">
                  <a href="news-detail.html" class="img">
                    <img
                      src="https://picsum.photos/id/37/700/467"
                      alt="शिक्षा में बदलाव"
                    />
                  </a>
                  <div class="related-body">
                    <span class="story-cat">शिक्षा</span>
                    <h4>
                      <a href="news-detail.html"
                        >शिक्षा के क्षेत्र में बड़े बदलाव की तैयारी, छात्रों के
                        लिए बढ़ेंगी नई सुविधाएं</a
                      >
                    </h4>
                    <div class="author">
                      <img
                        src="https://picsum.photos/id/44/60/60"
                        alt="PPN डेस्क"
                      />
                      <span class="name">PPN डेस्क</span>
                      <span class="date">6 अक्टूबर, 2026</span>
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
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/news-listing.blade.php ENDPATH**/ ?>