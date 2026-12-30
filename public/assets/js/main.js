function safe(name, fn) {
  try {
    fn();
  } catch (err) {
    console.error("[init error: " + name + "]", err);
  }
}

function qsa(selector, root) {
  return Array.prototype.slice.call(
    (root || document).querySelectorAll(selector),
  );
}

function findNear(el, selector) {
  var node = el.parentElement;
  while (node) {
    var found = node.querySelector(selector);
    if (found) return found;
    node = node.parentElement;
  }
  return null;
}

function navIn(el) {
  var wrap = el.closest ? el.closest(".swiper-wrap") : null;
  if (!wrap) return null;
  var prev = wrap.querySelector(".swiper-button .btn-prev");
  var next = wrap.querySelector(".swiper-button .btn-next");
  if (prev && next) return { prevEl: prev, nextEl: next };
  return null;
}

function bindLock(sw) {
  if (!sw || !sw.el) return;
  var wrap = sw.el.closest(".swiper-wrap");
  var box = wrap ? wrap.querySelector(".swiper-button") : null;
  if (!box) return;

  function toggle() {
    box.style.display = sw.isLocked ? "none" : "";
  }

  sw.on("lock", toggle);
  sw.on("unlock", toggle);
  sw.on("breakpoint", toggle);
  sw.on("resize", toggle);
  toggle();
}

function maxView(cfg) {
  var max = Number(cfg.slidesPerView) || 1;
  if (cfg.breakpoints) {
    Object.keys(cfg.breakpoints).forEach(function (bp) {
      var v = Number(cfg.breakpoints[bp].slidesPerView);
      if (v > max) max = v;
    });
  }
  return Math.ceil(max);
}

function slideCount(el) {
  return el.querySelectorAll(":scope > .swiper-wrapper > .swiper-slide").length;
}

function initOne(el, cfg, navPrefix) {
  if (!el) return null;
  if (el.swiper) return el.swiper;

  var keepLoop = cfg._keepLoop;
  var config = $.extend(true, {}, cfg);
  delete config._keepLoop;

  if (config.observer === undefined) {
    config.observer = true;
    config.observeParents = true;
  }
  if (config.watchOverflow === undefined) config.watchOverflow = true;

  if (config.loop && !keepLoop && slideCount(el) <= maxView(config)) {
    config.loop = false;
  }

  if (navPrefix) {
    var prev = findNear(el, "." + navPrefix + "-prev");
    var next = findNear(el, "." + navPrefix + "-next");
    if (prev && next) config.navigation = { prevEl: prev, nextEl: next };
  }

  if (!config.navigation) {
    var nav = navIn(el);
    if (nav) config.navigation = nav;
  }

  if (!config.pagination) {
    var pag = el.querySelector(":scope > .swiper-pagination");
    if (pag) config.pagination = { el: pag, clickable: true };
  }

  try {
    var sw = new Swiper(el, config);
    bindLock(sw);
    return sw;
  } catch (err) {
    console.error("[swiper error]", el, err);
    return null;
  }
}

function initAll(selector, cfg, navPrefix) {
  return qsa(selector).map(function (el) {
    return initOne(el, cfg, navPrefix);
  });
}

function refreshSwipers(scope) {
  qsa(".swiper, .swiper-container", scope).forEach(function (el) {
    if (el.swiper) el.swiper.update();
  });
}

function initMobileSliders() {
  var mq = window.matchMedia("(max-width: 1024px)");
  var items = qsa(".mSlider");
  if (!items.length) return;

  function apply() {
    items.forEach(function (el) {
      if (mq.matches) {
        if (!el.swiper) {
          initOne(el, {
            slidesPerView: Number(el.getAttribute("data-mview")) || 1.15,
            spaceBetween: 14,
            speed: 600,
            breakpoints: {
              541: {
                slidesPerView: Number(el.getAttribute("data-tview")) || 2.1,
                spaceBetween: 16,
              },
            },
          });
        }
      } else if (el.swiper) {
        el.swiper.destroy(true, true);
      }
    });
  }

  apply();
  if (mq.addEventListener) mq.addEventListener("change", apply);
  else mq.addListener(apply);
}

