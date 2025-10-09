jQuery(document).ready(function ($) {
  /********** Job Form Handler **********/
  $("#job-application-form").on("submit", function (e) {
    e.preventDefault();

    var $form = $(this);
    var $submitBtn = $form.find('button[type="submit"]');
    var originalText = $submitBtn.text();

    // Prevent double submission
    if ($submitBtn.prop("disabled")) {
      return false;
    }

    // Disable submit button and show loading
    $submitBtn.prop("disabled", true).text("Submitting...");

    var formData = new FormData(this);
    formData.append("action", "submit_job_application");

    // Collect field groups from data attributes
    var fieldGroups = {};
    $form.find("[data-group]").each(function () {
      var fieldName = $(this).attr("name");
      var group = $(this).data("group");
      if (fieldName) {
        fieldGroups[fieldName] = group;
      }
    });

    // Add field groups as a JSON string
    formData.append("field_groups", JSON.stringify(fieldGroups));

    // Debug: Log form data with groups
    console.log("Field groups being sent:", fieldGroups);
    console.log("Form data being submitted:");
    formData.forEach(function (value, key) {
      var group = fieldGroups[key] || "system";
      console.log(
        key +
          " (group: " +
          group +
          "): " +
          (value instanceof File ? "[File: " + value.name + "]" : value)
      );
    });

    $.ajax({
      url: hjm_admin_params.ajax_url,
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        console.log("AJAX Response:", response);
        if (response.success) {
          alert(response.data.message);
          $form[0].reset();
        } else {
          alert("Error: " + response.data.message);
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error:", error);
        console.error("Response:", xhr.responseText);
        alert("An error occurred while submitting the form. Please try again.");
      },
      complete: function () {
        $submitBtn.prop("disabled", false).text(originalText);
      },
    });
  });

  /********** Job List Filters Handler **********/

  // Configuration object for selectors and settings
  const CONFIG = {
    selectors: {
      filters: {
        state: "#filter-state",
        city: "#filter-city",
        department: "#filter-department",
        remoteStatus: "#filter-remoteStatus",
        searchTerm: "#filter-search-term",
      },
      mobile: {
        state: "#filter-mobile-state",
        city: "#filter-mobile-city",
        department: "#filter-mobile-department",
        remoteStatus: "#filter-mobile-remoteStatus",
      },
      inputs: {
        desktop: "#myinput",
        mobile: "#mymobileinput",
      },
      xmarks: {
        desktop: "#close-search",
        mobile: "#mobile-close-search",
      },
      buttons: {
        filter: "#filter-button",
        mobileFilter: "#mobile-filter-button",
        filterPopup: "#filter",
        closePopup: "#crossbtn",
      },
      containers: {
        jobNumber: ".job-number__container",
        jobList: ".job-list_items ul",
        loader: ".job-list_items .plj-filter_loader",
        pagination: "#pagination",
        mobileHeader: "#mobileHeader",
      },
    },
    classes: {
      selected: "selected",
      borderSelected: "border-selected",
    },
  };

  // Filter Management Module
  const FilterManager = {
    // Initialize all city selects with default option
    resetCitySelects() {
      const citySelects = `${CONFIG.selectors.filters.city},${CONFIG.selectors.mobile.city}`;
    },

    // Load cities based on selected state
    loadCities(state) {
      if (state === "all-states") {
        this.resetCitySelects();
        return;
      }

      const data = {
        action: "get_cities",
        state: state,
      };

      $.ajax({
        url: hjm_admin_params.ajax_url,
        data: data,
        type: "POST",
        success: (response) => {
          const citySelects = `.plj-filter_field.cities .custom-options,.mobilestates .cities .custom-options`;

          $(citySelects).html(response);
        },
        error: (jqXHR, textStatus, errorThrown) => {
          console.error("Error loading cities:", textStatus, errorThrown);
        },
      });
    },

    // Get current filter values (prioritizing mobile selections when mobile is active)
    getFilterValues() {
      return {
        state: this.getActiveFilterValue("state"),
        city: this.getActiveFilterValue("city"),
        department: this.getActiveFilterValue("department"),
        remoteStatus: this.getActiveFilterValue("remoteStatus"),
        search_term: $(CONFIG.selectors.filters.searchTerm).val(),
      };
    },

    // Get active filter value (mobile selection takes precedence if selected)
    getActiveFilterValue(filterType) {
      const mobileSelector = CONFIG.selectors.mobile[filterType];
      const desktopSelector = CONFIG.selectors.filters[filterType];

      // For mobile list items, check if any has 'selected' class
      if (filterType !== "city") {
        const selectedMobileItem = $(mobileSelector + " li.selected");
        if (selectedMobileItem.length > 0) {
          return selectedMobileItem.attr("value");
        }
      }

      // Fall back to desktop select value
      return $(desktopSelector).val();
    },

    // Sync mobile filter with desktop filter
    syncMobileToDesktop(mobileSelector, desktopSelector, value) {
      $(desktopSelector).val(value);
      // Only trigger change if it's a state change (to load cities)
      if (desktopSelector === CONFIG.selectors.filters.state) {
        $(desktopSelector).trigger("change");
      }
    },

    // Sync desktop filter with mobile filter
    syncDesktopToMobile(desktopSelector, mobileSelector, value) {
      if (mobileSelector.includes("li")) {
        // For mobile list items, update selected class
        $(mobileSelector).removeClass(CONFIG.classes.selected);
        $(mobileSelector + `[value="${value}"]`).addClass(
          CONFIG.classes.selected
        );
      } else {
        // For mobile select elements
        $(mobileSelector).val(value);
      }
    },
  };

  // AJAX Module for handling API calls
  const AjaxManager = {
    loadPage(page) {
      $(CONFIG.selectors.containers.jobList).html("");
      $(CONFIG.selectors.containers.jobNumber).html(``);
      $(CONFIG.selectors.containers.loader).show();

      const filterValues = FilterManager.getFilterValues();

      $.ajax({
        url: hjm_admin_params.ajax_url,
        type: "post",
        data: {
          action: "filter_posts",
          page: page,
          ...filterValues,
        },
        success: (response) => {
          $(CONFIG.selectors.containers.loader).hide();

          if (response.success) {
            $(CONFIG.selectors.containers.jobNumber).html(
              `<span>${response.data.total_matched_posts} Opportunities</span>`
            );
            $(CONFIG.selectors.containers.jobList).html(response.data.posts);
            $(CONFIG.selectors.containers.pagination).html(
              response.data.pagination
            );
          } else {
            console.error("Filter error:", response);
          }
        },
        error: (jqXHR, textStatus, errorThrown) => {
          $(CONFIG.selectors.containers.loader).hide();
          console.error("AJAX error:", textStatus, errorThrown);
        },
      });
    },
  };

  // UI Component Manager
  const UIManager = {
  
    setupInputClear(inputSelector, xmarkSelector) {
      const $input = $(inputSelector);
      const $xmark = $(xmarkSelector);

      $xmark.on("click", () => {
        $input.val("");
        $xmark.hide();
      });

      $input.on("input keypress", function () {
        setTimeout(() => {
          if ($input.val().length > 0) {
            $xmark.show();
          } else {
            $xmark.hide();
          }
        }, 0);
      });
    },

    // Handle list item selection
    setupListSelection(listSelector) {
      $(listSelector).on("click", "li", function () {
        $(listSelector + " li").removeClass(CONFIG.classes.selected);
        $(this).addClass(CONFIG.classes.selected);
      });
    },

    // Setup popup functionality
    setupPopup(triggerSelector, popupSelector, closeSelector) {
      $(triggerSelector).on("click", () => {
        $(popupSelector).show();
      });

      $(closeSelector).on("click", () => {
        $(popupSelector).hide();
      });
    },
  };

  // Event Handlers
  const EventHandlers = {
    init() {
      // State change handler (desktop)

      $(CONFIG.selectors.filters.state).on("change", function () {
        const stateValue = $(this).val();
        FilterManager.resetCitySelects();
        FilterManager.loadCities(stateValue);

        // Sync with mobile
        FilterManager.syncDesktopToMobile(
          CONFIG.selectors.filters.state,
          CONFIG.selectors.mobile.state + " li",
          stateValue
        );
      });

      // Desktop filter change handlers (sync to mobile)
      $(CONFIG.selectors.filters.department).on("change", function () {
        const value = $(this).val();

        FilterManager.syncDesktopToMobile(
          CONFIG.selectors.filters.department,
          CONFIG.selectors.mobile.department + " li",
          value
        );
      });

      // Desktop filter change handlers (sync to mobile)
      $(CONFIG.selectors.filters.city).on("change", function () {
        const value = $(this).val();
        FilterManager.syncDesktopToMobile(
          CONFIG.selectors.filters.city,
          CONFIG.selectors.mobile.city + " li",
          value
        );
      });

      $(CONFIG.selectors.filters.remoteStatus).on("change", function () {
        const value = $(this).val();
        FilterManager.syncDesktopToMobile(
          CONFIG.selectors.filters.remoteStatus,
          CONFIG.selectors.mobile.remoteStatus + " li",
          value
        );
      });

      // Mobile city change handler
      $(CONFIG.selectors.mobile.city).on("change", function () {
        const cityValue = $(this).val();

        $(CONFIG.selectors.filters.city).val(cityValue);
      });

      // Mobile state filter handler
      $(CONFIG.selectors.mobile.state).on("click", "li", function () {
        const value = $(this).attr("value");

        // Update mobile UI
        $(CONFIG.selectors.mobile.state + " li").removeClass(
          CONFIG.classes.selected
        );
        $(this).addClass(CONFIG.classes.selected);
        getFilterCounts();

        // Sync with desktop and trigger city loading
        FilterManager.syncMobileToDesktop(
          CONFIG.selectors.mobile.state,
          CONFIG.selectors.filters.state,
          value
        );
      });

      // Mobile department filter handler
      $(CONFIG.selectors.mobile.department).on("click", "li", function () {
        const value = $(this).attr("value");

        // Update mobile UI
        $(CONFIG.selectors.mobile.department + " li").removeClass(
          CONFIG.classes.selected
        );
        $(this).addClass(CONFIG.classes.selected);

        getFilterCounts();

        // Sync with desktop
        $(CONFIG.selectors.filters.department).val(value);
      });

      // Mobile remote status filter handler
      $(CONFIG.selectors.mobile.remoteStatus).on("click", "li", function () {
        const value = $(this).attr("value");

        // Update mobile UI
        $(CONFIG.selectors.mobile.remoteStatus + " li").removeClass(
          CONFIG.classes.selected
        );
        $(this).addClass(CONFIG.classes.selected);
        getFilterCounts();

        // Sync with desktop
        $(CONFIG.selectors.filters.remoteStatus).val(value);
      });

      // MobileSearch input handler

      $(CONFIG.selectors.inputs.mobile).on("input", function () {
        const value = $(this).val();

        $(CONFIG.selectors.filters.searchTerm).val(value);
      });

      // Filter button handlers
      $(CONFIG.selectors.buttons.filter).on("click", (e) => {
        e.preventDefault();
        AjaxManager.loadPage(1);
      });

      $(CONFIG.selectors.buttons.mobileFilter).on("click", (e) => {
        e.preventDefault();
        $(CONFIG.selectors.buttons.filter).trigger("click");
        $(CONFIG.selectors.containers.mobileHeader).hide();
      });

      // Pagination handler
      $(document).on(
        "click",
        CONFIG.selectors.containers.pagination + " a",
        function (e) {
          e.preventDefault();
          const link = $(this).attr("href");
          const page = link.split("paged=")[1];
          AjaxManager.loadPage(page);
        }
      );

      // Job box selection
      $(".job-box").on("click", function () {
        $(this).toggleClass(CONFIG.classes.borderSelected);
      });
    },
  };

  function getFilterCounts() {
    let filterCount = $(".mobilestates ul li.selected").length;
    if (
      $(".mobilestates .custom-options .custom-option.selected")
        .data("value")
        .toLowerCase() !== "all-cities"
    ) {
      filterCount += $(
        ".mobilestates .custom-options .custom-option.selected"
      ).length;
    }
    console.log("Filter Count:", filterCount);

    $(".plj-filter-count").text(`${filterCount}`);
  }

  // Initialize UI components
  const initializeUI = () => {
    // Setup input clear functionality
    UIManager.setupInputClear(
      CONFIG.selectors.filters.searchTerm,
      CONFIG.selectors.xmarks.desktop
    );
    UIManager.setupInputClear(
      CONFIG.selectors.inputs.mobile,
      CONFIG.selectors.xmarks.mobile
    );

    // Setup list selections
    UIManager.setupListSelection(".mylist");
    UIManager.setupListSelection(".mylist1");
    UIManager.setupListSelection(".mylist2");

    // Setup popup
    UIManager.setupPopup(
      CONFIG.selectors.buttons.filterPopup,
      CONFIG.selectors.containers.mobileHeader,
      CONFIG.selectors.buttons.closePopup
    );
  };

  // Initialize the application
  const init = () => {
    EventHandlers.init();
    initializeUI();
  };

  // Start the application
  init();

  // Toggle open state
  $(document).on("click", ".custom-select-trigger", function (e) {
    e.stopPropagation();

    var $currentWrapper = $(this).closest(".custom-select-wrapper");

    // Close all other dropdowns
    $(".custom-select-wrapper").not($currentWrapper).removeClass("open");

    // Toggle current
    $currentWrapper.toggleClass("open");
  });

  $(document).on("click", ".custom-option", function () {
    var $option = $(this);
    var value = $option.data("value");
    var text = $option.text();
    var $wrapper = $option.closest(".custom-select-wrapper");
    getFilterCounts();

    // Set selected class
    $wrapper.find(".custom-option").removeClass("selected");
    $option.addClass("selected");

    $wrapper.find(".custom-select-trigger").text(text);

    var $input = $wrapper.find("input[type='hidden'], select");
    if ($input.length === 0) {
      $input = $wrapper.siblings("input[type='hidden'], select");
    }
    $input.val(value).trigger("change");

    var $parentContainer = $wrapper.closest(".plj-filter_field, .cities");

    // If this is a mobile cities selection, sync with desktop
    if (
      $parentContainer.hasClass("cities") &&
      $wrapper.closest("#mobileHeader").length > 0
    ) {
      $("#filter-city").val(value).trigger("change");
    }

    // If this is a desktop cities selection, sync with mobile
    if (
      $parentContainer.hasClass("cities") &&
      $wrapper.closest("#mobileHeader").length === 0
    ) {
      $("#filter-mobile-city").val(value);
      // Also update mobile trigger text
      $("#mobileHeader .cities .custom-select-trigger").text(text);
    }

    // Close dropdown
    $wrapper.removeClass("open");
  });

  // Close all when clicking outside
  $(document).on("click", function () {
    $(".custom-select-wrapper").removeClass("open");
  });
});
