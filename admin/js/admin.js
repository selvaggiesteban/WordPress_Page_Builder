/**
 * Landing Builder Pro - Admin JavaScript
 */

(function ($) {
  "use strict";

  // Global namespace
  window.LBP = window.LBP || {};

  /**
   * Initialize admin functionality
   */
  LBP.init = function () {
    LBP.bindEvents();
    LBP.initMediaUploaders();
  };

  /**
   * Bind common events
   */
  LBP.bindEvents = function () {
    // Modal close
    $(document).on("click", ".lbp-modal-close", function () {
      $(this).closest(".lbp-modal").removeClass("active");
    });

    // Close modal on outside click
    $(document).on("click", ".lbp-modal", function (e) {
      if ($(e.target).hasClass("lbp-modal")) {
        $(this).removeClass("active");
      }
    });

    // Escape key closes modal
    $(document).on("keyup", function (e) {
      if (e.key === "Escape") {
        $(".lbp-modal.active").removeClass("active");
      }
    });
  };

  /**
   * Initialize media uploaders
   */
  LBP.initMediaUploaders = function () {
    $(document).on("click", ".lbp-media-upload", function (e) {
      e.preventDefault();

      var $button = $(this);
      var targetId = $button.data("target");
      var $input = $("#" + targetId);

      var frame = wp.media({
        title: lbpAdmin.strings.selectImage,
        button: { text: lbpAdmin.strings.useImage },
        multiple: false,
      });

      frame.on("select", function () {
        var attachment = frame.state().get("selection").first().toJSON();
        $input.val(attachment.url);
      });

      frame.open();
    });
  };

  /**
   * Show notification
   */
  LBP.notify = function (message, type) {
    type = type || "success";

    var $notification = $(
      '<div class="lbp-notification lbp-notification-' +
        type +
        '">' +
        '<span class="dashicons dashicons-' +
        (type === "success" ? "yes-alt" : "warning") +
        '"></span>' +
        "<span>" +
        message +
        "</span>" +
        "</div>"
    );

    $("body").append($notification);

    setTimeout(function () {
      $notification.addClass("show");
    }, 100);

    setTimeout(function () {
      $notification.removeClass("show");
      setTimeout(function () {
        $notification.remove();
      }, 300);
    }, 3000);
  };

  /**
   * AJAX helper
   */
  LBP.ajax = function (action, data, callback) {
    data = data || {};
    data.action = action;
    data.nonce = lbpAdmin.nonce;

    $.ajax({
      url: lbpAdmin.ajaxUrl,
      method: "POST",
      data: data,
      success: function (response) {
        if (callback) {
          callback(response);
        }
      },
      error: function () {
        LBP.notify(lbpAdmin.strings.error, "error");
      },
    });
  };

  // Initialize on document ready
  $(document).ready(function () {
    LBP.init();
  });
})(jQuery);
