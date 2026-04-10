/* Validation form */
validateForm("validation-contact");
validateForm("validation-newsletter");
validateForm("create-order");
// validateForm('validation-user');

NN_FRAMEWORK.Random = function () {
  // setTimeout(function () {
  // 	$("#loader-wrapper").addClass('show1')
  // }, 1000);
  // setTimeout(function () {
  // 	$('#loader-wrapper').remove()
  // }, 3000);

  $(window).bind("load", function () {
    $(".peShiner").each(function () {
      var _id = $(this).data("id");
      var api = $(".peShiner-" + _id).peShiner({
        api: true,
        paused: true,
        reverse: true,
        repeat: 1,
        color: "monoHL", // fire,fireHL,lime,limeHL,ocean,oceanHL,purple,purpleHL,sepia,sepiaHL,mono,monoHL,steel,white,black,red,redHL,green,greenHL,blue,blueHL
      });
      api.resume();
    });
  });

  Fancybox.bind("[data-fancybox]", {});
};
NN_FRAMEWORK.AOS = function () {
  function onElementHeightChange(elm, callback) {
    var lastHeight = elm.clientHeight;
    var newHeight;

    (function run() {
      newHeight = elm.clientHeight;
      if (lastHeight !== newHeight) callback();
      lastHeight = newHeight;

      if (elm.onElementHeightChangeTimer) {
        clearTimeout(elm.onElementHeightChangeTimer);
      }

      elm.onElementHeightChangeTimer = setTimeout(run, 500);
    })();
  }
  AOS.init({
    duration: 1000,
    once: true,
  });
  onElementHeightChange(document.body, function () {
    AOS.refresh();
  });
};

NN_FRAMEWORK.Splide = function () {
  // const { Grid } = window.splide.Extensions;

  if (isExist($(".splide.newsnb:not(.is-initialized)"))) {
    $(".splide.newsnb:not(.is-initialized)").each(function () {
      new Splide(this, {
        lazyLoad: "nearby",
        pauseOnHover: false,
        pauseOnFocus: false,
        type: "slide",
        rewind: true,
        autoplay: true,
        interval: 2500,
        perPage: 3,
        perMove: 1,
        gap: 20,
        pagination: false,
        arrows: false,
        breakpoints: {
          600: {
            perPage: 1,
            gap: 15,
          },
        },
      }).mount();
    });
  }

  if (isExist($(".splide.ajaxProduct:not(.is-initialized)"))) {
    $(".splide.ajaxProduct:not(.is-initialized)").each(function () {
      new Splide(this, {
        lazyLoad: "nearby",
        pauseOnHover: false,
        pauseOnFocus: false,
        type: "slide",
        rewind: true,
        autoplay: true,
        interval: 2500,
        perPage: 4,
        perMove: 1,
        gap: 20,
        pagination: false,
        arrows: true,
        breakpoints: {
          769: {
            perPage: 2,
            gap: 15,
          },
        },
      }).mount();
    });
  }

  if (isExist($(".splide.doitac:not(.is-initialized)"))) {
    new Splide(".splide.doitac", {
      lazyLoad: "nearby",
      pauseOnHover: false,
      pauseOnFocus: false,
      type: "slide",
      rewind: true,
      autoplay: true,
      interval: 2500,
      perPage: 6,
      perMove: 1,
      gap: 10,
      pagination: false,
      arrows: false,
    }).mount();
  }

  if (isExist($(".splide.slideshow:not(.is-initialized)"))) {
    new Splide(".splide.slideshow", {
      lazyLoad: "nearby",
      pauseOnHover: false,
      pauseOnFocus: false,
      type: "slide",
      rewind: true,
      autoplay: true,
      interval: 2500,
      perPage: 1,
      perMove: 1,
      gap: 0,
      pagination: true,
      arrows: false,
    }).mount();
  }

  if (isExist($(".splide.vertical:not(.is-initialized)"))) {
    var splide = new Splide(".splide.vertical", {
      lazyLoad: "nearby",
      pauseOnHover: false,
      pauseOnFocus: false,
      type: "slide",
      rewind: true,
      autoplay: true,
      interval: 2500,
      pagination: false,
      arrows: false,
      perPage: 2,
      perMove: 1,
      gap: 10,
      pauseOnHover: true,
      direction: "ttb",
      height: "auto",
      drag: true, //free
    });
    splide.on("ready", function () {
      let totalGap = splide.options.gap * (splide.options.perPage - 1);
      let firstSlide = splide.Components.Slides.getAt(0).slide;
      let containerHeight =
        splide.options.perPage * firstSlide.clientHeight + 1 + totalGap;
      splide.options = {
        height: containerHeight + "px",
      };
    });
    splide.mount();
  }

  if (isExist($(".splide.prodetailThumb:not(.is-initialized)"))) {
    let prodetailThumb = new Splide(".splide.prodetailThumb", {
      lazyLoad: "nearby",
      pauseOnHover: false,
      pauseOnFocus: false,
      type: "slide",
      rewind: true,
      pagination: false,
      arrows: false,
      gap: 15,
    });

    if (isExist($(".splide.prodetailNav:not(.is-initialized)"))) {
      let prodetailNav = new Splide(".splide.prodetailNav", {
        lazyLoad: "nearby",
        pauseOnHover: false,
        pauseOnFocus: false,
        type: "slide",
        perPage: 5,
        perMove: 1,
        gap: 10,
        pagination: false,
        arrows: false,
        isNavigation: true,
      });

      prodetailThumb.on("move", function (newIndex) {
        let newVerticalIndex = (newIndex + 1) % prodetailNav.length;
        prodetailNav.go(newVerticalIndex);
      });

      const navSlides = document.querySelectorAll(
        ".splide.prodetailNav .splide__slide",
      );
      navSlides.forEach((slide, index) => {
        slide.addEventListener("click", () => {
          prodetailThumb.go(index);
        });
      });

      prodetailNav.mount();
    }

    prodetailThumb.mount();
  }
};
/* Load name input file */
NN_FRAMEWORK.loadNameInputFile = function () {
  if (isExist($(".custom-file input[type=file]"))) {
    $("body").on("change", ".custom-file input[type=file]", function () {
      var fileName = $(this).val();
      fileName = fileName.substr(
        fileName.lastIndexOf("\\") + 1,
        fileName.length,
      );
      $(this).siblings("label").html(fileName);
    });
  }
};

