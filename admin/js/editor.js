/**
 * Landing Builder Pro - Editor JavaScript
 */

(function ($) {
  "use strict";

  var LBPEditor = {
    postId: 0,
    blocks: [],
    seo: {},
    integrations: {},
    blockTypes: {},
    currentEditingBlock: null,
    hasChanges: false,

    /**
     * Initialize editor
     */
    init: function () {
      if (typeof lbpEditorData === "undefined") return;

      this.postId = lbpEditorData.postId;
      this.blocks = lbpEditorData.blocks || [];
      this.seo = lbpEditorData.seo || {};
      this.integrations = lbpEditorData.integrations || {};
      this.blockTypes = lbpEditorData.blockTypes || {};

      this.bindEvents();
      this.initSortable();
      this.initCharCounters();
      this.updateIntegrationVisibility();
    },

    /**
     * Bind editor events
     */
    bindEvents: function () {
      var self = this;

      // Tabs
      $(document).on("click", ".lbp-tab", function () {
        var tab = $(this).data("tab");
        $(".lbp-tab").removeClass("active");
        $(this).addClass("active");
        $(".lbp-tab-content").removeClass("active");
        $('.lbp-tab-content[data-tab="' + tab + '"]').addClass("active");
      });

      // Save button
      $("#lbp-save-btn").on("click", function () {
        self.save();
      });

      // Publish button
      $("#lbp-publish-btn").on("click", function () {
        self.publish();
      });

      // Preview devices
      $(document).on("click", ".lbp-preview-device", function () {
        var device = $(this).data("device");
        $(".lbp-preview-device").removeClass("active");
        $(this).addClass("active");
        $(".lbp-preview-frame-container").attr("data-device", device);
      });

      // Refresh preview
      $("#lbp-refresh-preview").on("click", function () {
        self.refreshPreview();
      });

      // Add block button
      $("#lbp-add-block-btn").on("click", function () {
        $("#lbp-add-block-modal").addClass("active");
      });

      // Block type selection
      $(document).on("click", ".lbp-block-type-card", function () {
        var blockType = $(this).data("block-type");
        self.addBlock(blockType);
        $("#lbp-add-block-modal").removeClass("active");
      });

      // Block category filter
      $(document).on("click", ".lbp-category-btn", function () {
        var category = $(this).data("category");
        $(".lbp-category-btn").removeClass("active");
        $(this).addClass("active");

        if (category === "all") {
          $(".lbp-block-type-card").show();
        } else {
          $(".lbp-block-type-card").hide();
          $('.lbp-block-type-card[data-category="' + category + '"]').show();
        }
      });

      // Edit block
      $(document).on("click", ".lbp-block-edit", function () {
        var blockId = $(this).closest(".lbp-block-item").data("block-id");
        self.editBlock(blockId);
      });

      // Delete block
      $(document).on("click", ".lbp-block-delete", function () {
        if (confirm(lbpAdmin.strings.confirmDelete)) {
          var blockId = $(this).closest(".lbp-block-item").data("block-id");
          self.deleteBlock(blockId);
        }
      });

      // Save block edit
      $("#lbp-save-block-edit").on("click", function () {
        self.saveBlockEdit();
      });

      // Cancel block edit
      $("#lbp-cancel-block-edit").on("click", function () {
        $("#lbp-edit-block-modal").removeClass("active");
        self.currentEditingBlock = null;
      });

      // Integration toggles
      $('[id$="-enabled"]').on("change", function () {
        self.updateIntegrationVisibility();
      });

      // Title change
      $("#lbp-landing-title").on("input", function () {
        self.hasChanges = true;
      });

      // Warn before leaving
      $(window).on("beforeunload", function () {
        if (self.hasChanges) {
          return "Tienes cambios sin guardar. ¿Seguro que quieres salir?";
        }
      });

      // Auto-save on Ctrl+S
      $(document).on("keydown", function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key === "s") {
          e.preventDefault();
          self.save();
        }
      });

      // Repeater: Add item
      $(document).on("click", ".lbp-repeater-add", function (e) {
        e.preventDefault();
        var fieldId = $(this).data("field");
        self.addRepeaterItem(fieldId);
      });

      // Repeater: Remove item
      $(document).on("click", ".lbp-repeater-remove", function (e) {
        e.preventDefault();
        var $item = $(this).closest(".lbp-repeater-item");
        $item.slideUp(200, function () {
          $item.remove();
          // Reindex items
          var $repeater = $(this).closest(".lbp-repeater");
          self.reindexRepeaterItems($repeater);
        });
      });

      // Repeater: Toggle item content
      $(document).on("click", ".lbp-repeater-item-header", function (e) {
        if (!$(e.target).closest(".lbp-repeater-remove").length) {
          $(this).closest(".lbp-repeater-item").toggleClass("collapsed");
        }
      });
    },

    /**
     * Add new item to repeater
     */
    addRepeaterItem: function (fieldId) {
      var self = this;
      var $repeater = $('[data-field="' + fieldId + '"]');
      var $items = $repeater.find(".lbp-repeater-items");
      var newIndex = $items.find(".lbp-repeater-item").length;

      // Get field config from current editing block
      var block = this.currentEditingBlock;
      var blockConfig = this.blockTypes[block.type];

      // Find the repeater field definition
      var fieldKey = fieldId;
      var field = blockConfig.fields[fieldKey];

      if (!field || !field.fields) {
        console.error("Repeater field not found:", fieldKey);
        return;
      }

      // Create default item data
      var defaultItem = {};
      for (var key in field.fields) {
        var subField = field.fields[key];
        switch (subField.type) {
          case "checkbox":
            defaultItem[key] = false;
            break;
          case "number":
            defaultItem[key] = subField.min || 0;
            break;
          default:
            defaultItem[key] = subField.default || "";
        }
      }

      // Build item HTML
      var html =
        '<div class="lbp-repeater-item" data-index="' + newIndex + '">';
      html += '<div class="lbp-repeater-item-header">';
      html += '<span class="dashicons dashicons-menu"></span>';
      html += "<span>Item " + (newIndex + 1) + "</span>";
      html +=
        '<button type="button" class="lbp-repeater-remove"><span class="dashicons dashicons-trash"></span></button>';
      html += "</div>";
      html += '<div class="lbp-repeater-item-content">';
      html += this.buildBlockForm(
        field.fields,
        defaultItem,
        fieldId + "[" + newIndex + "]."
      );
      html += "</div>";
      html += "</div>";

      var $newItem = $(html).hide();
      $items.append($newItem);
      $newItem.slideDown(200);

      // Init media uploaders for new item
      this.initModalMediaUploaders();
    },

    /**
     * Reindex repeater items after removal
     */
    reindexRepeaterItems: function ($repeater) {
      $repeater.find(".lbp-repeater-item").each(function (index) {
        $(this).attr("data-index", index);
        $(this)
          .find(".lbp-repeater-item-header span:eq(1)")
          .text("Item " + (index + 1));

        // Update field names
        $(this)
          .find("[name]")
          .each(function () {
            var name = $(this).attr("name");
            var newName = name.replace(/\[\d+\]/, "[" + index + "]");
            $(this).attr("name", newName);

            var id = $(this).attr("id");
            if (id) {
              var newId = id.replace(/\[\d+\]/, "[" + index + "]");
              $(this).attr("id", newId);
            }
          });
      });
    },

    /**
     * Initialize sortable blocks
     */
    initSortable: function () {
      var self = this;

      $("#lbp-blocks-list").sortable({
        handle: ".lbp-block-handle",
        placeholder: "lbp-block-placeholder",
        update: function () {
          self.updateBlockOrder();
        },
      });
    },

    /**
     * Initialize character counters for SEO fields
     */
    initCharCounters: function () {
      $("#lbp-seo-title")
        .on("input", function () {
          $("#seo-title-count").text($(this).val().length);
        })
        .trigger("input");

      $("#lbp-seo-description")
        .on("input", function () {
          $("#seo-desc-count").text($(this).val().length);
        })
        .trigger("input");
    },

    /**
     * Update integration fields visibility
     */
    updateIntegrationVisibility: function () {
      ["ghl", "ga4", "gtm", "pixel", "whatsapp"].forEach(function (
        integration
      ) {
        var enabled = $("#lbp-" + integration + "-enabled").is(":checked");
        $("#lbp-" + integration + "-fields").toggle(enabled);
      });
    },

    /**
     * Add a new block
     */
    addBlock: function (blockType) {
      var self = this;
      var blockConfig = this.blockTypes[blockType];

      if (!blockConfig) return;

      var newBlock = {
        id: "block_" + Date.now(),
        type: blockType,
        order: this.blocks.length,
        settings: this.getDefaultSettings(blockConfig.fields),
      };

      this.blocks.push(newBlock);
      this.renderBlockItem(newBlock);
      this.hasChanges = true;

      // Open edit modal for the new block
      this.editBlock(newBlock.id);
    },

    /**
     * Get default settings from field definitions
     */
    getDefaultSettings: function (fields) {
      var settings = {};

      for (var key in fields) {
        var field = fields[key];
        switch (field.type) {
          case "repeater":
            settings[key] = [];
            break;
          case "checkbox":
            settings[key] = false;
            break;
          case "number":
          case "range":
            settings[key] = field.min || 0;
            break;
          default:
            settings[key] = "";
        }
      }

      return settings;
    },

    /**
     * Render a block item in the sidebar
     */
    renderBlockItem: function (block) {
      var blockConfig = this.blockTypes[block.type];
      var html =
        '<div class="lbp-block-item" data-block-id="' +
        block.id +
        '" data-block-type="' +
        block.type +
        '">' +
        '<div class="lbp-block-handle"><span class="dashicons dashicons-menu"></span></div>' +
        '<div class="lbp-block-info">' +
        '<span class="lbp-block-icon"><span class="dashicons ' +
        (blockConfig ? blockConfig.icon : "dashicons-block-default") +
        '"></span></span>' +
        '<span class="lbp-block-name">' +
        (blockConfig ? blockConfig.name : block.type) +
        "</span>" +
        "</div>" +
        '<div class="lbp-block-actions">' +
        '<button type="button" class="lbp-block-edit" title="Editar"><span class="dashicons dashicons-edit"></span></button>' +
        '<button type="button" class="lbp-block-delete" title="Eliminar"><span class="dashicons dashicons-trash"></span></button>' +
        "</div>" +
        "</div>";

      $("#lbp-empty-blocks").remove();
      $("#lbp-blocks-list").append(html);
    },

    /**
     * Edit a block
     */
    editBlock: function (blockId) {
      var block = this.blocks.find(function (b) {
        return b.id === blockId;
      });
      if (!block) return;

      this.currentEditingBlock = block;
      var blockConfig = this.blockTypes[block.type];

      $("#lbp-edit-block-title").text(
        "Editar: " + (blockConfig ? blockConfig.name : block.type)
      );

      var formHtml = this.buildBlockForm(blockConfig.fields, block.settings);
      $("#lbp-edit-block-form").html(formHtml);

      // Initialize media uploaders in modal
      this.initModalMediaUploaders();

      $("#lbp-edit-block-modal").addClass("active");
    },

    /**
     * Build form HTML from field definitions
     */
    buildBlockForm: function (fields, values, prefix) {
      var html = "";
      prefix = prefix || "";

      for (var key in fields) {
        var field = fields[key];
        var fieldId = prefix + key;
        var fieldValue = values[key] !== undefined ? values[key] : "";

        html += '<div class="lbp-form-group">';
        html +=
          '<label for="field-' + fieldId + '">' + field.label + "</label>";

        switch (field.type) {
          case "text":
            html +=
              '<input type="text" id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '" class="lbp-input" value="' +
              this.escapeHtml(fieldValue) +
              '">';
            break;

          case "textarea":
            html +=
              '<textarea id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '" class="lbp-textarea" rows="3">' +
              this.escapeHtml(fieldValue) +
              "</textarea>";
            break;

          case "select":
            html +=
              '<select id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '" class="lbp-select">';
            for (var optValue in field.options) {
              var selected = fieldValue === optValue ? " selected" : "";
              html +=
                '<option value="' +
                optValue +
                '"' +
                selected +
                ">" +
                field.options[optValue] +
                "</option>";
            }
            html += "</select>";
            break;

          case "checkbox":
            var checked = fieldValue ? " checked" : "";
            html +=
              '<label class="lbp-toggle"><input type="checkbox" id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '"' +
              checked +
              '><span class="lbp-toggle-slider"></span></label>';
            break;

          case "number":
            html +=
              '<input type="number" id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '" class="lbp-input" value="' +
              fieldValue +
              '">';
            break;

          case "range":
            html +=
              '<input type="range" id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '" min="' +
              (field.min || 0) +
              '" max="' +
              (field.max || 100) +
              '" value="' +
              fieldValue +
              '">';
            break;

          case "color":
            html +=
              '<input type="color" id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '" value="' +
              (fieldValue || "#000000") +
              '">';
            break;

          case "image":
            html += '<div class="lbp-image-field">';
            html +=
              '<input type="text" id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '" class="lbp-input" value="' +
              this.escapeHtml(fieldValue) +
              '">';
            html +=
              '<button type="button" class="button lbp-modal-media-upload" data-target="field-' +
              fieldId +
              '"><span class="dashicons dashicons-upload"></span></button>';
            html += "</div>";
            break;

          case "icon":
            html +=
              '<input type="text" id="field-' +
              fieldId +
              '" name="' +
              fieldId +
              '" class="lbp-input" value="' +
              this.escapeHtml(fieldValue) +
              '" placeholder="fas fa-icon">';
            break;

          case "repeater":
            html += this.buildRepeaterField(fieldId, field, fieldValue || []);
            break;
        }

        html += "</div>";
      }

      return html;
    },

    /**
     * Build repeater field
     */
    buildRepeaterField: function (fieldId, field, values) {
      var self = this;
      var html = '<div class="lbp-repeater" data-field="' + fieldId + '">';
      html += '<div class="lbp-repeater-items">';

      values.forEach(function (item, index) {
        html += '<div class="lbp-repeater-item" data-index="' + index + '">';
        html += '<div class="lbp-repeater-item-header">';
        html += '<span class="dashicons dashicons-menu"></span>';
        html += "<span>Item " + (index + 1) + "</span>";
        html +=
          '<button type="button" class="lbp-repeater-remove"><span class="dashicons dashicons-trash"></span></button>';
        html += "</div>";
        html += '<div class="lbp-repeater-item-content">';
        html += self.buildBlockForm(
          field.fields,
          item,
          fieldId + "[" + index + "]."
        );
        html += "</div>";
        html += "</div>";
      });

      html += "</div>";
      html +=
        '<button type="button" class="button lbp-repeater-add" data-field="' +
        fieldId +
        '">+ Añadir</button>';
      html += "</div>";

      return html;
    },

    /**
     * Initialize media uploaders in modal
     */
    initModalMediaUploaders: function () {
      $(document)
        .off("click", ".lbp-modal-media-upload")
        .on("click", ".lbp-modal-media-upload", function (e) {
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
    },

    /**
     * Save block edit
     */
    saveBlockEdit: function () {
      if (!this.currentEditingBlock) return;

      var block = this.currentEditingBlock;
      var blockConfig = this.blockTypes[block.type];
      var settings = this.collectFormData(blockConfig.fields);

      block.settings = settings;
      this.hasChanges = true;

      $("#lbp-edit-block-modal").removeClass("active");
      this.currentEditingBlock = null;

      this.refreshPreview();
    },

    /**
     * Collect form data
     */
    collectFormData: function (fields, prefix) {
      var data = {};
      prefix = prefix || "";

      for (var key in fields) {
        var field = fields[key];
        var fieldId = "field-" + prefix + key;
        var $field = $("#" + fieldId);

        switch (field.type) {
          case "checkbox":
            data[key] = $field.is(":checked");
            break;
          case "repeater":
            data[key] = this.collectRepeaterData(prefix + key, field);
            break;
          default:
            data[key] = $field.val();
        }
      }

      return data;
    },

    /**
     * Collect repeater data
     */
    collectRepeaterData: function (fieldId, field) {
      var items = [];
      var self = this;

      $('[data-field="' + fieldId + '"] .lbp-repeater-item').each(function (
        index
      ) {
        var itemData = {};
        for (var key in field.fields) {
          var $input = $(this).find(
            '[name="' + fieldId + "[" + index + "]." + key + '"]'
          );
          if (field.fields[key].type === "checkbox") {
            itemData[key] = $input.is(":checked");
          } else {
            itemData[key] = $input.val();
          }
        }
        items.push(itemData);
      });

      return items;
    },

    /**
     * Delete a block
     */
    deleteBlock: function (blockId) {
      this.blocks = this.blocks.filter(function (b) {
        return b.id !== blockId;
      });
      $('[data-block-id="' + blockId + '"]').remove();
      this.hasChanges = true;

      if (this.blocks.length === 0) {
        $("#lbp-blocks-list").html(
          '<div class="lbp-empty-blocks" id="lbp-empty-blocks"><span class="dashicons dashicons-welcome-add-page"></span><p>Añade tu primer bloque</p></div>'
        );
      }

      this.refreshPreview();
    },

    /**
     * Update block order after drag
     */
    updateBlockOrder: function () {
      var self = this;
      var newOrder = [];

      $("#lbp-blocks-list .lbp-block-item").each(function (index) {
        var blockId = $(this).data("block-id");
        var block = self.blocks.find(function (b) {
          return b.id === blockId;
        });
        if (block) {
          block.order = index;
          newOrder.push(block);
        }
      });

      this.blocks = newOrder;
      this.hasChanges = true;
    },

    /**
     * Collect SEO data
     */
    collectSEOData: function () {
      return {
        meta_title: $("#lbp-seo-title").val(),
        meta_description: $("#lbp-seo-description").val(),
        meta_keywords: $("#lbp-seo-keywords").val(),
        og_title: $("#lbp-og-title").val(),
        og_description: $("#lbp-og-description").val(),
        og_image: $("#lbp-og-image").val(),
        schema_type: $("#lbp-schema-type").val(),
        robots_index: $("#lbp-robots-index").is(":checked"),
        robots_follow: $("#lbp-robots-follow").is(":checked"),
      };
    },

    /**
     * Collect integrations data
     */
    collectIntegrationsData: function () {
      return {
        ghl_enabled: $("#lbp-ghl-enabled").is(":checked"),
        ghl_webhook_url: $("#lbp-ghl-webhook").val(),
        ga4_enabled: $("#lbp-ga4-enabled").is(":checked"),
        ga4_measurement_id: $("#lbp-ga4-id").val(),
        gtm_enabled: $("#lbp-gtm-enabled").is(":checked"),
        gtm_container_id: $("#lbp-gtm-id").val(),
        pixel_enabled: $("#lbp-pixel-enabled").is(":checked"),
        pixel_id: $("#lbp-pixel-id").val(),
        whatsapp_enabled: $("#lbp-whatsapp-enabled").is(":checked"),
        whatsapp_number: $("#lbp-whatsapp-number").val(),
        whatsapp_message: $("#lbp-whatsapp-message").val(),
      };
    },

    /**
     * Save landing page
     */
    save: function (publish) {
      var self = this;
      var $btn = $("#lbp-save-btn");

      $btn.prop("disabled", true).text(lbpAdmin.strings.saving);

      var data = {
        action: "lbp_save_landing",
        nonce: lbpAdmin.nonce,
        post_id: this.postId,
        title: $("#lbp-landing-title").val(),
        blocks: JSON.stringify(this.blocks),
        seo: JSON.stringify(this.collectSEOData()),
        integrations: JSON.stringify(this.collectIntegrationsData()),
      };

      if (publish) {
        data.publish = 1;
      }

      $.ajax({
        url: lbpAdmin.ajaxUrl,
        method: "POST",
        data: data,
        success: function (response) {
          if (response.success) {
            self.hasChanges = false;
            LBP.notify(lbpAdmin.strings.saved, "success");
            self.refreshPreview();

            if (publish) {
              location.reload();
            }
          } else {
            LBP.notify(
              response.data.message || lbpAdmin.strings.error,
              "error"
            );
          }
          $btn
            .prop("disabled", false)
            .html('<span class="dashicons dashicons-saved"></span> Guardar');
        },
        error: function () {
          LBP.notify(lbpAdmin.strings.error, "error");
          $btn
            .prop("disabled", false)
            .html('<span class="dashicons dashicons-saved"></span> Guardar');
        },
      });
    },

    /**
     * Publish landing page
     */
    publish: function () {
      this.save(true);
    },

    /**
     * Refresh preview iframe
     */
    refreshPreview: function () {
      var iframe = document.getElementById("lbp-preview-iframe");
      if (iframe) {
        iframe.src = iframe.src;
      }
    },

    /**
     * Escape HTML
     */
    escapeHtml: function (text) {
      if (!text) return "";
      var div = document.createElement("div");
      div.textContent = text;
      return div.innerHTML;
    },
  };

  // Initialize editor when DOM is ready
  $(document).ready(function () {
    LBPEditor.init();
  });
})(jQuery);
