/**
 * Landing Builder Pro - Frontend JavaScript
 */

(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", function () {
    // Initialize all modules
    LBPFrontend.init();
  });

  var LBPFrontend = {
    init: function () {
      this.initCounters();
      this.initAccordion();
      this.initGalleryFilter();
      this.initCalculator();
      this.initForms();
      this.initTestimonialsSlider();
      this.initSmoothScroll();
    },

    /**
     * Animated Counters
     */
    initCounters: function () {
      var counters = document.querySelectorAll(".lbp-stat[data-count]");
      if (!counters.length) return;

      var animateCounter = function (el) {
        var target = parseInt(el.dataset.count, 10);
        var numberEl = el.querySelector(".lbp-stat-number");
        if (!numberEl || isNaN(target)) return;

        var duration = 2000;
        var start = 0;
        var startTime = null;

        var step = function (timestamp) {
          if (!startTime) startTime = timestamp;
          var progress = Math.min((timestamp - startTime) / duration, 1);
          var current = Math.floor(progress * target);
          numberEl.textContent = current.toLocaleString();
          if (progress < 1) {
            requestAnimationFrame(step);
          } else {
            numberEl.textContent = target.toLocaleString();
          }
        };

        requestAnimationFrame(step);
      };

      var observer = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.5 }
      );

      counters.forEach(function (counter) {
        observer.observe(counter);
      });
    },

    /**
     * FAQ Accordion
     */
    initAccordion: function () {
      var headers = document.querySelectorAll(".lbp-accordion-header");

      headers.forEach(function (header) {
        header.addEventListener("click", function () {
          var item = this.closest(".lbp-accordion-item");
          var isActive = item.classList.contains("active");

          // Close all
          document
            .querySelectorAll(".lbp-accordion-item")
            .forEach(function (i) {
              i.classList.remove("active");
            });

          // Toggle current
          if (!isActive) {
            item.classList.add("active");
          }
        });
      });
    },

    /**
     * Gallery Filter
     */
    initGalleryFilter: function () {
      var filterBtns = document.querySelectorAll(".lbp-filter-btn");
      var items = document.querySelectorAll(".lbp-gallery-item");

      if (!filterBtns.length) return;

      filterBtns.forEach(function (btn) {
        btn.addEventListener("click", function () {
          var filter = this.dataset.filter;

          // Update active state
          filterBtns.forEach(function (b) {
            b.classList.remove("active");
          });
          this.classList.add("active");

          // Filter items
          items.forEach(function (item) {
            if (filter === "all" || item.dataset.category === filter) {
              item.style.display = "";
            } else {
              item.style.display = "none";
            }
          });
        });
      });
    },

    /**
     * Calculator Multi-Step
     */
    initCalculator: function () {
      var forms = document.querySelectorAll(".lbp-calculator-form");

      forms.forEach(function (form) {
        var steps = form.querySelectorAll(".lbp-calculator-step");
        var progressBar = form.querySelector(".lbp-progress-fill");
        var prevBtn = form.querySelector(".lbp-prev-step");
        var nextBtn = form.querySelector(".lbp-next-step");
        var submitBtn = form.querySelector(".lbp-submit-step");
        var currentStep = 0;
        var totalSteps = steps.length;

        var updateStep = function () {
          steps.forEach(function (step, index) {
            step.classList.toggle("active", index === currentStep);
          });

          var progress = ((currentStep + 1) / totalSteps) * 100;
          progressBar.style.width = progress + "%";

          prevBtn.style.display = currentStep === 0 ? "none" : "";
          nextBtn.style.display = currentStep === totalSteps - 1 ? "none" : "";
          submitBtn.style.display =
            currentStep === totalSteps - 1 ? "" : "none";

          // Track step
          if (typeof lbpTrackFormStep === "function") {
            lbpTrackFormStep(currentStep + 1);
          }
        };

        var validateStep = function () {
          var currentStepEl = steps[currentStep];
          var radios = currentStepEl.querySelectorAll('input[type="radio"]');

          if (radios.length) {
            var checked = Array.from(radios).some(function (r) {
              return r.checked;
            });
            if (!checked) {
              alert("Por favor, selecciona una opción");
              return false;
            }
          }
          return true;
        };

        var updateEstimate = function () {
          var reformType = form.querySelector(
            'input[name="reform_type"]:checked'
          );
          var sizeRange = form.querySelector('input[name="size"]');
          var quality = form.querySelector('input[name="quality"]:checked');

          if (!reformType || !sizeRange) return;

          var size = parseInt(sizeRange.value, 10);
          var basePrice = 500; // € per m²
          var qualityMultiplier = 1;

          if (quality) {
            switch (quality.value) {
              case "premium":
                qualityMultiplier = 1.5;
                break;
              case "luxury":
                qualityMultiplier = 2;
                break;
            }
          }

          var minPrice = Math.round(
            size * basePrice * qualityMultiplier * 0.85
          );
          var maxPrice = Math.round(
            size * basePrice * qualityMultiplier * 1.15
          );

          var minEl = form.querySelector(".lbp-estimate-min");
          var maxEl = form.querySelector(".lbp-estimate-max");

          if (minEl) minEl.textContent = "€" + minPrice.toLocaleString();
          if (maxEl) maxEl.textContent = "€" + maxPrice.toLocaleString();
        };

        // Range slider update
        var sizeRange = form.querySelector('input[type="range"][name="size"]');
        if (sizeRange) {
          var sizeDisplay = form.querySelector(".lbp-size-value");
          sizeRange.addEventListener("input", function () {
            if (sizeDisplay) sizeDisplay.textContent = this.value;
            updateEstimate();
          });
        }

        // Quality change
        form
          .querySelectorAll('input[name="quality"]')
          .forEach(function (input) {
            input.addEventListener("change", updateEstimate);
          });

        // Navigation
        nextBtn.addEventListener("click", function () {
          if (validateStep() && currentStep < totalSteps - 1) {
            currentStep++;
            updateStep();
            updateEstimate();
          }
        });

        prevBtn.addEventListener("click", function () {
          if (currentStep > 0) {
            currentStep--;
            updateStep();
          }
        });

        // Track first interaction
        form.addEventListener("change", function () {
          if (typeof lbpTrackFormStart === "function") {
            lbpTrackFormStart();
            form.removeEventListener("change", arguments.callee);
          }
        });

        updateStep();
      });
    },

    /**
     * Form Submissions
     */
    initForms: function () {
      var forms = document.querySelectorAll(
        ".lbp-calculator-form, .lbp-contact-form"
      );

      forms.forEach(function (form) {
        form.addEventListener("submit", function (e) {
          e.preventDefault();

          var formData = new FormData(form);
          formData.append("action", "lbp_submit_form");
          formData.append(
            "nonce",
            typeof lbpFrontend !== "undefined" ? lbpFrontend.nonce : ""
          );

          var submitBtn = form.querySelector(
            'button[type="submit"], .lbp-submit-step'
          );
          var originalText = submitBtn ? submitBtn.innerHTML : "";

          if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML =
              '<i class="fas fa-spinner fa-spin"></i> Enviando...';
          }

          fetch(
            typeof lbpFrontend !== "undefined"
              ? lbpFrontend.ajaxUrl
              : "/wp-admin/admin-ajax.php",
            {
              method: "POST",
              body: formData,
            }
          )
            .then(function (response) {
              return response.json();
            })
            .then(function (data) {
              if (data.success) {
                // Show success message
                form.style.display = "none";
                var successEl = form.parentElement.querySelector(
                  ".lbp-calculator-success, .lbp-form-success"
                );
                if (successEl) {
                  successEl.style.display = "block";
                }

                // Track conversion
                if (typeof lbpTrackFormSubmit === "function") {
                  lbpTrackFormSubmit({ form_type: formData.get("form_type") });
                }
              } else {
                alert(
                  data.data && data.data.message
                    ? data.data.message
                    : "Error al enviar"
                );
                if (submitBtn) {
                  submitBtn.disabled = false;
                  submitBtn.innerHTML = originalText;
                }
              }
            })
            .catch(function () {
              alert("Error de conexión");
              if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
              }
            });
        });
      });
    },

    /**
     * Testimonials Slider
     */
    initTestimonialsSlider: function () {
      var sliders = document.querySelectorAll(".lbp-testimonials-slider");

      sliders.forEach(function (slider) {
        if (slider.dataset.autoSlide !== "true") return;

        var interval = parseInt(slider.dataset.interval, 10) || 5000;
        var cards = slider.querySelectorAll(".lbp-testimonial-card");
        var cardWidth = cards[0] ? cards[0].offsetWidth + 30 : 0;
        var currentIndex = 0;

        setInterval(function () {
          currentIndex++;
          if (currentIndex >= cards.length) {
            currentIndex = 0;
            slider.scrollTo({ left: 0, behavior: "smooth" });
          } else {
            slider.scrollTo({
              left: cardWidth * currentIndex,
              behavior: "smooth",
            });
          }
        }, interval);
      });
    },

    /**
     * Smooth Scroll
     */
    initSmoothScroll: function () {
      document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener("click", function (e) {
          var targetId = this.getAttribute("href");
          if (targetId === "#") return;

          var target = document.querySelector(targetId);
          if (target) {
            e.preventDefault();
            target.scrollIntoView({
              behavior: "smooth",
              block: "start",
            });

            // Track CTA click
            if (typeof lbpTrackCTAClick === "function") {
              lbpTrackCTAClick(targetId);
            }
          }
        });
      });
    },
  };

  // Expose globally
  window.LBPFrontend = LBPFrontend;
})();