/* Back to top */
NN_FRAMEWORK.GoTop = function () {
  var progressPath = document.querySelector(".progress-wrap path");
  var pathLength = progressPath.getTotalLength();
  progressPath.style.transition = progressPath.style.WebkitTransition = "none";
  progressPath.style.strokeDasharray = pathLength + " " + pathLength;
  progressPath.style.strokeDashoffset = pathLength;
  progressPath.getBoundingClientRect();
  progressPath.style.transition = progressPath.style.WebkitTransition =
    "stroke-dashoffset 10ms linear";
  var updateProgress = function () {
    var scroll = $(window).scrollTop();
    var height = $(document).height() - $(window).height();
    var progress = pathLength - (scroll * pathLength) / height;
    progressPath.style.strokeDashoffset = progress;
  };
  updateProgress();
  $(window).scroll(updateProgress);
  var offset = 150;
  var duration = 550;
  $(window).on("scroll", function () {
    if ($(this).scrollTop() > offset) {
      $(".progress-wrap").addClass("active-progress");
    } else {
      $(".progress-wrap").removeClass("active-progress");
    }
  });
  $(".progress-wrap").on("click", function (event) {
    event.preventDefault();
    $("html, body").animate(
      {
        scrollTop: 0,
      },
      duration,
    );
    return false;
  });

  $("body").on("click", ".scrollToTopMobile", function () {
    $("html, body").animate(
      {
        scrollTop: 0,
      },
      0,
    );
    return false;
  });
};

