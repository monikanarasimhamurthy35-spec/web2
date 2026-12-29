// jQuery validation provides clear, field-specific feedback before submission.
$(function () {
    const $form = $("#registration-form");
    const fieldIds = [
        "full_name", "date_of_birth", "gender", "email", "mobile",
        "usn", "course", "semester", "college", "address",
        "city", "state", "pin_code", "declaration"
    ];

    function showError(fieldId, message) {
        $("#" + fieldId + "-error").text(message);
        const $field = fieldId === "gender"
            ? $("input[name='gender']")
            : $("#" + fieldId);
        $field.attr("aria-invalid", "true");
    }

    function clearError(fieldId) {
        $("#" + fieldId + "-error").text("");
        const $field = fieldId === "gender"
            ? $("input[name='gender']")
            : $("#" + fieldId);
        $field.removeAttr("aria-invalid");
    }

    function validateField(fieldId) {
        clearError(fieldId);

        if (fieldId === "gender") {
            if (!$("input[name='gender']:checked").length) {
                showError(fieldId, "Please select your gender.");
                return false;
            }
            return true;
        }

        if (fieldId === "declaration") {
            if (!$("#declaration").is(":checked")) {
                showError(fieldId, "Please accept the declaration to continue.");
                return false;
            }
            return true;
        }

        const value = $.trim($("#" + fieldId).val() || "");
        if (!value) {
            showError(fieldId, "This field is required.");
            return false;
        }

        if (fieldId === "email") {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(value)) {
                showError(fieldId, "Enter a valid email address.");
                return false;
            }
        }

        if (fieldId === "mobile") {
            const normalized = value.replace(/[\s-]/g, "");
            if (!/^(?:\+91)?[6-9]\d{9}$/.test(normalized)) {
                showError(fieldId, "Enter a valid 10-digit Indian mobile number (optional +91 prefix).");
                return false;
            }
        }

        if (fieldId === "pin_code" && !/^[1-9]\d{5}$/.test(value)) {
            showError(fieldId, "Enter a valid 6-digit PIN code.");
            return false;
        }

        if (fieldId === "date_of_birth") {
            const date = new Date(value + "T00:00:00");
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            if (Number.isNaN(date.getTime()) || date > today) {
                showError(fieldId, "Enter a valid date that is not in the future.");
                return false;
            }
        }

        return true;
    }

    $form.on("submit", function (event) {
        let isValid = true;
        fieldIds.forEach(function (fieldId) {
            if (!validateField(fieldId)) {
                isValid = false;
            }
        });

        if (!isValid) {
            event.preventDefault();
            const $firstInvalid = $form.find("[aria-invalid='true']").first();
            if ($firstInvalid.length) {
                $firstInvalid.trigger("focus");
            }
        }
    });

    // Re-check fields as a user edits them so corrected errors disappear.
    fieldIds.forEach(function (fieldId) {
        const $field = fieldId === "gender"
            ? $("input[name='gender']")
            : $("#" + fieldId);
        $field.on("input change", function () {
            if ($("#" + fieldId + "-error").text()) {
                validateField(fieldId);
            }
        });
    });

    $form.on("reset", function () {
        window.setTimeout(function () {
            fieldIds.forEach(clearError);
        }, 0);
    });
});
