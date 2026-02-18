// home.js (optimized, same logic/behavior)
$(function () {
  const DEFAULT_PAGE = "dashboard";

  // Cache selectors (avoid repeated DOM queries)
  const $doc = $(document);
  const $win = $(window);
  const $main = $("#main-content");

  // =========================
  // LOAD PAGE WITH 404 HANDLING
  // =========================
  function loadPage(page, push = true, params = {}) {
    page = page || DEFAULT_PAGE;

    const hasParams = params && Object.keys(params).length > 0;
    const queryString = hasParams ? "?" + $.param(params) : "";
    const viewUrl = "views/" + page + ".php" + queryString;

    $main.fadeOut(100, function () {
      $main.load(viewUrl, function (_response, status) {
        if (status === "error") {
          $main.html(`
            <div class="container-fluid">
              <div class="alert alert-danger text-center mt-5">
                <h4 class="mb-2">
                  <i class="fas fa-triangle-exclamation me-2"></i>
                  404
                </h4>
                <p class="mb-0">Page does not exist</p>
              </div>
            </div>
          `);
        }
        $main.fadeIn(100);
      });
    });

    localStorage.setItem("activePage", page);

    if (push) {
      // keep exact URL behavior as before
      history.pushState(
        { page, params },
        "",
        "?page=" + page + (queryString ? "&" + queryString.substring(1) : "")
      );
    }
  }

  // =========================
  // SIDEBAR NAV (same behavior, less repetition)
  // =========================
  $doc.on(
    "click",
    ".nav-btn, .add-user-btn, .add-customer-btn, .loans-btn, .view-loan-btn, .new-collection-btn, .collection-btn,.profile-btn",
    function (e) {
      e.preventDefault();
      loadPage($(this).data("page"));
    }
  );

  // =========================
  // ACTIVE NAV STATE
  // =========================
  function setActiveNav(page) {
    $(".nav-btn").removeClass("active");
    $(`.nav-btn[data-page="${page}"]`).addClass("active");
  }

  // Keep same behavior: active state changes on nav-btn click only
  $doc.on("click", ".nav-btn", function () {
    setActiveNav($(this).data("page"));
  });

  $("#sidebarYear").text(new Date().getFullYear());

  // =========================
  // INITIAL LOAD
  // =========================
  const qs = new URLSearchParams(window.location.search);
  const urlPage = qs.get("page");
  const savedPage = localStorage.getItem("activePage");

  loadPage(urlPage || savedPage || DEFAULT_PAGE, false);

  window.onpopstate = function (event) {
    if (event.state?.page) loadPage(event.state.page, false);
  };

  // =========================
  // ADD USER
  // =========================
  $doc.on("submit", "#addUserForm", function (e) {
    e.preventDefault();

    const $form = $(this);
    const $submitBtn = $form.find("button[type='submit']");
    const originalHtml = $submitBtn.html();

    $submitBtn
      .prop("disabled", true)
      .html(`<span class="spinner-border spinner-border-sm me-2"></span>Saving...`);

    $.ajax({
      url: "./controllers/new_user_controller.php",
      type: "POST",
      dataType: "json",
      data: {
        first_name: $("#firstname").val(),
        last_name: $("#lastname").val(),
        phone_number: $("#phonenumber").val(),
        role: $("#role").val(),
      },
      success: function (response) {
        loadPage("users");
        setTimeout(() => {
          showModal("success", response.message || "User created successfully");
        }, 300);
      },
      error: function (xhr) {
        showModal("error", xhr.responseJSON?.message || "User not created");
        $submitBtn.prop("disabled", false).html(originalHtml);
      },
    });
  });

  // =========================
  // DELETE USER (MODAL)
  // =========================
  function showDeleteConfirm() {
    if ($("#deleteConfirmModal").length) return;

    $("body").append(`
      <div id="deleteConfirmModal"
           style="position:fixed; inset:0; background:rgba(0,0,0,.45);
                  z-index:4000; display:flex; align-items:center; justify-content:center;">
        <div style="background:#fff; padding:22px 24px; border-radius:14px;
                    min-width:340px; box-shadow:0 10px 30px rgba(0,0,0,.25);">
          <h5 class="mb-2 text-danger">
            <i class="fas fa-triangle-exclamation me-2"></i>Confirm Delete
          </h5>
          <p class="mb-4">Are you sure you want to delete this user?</p>

          <div class="d-flex justify-content-end gap-2">
            <button id="cancelDelete" class="btn btn-light">No</button>
            <button id="confirmDelete" class="btn btn-danger">Yes, Delete</button>
          </div>
        </div>
      </div>
    `);
  }

  let deleteUserId = null;
  let $deleteBtnRef = null;
  let deleteBtnHtml = null;

  $doc.on("click", ".delete-user-btn", function () {
    deleteUserId = $(this).data("id");
    $deleteBtnRef = $(this);
    deleteBtnHtml = $deleteBtnRef.html();

    showDeleteConfirm();
    $("#deleteConfirmModal").fadeIn(200);
  });

  $doc.on("click", "#cancelDelete", function () {
    $("#deleteConfirmModal").fadeOut(200, function () {
      $(this).remove();
    });
  });

  $doc.on("click", "#confirmDelete", function () {
    $("#deleteConfirmModal").fadeOut(200, function () {
      $(this).remove();
    });

    $deleteBtnRef.prop("disabled", true).html(`<span class="spinner-border spinner-border-sm"></span>`);

    $.ajax({
      url: "./controllers/delete_user.php",
      type: "POST",
      dataType: "json",
      data: { id: deleteUserId },
      success: function (response) {
        loadPage("users");
        setTimeout(() => {
          showModal("success", response.message || "User deleted successfully");
        }, 300);
      },
      error: function (xhr) {
        showModal("error", xhr.responseJSON?.message || "Failed to delete user");
        $deleteBtnRef.prop("disabled", false).html(deleteBtnHtml);
      },
    });
  });

  // =========================
  // JQUERY MODAL (SUCCESS / ERROR)
  // =========================
  function showModal(type, message) {
    $("#jqueryModal").remove();

    const colors = {
      success: { bg: "#d1e7dd", text: "#0f5132", border: "#badbcc" },
      error: { bg: "#f8d7da", text: "#842029", border: "#f5c2c7" },
    };

    $("body").append(`
      <div id="jqueryModal"
           style="position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:3000;
                  display:flex; align-items:center; justify-content:center;">
        <div style="background:${colors[type].bg};
                    color:${colors[type].text};
                    padding:20px 24px;
                    border-radius:12px;
                    min-width:320px;
                    border:1px solid ${colors[type].border};
                    box-shadow:0 10px 30px rgba(0,0,0,.25);">
          <h5>${type === "success" ? "Success" : "Error"}</h5>
          <p class="mb-3">${message}</p>
          <div class="text-end">
            <button id="closeJqModal" class="btn btn-sm btn-dark">OK</button>
          </div>
        </div>
      </div>
    `);

    // important optimization: don't attach a new handler every time showModal runs
  }

  $doc.on("click", "#closeJqModal", function () {
    $("#jqueryModal").fadeOut(200, function () {
      $(this).remove();
    });
  });

  // =========================
  // ADD CUSTOMER FORM SUBMIT
  // =========================
  $doc.on("submit", "#addCustomerForm", function (e) {
    e.preventDefault();

    const form = this;
    const $submitBtn = $(form).find("button[type='submit']");
    const originalBtnHtml = $submitBtn.html();

    $submitBtn
      .prop("disabled", true)
      .html(`<span class="spinner-border spinner-border-sm me-2"></span>Saving...`);

    const formData = new FormData(form);

    $.ajax({
      url: "./controllers/new_customer_controller.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json",
      success: function (response) {
        loadPage("customer");
        setTimeout(() => {
          showModal("success", response.message || "Customer added successfully");
        }, 300);
      },
      error: function (xhr) {
        const message = xhr.responseJSON?.message || "Customer not created";
        showModal("error", message);
        $submitBtn.prop("disabled", false).html(originalBtnHtml);
      },
    });
  });

  // ================= View Details Buttons =================
  $doc.on("click", ".view-customer-btn", function (e) {
    e.preventDefault();
    loadPage("customer_details", true, { id: $(this).data("id") });
  });

  $doc.on("click", ".view-plan-btn", function (e) {
    e.preventDefault();
    loadPage("edit_plan", true, { id: $(this).data("id") });
  });

  // already handled in the combined sidebar selector 
  $doc.on("click", ".view-loan-btn", function (e) {
    e.preventDefault();
    loadPage("loan_details", true, { id: $(this).data("id") });
  });

  $doc.on("click", ".make-collection-btn", function (e) {
    e.preventDefault();
    loadPage("add_collection", true, { id: $(this).data("id") });
  });

  // ===============================
  // ADD / EDIT PLAN, EDIT STATUS, ADD COLLECTION
  // ===============================
  function ajaxWithSpinner({ formSelector, url, payloadFn, onSuccessPage, successFallback, errorFallback }) {
    $doc.on("submit", formSelector, function (e) {
      e.preventDefault();

      const $form = $(this);
      const $submitBtn = $form.find("button[type='submit']");
      const originalHtml = $submitBtn.html();

      $submitBtn
        .prop("disabled", true)
        .html(`<span class="spinner-border spinner-border-sm me-2"></span>Saving...`);

      $.ajax({
        url,
        type: "POST",
        dataType: "json",
        data: payloadFn($form),
        success: function (response) {
          loadPage(onSuccessPage);
          setTimeout(() => {
            showModal("success", response.message || successFallback);
          }, 300);
        },
        error: function (xhr) {
          showModal("error", xhr.responseJSON?.message || errorFallback);
          $submitBtn.prop("disabled", false).html(originalHtml);
        },
      });
    });
  }

  ajaxWithSpinner({
    formSelector: "#addPlanForm",
    url: "./controllers/create_loan_plan.php",
    payloadFn: ($f) => ({
      plan_duration: $f.find("[name='plan_duration']").val(),
      interest_percentage: $f.find("[name='interest_percentage']").val(),
    }),
    onSuccessPage: "loan_plans",
    successFallback: "Loan plan added successfully",
    errorFallback: "Failed to add loan plan",
  });

  ajaxWithSpinner({
    formSelector: "#editPlanForm",
    url: "./controllers/edit_plan_controller.php",
    payloadFn: ($f) => ({
      plan_id: $f.find("[name='plan_id']").val(),
      plan_duration: $f.find("[name='plan_duration']").val(),
      interest_percentage: $f.find("[name='interest_percentage']").val(),
    }),
    onSuccessPage: "loan_plans",
    successFallback: "Loan plan edited successfully",
    errorFallback: "Failed to edit loan plan",
  });

  ajaxWithSpinner({
    formSelector: "#editStatusForm",
    url: "./controllers/edit_status_controller.php",
    payloadFn: ($f) => ({
      loan_id: $f.find("[name='loan_id']").val(),
      loan_status: $f.find("[name='loan_status']").val(),
    }),
    onSuccessPage: "loans",
    successFallback: "Loan status edited successfully",
    errorFallback: "Failed to edit loan status",
  });

  ajaxWithSpinner({
    formSelector: "#addCollectionForm",
    url: "./controllers/add_collection_controller.php",
    payloadFn: ($f) => ({
      loan_id: $f.find("[name='loan_id']").val(),
      customer_id: $f.find("[name='customer_id']").val(),
      amount_paid: $f.find("[name='amount_paid']").val(),
      collection_mode: $f.find("[name='collection_mode']").val(),
      feedback_text: $f.find("[name='feedback_text']").val(),
    }),
    onSuccessPage: "collections",
    successFallback: "Loan collected successfully",
    errorFallback: "Failed to collect loan",
  });

  // ===============================
  // CUSTOMER SEARCH (NRC AUTOCOMPLETE)
  // ===============================
  $doc.on("keyup", "#customerSearch", function () {
    const query = $(this).val().trim();
    const $box = $("#customerSuggestions");

    $("#customerId").val("");

    if (query.length < 2) {
      $box.hide();
      return;
    }

    $.getJSON("./controllers/search_customers.php", { q: query }, function (data) {
      $box.empty();

      if (!data.length) {
        $box.hide();
        return;
      }

      for (const c of data) {
        $box.append(`
          <button type="button"
                  class="list-group-item list-group-item-action customer-option"
                  data-id="${c.id}"
                  data-name="${c.first_name} ${c.last_name}">
            <strong>${c.nrc_number}</strong>
            <div class="small text-muted">${c.first_name} ${c.last_name}</div>
          </button>
        `);
      }

      $box.show();
    });
  });

  $doc.on("click", ".customer-option", function () {
    $("#customerSearch").val($(this).data("name"));
    $("#customerId").val($(this).data("id"));
    $("#customerSuggestions").hide();
  });

  // ===============================
  // LOAD LOAN PLANS
  // ===============================
  function loadLoanPlans() {
    $.getJSON("./controllers/get_loan_plans.php", function (plans) {
      const $select = $("#loanPlanSelect");
      $select.empty().append(`<option value="" disabled selected>Select plan</option>`);

      for (const p of plans) {
        $select.append(`
          <option value="${p.id}"
                  data-interest="${p.interest_percentage}"
                  data-duration="${p.duration_days}">
            ${p.duration_days} days (${p.interest_percentage}%)
          </option>
        `);
      }
    });
  }

  $doc.on("focus", "#loanPlanSelect", loadLoanPlans);

  // ===============================
  // AUTO CALCULATE RETURN AMOUNT / DATE
  // (same triggers; removed duplicated binding)
  // ===============================
  function calculateReturnAmount() {
    const amount = parseFloat($("#loanAmount").val());
    const interest = parseFloat($("#loanPlanSelect option:selected").data("interest"));

    if (!amount || !interest) {
      $("#returnAmount").val("");
      return;
    }

    const returnAmount = amount + (amount * interest) / 100;
    $("#returnAmount").val(returnAmount.toFixed(2));
  }

  function calculateReturnDate() {
    const duration = parseInt($("#loanPlanSelect option:selected").data("duration"), 10);

    if (!duration) {
      $("#returnDate").val("");
      return;
    }

    const date = new Date();
    date.setDate(date.getDate() + duration);

    const yyyy = date.getFullYear();
    const mm = String(date.getMonth() + 1).padStart(2, "0");
    const dd = String(date.getDate()).padStart(2, "0");

    $("#returnDate").val(`${yyyy}-${mm}-${dd}`);
  }

  $doc.on("input", "#loanAmount", calculateReturnAmount);
  $doc.on("change", "#loanPlanSelect", function () {
    calculateReturnAmount();
    calculateReturnDate();
  });

  // ===============================
  // ADD LOAN (AJAX SUBMIT)
  // ===============================
  $doc.on("submit", "#addLoanForm", function (e) {
    e.preventDefault();

    const form = this;
    const $submitBtn = $(form).find("button[type='submit']");
    const originalHtml = $submitBtn.html();

    $submitBtn
      .prop("disabled", true)
      .html(`<span class="spinner-border spinner-border-sm me-2"></span>Saving...`);

    const formData = new FormData(form);

    setTimeout(() => {
      $.ajax({
        url: "./controllers/add_loan_controller.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function (response) {
          showModal("success", response.message || "Loan added successfully");

          $doc.one("click", "#closeJqModal", function () {
            loadPage("loans");
          });
        },
        error: function (xhr) {
          showModal("error", xhr.responseJSON?.message || "Failed to add loan");
          $submitBtn.prop("disabled", false).html(originalHtml);
        },
      });
    }, 50);
  });

    //============================================================
    // CHANGE PASSWORD
    //============================================================

    $doc.on("submit", "#changePasswordForm", function (e) {
    e.preventDefault();

    const form = this;
    const $submitBtn = $("#changePasswordBtn");
    const originalHtml = $submitBtn.html();

    const currentPassword = $("#currentPassword").val().trim();
    const newPassword = $("#newPassword").val().trim();
    const confirmPassword = $("#confirmPassword").val().trim();

    // Basic frontend validation (kept minimal)
    if (!currentPassword || !newPassword || !confirmPassword) {
        showModal("error", "All password fields are required.");
        return;
    }

    if (newPassword.length < 6) {
        showModal("error", "New password must be at least 6 characters.");
        return;
    }

    if (newPassword !== confirmPassword) {
        showModal("error", "New password and confirm password do not match.");
        return;
    }

    // Loading state
    $submitBtn
        .prop("disabled", true)
        .html(`<span class="spinner-border spinner-border-sm me-2"></span>Updating...`);

    $.ajax({
        url: "./controllers/update_password_controller.php",
        type: "POST",
        dataType: "json",
        data: {
        current_password: currentPassword,
        new_password: newPassword,
        confirm_password: confirmPassword,
        },
        success: function (response) {
        showModal("success", response.message || "Password updated successfully.");

        // Clear inputs after success
        form.reset();

        $submitBtn.prop("disabled", false).html(originalHtml);
        },
        error: function (xhr) {
        const message = xhr.responseJSON?.message || "Failed to update password.";
        showModal("error", message);

        $submitBtn.prop("disabled", false).html(originalHtml);
        },
    });
    });


  // ==========================================================
  // DASHBOARD
  // ==========================================================
  function animateCurrency($el, value) {
    let current = 0;
    const step = value / 50;

    const interval = setInterval(() => {
      current += step;
      if (current >= value) {
        current = value;
        clearInterval(interval);
      }
      $el.text("ZMW " + current.toLocaleString(undefined, { maximumFractionDigits: 2 }));
    }, 20);
  }

  function animateNumber($el, value) {
    let current = 0;
    const step = Math.max(1, Math.floor(value / 40));

    const interval = setInterval(() => {
      current += step;
      if (current >= value) {
        current = value;
        clearInterval(interval);
      }
      $el.text(current.toLocaleString());
    }, 20);
  }

  function loadDashboard() {
    $.getJSON("./controllers/dashboard_controller.php", function (data) {
      animateCurrency($("#totalDisbursed"), data.stats.total_disbursed);
      animateCurrency($("#expectedReturns"), data.stats.expected_returns);
      animateNumber($("#activeCustomers"), data.stats.active_customers);
      animateNumber($("#overdueLoans"), data.stats.overdue_loans);

      const $tbody = $("#recentLoansTable");
      $tbody.empty();

      if (!data.recent_loans.length) {
        $tbody.append(`
          <tr>
            <td colspan="7" class="text-center text-muted py-4">
              No recent loans found
            </td>
          </tr>
        `);
        return;
      }

      data.recent_loans.forEach((l, i) => {
        $tbody.append(`
          <tr>
            <td>${i + 1}</td>
            <td>${l.customer}</td>
            <td>${l.agent}</td>
            <td>${l.duration_days} days</td>
            <td>ZMW ${Number(l.amount).toLocaleString()}</td>
            <td>ZMW ${Number(l.return_amount).toLocaleString()}</td>
            <td>
              <span class="badge ${
                l.status === "overdue"
                  ? "bg-danger"
                  : l.status === "paid"
                  ? "bg-success"
                  : "bg-warning text-dark"
              }">
                ${l.status}
              </span>
            </td>
          </tr>
        `);
      });
    });
  }
  

  // same behavior: load once + refresh every 30s
  loadDashboard();
  setInterval(loadDashboard, 30000);
});