/* Menu */
NN_FRAMEWORK.Menu = function () {
  if (isExist($(".plus-nClick"))) {
    $(".plus-nClick").click(function (e) {
      e.preventDefault();
      $(this).parents(".has-submenu").toggleClass("opened");
      $(this).parents(".has-submenu").children("ul").slideToggle(200);
    });

    $("li.has-submenu").each(function () {
      if (isExist($(this).find("ul"))) {
        $(this).find("a > span").show();
      }
    });
  }

  if (isExist($(".menu_lvl"))) {
    $(".menu_lvl > ul > li").hover(function () {
      var vitri = $(this).position().top;
      $(this)
        .find(".menu_lvl")
        .css({
          top: vitri + "px",
        });
    });
  }

  if (isExist($(".slide_wrap"))) {
    $(window).scroll(function () {
      if ($(window).scrollTop() >= $(".slide_wrap").height() / 2) {
        $(".menu").addClass("menu_fix");
      } else {
        $(".menu").removeClass("menu_fix");
      }
    });
  }

  /* Menu remove empty ul */
  if (isExist($(".menu"))) {
    $(".menu ul li a").each(function () {
      $this = $(this);

      if (!isExist($this.next("ul").find("li"))) {
        $this.next("ul").remove();
        $this.removeClass("has-child");
      }
    });
  }

  /* Mmenu */
  // if (isExist($('nav#menu'))) {
  // 	$('nav#menu').mmenu({
  // 		extensions: ['border-full', 'position-left', 'position-front']
  // 	});
  // }

  /* Menu mobile */
  var menu_mobi = $("ul.menu_desktop").html();
  $(".load-menu").append("<ul>" + menu_mobi + "</ul>");
  $(".load-menu ul li").removeClass();

  $(".menu_mobi_add ul li").each(function (index, element) {
    if ($(this).children("div").children("ul").children("li").length > 0) {
      $(this).children("a").append('<i class="fas fa-chevron-right"></i>');
    }
  });
  $(".menu_mobi_add ul li a i").click(function () {
    if ($(this).parent("a").hasClass("active2")) {
      $(this).parent("a").removeClass("active2");
      if (
        $(this)
          .parent("a")
          .parent("li")
          .children("div")
          .children("ul")
          .children("li").length > 0
      ) {
        $(this)
          .parent("a")
          .parent("li")
          .children("div")
          .children("ul")
          .hide(300);
        return false;
      }
    } else {
      $(this).parent("a").addClass("active2");
      if (
        $(this).parents("li").children("div").children("ul").children("li")
          .length > 0
      ) {
        $(".menu_m ul li ul").hide(0);
        $(this).parents("li").children("div").children("ul").show(300);
        return false;
      }
    }
  });

  $(".icon_menu_mobi,.close_menu,.menu_baophu,#mmenu_trigger").click(
    function () {
      if ($(".menu_mobi_add").hasClass("menu_mobi_active")) {
        $(".menu_mobi_add").removeClass("menu_mobi_active");
        $(".menu_baophu").fadeOut(300);
      } else {
        $(".menu_mobi_add").addClass("menu_mobi_active");
        $(".menu_baophu").fadeIn(300);
      }
      return false;
    },
  );
};

/* Tools */
NN_FRAMEWORK.Tools = function () {
  if (isExist($(".toolbar"))) {
    $(".footer").css({
      marginBottom: $(".toolbar").innerHeight(),
    });
  }
};

/* Popup */
NN_FRAMEWORK.Popup = function () {
  if (isExist($("#popup"))) {
    validateForm("validation-popup");
    $("#popup").modal("show");
  }
};

/* Wow */
NN_FRAMEWORK.Wows = function () {
  new WOW().init();
};

/* Search */
NN_FRAMEWORK.Search = function () {
  if (isExist($(".icon-search"))) {
    $(".icon-search").find(".normal").show();
    $(".icon-search").find(".close").hide();

    $(".icon-search").click(function () {
      if ($(this).hasClass("active")) {
        $(this).removeClass("active");
        $(this).find(".normal").show();
        $(this).find(".close").hide();
        $(".search-grid").stop(true, true).animate(
          {
            opacity: "0",
            width: "0px",
          },
          200,
        );
      } else {
        $(this).addClass("active");
        $(this).find(".normal").hide();
        $(this).find(".close").show();
        $(".search-grid").stop(true, true).animate(
          {
            opacity: "1",
            width: "230px",
          },
          200,
        );
      }
      document.getElementById($(this).next().find("input").attr("id")).focus();
    });
  }

  if (isExist($(".search-auto"))) {
    $(".show-search").hide();
    $(".search-auto").keyup(function () {
      $keyword = $(this).val();
      if ($keyword.length >= 2) {
        $.get("tim-kiem-goi-y?keyword=" + $keyword, function (data) {
          if (data) {
            $(".show-search").show();
            $(".show-search").html(data);
          }
        });
      }
    });
  }
};

