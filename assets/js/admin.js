jQuery(document).ready(function ($) {
  // Run scan button handler
  $("#wcr-run-scan").on("click", function (e) {
    e.preventDefault();
    runConflictScan();
  });

  // View details button handler
  $(document).on("click", ".wcr-view-details", function () {
    const conflictId = $(this).data("conflict-id");
    viewConflictDetails(conflictId);
  });

  // Fix now button handler (premium)
  $(document).on("click", ".wcr-fix-now", function () {
    const conflictId = $(this).data("conflict-id");
    fixConflict(conflictId);
  });

  // License validation
  $("#wcr-validate-license").on("click", function () {
    const licenseKey = $("#wcr-license-key").val();
    validateLicense(licenseKey);
  });

  // License deactivation
  $("#wcr-deactivate-license").on("click", function () {
    deactivateLicense();
  });

  // Function to run conflict scan
  function handleAsConflictError(response) {
    let html = `
        <div class="notice notice-error">
            <h3>Action Scheduler Conflict Detected</h3>
            <p>${response.data.message}</p>
            <ol>
                ${response.data.actions
                  .map((action) => `<li>${action}</li>`)
                  .join("")}
            </ol>
            <p>
                <button id="wcr-retry-scan" class="button button-primary">
                    Retry After Fixing
                </button>
                <a href="${wcr_vars.admin_url}plugins.php" class="button">
                    Go to Plugins
                </a>
            </p>
        </div>
    `;

    $("#wpbody-content").prepend(html);
    $("#wcr-retry-scan").on("click", runConflictScan);
  }

  function runConflictScan() {
    $("#wcr-run-scan").prop("disabled", true);
    $("#wcr-scan-spinner").addClass("is-active");
    $("#wcr-scan-results").hide();
    $(".notice-error").remove();

    $.ajax({
      url: wcr_vars.ajax_url,
      type: "POST",
      data: {
        action: "wcr_run_scan",
        nonce: wcr_vars.nonce,
      },
      success: function (response) {
        if (response.success) {
          updateScanResults(response.data);
        }
      },
      error: function (xhr) {
        if (xhr.status === 409 && xhr.responseJSON) {
          handleAsConflictError(xhr.responseJSON);
        } else {
          $("#wpbody-content").prepend(`
                    <div class="notice notice-error">
                        <p>An unexpected error occurred. Please check your console.</p>
                    </div>
                `);
          console.error(xhr.responseText);
        }
      },
      complete: function () {
        $("#wcr-run-scan").prop("disabled", false);
        $("#wcr-scan-spinner").removeClass("is-active");
      },
    });
  }

  function fixActionSchedulerConflict() {
    return $.ajax({
      url: wcr_vars.ajax_url,
      type: "POST",
      data: {
        action: "wcr_fix_scheduler",
        nonce: wcr_vars.nonce,
      },
    });
  }

  // Function to validate license
  function validateLicense(licenseKey) {
    if (!licenseKey) {
      $("#wcr-license-message").html(
        '<div class="notice notice-error"><p>Please enter a license key</p></div>'
      );
      return;
    }

    $("#wcr-validate-license").prop("disabled", true).text("Validating...");

    $.ajax({
      url: wcr_vars.ajax_url,
      type: "POST",
      data: {
        action: "wcr_validate_license",
        license_key: licenseKey,
        nonce: wcr_vars.nonce,
      },
      success: function (response) {
        if (response.success) {
          $("#wcr-license-message").html(
            '<div class="notice notice-success"><p>License activated successfully!</p></div>'
          );
          setTimeout(function () {
            window.location.reload();
          }, 1500);
        } else {
          $("#wcr-license-message").html(
            '<div class="notice notice-error"><p>' +
              response.data +
              "</p></div>"
          );
        }
      },
      complete: function () {
        $("#wcr-validate-license")
          .prop("disabled", false)
          .text("Activate License");
      },
    });
  }

  // Function to deactivate license
  function deactivateLicense() {
    if (!confirm("Are you sure you want to deactivate your license?")) {
      return;
    }

    $("#wcr-deactivate-license").prop("disabled", true).text("Deactivating...");

    $.ajax({
      url: wcr_vars.ajax_url,
      type: "POST",
      data: {
        action: "wcr_deactivate_license",
        nonce: wcr_vars.nonce,
      },
      success: function (response) {
        if (response.success) {
          $("#wcr-license-message").html(
            '<div class="notice notice-success"><p>License deactivated successfully</p></div>'
          );
          setTimeout(function () {
            window.location.reload();
          }, 1500);
        } else {
          $("#wcr-license-message").html(
            '<div class="notice notice-error"><p>' +
              response.data +
              "</p></div>"
          );
        }
      },
      complete: function () {
        $("#wcr-deactivate-license")
          .prop("disabled", false)
          .text("Deactivate License");
      },
    });
  }

  // Update UI with scan results
  function updateScanResults(data) {
    $("#wcr-active-plugins").text(data.stats.active_plugins);
    $("#wcr-conflict-count").text(data.stats.conflict_count);
    $("#wcr-last-scan").text(data.stats.last_scan);

    // Show results container
    $("#wcr-scan-results").show();

    // TODO: Populate conflicts table
  }

  // View conflict details
  function viewConflictDetails(conflictId) {
    // TODO: Implement AJAX call to get details
    console.log("View details for conflict:", conflictId);
  }

  // Fix conflict
  function fixConflict(conflictId) {
    if (!confirm("Are you sure you want to attempt an automatic fix?")) {
      return;
    }

    // TODO: Implement AJAX call to fix conflict
    console.log("Fix conflict:", conflictId);
  }
});
