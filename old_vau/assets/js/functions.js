$.fn.lightGalleryNews = function () {
  $(this).each(function (n) {
    var i = $(this),
      r = i.attr("title"),
      t = i.attr("src");
    t != "upload/hinhanh/logo-final-2337.png" &&
      t != "/assets/img/embed.png" &&
      t != "/content/images/video.png" &&
      t != "/images/gl.png" &&
      t != "/images/fb.png" &&
      i.replaceWith(
        "<a data-src='" +
          t +
          "' title = '' class='imageGallery' id='imageGallery-" +
          n +
          "'>" +
          this.outerHTML +
          "</a>",
      );
  });
};
console.info(
  "%c🤨 Mở cái này lên làm gì vậy ní !!!",
  "font-size:50px;color:white; background:linear-gradient(to right,#fc1e70,#7614d9); padding:5px;",
);
$(document).ready(function () {
  $(".content-main img").lightGalleryNews();
});

function isExist(ele) {
  return ele.length > 0;
}

function isNumeric(value) {
  return /^\d+$/.test(value);
}

function getLen(str) {
  return /^\s*$/.test(str) ? 0 : str.length;
}

function showNotify(
  text = "Notify text",
  title = "Thông báo",
  status = "success",
) {
  new Notify({
    status: status, // success, warning, error
    title: title,
    text: text,
    effect: "fade",
    speed: 400,
    customClass: null,
    customIcon: null,
    showIcon: true,
    showCloseButton: true,
    autoclose: true,
    autotimeout: 3000,
    gap: 10,
    distance: 10,
    type: 3,
    position: "right top",
  });
}

function notifyDialog(
  content = "",
  title = "Thông báo",
  icon = "fas fa-exclamation-triangle",
  type = "blue",
) {
  $.alert({
    title: title,
    icon: icon, // font awesome
    type: type, // red, green, orange, blue, purple, dark
    content: content, // html, text
    backgroundDismiss: true,
    animationSpeed: 600,
    animation: "zoom",
    closeAnimation: "scale",
    typeAnimated: true,
    animateFromElement: false,
    autoClose: "accept|3000",
    escapeKey: "accept",
    buttons: {
      accept: {
        text: "Đồng ý",
        btnClass: "btn-sm btn-primary",
      },
    },
  });
}
function notifyPopup(option) {
  const { title, icon, type, message } = option;
  $.alert({
    title: title ?? "Thông báo",
    icon: icon ?? "fas fa-exclamation-triangle", // font awesome
    type: type ?? "blue", // red, green, orange, blue, purple, dark
    content: message ?? "", // html, text
    backgroundDismiss: true,
    animationSpeed: 600,
    animation: "zoom",
    closeAnimation: "scale",
    typeAnimated: true,
    animateFromElement: false,
    autoClose: "accept|3000",
    escapeKey: "accept",
    buttons: {
      accept: {
        text: "Đồng ý",
        btnClass: "btn-sm btn-primary",
      },
    },
  });
}
function confirmDialog(
  action,
  text,
  value,
  title = "Thông báo",
  icon = "fas fa-exclamation-triangle",
  type = "blue",
) {
  $.confirm({
    title: title,
    icon: icon, // font awesome
    type: type, // red, green, orange, blue, purple, dark
    content: text, // html, text
    backgroundDismiss: true,
    animationSpeed: 600,
    animation: "zoom",
    closeAnimation: "scale",
    typeAnimated: true,
    animateFromElement: false,
    autoClose: "cancel|3000",
    escapeKey: "cancel",
    buttons: {
      success: {
        text: "Đồng ý",
        btnClass: "btn-sm btn-primary",
        action: function () {
          if (action == "delete-procart") deleteCart(value);
        },
      },
      cancel: {
        text: "Hủy",
        btnClass: "btn-sm btn-danger",
      },
    },
  });
}

function swal_notifyDialog(content = "", icon = "info", title = "Thông báo") {
  Swal.fire({
    title: title,
    text: content,
    icon: icon,
  });
}