NN_FRAMEWORK.SwiperData = function (obj) {
  if (!isExist(obj)) return false;
  var name = obj.attr("data-swiper-name") || "swiper";
  var thumbs = obj.attr("data-swiper-thumbs");
  var more = obj.attr("data-swiper");

  if (more && more.search("|") >= 0) {
    more = more.split("|");
    var on = more.reduce((a, b) => {
      if (b.search("{") < 0) {
        var c = {
          [b.split(":")[0]]: useStrict(b.split(":")[1]),
        };
      } else {
        const b1 = String(b.split(":", 1));
        const b2 = useStrict(
          b.slice(String(b.split(":", 1)).length + 1).trim(),
        );
        var c = {
          [b1]: b2,
        };
      }
      return Object.assign({}, a, c);
    }, {});
  } else {
    on = "";
  }
  if (thumbs) {
    on.thumbs = {
      swiper: window[thumbs],
    };
  }

  window[name] = new Swiper(obj[0], on);

  if (window[name].passedParams.breakpoints) {
    if (window[name].params.direction == "vertical") {
      const entries = Object.entries(window[name].passedParams.breakpoints);

      function setHeight() {
        var height = obj.find(".item").outerHeight();
        var countItem = obj.find(".item").length;
        entries.forEach((v) => {
          var Breakpoint = v[0] > 0 ? v[0] : 0;
          if (Breakpoint > 0 && Breakpoint == window[name].currentBreakpoint) {
            var items =
              v[1].slidesPerView != undefined ? v[1].slidesPerView : 0;
            var margin = v[1].spaceBetween != undefined ? v[1].spaceBetween : 0;
          } else if (window[name].currentBreakpoint == "max") {
            var items = window[name].passedParams.slidesPerView;
            var margin = window[name].passedParams.spaceBetween;
          }
          if (window[name].params.direction == "vertical") {
            if (countItem < items) {
              obj.css({
                height: height * countItem + (countItem - 1) * margin,
              });
              obj.find(".swiper-slide").addClass("h-auto");
            } else {
              obj.css({
                height: height * items + (items - 1) * margin,
              });
            }
            window[name].update();
          } else {
            obj.css({
              height: "",
            });
            window[name].update();
          }
        });
      }
      setHeight();
      $(window).resize(setHeight());
    }
  } else {
    if (window[name].params.direction == "vertical") {
      function setHeight() {
        var height = obj.find(".item").outerHeight();
        var countItem = obj.find(".item").length;
        var items = window[name].passedParams.slidesPerView;
        var margin = window[name].passedParams.spaceBetween;
        if (countItem < items) {
          obj.css({
            height: height * countItem + (countItem - 1) * margin,
          });
          obj.find(".swiper-slide").addClass("h-auto");
        } else {
          obj.css({
            height: height * items + (items - 1) * margin,
          });
        }
        window[name].update();
      }
      setHeight();
      $(window).resize(setHeight());
    }
  }
  return window[name];
};

/* Swiper */
NN_FRAMEWORK.Swiper = function () {
  if (isExist($(".swiper-auto"))) {
    $(".swiper-auto[data-swiper-name]").each(function () {
      NN_FRAMEWORK.SwiperData($(this));
    });
    $(".swiper-auto:not([data-swiper-name])").each(function () {
      NN_FRAMEWORK.SwiperData($(this));
    });
  }
};

NN_FRAMEWORK.Api = function () {
  if (isExist($(".myPaging"))) {
    $(document).on("click", ".myPaging .tab", function (event) {
      event.preventDefault();
      if (!$(this).hasClass("active")) {
        $(this).parents(".myPaging").find(".tab").removeClass("active");
        $(this).addClass("active");
        var table = $(this).data("table");
        var type = $(this).data("type");
        var eShow = $(this).data("eshow");
        var pp = $(this).data("pp") > 0 ? $(this).data("pp") : 1;
        var id_list = $(this).data("list") >= 0 ? $(this).data("list") : 0;
        var id_cat = $(this).data("cat") >= 0 ? $(this).data("cat") : 0;
        var status = $(this).data("status");
        var format = $(this).data("format");

        $.ajax({
          url: "load-my-paging",
          type: "GET",
          dataType: "HTML",
          data: {
            table_select: table,
            type_select: type,
            eShow: eShow,
            page_per: pp,
            id_list: id_list,
            id_cat: id_cat,
            status: status,
            format: format,
          },
        }).done(function (a) {
          $("." + eShow).html(a);
          if (format == "splide") {
            NN_FRAMEWORK.Splide();
          }
        });
      }
    });
    $(".myPaging").each(function (index, el) {
      $(this).find(".tab").first().click();
    });

    // $(document).on('click', '.page-link', function (event) {
    // 	$('html, body').animate({
    // 		scrollTop: $('.myPaging').offset().top,
    // 	}, 0);
    // });
  }

  if (isExist($(".item-search"))) {
    $(".item-search input").click(function () {
      Filter();
    });
  }

  if (isExist($(".sort-select-main"))) {
    $(".sort-select-main p a").click(function () {
      $(".sort-select-main p a").removeClass("check");
      $(this).addClass("check");
      Filter();
    });
  }

  $(".filter").click(function (e) {
    $(".left-product").toggleClass("show");
  });
  TextSort();
};

