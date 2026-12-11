$(function () {
  'use strict';

  /* ------------------------------------------------------------------------
     1. Form Guide Popover Controls
     ------------------------------------------------------------------------ */
  var $guideBtn = $('#guide-toggle-btn');
  var $guidePopover = $('#guide-popover');
  var $guideCloseBtn = $('#guide-close-btn');

  function setGuideOpen(isOpen) {
    if (!$guideBtn.length || !$guidePopover.length) {
      return;
    }
    $guidePopover.prop('hidden', !isOpen);
    $guideBtn.attr('aria-expanded', isOpen ? 'true' : 'false');
    if (!isOpen) {
      $guideBtn.trigger('focus');
    }
  }

  if ($guideBtn.length && $guidePopover.length) {
    $guideBtn.on('click', function (e) {
      e.stopPropagation();
      var currentlyOpen = !$guidePopover.prop('hidden');
      if (currentlyOpen) {
        setGuideOpen(false);
      } else {
        $guidePopover.prop('hidden', false);
        $guideBtn.attr('aria-expanded', 'true');
      }
    });

    $guideCloseBtn.on('click', function () {
      setGuideOpen(false);
    });

    $(document).on('click', function (e) {
      if (
        !$guidePopover.prop('hidden') &&
        !$(e.target).closest('#guide-popover, #guide-toggle-btn').length
      ) {
        $guidePopover.prop('hidden', true);
        $guideBtn.attr('aria-expanded', 'false');
      }
    });

    $(document).on('keydown', function (e) {
      if (e.key === 'Escape' && !$guidePopover.prop('hidden')) {
        setGuideOpen(false);
      }
    });
  }

  /* ------------------------------------------------------------------------
     2. Receipt Page Actions (process.php)
     ------------------------------------------------------------------------ */
  $('#print-receipt-btn, #save-pdf-btn').on('click', function () {
    window.print();
  });

  $('#go-back-btn').on('click', function () {
    if (window.history.length > 1) {
      window.history.back();
    } else {
      window.location.href = 'index.php';
    }
  });

  /* ------------------------------------------------------------------------
     3. Registration Form Validation & Interactive Progress (index.php)
     ------------------------------------------------------------------------ */
  var $form = $('#registration-form');
  if (!$form.length) {
    return;
  }

  var $errorSummary = $('#form-error-summary');
  var $errorSummaryText = $('#form-error-summary-text');
  var $submitBtn = $('#submit-btn');
  var $submitBtnLabel = $('#submit-btn-label');
  var $remarks = $('#remarks');
  var $remarksCounter = $('#remarks-counter');

  // Accessible screen-reader live region
  var $srLive = $('<div class="visually-hidden" aria-live="polite" aria-atomic="true"></div>').appendTo('body');
  var srTimer = null;

  function announceError(message) {
    clearTimeout(srTimer);
    srTimer = setTimeout(function () {
      $srLive.text(message);
    }, 500);
  }

  function isValidScore(raw) {
    var trimmed = $.trim(raw);
    if (!trimmed) {
      return false;
    }

    // Percentage format: 0 to 100 with optional %, up to 2 decimal places
    var pctMatch = /^(\d{1,3}(?:\.\d{1,2})?)\s*%?$/.exec(trimmed);
    if (pctMatch) {
      var pct = parseFloat(pctMatch[1]);
      return pct >= 0 && pct <= 100;
    }

    // CGPA / fractional scale format: e.g. 8.4/10 or 3.75/4
    var ratioMatch = /^(\d{1,3}(?:\.\d{1,2})?)\s*\/\s*(\d{1,3}(?:\.\d{1,2})?)$/.exec(trimmed);
    if (ratioMatch) {
      var scoreVal = parseFloat(ratioMatch[1]);
      var scaleVal = parseFloat(ratioMatch[2]);
      return scaleVal > 0 && scoreVal >= 0 && scoreVal <= scaleVal;
    }

    return false;
  }

  function isValidDateOfBirth(value) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
      return { valid: false, message: 'Enter a valid date of birth.' };
    }
    var parts = value.split('-');
    var year = parseInt(parts[0], 10);
    var month = parseInt(parts[1], 10);
    var day = parseInt(parts[2], 10);
    var dateObj = new Date(year, month - 1, day);

    if (
      dateObj.getFullYear() !== year ||
      dateObj.getMonth() !== month - 1 ||
      dateObj.getDate() !== day
    ) {
      return { valid: false, message: 'Enter a valid date of birth.' };
    }

    if (year < 1900) {
      return { valid: false, message: 'Date of birth must be in or after 1900.' };
    }

    var today = new Date();
    today.setHours(0, 0, 0, 0);
    if (dateObj > today) {
      return { valid: false, message: 'Date of birth cannot be in the future.' };
    }

    return { valid: true, message: '' };
  }

  // Centralized field definitions
  var fieldSpecs = [
    {
      key: 'full_name',
      section: 'personal',
      required: true,
      validate: function (val) {
        if (!val) return 'Enter your full name.';
        if (val.length < 2) return 'Full name must be at least 2 characters.';
        return '';
      }
    },
    {
      key: 'date_of_birth',
      section: 'personal',
      required: true,
      validate: function (val) {
        if (!val) return 'Select your date of birth.';
        var res = isValidDateOfBirth(val);
        return res.valid ? '' : res.message;
      }
    },
    {
      key: 'gender',
      section: 'personal',
      type: 'radio',
      required: true,
      validate: function () {
        return $('input[name="gender"]:checked').length ? '' : 'Select your gender.';
      }
    },
    {
      key: 'email',
      section: 'personal',
      required: true,
      validate: function (val) {
        if (!val) return 'Enter your email address.';
        return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)
          ? ''
          : 'Enter a valid email address, such as name@example.com.';
      }
    },
    {
      key: 'mobile',
      section: 'personal',
      required: true,
      validate: function (val) {
        if (!val) return 'Enter your 10-digit mobile number.';
        return /^[0-9]{10}$/.test(val) ? '' : 'Enter a valid 10-digit mobile number.';
      }
    },
    {
      key: 'father_name',
      section: 'personal',
      required: true,
      validate: function (val) {
        return val ? '' : "Enter your father's name.";
      }
    },
    {
      key: 'mother_name',
      section: 'personal',
      required: true,
      validate: function (val) {
        return val ? '' : "Enter your mother's name.";
      }
    },
    {
      key: 'house_address',
      section: 'address',
      required: true,
      validate: function (val) {
        if (!val) return 'Enter your house number and street address.';
        if (val.length > 500) return 'Address must be 500 characters or fewer.';
        return '';
      }
    },
    {
      key: 'city',
      section: 'address',
      required: true,
      validate: function (val) {
        return val ? '' : 'Enter your city or town.';
      }
    },
    {
      key: 'district',
      section: 'address',
      required: true,
      validate: function (val) {
        return val ? '' : 'Enter your district.';
      }
    },
    {
      key: 'state',
      section: 'address',
      required: true,
      validate: function (val) {
        return val ? '' : 'Select your state or territory.';
      }
    },
    {
      key: 'pin_code',
      section: 'address',
      required: true,
      validate: function (val) {
        if (!val) return 'Enter your 6-digit PIN code.';
        return /^[1-9][0-9]{5}$/.test(val)
          ? ''
          : 'Enter a 6-digit PIN code that does not start with 0.';
      }
    },
    {
      key: 'qualification',
      section: 'education',
      required: true,
      validate: function (val) {
        return val ? '' : 'Select your highest qualification.';
      }
    },
    {
      key: 'school',
      section: 'education',
      required: true,
      validate: function (val) {
        return val ? '' : 'Enter your school or college name.';
      }
    },
    {
      key: 'course',
      section: 'education',
      required: true,
      validate: function (val) {
        return val ? '' : 'Select the course you are applying for.';
      }
    },
    {
      key: 'score',
      section: 'education',
      required: true,
      validate: function (val) {
        if (!val) return 'Enter your percentage or CGPA.';
        return isValidScore(val)
          ? ''
          : 'Enter a percentage (0–100) or a CGPA such as 8.4/10 or 3.7/4.';
      }
    },
    {
      key: 'passing_year',
      section: 'education',
      required: true,
      validate: function (val) {
        return val ? '' : 'Select your passing year.';
      }
    },
    {
      key: 'nationality',
      section: 'additional',
      required: true,
      validate: function (val) {
        return val ? '' : 'Enter your nationality.';
      }
    },
    {
      key: 'languages',
      section: 'additional',
      required: true,
      validate: function (val) {
        return val ? '' : 'Enter the languages you know.';
      }
    },
    {
      key: 'remarks',
      section: 'additional',
      required: false,
      validate: function (val) {
        return val.length > 500 ? 'Remarks must be 500 characters or fewer.' : '';
      }
    }
  ];

  var specMap = {};
  $.each(fieldSpecs, function (_, spec) {
    specMap[spec.key] = spec;
  });

  var touched = {};

  function getFieldValue(spec) {
    if (spec.type === 'radio') {
      return $('input[name="gender"]:checked').val() || '';
    }
    return $.trim($('#' + spec.key).val() || '');
  }

  function renderFieldState(spec, errorMsg, showState) {
    var $errorEl = $('#' + spec.key + '-error');

    if (spec.type === 'radio') {
      var $fieldset = $('#gender-fieldset');
      if (!showState) {
        $fieldset.removeClass('is-invalid is-valid');
        $errorEl.prop('hidden', true).text('');
        return;
      }
      if (errorMsg) {
        $fieldset.addClass('is-invalid').removeClass('is-valid');
        $errorEl.text(errorMsg).prop('hidden', false);
      } else {
        $fieldset.removeClass('is-invalid').addClass('is-valid');
        $errorEl.prop('hidden', true).text('');
      }
      return;
    }

    var $el = $('#' + spec.key);
    if (!showState) {
      $el.removeClass('is-invalid is-valid').removeAttr('aria-invalid aria-describedby');
      $errorEl.prop('hidden', true).text('');
      return;
    }

    if (errorMsg) {
      $el
        .addClass('is-invalid')
        .removeClass('is-valid')
        .attr('aria-invalid', 'true')
        .attr('aria-describedby', spec.key + '-error');
      $errorEl.text(errorMsg).prop('hidden', false);
    } else {
      var val = getFieldValue(spec);
      $el.removeClass('is-invalid').removeAttr('aria-invalid aria-describedby');
      if (val) {
        $el.addClass('is-valid');
      } else {
        $el.removeClass('is-valid');
      }
      $errorEl.prop('hidden', true).text('');
    }
  }

  function validateField(key, forceDisplay) {
    var spec = specMap[key];
    if (!spec) {
      return true;
    }
    var val = getFieldValue(spec);
    var errorMsg = spec.validate(val);
    var shouldShow = Boolean(forceDisplay || touched[key] || val !== '');

    renderFieldState(spec, errorMsg, shouldShow);
    if (errorMsg && shouldShow) {
      announceError(errorMsg);
    }
    return errorMsg === '';
  }

  function updateRemarksCounter() {
    if (!$remarks.length || !$remarksCounter.length) {
      return;
    }
    var len = ($remarks.val() || '').length;
    $remarksCounter.text(len + ' / 500');
    $remarksCounter.toggleClass('is-near-limit', len >= 420);
  }

  function updateProgress() {
    var sections = ['personal', 'address', 'education', 'additional'];
    var completedCount = 0;

    $.each(sections, function (_, sectionName) {
      var sectionValid = true;
      $.each(fieldSpecs, function (_, spec) {
        if (spec.section === sectionName && spec.required) {
          var val = getFieldValue(spec);
          if (spec.validate(val) !== '') {
            sectionValid = false;
            return false;
          }
        }
      });

      var $navLink = $('.step-nav-link[data-section-link="' + sectionName + '"]');
      $navLink.toggleClass('is-complete', sectionValid);
      if (sectionValid) {
        completedCount += 1;
      }
    });

    var percent = Math.round((completedCount / sections.length) * 100);
    $('#progress-fill').css('width', percent + '%');
    $('#progress-percent').text(percent + '%');
    $('#progress-track').attr('aria-valuenow', percent);
    $('#progress-caption').text(completedCount + ' of ' + sections.length + ' sections complete');
    $('#header-progress-text').text(percent + '% Complete');
    $('#header-progress-pill').toggleClass('is-done', completedCount === sections.length);
  }

  function setActiveSection(sectionName) {
    $('.step-nav-link').removeClass('is-active');
    $('.step-nav-link[data-section-link="' + sectionName + '"]').addClass('is-active');
  }

  // Bind field events
  $.each(fieldSpecs, function (_, spec) {
    if (spec.type === 'radio') {
      $('input[name="gender"]').on('change', function () {
        touched[spec.key] = true;
        validateField(spec.key, true);
        updateProgress();
      });
      return;
    }

    var $input = $('#' + spec.key);

    $input.on('blur', function () {
      var val = getFieldValue(spec);
      if (val !== '' || touched[spec.key]) {
        touched[spec.key] = true;
        validateField(spec.key, true);
      }
      updateProgress();
    });

    $input.on('change', function () {
      touched[spec.key] = true;
      validateField(spec.key, true);
      updateProgress();
    });

    $input.on('input', function () {
      if (spec.key === 'remarks') {
        updateRemarksCounter();
      }
      if ($input.hasClass('is-invalid') || touched[spec.key]) {
        validateField(spec.key, true);
      }
      updateProgress();
    });
  });

  // Active section highlight on focus or sidebar click
  $('.section-card').on('focusin', function () {
    var sec = $(this).data('section');
    if (sec) {
      setActiveSection(sec);
    }
  });

  $('.step-nav-link').on('click', function () {
    var sec = $(this).data('section-link');
    if (sec) {
      setActiveSection(sec);
    }
  });

  // Scroll spy using IntersectionObserver when supported
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(
      function (entries) {
        $.each(entries, function (_, entry) {
          if (entry.isIntersecting) {
            var sec = $(entry.target).data('section');
            if (sec) {
              setActiveSection(sec);
            }
          }
        });
      },
      { rootMargin: '-25% 0px -55% 0px', threshold: 0.05 }
    );

    $('.section-card').each(function () {
      observer.observe(this);
    });
  }

  // Form submit validation gatekeeper
  $form.on('submit', function (e) {
    var invalidCount = 0;
    var $firstInvalid = null;

    $.each(fieldSpecs, function (_, spec) {
      touched[spec.key] = true;
      var ok = validateField(spec.key, true);
      if (!ok) {
        invalidCount += 1;
        if (!$firstInvalid) {
          $firstInvalid = spec.type === 'radio' ? $('#gender_male') : $('#' + spec.key);
        }
      }
    });

    updateProgress();

    if (invalidCount > 0) {
      e.preventDefault();
      var label = invalidCount === 1 ? '1 highlighted field' : invalidCount + ' highlighted fields';
      $errorSummaryText.text('Please review ' + label + ' below and try submitting again.');
      $errorSummary.prop('hidden', false);

      if ($firstInvalid && $firstInvalid.length) {
        $('html, body').animate(
          { scrollTop: Math.max(0, $firstInvalid.offset().top - 130) },
          260,
          function () {
            $firstInvalid.trigger('focus');
          }
        );
      }
      return false;
    }

    $errorSummary.prop('hidden', true);
    $submitBtn.prop('disabled', true);
    $submitBtnLabel.text('Submitting Application...');
    return true;
  });

  // Reset handler
  $form.on('reset', function () {
    setTimeout(function () {
      touched = {};
      $.each(fieldSpecs, function (_, spec) {
        renderFieldState(spec, '', false);
      });
      $errorSummary.prop('hidden', true);
      $submitBtn.prop('disabled', false);
      $submitBtnLabel.text('Submit Application');
      updateRemarksCounter();
      updateProgress();
      setActiveSection('personal');
    }, 0);
  });

  // Restore button state on browser back/forward cache
  $(window).on('pageshow', function () {
    $submitBtn.prop('disabled', false);
    $submitBtnLabel.text('Submit Application');
  });

  // Initial sync
  updateRemarksCounter();
  updateProgress();
});