function swal_confirmDialog(
  action = "",
  text = "",
  value = "",
  title = "Thông báo",
  icon = "info",
) {
  Swal.fire({
    title: title,
    text: text,
    icon: icon,
    showCancelButton: true,
    cancelButtonColor: "#d33",
    cancelButtonText: "Hủy",
    confirmButtonColor: "#5AAE33",
    confirmButtonText: "Đồng ý",
  }).then((result) => {
    if (result.isConfirmed) {
      if (action == "delete-procart") deleteCart(value);
    }
  });
}

function validateForm(ele = "") {
  if (ele) {
    $("." + ele)
      .find("input[type=submit]")
      .removeAttr("disabled");
    var forms = document.getElementsByClassName(ele);
    var validation = Array.prototype.filter.call(forms, function (form) {
      form.addEventListener(
        "submit",
        function (event) {
          holdonClose();
          if (form.checkValidity() === false) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add("was-validated");
        },
        false,
      );
    });
  }
}

function readImage(inputFile, elementPhoto) {
  if (inputFile[0].files[0]) {
    if (inputFile[0].files[0].name.match(/.(jpg|jpeg|png|gif)$/i)) {
      var size = parseInt(inputFile[0].files[0].size) / 1024;

      if (size <= 4096) {
        var reader = new FileReader();
        reader.onload = function (e) {
          $(elementPhoto).attr("src", e.target.result);
        };
        reader.readAsDataURL(inputFile[0].files[0]);
      } else {
        swal_notifyDialog("Dung lượng ảnh quá lớn", "warning");
        return false;
      }
    } else {
      $(elementPhoto).attr("src", "");
      swal_notifyDialog("Định dạng ảnh không hợp lệ", "warning");
      return false;
    }
  } else {
    $(elementPhoto).attr("src", "");
    return false;
  }
}

function photoZone(eDrag, iDrag, eLoad) {
  if ($(eDrag).length) {
    /* Drag over */
    $(eDrag).on("dragover", function () {
      $(this).addClass("drag-over");
      return false;
    });

    /* Drag leave */
    $(eDrag).on("dragleave", function () {
      $(this).removeClass("drag-over");
      return false;
    });

    /* Drop */
    $(eDrag).on("drop", function (e) {
      e.preventDefault();
      $(this).removeClass("drag-over");

      var lengthZone = e.originalEvent.dataTransfer.files.length;

      if (lengthZone == 1) {
        $(iDrag).prop("files", e.originalEvent.dataTransfer.files);
        readImage($(iDrag), eLoad);
      } else if (lengthZone > 1) {
        swal_notifyDialog("Chỉ có thể được chọn 1 hình", "warning");
        return false;
      } else {
        swal_notifyDialog("Dữ liệu không hợp lệ", "warning");
        return false;
      }
    });

    /* File zone */
    $(iDrag).change(function () {
      readImage($(this), eLoad);
    });
  }
}

function generateCaptcha(action, id, id_form) {
  if (RECAPTCHA_ACTIVE && action && id && $("#" + id).length) {
    grecaptcha
      .execute(RECAPTCHA_SITEKEY, { action: action })
      .then(function (token) {
        var recaptchaResponse = document.getElementById(id);
        recaptchaResponse.value = token;
        document.getElementById(id_form).submit();
      });
  }
}

function loadPaging(url = "", eShow = "") {
  if (url) {
    $.ajax({
      url: url,
      type: "get",
      data: {
        eShow: eShow,
      },
      success: function (result) {
        $("." + eShow).html(result);
      },
    });
  }
}
function holdonCustomOpen(
  theme = "custom",
  text = "Loading...",
  backgroundColor = "rgba(0,0,0,0.8)",
  textColor = "white",
) {
  var options = {
    theme: theme,
    message: text,
    backgroundColor: backgroundColor,
    textColor: textColor,
    content: `<svg width="459" height="130" viewBox="0 0 459 130" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="459" height="130" rx="10" fill="white" /><circle cx="74" cy="63" r="24" stroke="#D5D5D5" stroke-width="8" fill="none" /><circle cx="74" cy="63" r="24" stroke="#00B389" stroke-width="8" fill="none" stroke-linecap="round" stroke-dasharray="75 150"><animateTransform attributeName="transform" type="rotate" from="0 74 63" to="360 74 63" dur="1s" repeatCount="indefinite" /></circle><text x="112" y="70" font-size="25" font-weight="bold" fill="#00B389" font-family="Arial, sans-serif">WE WORKING ON IT</text><circle cx="371" cy="68" r="4" fill="#00B389"><animate attributeName="opacity" values="1;0.2;1" dur="1.5s" repeatCount="indefinite" begin="0s" /></circle><circle cx="385" cy="68" r="4" fill="#00B389"><animate attributeName="opacity" values="1;0.2;1" dur="1.5s" repeatCount="indefinite" begin="0.3s" /></circle><circle cx="399" cy="68" r="4" fill="#00B389"><animate attributeName="opacity" values="1;0.2;1" dur="1.5s" repeatCount="indefinite" begin="0.6s" /></circle></svg>`,
  };
  HoldOn.open(options);
}