NN_FRAMEWORK.Properties = function () {
  if (isExist($(".grid-properties"))) {
    $(".properties").click(function (e) {
      $(this)
        .parents(".grid-properties")
        .find(".properties")
        .removeClass("active");
      // $('.properties').removeClass('outstock');
      $(this).addClass("active");
    });
  }
};

NN_FRAMEWORK.Main = function () {
  var imgElements = document.querySelectorAll("img");
  imgElements.forEach(function (img) {
    if (!img.hasAttribute("alt")) {
      img.alt = WEBSITE_NAME;
    }
  });
  var anchorElements = document.querySelectorAll("a");
  anchorElements.forEach(function (anchor) {
    if (!anchor.hasAttribute("aria-label")) {
      anchor.setAttribute("aria-label", WEBSITE_NAME);
    }
  });

  $(".tt-toc").click(function (e) {
    $(".box-readmore ul").slideToggle();
  });

  $(".content-main table").each(function () {
    if (!$(this).parent().hasClass("table-responsive")) {
      $(this).before('<div class="table-responsive"></div>');
      $(this).prev(".table-responsive").append($(this));
    }
  });
  $(".format-price").priceFormat({
    limit: 13,
    prefix: "",
    centsLimit: 2,
  });
  $(".format-price1").priceFormat({
    limit: 13,
    prefix: "",
    centsLimit: 0,
  });
};

// NN_FRAMEWORK.Img = function () {
//   const images = document.querySelectorAll("img");
//   images.forEach((img) => {
//     const handleImageLoad = () => {
//       const width = img.clientWidth;
//       const height = img.clientHeight;
//       const hw = img.getAttribute("width");
//       if (width > 0 && height > 0 && !hw) {
//         img.setAttribute("width", width);
//         img.setAttribute("height", height);
//       }
//     };

//     img.addEventListener("load", handleImageLoad);
//     if (img.complete) {
//       handleImageLoad();
//     }
//   });
// };

NN_FRAMEWORK.Recaptcha = function () {
  grecaptcha.ready(function () {
    if ($("#form_contact").length > 0) {
      $("body").on("submit", "#form_contact", function (event) {
        event.preventDefault();
        grecaptcha.ready(async function () {
          await generateCaptcha(
            "contact",
            "recaptchaResponseContact",
            "form_contact",
          );
        });
      });
    }

    if ($("#form-newsletter").length > 0) {
      $("body").on("submit", "#form-newsletter", function (event) {
        event.preventDefault();
        grecaptcha.ready(async function () {
          await generateCaptcha(
            "Newsletter",
            "recaptchaResponseNewsletter",
            "form-newsletter",
          );
        });
      });
    }
  });
};

NN_FRAMEWORK.addTokenToFroms = (token) => {
  const items = document.querySelectorAll(
    '.csrf_token:not([value]), .csrf_token[value=""]',
  );
  if (items) {
    for (const v of items) {
      v.value = token;
    }
  }
};