$(function () {
  safe("header-fixed", function () {
    if (!$("header").is(".header-fixed")) {
      $(window).on("scroll", function () {
        $(this).scrollTop() > 100
          ? $("header").addClass("header-fixed")
          : $("header").removeClass("header-fixed");
      });

      $(window).scrollTop() > 100
        ? $("header").addClass("header-fixed")
        : $("header").removeClass("header-fixed");
    }
  });

  safe("form-controls", function () {
    var formControls = $(".form-control");
    formControls.on("focus input change blur", throttle(handleForm));
    formControls.each(function () {
      handleForm.call(this);
    });
  });

  safe("nice-select", function () {
    niceSelect($);
    $("select").niceSelect();
  });

  safe("animations", function () {
    handleAnimations();
  });

  safe("whatsapp", function () {
    adjustWhatsAppUrls();
    $(window).resize(function () {
      adjustWhatsAppUrls();
    });
  });

  safe("count", function () {
    startCountAnimation();
    $(window).scroll(function () {
      startCountAnimation();
    });
  });

  safe("clone-tracks", function () {
    qsa(".marquee-track").forEach(function (track) {
      var list = track.querySelector(".marquee-list");
      if (!list || track.getAttribute("data-cloned")) return;
      var clone = list.cloneNode(true);
      clone.setAttribute("aria-hidden", "true");
      qsa("a", clone).forEach(function (a) {
        a.setAttribute("tabindex", "-1");
      });
      track.appendChild(clone);
      track.setAttribute("data-cloned", "1");
    });

    qsa(".tick-track").forEach(function (track) {
      if (track.getAttribute("data-cloned")) return;
      qsa(":scope > a", track).forEach(function (a) {
        var c = a.cloneNode(true);
        c.setAttribute("aria-hidden", "true");
        c.setAttribute("tabindex", "-1");
        track.appendChild(c);
      });
      track.setAttribute("data-cloned", "1");
    });
  });

  safe("ads-close", function () {
    $(document).on("click", "[data-ad-close]", function (e) {
      e.preventDefault();
      var $ad = $(this).closest("[data-ad]");
      $ad.addClass("is-closed");

      var $group = $ad.closest("[data-ad-group]");
      if ($group.length && !$group.find("[data-ad]:not(.is-closed)").length) {
        $group.addClass("is-closed");
      }

      requestAnimationFrame(function () {
        refreshSwipers(document);
        if (typeof ScrollTrigger !== "undefined") ScrollTrigger.refresh();
      });
    });
  });

  safe("tabs", function () {
    $(".tab-nav li").on("click", function () {
      var tab = $(this).data("tab");
      var $target = $('.tab-nav-content .tabs[data-tab="' + tab + '"]');

      $(this).addClass("active").siblings().removeClass("active");

      if ($target.length) {
        $target.addClass("active").siblings(".tabs").removeClass("active");

        requestAnimationFrame(function () {
          refreshSwipers($target[0]);
        });
        setTimeout(function () {
          refreshSwipers($target[0]);
        }, 80);
        setTimeout(function () {
          refreshSwipers($target[0]);
        }, 350);
      } else {
        $(".tab-nav-content .tabs").removeClass("active");
      }
    });
  });

  safe("data-scrollTo", function () {
    $(document).on("click", "[data-scrollTo]", function () {
      var headerheight =
        (parseInt($(":root").css("--headerpadding")) || 0) +
        (parseInt($(":root").css("--headerfixed")) || 0);

      var section = $(this).attr("data-scrollTo");

      if (section && $(section).length) {
        $("html, body")
          .stop()
          .animate(
            {
              scrollTop: $(section).offset().top - headerheight,
            },
            1000,
          );
      }
    });
  });

  function closeModel() {
    $(".overlay, .model, .ham-pop").removeClass("is-open");
    $("body, html").removeClass("overflow-hidden");

    setTimeout(function () {
      $(".model, .ham-pop").removeClass("is-booking is-enquire");
    }, 500);
  }

  safe("model", function () {
    $(document).on("click", "[data-model]", function () {
      var model = $(this).attr("data-model");
      var type = $(this).attr("data-type");
      openModel(model, type);
    });

    $(document).on("click", ".overlay, .close", function () {
      closeModel();
    });
  });

  function scrollToHash(hash) {
    var headerHeight = parseInt($(":root").css("--headerheight")) || 0;
    var $target;

    try {
      $target = $(hash);
    } catch (e) {
      return;
    }

    if (!$target.length) return;

    $("html, body")
      .stop()
      .animate(
        {
          scrollTop: $target.offset().top - headerHeight,
        },
        600,
      );
  }

  safe("scroll-to-hash", function () {
    if (window.location.hash) {
      scrollToHash(window.location.hash);
    }

    $(window).on("hashchange", function () {
      scrollToHash(window.location.hash);
      closeModel();
    });

    $(document).on("click", 'a[href^="#"]', function (e) {
      var hash = $(this).attr("href");

      if (hash.length > 1 && $(hash).length) {
        e.preventDefault();

        history.pushState(null, null, hash);
        scrollToHash(hash);
        closeModel();
      }
    });
  });

  safe("dropdown-ham", function () {
    $(".hasDropdown").click(function (e) {
      e.stopPropagation();

      var slideMenu = $(this).find(".dropdown-menu-ham");
      var plusIcon = $(this).find(".plu-ico");

      $(".dropdown-menu-ham").not(slideMenu).slideUp();
      $(".hasDropdown").not(this).removeClass("active");
      $(".plu-ico").not(plusIcon).removeClass("active");

      $(this).toggleClass("active");
      plusIcon.toggleClass("active");

      slideMenu.stop().slideToggle();
    });
  });

  safe("accordion", function () {
    $(".accordion-wrapper").each(function () {
      var $wrapper = $(this);

      $wrapper.find(".accordion-item").removeClass("active");
      $wrapper.find(".accordion-content").hide();
      $wrapper.find(".accordion-icon").text("+");

      var $firstItem = $wrapper.find(".accordion-item").first();
      $firstItem.addClass("active");
      $firstItem.find(".accordion-content").show();
      $firstItem.find(".accordion-icon").text("−");

      $wrapper.on("click", ".accordion-header", function () {
        var $item = $(this).closest(".accordion-item");
        var $content = $(this).siblings(".accordion-content");
        var isActive = $item.hasClass("active");

        $wrapper.find(".accordion-item").removeClass("active");
        $wrapper.find(".accordion-content").slideUp(300);
        $wrapper.find(".accordion-icon").text("+");

        if (!isActive) {
          $item.addClass("active");
          $content.slideDown(300);
          $item.find(".accordion-icon").text("−");
        }
      });
    });

    $(".expand-toggle input[type='checkbox']").on("change", function () {
      var $wrapper = $(this)
        .closest(".Itinerary, .listing-secI")
        .find(".accordion-wrapper");

      if ($(this).is(":checked")) {
        $wrapper.find(".accordion-item").addClass("active");
        $wrapper.find(".accordion-content").slideDown(300);
        $wrapper.find(".accordion-icon").text("−");
      } else {
        $wrapper.find(".accordion-item").removeClass("active");
        $wrapper.find(".accordion-content").slideUp(300);
        $wrapper.find(".accordion-icon").text("+");

        var $firstItem = $wrapper.find(".accordion-item").first();
        $firstItem.addClass("active");
        $firstItem.find(".accordion-content").show();
        $firstItem.find(".accordion-icon").text("−");
      }
    });
  });

  safe("video", function () {
    $("[data-video]").on("click", function (e) {
      e.preventDefault();
      e.stopPropagation();

      var src = $(this).attr("data-video");
      if (!src) return;

      if (src.includes("youtube.com/embed/")) {
        var videoId = src.split("embed/")[1].split("?")[0];
        src += "&autoplay=1&loop=1&playlist=" + videoId;
      }

      $("#iframe1").attr("src", src);
      $(".video-pop").addClass("is-open");
      $("body,html").addClass("overflow-hidden");
    });

    function closeVideoModal() {
      $(".video-pop").removeClass("is-open");
      $("#iframe1").attr("src", "");
      $("body,html").removeClass("overflow-hidden");
    }

    $(".video-pop .close-video").on("click", function (e) {
      e.preventDefault();
      closeVideoModal();
    });

    $(".overlay").on("click", function () {
      if ($(".video-pop").hasClass("is-open")) {
        closeVideoModal();
      }
    });
  });

  safe("logoSlider", function () {
    initAll(".logoSlider", {
      _keepLoop: true,
      loop: true,
      spaceBetween: 32,
      slidesPerView: 3,
      autoplay: {
        delay: 0,
        disableOnInteraction: false,
      },
      speed: 4000,
      allowTouchMove: false,
      breakpoints: {
        480: { slidesPerView: 3, spaceBetween: 16 },
        640: { slidesPerView: 3, spaceBetween: 20 },
        768: { slidesPerView: 5, spaceBetween: 20 },
        991: { slidesPerView: 6, spaceBetween: 20 },
        1280: { slidesPerView: 8, spaceBetween: 20 },
      },
    });
  });

  safe("fourSlider", function () {
    qsa(".fourSlider").forEach(function (el) {
      var wrap = el.closest(".swiper-wrap");

      if (wrap) {
        initOne(el, {
          loop: true,
          slidesPerView: 1.2,
          slidesPerGroup: 1,
          spaceBetween: 16,
          speed: 2000,
          autoplay: false,
          allowTouchMove: true,
          breakpoints: {
            480: { slidesPerView: 2, slidesPerGroup: 1, spaceBetween: 16 },
            640: { slidesPerView: 3, slidesPerGroup: 1, spaceBetween: 20 },
            768: { slidesPerView: 3, slidesPerGroup: 1, spaceBetween: 20 },
            991: { slidesPerView: 4, slidesPerGroup: 1, spaceBetween: 20 },
            1280: { slidesPerView: 4, slidesPerGroup: 1, spaceBetween: 20 },
          },
        });
      } else {
        initOne(el, {
          slidesPerView: 1.1,
          spaceBetween: 16,
          speed: 600,
          breakpoints: {
            541: { slidesPerView: 2, spaceBetween: 16 },
            1025: { slidesPerView: 4, spaceBetween: 16 },
            1281: { slidesPerView: 4, spaceBetween: 20 },
          },
        });
      }
    });
  });

  safe("fiveSlider", function () {
    initAll(".fiveSlider", {
      slidesPerView: 1.2,
      spaceBetween: 14,
      speed: 600,
      breakpoints: {
        0: { slidesPerView: 1.2, spaceBetween: 12 },
        541: { slidesPerView: 2.2, spaceBetween: 16 },
        769: { slidesPerView: 3, spaceBetween: 18 },
        1025: { slidesPerView: 5, spaceBetween: 20 },
        1281: { slidesPerView: 5, spaceBetween: 24 },
      },
    });
  });

  safe("thirdSlider", function () {
    initAll(".thirdSlider", {
      slidesPerView: 1.1,
      spaceBetween: 16,
      speed: 600,
      loop: true,
      breakpoints: {
        0: { slidesPerView: 1.2, spaceBetween: 12 },
        541: { slidesPerView: 2, spaceBetween: 20 },
        769: { slidesPerView: 3, spaceBetween: 20 },
        992: { slidesPerView: 3, spaceBetween: 22 },
        1281: { slidesPerView: 3, spaceBetween: 30 },
      },
    });
  });

  safe("gridSlider", function () {
    var gridSwipers = [];

    qsa(".gridSlider").forEach(function (el) {
      if (el.swiper) return;

      var cfg = {
        slidesPerView: 1.1,
        spaceBetween: 15,
        grid: { rows: 2, fill: "row" },
        speed: 600,
        watchOverflow: true,
        observer: true,
        observeParents: true,
        observeSlideChildren: true,
        breakpoints: {
          0: { slidesPerView: 1.1, spaceBetween: 15, grid: { rows: 2, fill: "row" } },
          541: { slidesPerView: 2, spaceBetween: 20, grid: { rows: 2, fill: "row" } },
          1025: { slidesPerView: 4, spaceBetween: 20, grid: { rows: 2, fill: "row" } },
          1281: { slidesPerView: 4, spaceBetween: 24, grid: { rows: 2, fill: "row" } },
        },
      };

      var nav = navIn(el);
      if (nav) cfg.navigation = nav;

      var sw = new Swiper(el, cfg);
      bindLock(sw);
      gridSwipers.push(sw);
    });

    function refreshActiveTab() {
      requestAnimationFrame(function () {
        setTimeout(function () {
          gridSwipers.forEach(function (sw) {
            if (sw.el.offsetParent !== null) {
              sw.updateSize();
              sw.updateSlides();
              sw.updateProgress();
              sw.updateSlidesClasses();
              sw.update();
            }
          });
        }, 50);
      });
    }

    document.querySelectorAll(".tab-nav li").forEach(function (li) {
      li.addEventListener("click", refreshActiveTab);
    });

    refreshActiveTab();
  });

  safe("leftSlider", function () {
    initAll(
      ".leftSlider",
      {
        slidesPerView: 1,
        loop: true,
        spaceBetween: 20,
        speed: 700,
        autoplay: {
          delay: 4000,
          disableOnInteraction: false,
        },
      },
      "leftSlider",
    );
  });

  safe("sideSlider", function () {
    initAll(
      ".sideSlider",
      {
        slidesPerView: 1,
        loop: true,
        spaceBetween: 20,
        speed: 700,
        autoplay: {
          delay: 4000,
          disableOnInteraction: false,
        },
      },
      "sideSlider",
    );
  });

  safe("singleSlider", function () {
    initAll(".singleSlider", {
      slidesPerView: 1,
      spaceBetween: 20,
      speed: 700,
      loop: true,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
    });
  });

  safe("twoSlider", function () {
    initAll(
      ".twoSlider",
      {
        speed: 1000,
        breakpoints: {
          0: { slidesPerView: 1.2, spaceBetween: 20 },
          640: { slidesPerView: 1.2, spaceBetween: 10 },
          1280: { slidesPerView: 2, spaceBetween: 20 },
        },
      },
      "twoSlider",
    );
  });

  safe("centerSlider", function () {
    initAll(
      ".centerSlider",
      {
        centeredSlides: true,
        centeredSlidesBounds: true,
        slidesOffsetAfter: 120,
        loop: true,
        breakpoints: {
          0: { slidesPerView: 1.2, spaceBetween: 10, speed: 1000 },
          520: { slidesPerView: 1.2, spaceBetween: 10, speed: 1000 },
          769: { slidesPerView: 2.3, spaceBetween: 20, speed: 1000 },
          991: { slidesPerView: 2.3, spaceBetween: 60, speed: 1000 },
          1100: { slidesPerView: 2.3, spaceBetween: 60, speed: 1000 },
        },
      },
      "centerSlider",
    );
  });

  safe("mobileSliders", function () {
    initMobileSliders();
  });

  safe("otp", function () {
    var bkBtn = document.querySelector(".bk_btn");
    if (bkBtn) {
      bkBtn.addEventListener("click", function () {
        var login = document.querySelector(".login-wrap");
        var otp = document.querySelector(".otp-field");
        if (login) login.style.display = "flex";
        if (otp) otp.style.display = "none";
      });
    }

    $(".otpInput input")
      .on("input", function () {
        this.value = this.value.replace(/\D/g, "");
        $(this).next("input").focus();
      })
      .on("keydown", function (e) {
        if (e.key === "Backspace" && !this.value) $(this).prev("input").focus();
      });

    $(".otpInput").on("paste", function (e) {
      var p = e.originalEvent.clipboardData.getData("text").replace(/\D/g, "");
      $(this)
        .find("input")
        .val(function (i) {
          return p[i] || "";
        });
      $(this).find("input").eq(Math.min(p.length, 3)).focus();
    });
  });
});