function doEnter(event, obj) {
  if (event.keyCode == 13 || event.which == 13) onSearch(obj);
}

function onSearch(obj) {
  var keyword = $("#" + obj).val();

  if (keyword == "") {
    swal_notifyDialog("Vui lòng nhập từ khóa cần tìm", "warning");
    return false;
  } else {
    location.href = "tim-kiem?keyword=" + encodeURI(keyword);
  }
}

function goToByScroll(id, minusTop) {
  minusTop = parseInt(minusTop) ? parseInt(minusTop) : 0;
  id = id.replace("#", "");
  $("html,body").animate(
    {
      scrollTop: $("#" + id).offset().top - minusTop,
    },
    "slow",
  );
}

function holdonOpen(
  theme = "sk-circle",
  text = "Loading...",
  backgroundColor = "rgba(0,0,0,0.8)",
  textColor = "white",
) {
  var options = {
    theme: theme,
    message: text,
    backgroundColor: backgroundColor,
    textColor: textColor,
  };

  HoldOn.open(options);
}

function holdonClose() {
  HoldOn.close();
}

function FirstLoadAPI(div, url, name_api) {
  $(div).addClass("active");
  var id = $(div).data("id");
  var tenkhongdau = $(div).data("tenkhongdau");
  FrameAjax(
    url,
    "POST",
    {
      id: id,
      tenkhongdau: tenkhongdau,
    },
    name_api,
  );
}

function LoadAPI(div, url, name_api) {
  $(div).click(function (event) {
    $(div).removeClass("active");
    $(this).addClass("active");
    var id = $(this).data("id");
    var tenkhongdau = $(this).data("tenkhongdau");
    FrameAjax(
      url,
      "POST",
      {
        id: id,
        tenkhongdau: tenkhongdau,
      },
      name_api,
    );
  });
}

function FrameAjax(url, type, data, name) {
  $.ajax({
    url: url,
    type: type,
    data: data,
    success: function (data) {
      $(name).html(data);
      NN_FRAMEWORK.Lazys();
    },
  });
}

function Filter() {
  holdonOpen();
  var url = $(".url-search").val();
  var sort = $(".sort-select-main p .check").data("sort");
  var idCat = {};
  $('input[name="ip-search"]:checked').each(function (index, element) {
    var id = $(this).data("list");
    if (!idCat[id]) idCat[id] = [];
    idCat[id].push($(this).val());
  });
  var queryString = Object.keys(idCat)
    .map(function (key) {
      return key + "=" + idCat[key].join(",");
    })
    .join("&");
  url += "?sort=" + sort + (queryString ? "&" + queryString : "");
  window.location.href = url;
}

function TextSort() {
  var text = $(".sort-select-main p .check").text();
  $(".sort-show").text(text);
}

function useStrict(val = "") {
  return Function(`"use strict";return ${val}`)();
}

function showLoading(container) {
  const loadingOverlay = container.querySelector(".loading-overlay");
  if (loadingOverlay) {
    loadingOverlay.style.display = "flex";
  }
}

// Function để ẩn loading trong đúng class .products
function hideLoading(container) {
  const loadingOverlay = container.querySelector(".loading-overlay");
  if (loadingOverlay) {
    loadingOverlay.style.display = "none";
  }
}