NN_FRAMEWORK.GoogleTranslate = function () {
  function GTranslateFireEvent(a, b) {
    try {
      if (document.createEvent) {
        var c = document.createEvent("HTMLEvents");
        c.initEvent(b, true, true);
        a.dispatchEvent(c);
      } else {
        var c = document.createEventObject();
        a.fireEvent("on" + b, c);
      }
    } catch (e) {}
  }

  function doGoogleLanguageTranslator(a) {
    if (a.value) a = a.value;
    if (a == "") return;
    var b = a.split("|")[1];
    var c;
    var d = document.getElementsByTagName("select");
    for (var i = 0; i < d.length; i++)
      if (d[i].className == "goog-te-combo") c = d[i];
    if (
      document.getElementById("google_translate_element") == null ||
      document.getElementById("google_translate_element").innerHTML.length ==
        0 ||
      c.length == 0 ||
      c.innerHTML.length == 0
    ) {
      setTimeout(function () {
        doGoogleLanguageTranslator(a);
      }, 100);
    } else {
      c.value = b;
      GTranslateFireEvent(c, "change");
      GTranslateFireEvent(c, "change");
    }
  }

  $(".changeLanguage").click(function (event) {
    var value = $(this).data("value");
    var text = $(this).data("text");
    $(".lang_txt").text(text);
    doGoogleLanguageTranslator(value);
    return false;
  });
  $(".box_solang").hide();
  $(".lang_current").click(function (e) {
    e.stopPropagation();
    $(".box_solang").slideToggle();
  });
  $(".box_solang").click(function (e) {
    e.stopPropagation();
  });
  $(document).click(function () {
    $(".box_solang").slideUp();
  });
};
NN_FRAMEWORK.HeightBody = function () {
  if (!$("body").hasClass("shipper-dashboard")) {
    let headerEl = document.querySelector("header");
    let footerEl = document.querySelector("footer");
    let mainBodyEl = document.querySelector(".main-content-page");
    let mysidebarEl = document.querySelector("#my-sidebar");
    let topSidebarEl = document.getElementById("top-sidebar");

    let header = headerEl ? headerEl.offsetHeight : 0;
    let footer = footerEl ? footerEl.offsetHeight : 0;
    let topSidebar = topSidebarEl ? topSidebarEl.offsetHeight : 0;

    // Ensure these variables always have a .style to avoid runtime errors when absent
    let mainBody = mainBodyEl || { style: {} };
    let mysidebar = mysidebarEl || { style: {} };
    mainBody.style.minHeight = `calc(100dvh - ${header + footer}px)`;
    mysidebar.style.maxHeight = `calc(100dvh - ${topSidebar}px)`;
  }
};
$(window).resize(function () {
  if (!$("body").hasClass("shipper-dashboard")) {
    NN_FRAMEWORK.HeightBody();
  }
});
NN_FRAMEWORK.Select2 = function () {
  if ($(".select-select2").not(".select2-hidden-accessible").length) {
    $(".select-select2")
      .not(".select2-hidden-accessible")
      .each(function () {
        const $select = $(this);
        const placeholder = $select.find("option:first").text();

        $select.select2({
          width: "100%",
          theme: "bootstrap4",
          allowClear: true,
          closeOnSelect: true,
          placeholder: placeholder,
        });
      });
  }

  if ($(".select2-with-template").not(".select2-hidden-accessible").length) {
    $(".select2-with-template")
      .not(".select2-hidden-accessible")
      .each(function () {
        const $select = $(this);
        const placeholder = $select.find("option:first").text();
        const type = $select.hasClass("loai-ghep")
          ? "loai-ghep"
          : $select.hasClass("dia-chi-ghep")
            ? "dia-chi-ghep"
            : "default";

        $select.select2({
          width: "100%",
          theme: "bootstrap4",
          allowClear: true,
          closeOnSelect: true,
          placeholder: placeholder,
          templateResult: (state) =>
            formatStateDropdown(state, type, placeholder),
          templateSelection: (state) =>
            formatStateSelection(state, type, placeholder),
        });
      });
  }
};
/* Ready */
$(document).ready(function () {
  $(".content-post")
    .find("table")
    .addClass("table table-bordered")
    .wrap('<div class="table-responsive"></div>');
  $("body svg").each(function () {
    if (!$(this).attr("preserveAspectRatio")) {
      $(this).attr("preserveAspectRatio", "none");
    }
  });
  NN_FRAMEWORK.HeightBody();
  NN_FRAMEWORK.Api();
  NN_FRAMEWORK.Popup();
  NN_FRAMEWORK.Select2();
  NN_FRAMEWORK.Menu();
  NN_FRAMEWORK.Search();
  NN_FRAMEWORK.loadNameInputFile();
  NN_FRAMEWORK.Properties();
  NN_FRAMEWORK.Main();
  NN_FRAMEWORK.Random();
  NN_FRAMEWORK.Splide();
  NN_FRAMEWORK.Tools();
  NN_FRAMEWORK.AOS();
});
