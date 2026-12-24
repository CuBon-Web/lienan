(function ($) {
  "use strict";

  function csrfValue() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute("content") : "";
  }

  function assetUrl(path) {
    if (!path) return "";
    if (/^https?:\/\//i.test(path) || path.indexOf("data:") === 0 || path.indexOf("//") === 0) {
      return path;
    }
    return path.charAt(0) === "/" ? path : "/" + path;
  }

  function showToast(message, isError) {
    if (!message) return;
    var el = document.createElement("div");
    el.className = "qv-toast" + (isError ? " is-error" : "");
    el.textContent = message;
    el.style.cssText =
      "position:fixed;z-index:99999;right:16px;bottom:16px;max-width:320px;padding:12px 14px;border-radius:8px;color:#fff;background:" +
      (isError ? "#c0392b" : "#05447a") +
      ";box-shadow:0 8px 24px rgba(0,0,0,.18);font-size:14px;";
    document.body.appendChild(el);
    setTimeout(function () {
      el.remove();
    }, 2800);
  }

  function addToCart(url, payload) {
    return $.ajax({
      url: url,
      method: "POST",
      contentType: "application/json",
      dataType: "json",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
        "X-CSRF-TOKEN": csrfValue(),
      },
      data: JSON.stringify(payload),
    }).then(function (data) {
      if (!data || !data.success) {
        return $.Deferred().reject({ message: (data && data.message) || "Không thêm được giỏ hàng" }).promise();
      }
      return data;
    });
  }

  function initQuickview() {
    var $popup = $("#quick-view-product");
    if (!$popup.length || $popup.data("qv-bound")) return;
    $popup.data("qv-bound", 1);

    var $modal = $popup.find("#quickview-modal");
    var addCartUrl = $popup.attr("data-add-cart-url") || "";
    var checkoutUrl = $popup.attr("data-checkout-url") || "";

    function closeQuickview() {
      $popup.hide().removeClass("is-open");
      $modal.hide();
      $("body").removeClass("qv-open");
    }

    function openQuickview() {
      $popup.show().addClass("is-open").css("display", "block");
      $modal.show().css("display", "block");
      $("body").addClass("qv-open");
    }

    function selectedVariant() {
      return $popup
        .find(".qv-variant-select")
        .map(function () {
          return $(this).val();
        })
        .get()
        .filter(Boolean)
        .join(" / ");
    }

    function popupQty() {
      return Math.max(1, parseInt($popup.find(".qv-quantity").val(), 10) || 1);
    }

    function fillQuickview(data) {
      $popup.find(".qwp-name").text(data.name || "");
      $popup.find(".sku_").text(data.sku || data.id || "");
      $popup.find(".product-price").html(data.price_html || "");
      $popup.find(".old-price").text("");
      $popup.find(".product-description .rte").text(data.description || "");
      $popup.find(".qv-quantity").val(1);

      if (data.images && data.images[0]) {
        $popup.find("#product-featured-image-quickview").attr({
          src: assetUrl(data.images[0]),
          alt: data.name || "",
        });
      }

      var $variantWrap = $popup.find("#qv-variant-wrap");
      $variantWrap.empty();
      (data.variant_options || []).forEach(function (option) {
        var $wrap = $('<div class="qv-attr"></div>');
        $wrap.append($("<p></p>").text(option.name || "Phân loại"));
        var $select = $('<select class="qv-variant-select form-control"></select>');
        (option.values || []).forEach(function (value) {
          $select.append($("<option></option>").attr("value", value).text(value));
        });
        $wrap.append($select);
        $variantWrap.append($wrap);
      });

      $popup.attr({
        "data-product-id": data.id || "",
        "data-price": data.sale_price || data.original_price || 0,
        "data-detail-url": data.detail_url || "",
        "data-can-buy": data.can_buy ? "1" : "0",
      });
      openQuickview();
    }

    // Override legacy theme binder that only shows an empty modal.
    $(document)
      .off("click.qvHome", "a.quick-view, .quick-view")
      .on("click.qvHome", "a.quick-view, .quick-view", function (event) {
        event.preventDefault();
        event.stopImmediatePropagation();

        var url = $(this).attr("data-quickview-url");
        if (!url) {
          showToast("Thiếu liên kết xem nhanh", true);
          return false;
        }

        $.ajax({
          url: url,
          method: "GET",
          dataType: "json",
          headers: {
            "X-Requested-With": "XMLHttpRequest",
            Accept: "application/json",
          },
        })
          .done(fillQuickview)
          .fail(function () {
            showToast("Không tải được xem nhanh", true);
          });

        return false;
      });

    $(document).on("click.qvHome", ".quickview-close, .quickview-overlay", function (event) {
      event.preventDefault();
      closeQuickview();
    });

    $(document).on("click.qvHome", ".qv-qty-minus, .qv-qty-plus", function (event) {
      if (!$popup.is(event.target) && !$popup.has(event.target).length) return;
      event.preventDefault();
      var next = popupQty() + ($(this).hasClass("qv-qty-plus") ? 1 : -1);
      $popup.find(".qv-quantity").val(Math.max(1, next));
    });

    $(document).on("click.qvHome", ".qv-add-cart, .qv-buy-now", function (event) {
      if (!$popup.is(event.target) && !$popup.has(event.target).length) return;
      event.preventDefault();
      if (!addCartUrl) return;

      var $button = $(this);
      var isBuyNow = $button.hasClass("qv-buy-now");
      $button.addClass("is-loading");

      addToCart(addCartUrl, {
        product_id: Number($popup.attr("data-product-id") || 0),
        quantity: popupQty(),
        price: Number($popup.attr("data-price") || 0),
        variant: selectedVariant(),
      })
        .done(function (data) {
          showToast((data && data.message) || "Đã thêm vào giỏ hàng");
          if (isBuyNow) {
            window.location.href =
              (data && data.redirect_checkout) || checkoutUrl || $popup.attr("data-checkout-url") || "";
          } else {
            closeQuickview();
          }
        })
        .fail(function (error) {
          showToast((error && error.message) || "Không thêm được giỏ hàng", true);
        })
        .always(function () {
          $button.removeClass("is-loading");
        });
    });
  }

  $(initQuickview);
})(jQuery);