function htmlspecialchars_decode(str) {
  let element = document.createElement("div");
  if (str && typeof str === "string") {
    // strip script/html tags
    str = str.replace(/<script[^>]*>([\S\s]*?)<\/script>/gim, "");
    str = str.replace(/<\/?\w(?:[^"'>]|"[^"]*"|'[^']*')*>/gim, "");
    element.innerHTML = str;
    str = element.textContent;
  }
  return element.textContent;
}

function locationDropdownSearch(index) {
  return {
    options: [],
    allOptions: window["dropdown_data"][index]["allOptionsIn"],
    isOpen: false,
    openedWithKeyboard: false,
    selectedOption: null,
    option_ID: window["dropdown_data"][index]["idKey"],
    option_NAME: window["dropdown_data"][index]["nameKey"],
    init() {
      this.options = this.allOptions;
      const root = this;
      this.$watch("isOpen", function () {
        root.options = root.allOptions;
        root.$refs.searchField.value = "";
      });
    },
    setSelectedOption(option) {
      this.selectedOption = option;
      this.isOpen = false;
      this.openedWithKeyboard = false;
      this.$refs["hiddenValue_" + this.option_ID].value =
        option[this.option_ID];
      this.$refs["hiddenName_" + this.option_NAME].value =
        option[this.option_NAME];
    },
    getFilteredOptions(query) {
      this.options = this.allOptions.filter((option) =>
        option[this.option_NAME]
          .toLowerCase()
          .normalize("NFD")
          .replace(/[\u0300-\u036f]/g, "")
          .includes(
            query
              .toLowerCase()
              .normalize("NFD")
              .replace(/[\u0300-\u036f]/g, ""),
          ),
      );
    },
    handleKeydownOnOptions(event) {
      if (
        (event.keyCode >= 65 && event.keyCode <= 90) ||
        (event.keyCode >= 48 && event.keyCode <= 57) ||
        event.keyCode === 8
      ) {
        this.$refs.searchField.focus();
      }
    },
  };
}
document.addEventListener("alpine:init", () => {
  Alpine.store("globalFunc", {
    keyword: "",
    defaultCurrency: 1,
    defaultCurrencyCode: "vi-VN",
    defaultCurrencyType: "VND",
    openSidebar: true,
    get tygia() {
      return parseFloat(this.defaultCurrency);
    },
    toggleCurrency(currency) {
      this.defaultCurrency = currency;
    },
    toggleCurrencyCode(currencyCode) {
      this.defaultCurrencyCode = currencyCode;
    },
    toggleCurrencyType(currencyType) {
      this.defaultCurrencyType = currencyType;
    },
    toggleSidebar() {
      this.openSidebar = !this.openSidebar;
    },
    format_currency(value = 0) {
      const tygia = this.tygia || 1;
      const formattedValue = parseFloat(value) / tygia;
      return new Intl.NumberFormat(this.defaultCurrencyCode, {
        style: "currency",
        currency: this.defaultCurrencyType,
      }).format(formattedValue);
    },
    async DetectCourier(tracking_number, idSelect) {
      try {
        holdonCustomOpen();
        const response = await fetch(BASE + "api/detect-courier", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({ tracking_number: tracking_number }),
        });
        const result = await response.json();
        if (result.status !== "success") {
          ShowErrorMessage(result.message);
          window.tomSelectInstances[idSelect].clear();
          return;
        } else {
          ToastifySuccess("Detected Courier thành công !");
        }
        window.tomSelectInstances[idSelect].setValue(
          result.data[0].courier_code,
        );
      } catch (error) {
        console.error("Error detecting courier:", error);
      } finally {
        holdonClose();
      }
    },
    changeCurrency(currency, code, type) {
      if (code != "" && currency != "" && type != "") {
        this.defaultCurrency = currency;
        this.defaultCurrencyCode = code;
        this.defaultCurrencyType = type;
      }
    },
    async dowloadInvoice(id_order, id_bill, act) {
      const name_file = "INVOICE_" + id_bill;
      try {
        const blob = await this.ExportExcel({ id_order: id_order }, act);
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement("a");
        a.href = url;
        a.download = `${name_file}.xlsx`;
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(url);
      } catch (error) {
        console.error("Error exporting debit:", error);
      } finally {
        holdonClose();
      }
    },
    async ExportExcel(data, url) {
      const base_url = BASE + "api/" + url;
      try {
        holdonCustomOpen();
        const response = await fetch(base_url, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify(data),
        });

        if (!response.ok) {
          throw new Error("Network response was not ok");
        }
        return await response.blob();
      } catch (error) {
        console.error("Error:", error);
      } finally {
        holdonClose();
      }
    },
    async printBtn(url = "") {
      holdonCustomOpen();
      const iframe = document.createElement("iframe");
      iframe.style.position = "absolute";
      iframe.style.width = "0";
      iframe.style.height = "0";
      iframe.style.border = "none";
      iframe.src = url;
      document.body.appendChild(iframe);
      await new Promise((resolve) => {
        iframe.onload = () => {
          holdonClose();
          iframe.contentWindow.print();
          iframe.onload = null;
          resolve();
        };
      });
      setTimeout(() => {
        iframe.remove();
      }, 1000);
    },
    async LoadModalThongBao(id, modal) {
      holdonCustomOpen();
      const data = await fetch(BASE + "api/load-popup", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ id: id }),
      });
      const result = await data.text();
      holdonClose();
      $("#" + modal + " .modal-dialog").html(result);
      $("#" + modal).modal("show");
    },
    search() {
      const keyword = this.keyword.trim();
      if (keyword.length > 0) {
        const url = new URL(window.location.origin + window.location.pathname);
        url.searchParams.set("keyword", keyword);
        window.location.href = url.toString();
      }
    },
    async changeNumb(table, value, id) {
      if (!table || !value || !id) return;
      value = parseInt(value);
      if (value < 0) value = 0;
      $result = await fetch("/api/change-numb", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ table: table, value: value, id: id }),
      });
      let data = await $result.json();
    },
    initSelect2(el) {
      const $el = $(el);
      if ($el.hasClass("select2-hidden-accessible")) {
        return;
      }
      $el.select2({
        width: "100%",
        theme: "bootstrap4",
        placeholder: $el.attr("placeholder") || "Chọn...",
        allowClear: true,
        closeOnSelect: true,
      });
    },
    updateSelect2(el, items, placeholder = "Chọn...") {
      const $el = $(el);
      $el.empty().append("<option value='0'>" + placeholder + "</option>");
      items.forEach((item) => {
        const option = new Option(item.namevi, item.id, false, false);
        $el.append(option);
      });
      $el.trigger("change");
    },
    sanitizeNumber(val) {
      if (val === null || val === undefined) return "";
      val = String(val).trim();
      if (val === "") return "";
      val = val.replace(/,/g, ".");
      val = val.replace(/[^0-9.]/g, "");
      if (val.startsWith(".")) val = "0" + val;
      const parts = val.split(".");
      if (parts.length > 1) {
        val = parts[0] + "." + parts.slice(1).join("");
      }
      if (/^0\.\d+$/.test(val)) return val;
      if (/^0+$/.test(val)) return "0";
      val = val.replace(/^0+/, "");
      if (val === "") return "0";
      return val;
    },
    async ChangeStatusBill($id_order, $status) {
      holdonCustomOpen();
      const data = await fetch(BASE + "api-order/update-bill-status", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ id_order: $id_order, status: $status }),
      });
      const result = await data.json();
      holdonClose();
      if (result.status == "success") {
        Swal.fire({
          title: "Thành công",
          text: result.message,
          icon: "success",
          showCancelButton: false,
          cancelButtonColor: "#d33",
          confirmButtonColor: "#5AAE33",
          confirmButtonText: "Đồng ý",
        }).then((result) => {
          if (result.isConfirmed) {
            location.reload();
          }
        });
      } else {
        location.reload();
      }
    },
    async DuyetXuatHang(id) {
      const list = [];
      list.push(id);
      holdonCustomOpen();
      const data = await fetch(BASE + "api-order/update-xuat-hang", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ list_id: list }),
      });
      const result = await data.json();
      holdonClose();
      if (result.status == "success") {
        Swal.fire({
          title: "Xuất hàng thành công!",
          text: res.message,
          icon: "success",
          showCancelButton: false,
          cancelButtonColor: "#d33",
          confirmButtonColor: "#5AAE33",
          confirmButtonText: "Đồng ý",
        }).then((result) => {
          if (result.isConfirmed) {
            location.reload();
          }
        });
      } else {
        location.reload();
      }
    },
  });
  Alpine.magic("tooltip", (el) => (message, placement) => {
    let instance = tippy(el, {
      content: message,
      trigger: "manual",
      placement: placement || undefined,
      allowHTML: true,
    });
    instance.show();
  });
  Alpine.directive("dynamictooltip", (el, { expression }, { evaluate }) => {
    let string = evaluate(expression);
    tippy(el, {
      content: string.charAt(0).toUpperCase() + string.slice(1),
    });
  });
  Alpine.directive("tooltip", (el, { expression }) => {
    tippy(el, {
      content: expression,
      placement: el.getAttribute("data-placement") || undefined,
      allowHTML: true,
      delay: el.getAttribute("data-delay") || 0,
      animation: el.getAttribute("data-animation") || "fade",
      theme: el.getAttribute("data-theme") || "",
    });
  });
});