$(function () {
  safe("fancybox", function () {
    Fancybox.bind("[data-fancybox]", {
      autoStart: false,
      contentClick: "iterateZoom",
      Images: {
        Panzoom: {
          maxScale: 3,
        },
      },
      keyboard: true,
      Thumbs: true,
      Toolbar: {
        display: {
          left: ["infobar"],
          middle: ["toggle1to1", "rotateCCW", "rotateCW"],
          right: ["close"],
          bottom: [],
        },
      },
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  safe("file-upload", function () {
    document
      .querySelectorAll(".file-upload input[type='file']")
      .forEach(function (input) {
        var wrapper = input.closest(".file-upload");
        var label = wrapper.querySelector(".label");
        if (!label) return;
        var defaultText = label.textContent;

        input.addEventListener("change", function () {
          if (this.files.length > 0) {
            label.textContent = this.files[0].name;
            wrapper.classList.add("has-file");
          } else {
            label.textContent = defaultText;
            wrapper.classList.remove("has-file");
          }
        });
      });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  safe("notification", function () {
    var closeBtn = document.querySelector(".notification .close");
    var notification = document.querySelector(".notification");
    if (!closeBtn || !notification) return;

    closeBtn.addEventListener("click", function () {
      notification.classList.add("hide");
    });
  });
});

(function () {
  safe("word-rotator", function () {
    var words = document.querySelectorAll(".home-banner .word-rotator-word");
    if (!words.length) return;

    var reduceMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)",
    ).matches;
    if (reduceMotion) return;

    var currentIndex = 0;
    var ROTATE_INTERVAL = 2000;
    var TRANSITION_DURATION = 650;

    setInterval(function () {
      var current = words[currentIndex];
      var nextIndex = (currentIndex + 1) % words.length;
      var next = words[nextIndex];

      current.classList.remove("is-active");
      current.classList.add("is-prev");

      next.classList.add("is-active");

      setTimeout(function () {
        current.classList.add("no-transition");
        current.classList.remove("is-prev");
        void current.offsetWidth;
        current.classList.remove("no-transition");
      }, TRANSITION_DURATION);

      currentIndex = nextIndex;
    }, ROTATE_INTERVAL);
  });
})();

document.addEventListener("DOMContentLoaded", function () {
  safe("secD", function () {
    if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined")
      return;

    var pinWrap = document.querySelector(".secD-pin");
    if (!pinWrap || !document.querySelector(".secD-swiper")) return;

    gsap.registerPlugin(ScrollTrigger);
    if (window.ScrollToPlugin) gsap.registerPlugin(window.ScrollToPlugin);

    var links = document.querySelectorAll(".secD-links li");
    var fill = document.querySelector(".secD-progress .progress-line span");
    var current = document.querySelector(".progress-current");
    var pad = function (n) {
      return String(n + 1).padStart(2, "0");
    };

    var kenBurns = null;

    var animateSlide = function (slideEl) {
      if (!slideEl) return;
      var img = slideEl.querySelector("img");
      var num = slideEl.querySelector(".card-index");
      var targets = slideEl.querySelectorAll(".visual-panel > *");
      var ctaTargets = slideEl.querySelectorAll(".visual-cta-inner > *");

      if (kenBurns) kenBurns.kill();

      if (targets.length) {
        gsap.set(targets, { y: 20, opacity: 0 });
        gsap.to(targets, {
          y: 0,
          opacity: 1,
          duration: 0.6,
          ease: "power2.out",
          stagger: 0.07,
          delay: 0.15,
        });
      }

      if (num) {
        gsap.set(num, { opacity: 0, x: 12 });
        gsap.to(num, {
          opacity: 1,
          x: 0,
          duration: 0.6,
          ease: "power2.out",
          delay: 0.05,
        });
      }

      if (img) {
        kenBurns = gsap.fromTo(
          img,
          { scale: 1.16 },
          { scale: 1.04, duration: 3.5, ease: "none" },
        );
      }

      if (ctaTargets.length) {
        gsap.set(ctaTargets, { y: 20, opacity: 0 });
        gsap.to(ctaTargets, {
          y: 0,
          opacity: 1,
          duration: 0.6,
          ease: "power2.out",
          stagger: 0.08,
          delay: 0.15,
        });
      }
    };

    var swiper = initOne(document.querySelector(".secD-swiper"), {
      direction: "vertical",
      slidesPerView: 1,
      spaceBetween: 20,
      speed: 750,
      allowTouchMove: true,
      observer: false,
      on: {
        init: function (sw) {
          animateSlide(sw.slides[sw.activeIndex]);
        },
        slideChangeTransitionEnd: function (sw) {
          animateSlide(sw.slides[sw.activeIndex]);
        },
      },
    });

    if (!swiper) return;

    var total = swiper.slides.length;

    var setActive = function (i) {
      var isCta = i >= links.length;

      links.forEach(function (li, n) {
        li.classList.toggle("active", n === i);
      });

      if (fill) {
        fill.style.width = isCta
          ? "100%"
          : ((i + 1) / links.length) * 100 + "%";
      }
      if (current) {
        current.textContent = isCta ? pad(links.length - 1) : pad(i);
      }
    };

    ScrollTrigger.create({
      trigger: pinWrap,
      start: "top top",
      end: function () {
        return "+=" + window.innerHeight * (total - 1) * 0.85;
      },
      pin: true,
      scrub: 0.6,
      anticipatePin: 1,
      onUpdate: function (self) {
        var idx = Math.min(total - 1, Math.round(self.progress * (total - 1)));
        if (idx !== swiper.activeIndex) {
          swiper.slideTo(idx);
          setActive(idx);
        }
      },
    });

    links.forEach(function (li) {
      li.addEventListener("click", function () {
        var i = Number(li.dataset.index);
        var trigger = ScrollTrigger.getAll().find(function (t) {
          return t.trigger === pinWrap;
        });
        if (!trigger) return;

        var targetProgress = i / (total - 1);
        var targetScroll =
          trigger.start + (trigger.end - trigger.start) * targetProgress;

        if (window.ScrollToPlugin) {
          gsap.to(window, {
            scrollTo: targetScroll,
            duration: 0.9,
            ease: "power2.inOut",
          });
        } else {
          $("html, body").stop().animate({ scrollTop: targetScroll }, 900);
        }
      });
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  safe("secF", function () {
    var rows = document.querySelectorAll(".secF-row");
    if (!rows.length) return;

    rows.forEach(function (row) {
      var preview = row.querySelector(".row-preview");
      if (!preview) return;

      row.addEventListener("mousemove", function (e) {
        if (window.innerWidth <= 767) return;

        var rect = row.getBoundingClientRect();
        var x = e.clientX - rect.left;
        var y = e.clientY - rect.top;

        var moveX = (x / rect.width - 0.5) * 18;
        var moveY = (y / rect.height - 0.5) * 12;

        preview.style.marginLeft = moveX + "px";
        preview.style.marginTop = moveY + "px";
      });

      row.addEventListener("mouseenter", function () {
        if (window.innerWidth <= 767) return;

        preview.style.opacity = "1";
        preview.style.visibility = "visible";
      });

      row.addEventListener("mouseleave", function () {
        if (window.innerWidth <= 767) return;

        preview.style.marginLeft = "0px";
        preview.style.marginTop = "0px";

        preview.style.opacity = "0";
        preview.style.visibility = "hidden";
      });
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  safe("resultsSwiper", function () {
    initAll(
      ".resultsSwiper",
      {
        slidesPerView: 1,
        spaceBetween: 0,
        speed: 550,
        autoHeight: true,
        allowTouchMove: false,
        on: {
          slideChange: function () {
            var current = String(this.activeIndex + 1).padStart(2, "0");
            var currentEl = document.querySelector(".count-current");
            if (currentEl) currentEl.textContent = current;
          },
          init: function () {
            var total = String(this.slides.length).padStart(2, "0");
            var totalEl = document.querySelector(".count-total");
            if (totalEl) totalEl.textContent = total;
          },
        },
      },
      "resultsSwiper",
    );
  });

  safe("compare", function () {
    document.querySelectorAll("[data-compare]").forEach(function (compare) {
      var handle = compare.querySelector("[data-handle]");
      if (!handle) return;
      var dragging = false;

      function setPosition(clientX) {
        var rect = compare.getBoundingClientRect();
        var pos = ((clientX - rect.left) / rect.width) * 100;
        pos = Math.max(0, Math.min(100, pos));
        compare.style.setProperty("--pos", pos + "%");
      }

      handle.addEventListener("pointerdown", function (e) {
        dragging = true;
        handle.setPointerCapture(e.pointerId);
      });
      window.addEventListener("pointermove", function (e) {
        if (dragging) setPosition(e.clientX);
      });
      window.addEventListener("pointerup", function () {
        dragging = false;
      });

      compare.addEventListener("click", function (e) {
        setPosition(e.clientX);
      });
      compare.addEventListener(
        "touchmove",
        function (e) {
          if (e.touches[0]) setPosition(e.touches[0].clientX);
        },
        { passive: true },
      );
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  safe("processSwiper", function () {
    var numItems = document.querySelectorAll(".num-item");
    var progressFill = document.querySelector("[data-progress-fill]");

    function setActive(index) {
      numItems.forEach(function (item, i) {
        item.classList.toggle("is-active", i === index);
      });

      if (progressFill) {
        progressFill.style.transform = "translateY(" + index * 100 + "%)";
      }

      var current = String(index + 1).padStart(2, "0");
      var currentEl = document.querySelector(".count-current");
      if (currentEl) currentEl.textContent = current;
    }

    var processSwiper = initOne(
      document.querySelector(".processSwiper"),
      {
        direction: "vertical",
        slidesPerView: 1,
        spaceBetween: 0,
        speed: 650,
        mousewheel: {
          forceToAxis: true,
          sensitivity: 1,
          releaseOnEdges: true,
          thresholdDelta: 6,
          thresholdTime: 300,
        },
        on: {
          slideChange: function () {
            setActive(this.activeIndex);
          },
          init: function () {
            setActive(0);
          },
        },
      },
      "processSwiper",
    );

    if (!processSwiper) return;

    numItems.forEach(function (item) {
      item.addEventListener("click", function () {
        var target = parseInt(item.getAttribute("data-num-target"), 10);
        processSwiper.slideTo(target);
      });
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  safe("team-slider", function () {
    var el = document.querySelector(".team-slider");
    if (!el) return;

    new Swiper(el, {
      slidesPerView: 2,
      spaceBetween: 16,
      navigation: {
        nextEl: ".team-next",
        prevEl: ".team-prev",
      },
      breakpoints: {
        540: { slidesPerView: 2, spaceBetween: 16 },
        1024: { slidesPerView: 3, spaceBetween: 20 },
        1280: { slidesPerView: 4, spaceBetween: 24 },
      },
    });
  });

  safe("journey-slider", function () {
    var el = document.querySelector(".journey-slider");
    if (!el) return;

    new Swiper(el, {
      slidesPerView: 1.2,
      spaceBetween: 16,
      centeredSlides: true,
      initialSlide: 2,
      grabCursor: true,
      slideToClickedSlide: true,
      speed: 600,
      navigation: {
        nextEl: ".journey-next",
        prevEl: ".journey-prev",
      },
      mousewheel: {
        forceToAxis: true,
      },
      keyboard: {
        enabled: true,
      },
      breakpoints: {
        540: { slidesPerView: 2, spaceBetween: 16 },
        1024: { slidesPerView: 3, spaceBetween: 24 },
      },
    });
  });

  safe("relatedSlider", function () {
    var el = document.querySelector(".relatedSlider");
    if (!el) return;

    new Swiper(el, {
      slidesPerView: 1.2,
      spaceBetween: 20,
      speed: 2000,
      navigation: {
        prevEl: ".related-sec .btn-prev",
        nextEl: ".related-sec .btn-next",
      },
      pagination: {
        el: ".related-sec .swiper-pagination",
        clickable: true,
      },
      breakpoints: {
        640: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
      },
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  safe("testimonials", function () {
    initAll(
      ".TestimonialSlider",
      {
        slidesPerView: 3,
        spaceBetween: 24,
        loop: true,
        speed: 600,
        breakpoints: {
          0: { slidesPerView: 1 },
          768: { slidesPerView: 2 },
          1024: { slidesPerView: 3 },
        },
      },
      "TestimonialSlider",
    );
  });
});

window.addEventListener("load", function () {
  safe("load-refresh", function () {
    refreshSwipers(document);
    if (typeof ScrollTrigger !== "undefined") ScrollTrigger.refresh();
  });
});

document.addEventListener("DOMContentLoaded", function () {
  var header = document.querySelector("header");
  if (!header) return;

  var root = document.documentElement;
  var lock = "overflow-hidden";

  var pop = header.querySelector(".search-pop");
  var input = header.querySelector(".search-input");
  var results = header.querySelector(".search-results");
  var items = results ? results.querySelectorAll(".search-item") : [];
  var hasEmptyMsg = results && results.querySelector(".search-empty");

  var bar = header.querySelector(".brand-bar");
  var inner = header.querySelector(".brand-inner");

  function setBarHeight() {
    if (bar && inner) bar.style.minHeight = inner.offsetHeight + "px";
  }

  if (bar && inner) {
    setBarHeight();
    window.addEventListener("load", setBarHeight);
    window.addEventListener("resize", setBarHeight);
    header.querySelectorAll(".logo img").forEach(function (img) {
      img.addEventListener("load", setBarHeight);
    });
  }

  function lockScroll(state) {
    var method = state ? "add" : "remove";
    root.classList[method](lock);
    document.body.classList[method](lock);
  }

  function renderResults(q) {
    if (!results) return;
    q = (q || "").trim().toLowerCase();

    if (!q) {
      results.setAttribute("data-state", "idle");
      items.forEach(function (li) {
        li.hidden = false;
      });
      return;
    }

    var count = 0;
    items.forEach(function (li) {
      var cat = li.querySelector(".cat");
      var title = li.querySelector(".title");
      var text = (
        (cat ? cat.textContent : "") +
        " " +
        (title ? title.textContent : "")
      ).toLowerCase();
      var match = text.indexOf(q) > -1;
      li.hidden = !match;
      if (match) count++;
    });

    if (count) {
      results.setAttribute("data-state", "found");
    } else {
      if (!hasEmptyMsg) {
        items.forEach(function (li, i) {
          li.hidden = i >= 5;
        });
      }
      results.setAttribute("data-state", "empty");
    }
  }

  function openSearch() {
    if (!pop) return;
    pop.classList.add("is-open");
    pop.setAttribute("aria-hidden", "false");
    lockScroll(true);
    renderResults(input ? input.value : "");
    setTimeout(function () {
      if (input) input.focus();
    }, 150);
  }

  function closeSearch() {
    if (!pop) return;
    pop.classList.remove("is-open");
    pop.setAttribute("aria-hidden", "true");
    lockScroll(false);
    if (input) input.value = "";
    renderResults("");
  }

  document.addEventListener("click", function (e) {
    var t = e.target;
    if (!t || !t.closest) return;

    if (t.closest("[data-search-open]")) {
      e.preventDefault();
      openSearch();
    } else if (t.closest("[data-search-close]")) {
      e.preventDefault();
      closeSearch();
    } else if (t === pop) {
      closeSearch();
    }
  });

  if (input) {
    input.addEventListener("input", function () {
      renderResults(this.value);
    });
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && pop && pop.classList.contains("is-open")) {
      closeSearch();
    }
  });

  renderResults("");
});

(function () {
  if (window.__adxBound) return;
  window.__adxBound = true;
  document.addEventListener("click", function (e) {
    var target = e.target;
    if (!target || !target.closest) return;
    var btn = target.closest("[data-ad-close]");
    if (!btn) return;
    var wrap = btn.closest("[data-ad]");
    if (!wrap) return;
    e.preventDefault();
    wrap.remove();
  });
})();

document.addEventListener("DOMContentLoaded", function () {
  var nav = document.querySelector(".m-nav");
  if (!nav) return;

  var last = window.pageYOffset;

  window.addEventListener(
    "scroll",
    function () {
      var y = window.pageYOffset;
      if (y > last + 8 && y > 200) {
        nav.classList.add("is-hidden");
      } else if (y < last - 8) {
        nav.classList.remove("is-hidden");
      }
      last = y;
    },
    { passive: true },
  );
});