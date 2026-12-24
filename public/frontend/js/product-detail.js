(function () {
  function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute("content") : "";
  }

  function jsonHeaders() {
    return {
      "Content-Type": "application/json",
      "X-Requested-With": "XMLHttpRequest",
      "X-CSRF-TOKEN": csrfToken(),
    };
  }

  function formatPrice(value) {
    var number = Number(value || 0);
    if (!number || number <= 0) return "Liên hệ";
    return Math.round(number).toLocaleString("vi-VN") + "₫";
  }

  function showToast(message, isError) {
    var box = document.getElementById("pd-toast");
    if (!box) {
      box = document.createElement("div");
      box.id = "pd-toast";
      box.className = "pd-toast";
      document.body.appendChild(box);
    }
    box.textContent = message;
    box.classList.toggle("is-error", !!isError);
    box.classList.add("show");
    setTimeout(function () {
      box.classList.remove("show");
    }, 2200);
  }

  function initGallery() {
    var mainEl = document.querySelector(".product-detail-gallery-main");
    var thumbsEl = document.querySelector(".product-detail-gallery-thumbs");
    if (!mainEl || typeof Swiper === "undefined") return;

    var thumbs = null;
    if (thumbsEl) {
      thumbs = new Swiper(thumbsEl, {
        spaceBetween: 10,
        slidesPerView: 4,
        watchSlidesVisibility: true,
        watchSlidesProgress: true,
        breakpoints: {
          0: { slidesPerView: 3.4 },
          576: { slidesPerView: 4 },
          992: { slidesPerView: 5 },
        },
      });
    }

    new Swiper(mainEl, {
      spaceBetween: 10,
      watchOverflow: true,
      navigation: {
        nextEl: ".product-detail-gallery-next",
        prevEl: ".product-detail-gallery-prev",
      },
      thumbs: thumbs ? { swiper: thumbs } : undefined,
    });
  }

  function initTabs() {
    var nav = document.querySelector(".product-detail-tabs__nav");
    if (!nav) return;
    nav.addEventListener("click", function (event) {
      var button = event.target.closest("button[data-tab]");
      if (!button) return;
      var tabId = button.getAttribute("data-tab");
      nav.querySelectorAll("button").forEach(function (el) {
        el.classList.toggle("active", el === button);
      });
      document.querySelectorAll(".product-detail-tabs__panel").forEach(function (panel) {
        panel.classList.toggle("active", panel.id === tabId);
      });
    });
  }

  function parseJson(value, fallback) {
    try {
      return JSON.parse(value || "null") || fallback;
    } catch (e) {
      return fallback;
    }
  }

  function initPurchase() {
    var form = document.getElementById("product-purchase-form");
    if (!form) return;

    var qtyInput = form.querySelector(".pd-quantity-input");
    var priceEl = document.getElementById("pd-price-current");
    var oldPriceEl = document.getElementById("pd-price-old");
    var variants = parseJson(form.getAttribute("data-variants"), []);
    var originalPrice = Number(form.getAttribute("data-original-price") || 0);
    var salePrice = Number(form.getAttribute("data-sale-price") || 0);
    var statusVariant = Number(form.getAttribute("data-status-variant") || 0);

    function selectedValues() {
      return Array.from(form.querySelectorAll(".pd-variant-group")).map(function (group) {
        var checked = group.querySelector("input:checked");
        var label = group.querySelector(".pd-variant-selected");
        var value = checked ? checked.value : "";
        if (label) label.textContent = value;
        return value;
      }).filter(Boolean);
    }

    function findVariant(values) {
      if (!values.length) return null;
      var joined = values.join(" / ");
      var exact = variants.find(function (item) {
        return String(item.version || "") === joined;
      });
      if (exact) return exact;
      return variants.find(function (item) {
        var version = String(item.version || "");
        return values.every(function (value) {
          return version.indexOf(value) !== -1;
        });
      }) || null;
    }

    function currentPrice() {
      var match = findVariant(selectedValues());
      if (match && match.price > 0) return Number(match.price);
      if (salePrice > 0) return salePrice;
      return originalPrice;
    }

    function updatePrice() {
      var price = currentPrice();
      if (priceEl) priceEl.textContent = formatPrice(price);
      if (oldPriceEl) {
        if (originalPrice > 0 && price > 0 && originalPrice > price) {
          oldPriceEl.textContent = formatPrice(originalPrice);
          oldPriceEl.style.display = "";
        } else {
          oldPriceEl.style.display = "none";
        }
      }
    }

    form.addEventListener("change", function (event) {
      if (event.target && event.target.closest(".pd-variant-group")) {
        updatePrice();
      }
    });

    form.querySelectorAll(".pd-qty-minus, .pd-qty-plus").forEach(function (button) {
      button.addEventListener("click", function () {
        var current = parseInt(qtyInput.value, 10) || 1;
        var next = button.classList.contains("pd-qty-plus") ? current + 1 : current - 1;
        qtyInput.value = Math.min(999, Math.max(1, next));
      });
    });

    if (qtyInput) {
      qtyInput.addEventListener("change", function () {
        qtyInput.value = Math.min(999, Math.max(1, parseInt(qtyInput.value, 10) || 1));
      });
    }

    function addToCart(buyNow) {
      var productId = form.getAttribute("data-product-id");
      var quantity = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;
      var values = selectedValues();
      var match = findVariant(values);
      if (statusVariant === 1 && variants.length && !match && values.length) {
        showToast("Vui lòng chọn phân loại sản phẩm", true);
        return Promise.reject();
      }
      var payload = {
        product_id: Number(productId),
        quantity: quantity,
        price: currentPrice(),
        variant: match ? (match.version || values.join(" / ")) : values.join(" / "),
      };
      var button = form.querySelector(buyNow ? ".pd-btn--buy" : ".pd-btn--cart");
      if (button) button.classList.add("is-loading");
      return fetch(form.getAttribute("data-add-cart-url"), {
        method: "POST",
        headers: jsonHeaders(),
        body: JSON.stringify(payload),
      })
        .then(function (response) {
          return response.json().then(function (data) {
            if (!response.ok || !data.success) {
              throw new Error(data.message || "Không thêm được giỏ hàng");
            }
            return data;
          });
        })
        .then(function (data) {
          showToast(data.message || "Đã thêm vào giỏ hàng");
          if (buyNow && data.redirect_checkout) {
            window.location.href = data.redirect_checkout;
          }
        })
        .catch(function (error) {
          showToast(error.message || "Không thêm được giỏ hàng", true);
        })
        .finally(function () {
          if (button) button.classList.remove("is-loading");
        });
    }

    var cartBtn = form.querySelector(".pd-btn--cart");
    var buyBtn = form.querySelector(".pd-btn--buy");
    if (cartBtn) cartBtn.addEventListener("click", function () { addToCart(false); });
    if (buyBtn) buyBtn.addEventListener("click", function () { addToCart(true); });
    updatePrice();
  }

  function addToCartRequest(url, payload) {
    return fetch(url, {
      method: "POST",
      headers: jsonHeaders(),
      body: JSON.stringify(payload),
    }).then(function (response) {
      return response.json().then(function (data) {
        if (!response.ok || !data.success) {
          throw new Error(data.message || "Không thêm được giỏ hàng");
        }
        return data;
      });
    });
  }

  function assetUrl(path) {
    if (!path) return "";
    if (/^https?:\/\//i.test(path) || path.indexOf("//") === 0) return path;
    return window.location.origin + (path.charAt(0) === "/" ? path : "/" + path);
  }

  function initRelatedActions() {
    var form = document.getElementById("product-purchase-form");
    var addCartUrl = form ? form.getAttribute("data-add-cart-url") : "";
    var checkoutUrl = form ? form.getAttribute("data-checkout-url") : "";
    var popup = document.getElementById("quick-view-product");
    var modal = popup ? popup.querySelector("#quickview-modal") : null;

    function closeQuickview() {
      if (!popup) return;
      popup.style.display = "none";
      popup.classList.remove("is-open");
      if (modal) modal.style.display = "none";
      document.body.classList.remove("qv-open");
    }

    function openQuickview() {
      if (!popup) return;
      popup.style.display = "block";
      popup.classList.add("is-open");
      if (modal) modal.style.display = "block";
      document.body.classList.add("qv-open");
    }

    function selectedVariant() {
      return Array.from(popup.querySelectorAll(".qv-variant-select")).map(function (select) {
        return select.value;
      }).filter(Boolean).join(" / ");
    }

    function popupQty() {
      var input = popup.querySelector(".qv-quantity");
      return input ? Math.max(1, parseInt(input.value, 10) || 1) : 1;
    }

    document.addEventListener("click", function (event) {
      var relatedCart = event.target.closest(".product-detail-related .add_to_cart");
      if (relatedCart) {
        event.preventDefault();
        if (!addCartUrl) return;
        addToCartRequest(addCartUrl, {
          product_id: Number(relatedCart.getAttribute("data-product-id")),
          quantity: 1,
          price: Number(relatedCart.getAttribute("data-price") || 0),
          variant: "",
        })
          .then(function (data) { showToast(data.message || "Đã thêm vào giỏ hàng"); })
          .catch(function (error) { showToast(error.message || "Không thêm được giỏ hàng", true); });
        return;
      }

      var quickBtn = event.target.closest(".product-detail-related .quick-view");
      if (quickBtn && popup) {
        event.preventDefault();
        var url = quickBtn.getAttribute("data-quickview-url");
        if (!url) return;
        fetch(url, { headers: { "X-Requested-With": "XMLHttpRequest" } })
          .then(function (response) {
            if (!response.ok) throw new Error("quickview failed");
            return response.json();
          })
          .then(function (data) {
            var nameEl = popup.querySelector(".qwp-name");
            var skuEl = popup.querySelector(".sku_");
            var priceEl = popup.querySelector(".product-price");
            var oldPriceEl = popup.querySelector(".old-price");
            var descEl = popup.querySelector(".product-description .rte");
            var imageEl = popup.querySelector("#product-featured-image-quickview");
            var qtyEl = popup.querySelector(".qv-quantity");
            var variantWrap = popup.querySelector("#qv-variant-wrap");
            if (nameEl) nameEl.textContent = data.name || "";
            if (skuEl) skuEl.textContent = data.sku || data.id || "";
            if (priceEl) priceEl.innerHTML = data.price_html || "";
            if (oldPriceEl) oldPriceEl.textContent = "";
            if (descEl) descEl.textContent = data.description || "";
            if (qtyEl) qtyEl.value = 1;
            if (imageEl && data.images && data.images[0]) {
              imageEl.src = assetUrl(data.images[0]);
              imageEl.alt = data.name || "";
            }
            if (variantWrap) {
              variantWrap.innerHTML = "";
              (data.variant_options || []).forEach(function (option) {
                var wrap = document.createElement("div");
                wrap.className = "qv-attr";
                wrap.innerHTML = "<p>" + (option.name || "Phân loại") + "</p>";
                var select = document.createElement("select");
                select.className = "qv-variant-select form-control";
                (option.values || []).forEach(function (value) {
                  var opt = document.createElement("option");
                  opt.value = value;
                  opt.textContent = value;
                  select.appendChild(opt);
                });
                wrap.appendChild(select);
                variantWrap.appendChild(wrap);
              });
            }
            popup.dataset.productId = data.id || "";
            popup.dataset.price = data.sale_price || data.original_price || 0;
            popup.dataset.detailUrl = data.detail_url || "";
            openQuickview();
          })
          .catch(function () { showToast("Không tải được xem nhanh", true); });
        return;
      }

      if (event.target.closest(".quickview-close") || event.target.closest(".quickview-overlay")) {
        closeQuickview();
        return;
      }

      var qtyMinus = event.target.closest(".qv-qty-minus");
      var qtyPlus = event.target.closest(".qv-qty-plus");
      if ((qtyMinus || qtyPlus) && popup && popup.contains(event.target)) {
        event.preventDefault();
        var input = popup.querySelector(".qv-quantity");
        if (!input) return;
        input.value = Math.max(1, (parseInt(input.value, 10) || 1) + (qtyPlus ? 1 : -1));
        return;
      }

      var qvAdd = event.target.closest(".qv-add-cart");
      var qvBuy = event.target.closest(".qv-buy-now");
      if ((qvAdd || qvBuy) && popup && popup.contains(event.target)) {
        event.preventDefault();
        var cartUrl = popup.getAttribute("data-add-cart-url") || addCartUrl;
        if (!cartUrl) return;
        var button = qvBuy || qvAdd;
        button.classList.add("is-loading");
        addToCartRequest(cartUrl, {
          product_id: Number(popup.dataset.productId || 0),
          quantity: popupQty(),
          price: Number(popup.dataset.price || 0),
          variant: selectedVariant(),
        })
          .then(function (data) {
            showToast(data.message || "Đã thêm vào giỏ hàng");
            if (qvBuy) {
              window.location.href = data.redirect_checkout || checkoutUrl || popup.getAttribute("data-checkout-url") || "";
            }
          })
          .catch(function (error) { showToast(error.message || "Không thêm được giỏ hàng", true); })
          .finally(function () { button.classList.remove("is-loading"); });
      }
    });
  }

  function applyComparePayload(sidebar, data) {
    if (!sidebar || !data) return;
    var body = sidebar.querySelector(".sidebarAllBody");
    if (body && data.html) body.innerHTML = data.html;
    var main = sidebar.querySelector(".sidebarAllMainCompare");
    if (main) main.classList.add("active");
    var box = sidebar.querySelector(".box_sidebar_compare");
    var footer = sidebar.querySelector(".sidebarAllFooter");
    var pageUrl = sidebar.getAttribute("data-compare-page") || "";
    if ((data.qty || 0) > 0) {
      if (!footer && box) {
        footer = document.createElement("div");
        footer.className = "sidebarAllFooter";
        footer.innerHTML = '<a href="' + pageUrl + '" class="mainCompareButton">So sánh ngay</a>';
        box.appendChild(footer);
      }
    } else if (footer) {
      footer.remove();
      if (main) main.classList.remove("active");
    }
  }

  function initCompare() {
    document.addEventListener("click", function (event) {
      var sidebar = document.querySelector(".compare-sidebar");
      if (event.target.closest(".closeSidebar")) {
        event.preventDefault();
        var main = sidebar && sidebar.querySelector(".sidebarAllMainCompare");
        if (main) main.classList.remove("active");
        return;
      }

      var removeBtn = event.target.closest(".removeItem");
      if (removeBtn && sidebar) {
        event.preventDefault();
        var removeUrl = sidebar.getAttribute("data-remove-url");
        if (!removeUrl) return;
        fetch(removeUrl, {
          method: "POST",
          headers: jsonHeaders(),
          body: JSON.stringify({ id: removeBtn.getAttribute("data-id") }),
        })
          .then(function (response) { return response.json(); })
          .then(function (data) {
            applyComparePayload(sidebar, data);
            showToast("Đã xóa khỏi so sánh");
          })
          .catch(function () {
            showToast("Không xóa được so sánh", true);
          });
        return;
      }

      var button = event.target.closest(".js-compare-product-add");
      if (!button) return;
      event.preventDefault();
      var url = sidebar ? sidebar.getAttribute("data-add-url") : "";
      if (!url) {
        showToast("Không tìm thấy chức năng so sánh", true);
        return;
      }
      fetch(url, {
        method: "POST",
        headers: jsonHeaders(),
        body: JSON.stringify({ id: button.getAttribute("data-product-id") }),
      })
        .then(function (response) { return response.json(); })
        .then(function (data) {
          var messages = {
            success: "Đã thêm vào danh sách so sánh",
            exist: "Sản phẩm đã có trong so sánh",
            error: "Chỉ so sánh sản phẩm cùng danh mục",
            limit3: "Chỉ so sánh tối đa 3 sản phẩm",
          };
          showToast(messages[data.message] || "Đã cập nhật so sánh", data.message === "error" || data.message === "limit3");
          applyComparePayload(sidebar, data);
        })
        .catch(function () {
          showToast("Không thêm được so sánh", true);
        });
    });
  }

  function boot() {
    initGallery();
    initTabs();
    initPurchase();
    initCompare();
    initRelatedActions();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