$(document).ready(function () {
  $(".form-control-ckeditor").each(function () {
    var id = $(this).attr("id");
    CKEDITOR.replace(id);
  });

  CKEDITOR.editorConfig = function (config) {
    config.language = "vi";
    config.skin = "moono-lisa";
    config.width = "auto";
    config.height = 400;
    config.allowedContent = true;
    config.entities = false;
    config.entities_latin = false;
    config.entities_greek = false;
    config.basicEntities = false;
    config.contentsCss = [BASE + "/assets/ckeditor/contents.css"];
    config.extraPlugins =
      "image2,codemirror,texttransform,copyformatting,html5audio,flash,youtube,wordcount,tableresize,widget,lineutils,clipboard,dialog,dialogui,widgetselection,lineheight,video,videodetector";
    config.line_height = "1;1.1;1.2;1.3;1.4;1.5;2;2.5;3;3.5;4;4.5;5";
    config.pasteFromWordRemoveFontStyles = false;
    config.pasteFromWordRemoveStyles = false;
    config.codemirror = {
      theme: "default",
      lineNumbers: true,
      lineWrapping: true,
      matchBrackets: true,
      autoCloseTags: true,
      autoCloseBrackets: true,
      enableSearchTools: true,
      enableCodeFolding: true,
      enableCodeFormatting: true,
      autoFormatOnStart: true,
      autoFormatOnModeChange: true,
      autoFormatOnUncomment: true,
      mode: "htmlmixed",
      showSearchButton: true,
      showTrailingSpace: true,
      highlightMatches: true,
      showFormatButton: true,
      showCommentButton: true,
      showUncommentButton: true,
      showAutoCompleteButton: true,
      styleActiveLine: true,
    };

    config.filebrowserBrowseUrl = "ckfinder/browser";
    config.filebrowserUploadUrl =
      "ckfinder/connector?command=QuickUpload&type=Images";
    config.toolbar = [
      { name: "styles", items: ["Font", "FontSize"] },
      {
        name: "basicstyles",
        items: ["Bold", "Italic", "Underline"],
      },
      {
        name: "paragraph",
        items: [
          "JustifyLeft",
          "JustifyCenter",
          "JustifyRight",
          "JustifyBlock",
          "-",
          "BidiLtr",
          "BidiRtl",
        ],
      },
      { name: "links", items: ["Link", "Unlink"] },
      { name: "colors", items: ["TextColor", "BGColor"] },
      {name:"images",items:["Image","Table",'Youtube','tableResize']},
    ];

    config.stylesSet = [
      {
        name: "Font Seguoe Regular",
        element: "span",
        attributes: { class: "segui" },
      },
      {
        name: "Font Seguoe Semibold",
        element: "span",
        attributes: { class: "seguisb" },
      },
      {
        name: "Italic title",
        element: "span",
        styles: { "font-style": "italic" },
      },
      {
        name: "Special Container",
        element: "div",
        styles: {
          background: "#eee",
          border: "1px solid #ccc",
          padding: "5px 10px",
        },
      },
      { name: "Big", element: "big" },
      { name: "Small", element: "small" },
      { name: "Inline ", element: "q" },
      { name: "marker", element: "span", attributes: { class: "marker" } },
    ];
    config.removePlugins = "image";
    /* Config Wordcount */
    config.wordcount = {
      showParagraphs: true,
      showWordCount: true,
      showCharCount: true,
      countSpacesAsChars: false,
      countHTML: false,
      filter: new CKEDITOR.htmlParser.filter({
        elements: {
          div: function (element) {
            if (element.attributes.class == "mediaembed") {
              return false;
            }
          },
        },
      }),
    };
  };
});
function decodeHtmlEntities(str) {
  const txt = document.createElement("textarea");
  txt.innerHTML = str;
  return txt.value;
}
window.tomSelectInstances = {};
$(document).ready(function () {
  $("body form:not(.update-form)").on("submit", function () {
    holdonCustomOpen();
  });
  $('input.photo_order[name="files"]').fileuploader({
    limit: 5,
    maxSize: 20,
    addMore: true,
    changeInput:
      '<button type="button" class="btn-package add-package"><svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewBox="0 0 21 20" fill="none"><path opacity="0.1" d="M3 10C3 3.82375 4.32375 2.5 10.5 2.5C16.6762 2.5 18 3.82375 18 10C18 16.1762 16.6762 17.5 10.5 17.5C4.32375 17.5 3 16.1762 3 10Z" class="fill-main-2/80"/><path d="M8 10H13" class="stroke-main-1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.5 7.5V12.5" class="stroke-main-1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 10C3 3.82375 4.32375 2.5 10.5 2.5C16.6762 2.5 18 3.82375 18 10C18 16.1762 16.6762 17.5 10.5 17.5C4.32375 17.5 3 16.1762 3 10Z" class="stroke-main-1" stroke-width="2"/></svg></button>',
    upload: null,
  });
  document.querySelectorAll(".tom-select").forEach((el) => {
    const template = el.getAttribute("data-template");
    const instance = new TomSelect(el, {
      plugins: ["dropdown_input"],
      render: {
        option: function (data, escape) {
          if (template == 1 && data.$option) {
            const attr = data.$option.getAttribute("data-attr");
            if (attr) {
              const info = JSON.parse(decodeURIComponent(attr));
              return `<div><p class="mb-0 line-clamp-1 !text-[0.8rem] !leading-[1.2rem]"><strong>ACC No.</strong>${escape(info.code)} - ${escape(decodeHtmlEntities(info.fullname))} - <strong>${escape(info.phone)}</strong> - ${escape(info.address)}</p></div>`;
            }
          }
          return "<div>" + escape(data.text) + "</div>";
        },
        item: function (data, escape) {
          if (template == 1 && data.$option) {
            const attr = data.$option.getAttribute("data-attr");
            if (attr) {
              const info = JSON.parse(decodeURIComponent(attr));
              return `<div><p class="mb-0 line-clamp-1 !text-[0.8rem] !leading-[1.2rem]"><strong>ACC No.</strong>${escape(info.code)} - ${escape(decodeHtmlEntities(info.fullname))} - <strong>${escape(info.phone)}</strong> - ${escape(info.address)}</p></div>`;
            }
          }
          return "<div>" + escape(data.text) + "</div>";
        },
      },
    });
    const key = el.id || el.name;
    window.tomSelectInstances[key] = instance;
  });
});

function Quydoitygia() {
  return {
    defaultCurrency: "1",
    defaultCurrencyCode: "vi-VN",
    defaultCurrencyType: "VND",
    get tygia() {
      return parseFloat(this.defaultCurrency);
    },
    format_currency(value = 0) {
      return new Intl.NumberFormat(this.defaultCurrencyCode, {
        style: "currency",
        currency: this.defaultCurrencyType,
      }).format(value);
    },
    updateNotify(currency, code, type) {
      this.defaultCurrency = currency;
      this.defaultCurrencyCode = code;
      this.defaultCurrencyType = type;
    },
    changeCurrency(currency, code, type) {
      if (code != "" && currency != "" && type != "") {
        this.defaultCurrency = currency;
        this.defaultCurrencyCode = code;
        this.defaultCurrencyType = type;
      }
    },
  };
}
function ShowErrorMessage(message = "Lỗi hệ thống, vui lòng thử lại sau!") {
  Toastify({
    text: message,
    duration: 1000,
    newWindow: false,
    close: true,
    gravity: "top",
    position: "right",
    className: "!flex items-center gap-x-[0.5rem]",
    stopOnFocus: true,
    style: {
      background: "var(--color-alert)",
    },
    offset: {
      x: 8,
      y: 1,
    },
  }).showToast();
}
function ToastifySuccess(message = "Thao tác thành công!") {
  Toastify({
    text: message,
    duration: 2500,
    newWindow: false,
    close: true,
    gravity: "top",
    position: "right",
    className: "!flex items-center gap-x-[0.5rem]",
    stopOnFocus: true,
    style: {
      background: "var(--color-update)",
    },
    offset: {
      x: 8,
      y: 1,
    },
  }).showToast();
}
function ShowSuccessMessage(
  title = "Cập nhật thành công",
  message = "Thao tác thành công!",
  reload = true,
) {
  Swal.fire({
    title: title,
    text: message,
    icon: "success",
    allowOutsideClick: false,
    showCancelButton: false,
    cancelButtonColor: "#d33",
    confirmButtonColor: "#5AAE33",
    confirmButtonText: "Đồng ý",
  }).then((result) => {
    if (result.isConfirmed) {
      if (reload) {
        location.reload();
      }
    }
  });
}

function sanitizeValue(raw, opts) {
  const cfg = Object.assign(
    { decimals: 3, allowNegative: false, min: null, max: null },
    opts || {},
  );

  if (raw === null || raw === undefined) return "";
  let val = String(raw).trim();
  if (!val) return "";
  val = val.replace(/,/g, ".");
  let sign = "";
  if (cfg.allowNegative && val.startsWith("-")) {
    sign = "-";
    val = val.slice(1);
  }
  val = val.replace(/[^0-9.]/g, "");
  if (val.startsWith(".")) val = "0" + val;
  const [intPartRaw, ...rest] = val.split(".");
  let intPart = intPartRaw;
  if (!(intPart === "0" && rest.length)) {
    intPart = intPart.replace(/^0+/, "");
    if (intPart === "" && !rest.length) intPart = "0";
  }
  let frac = rest.join("");
  if (cfg.decimals === 0) {
    frac = "";
  } else if (cfg.decimals > 0 && frac.length > cfg.decimals) {
    frac = frac.slice(0, cfg.decimals);
  }
  let out = sign + intPart + (frac ? "." + frac : "");
  if (out === "-" || out === "-0") return out;
  if (out === "." || out === "0.") return out;
  const num = Number(out);
  if (!Number.isNaN(num)) {
    let clamped = num;
    if (typeof cfg.min === "number" && num < cfg.min) clamped = cfg.min;
    if (typeof cfg.max === "number" && num > cfg.max) clamped = cfg.max;
    out = String(clamped);
    if (cfg.decimals === 0) out = String(Math.trunc(clamped));
    else {
    }
  }
  return out;
}
function injectHTMLAndExecuteScripts(target, html) {
      if (!(target instanceof Element)) {
          throw new Error("target must be a DOM Element");
      }
      const template = document.createElement('template');
      template.innerHTML = html;
      const fragment = template.content;
      const scripts = fragment.querySelectorAll('script');
      scripts.forEach(oldScript => {
          const newScript = document.createElement('script');
          for (const attr of oldScript.attributes) {
          newScript.setAttribute(attr.name, attr.value);
          }
          if (!oldScript.src) {
          newScript.textContent = oldScript.textContent;
          }
          oldScript.replaceWith(newScript);
      });
      target.appendChild(fragment);
  }