/* global jQuery */
(function ($) {
    'use strict';

    const TOTAL_STEPS = 5;

    const SKILL_GROUPS = [
        'programming_languages',
        'frontend_technologies',
        'backend_technologies',
        'database_technologies'
    ];

    const REQUIRED_FIELDS = [
        'full_name',
        'dob',
        'gender',
        'email',
        'mobile',
        'address',
        'college_name',
        'university',
        'degree',
        'branch',
        'semester',
        'cgpa',
        'domain',
        'duration',
        'reason'
    ];

    const STEP_FIELDS = {
        1: ['full_name', 'dob', 'gender', 'email', 'mobile', 'address'],
        2: ['college_name', 'university', 'degree', 'branch', 'semester', 'cgpa'],
        3: ['programming_languages', 'frontend_technologies', 'backend_technologies', 'database_technologies'],
        4: ['domain', 'duration', 'work_mode', 'reason'],
        5: ['github_url', 'linkedin_url']
    };

    function setFieldState($field, errorId, message) {
        const $err = $('#' + errorId);
        if (message) {
            $field.removeClass('is-valid').addClass('is-invalid').attr('aria-invalid', 'true');
            $err.text(message);
            return false;
        }
        $field.removeClass('is-invalid').addClass('is-valid').attr('aria-invalid', 'false');
        $err.text('');
        return true;
    }

    function clearOptionalValidState($field, errorId) {
        $field.removeClass('is-invalid is-valid').removeAttr('aria-invalid');
        $('#' + errorId).text('');
    }

    function validateField(name) {
        const $field = $('#' + name);
        if (!$field.length) {
            return true;
        }
        const rawVal = ($field.val() || '').toString().trim();

        switch (name) {
            case 'full_name':
                if (!rawVal) {
                    return setFieldState($field, 'err-full_name', 'Full name is required.');
                }
                if (rawVal.length < 2 || rawVal.length > 100) {
                    return setFieldState($field, 'err-full_name', 'Full name must be between 2 and 100 characters.');
                }
                if (!/^[\p{L}\s.'-]+$/u.test(rawVal)) {
                    return setFieldState($field, 'err-full_name', 'Only letters, spaces, dots, hyphens, and apostrophes are allowed.');
                }
                return setFieldState($field, 'err-full_name', '');

            case 'dob': {
                if (!rawVal) {
                    return setFieldState($field, 'err-dob', 'Date of birth is required.');
                }
                const dobDate = new Date(rawVal + 'T00:00:00');
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (Number.isNaN(dobDate.getTime())) {
                    return setFieldState($field, 'err-dob', 'Please enter a valid date.');
                }
                if (dobDate >= today) {
                    return setFieldState($field, 'err-dob', 'Date of birth cannot be today or in the future.');
                }
                let age = today.getFullYear() - dobDate.getFullYear();
                const m = today.getMonth() - dobDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dobDate.getDate())) {
                    age -= 1;
                }
                if (age < 15 || age > 65) {
                    return setFieldState($field, 'err-dob', 'Applicant age must be between 15 and 65 years.');
                }
                return setFieldState($field, 'err-dob', '');
            }

            case 'gender':
                return setFieldState($field, 'err-gender', rawVal ? '' : 'Please select your gender.');

            case 'email': {
                if (!rawVal) {
                    return setFieldState($field, 'err-email', 'Email address is required.');
                }
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
                if (!emailRegex.test(rawVal)) {
                    return setFieldState($field, 'err-email', 'Please enter a valid email address.');
                }
                return setFieldState($field, 'err-email', '');
            }

            case 'mobile': {
                if (!rawVal) {
                    return setFieldState($field, 'err-mobile', 'Mobile number is required.');
                }
                const normalized = rawVal.replace(/[\s\-()]/g, '');
                if (!/^\+?[0-9]{10,15}$/.test(normalized)) {
                    return setFieldState($field, 'err-mobile', 'Enter a valid 10 to 15 digit mobile number.');
                }
                return setFieldState($field, 'err-mobile', '');
            }

            case 'address':
                if (!rawVal) {
                    return setFieldState($field, 'err-address', 'Residential address is required.');
                }
                if (rawVal.length < 10 || rawVal.length > 300) {
                    return setFieldState($field, 'err-address', 'Address must be between 10 and 300 characters.');
                }
                return setFieldState($field, 'err-address', '');

            case 'college_name':
                if (!rawVal) {
                    return setFieldState($field, 'err-college_name', 'College name is required.');
                }
                if (rawVal.length < 3) {
                    return setFieldState($field, 'err-college_name', 'College name must be at least 3 characters.');
                }
                return setFieldState($field, 'err-college_name', '');

            case 'university':
                if (!rawVal) {
                    return setFieldState($field, 'err-university', 'University name is required.');
                }
                if (rawVal.length < 2) {
                    return setFieldState($field, 'err-university', 'University name must be at least 2 characters.');
                }
                return setFieldState($field, 'err-university', '');

            case 'degree':
                return setFieldState($field, 'err-degree', rawVal ? '' : 'Please select your degree program.');

            case 'branch':
                if (!rawVal) {
                    return setFieldState($field, 'err-branch', 'Branch / Specialization is required.');
                }
                if (rawVal.length < 2) {
                    return setFieldState($field, 'err-branch', 'Please enter a valid branch name.');
                }
                return setFieldState($field, 'err-branch', '');

            case 'semester':
                return setFieldState($field, 'err-semester', rawVal ? '' : 'Please select your current semester.');

            case 'cgpa': {
                if (!rawVal) {
                    return setFieldState($field, 'err-cgpa', 'CGPA is required.');
                }
                const num = Number(rawVal);
                if (Number.isNaN(num) || num < 0 || num > 10) {
                    return setFieldState($field, 'err-cgpa', 'CGPA must be a number between 0.00 and 10.00.');
                }
                return setFieldState($field, 'err-cgpa', '');
            }

            case 'domain':
                return setFieldState($field, 'err-domain', rawVal ? '' : 'Please select a preferred internship domain.');

            case 'duration':
                return setFieldState($field, 'err-duration', rawVal ? '' : 'Please select an internship duration.');

            case 'reason':
                if (!rawVal) {
                    return setFieldState($field, 'err-reason', 'Please explain your reason for applying.');
                }
                if (rawVal.length < 30) {
                    return setFieldState($field, 'err-reason', 'Please write at least 30 characters (' + rawVal.length + '/30).');
                }
                if (rawVal.length > 1000) {
                    return setFieldState($field, 'err-reason', 'Reason cannot exceed 1000 characters.');
                }
                return setFieldState($field, 'err-reason', '');

            case 'github_url':
                if (!rawVal) {
                    clearOptionalValidState($field, 'err-github_url');
                    return true;
                }
                if (!/^https?:\/\/(www\.)?github\.com\/[A-Za-z0-9_.-]+\/?$/i.test(rawVal)) {
                    return setFieldState($field, 'err-github_url', 'Enter a valid GitHub profile URL (e.g., https://github.com/username).');
                }
                return setFieldState($field, 'err-github_url', '');

            case 'linkedin_url':
                if (!rawVal) {
                    clearOptionalValidState($field, 'err-linkedin_url');
                    return true;
                }
                if (!/^https?:\/\/([a-z]{2,3}\.)?linkedin\.com\/in\/[A-Za-z0-9_.\-%]+\/?$/i.test(rawVal)) {
                    return setFieldState($field, 'err-linkedin_url', 'Enter a valid LinkedIn profile URL (e.g., https://linkedin.com/in/username).');
                }
                return setFieldState($field, 'err-linkedin_url', '');

            default:
                return true;
        }
    }

    function getSkillCount(groupKey) {
        const checkedCount = $('input[name="' + groupKey + '[]"]:checked').length;
        const otherText = ($('#' + groupKey + '_other').val() || '').toString().trim();
        const otherItems = otherText
            ? otherText.split(',').map(function (s) { return s.trim(); }).filter(Boolean).length
            : 0;
        return checkedCount + otherItems;
    }

    function updateSkillBadge(groupKey) {
        const count = getSkillCount(groupKey);
        $('#count-' + groupKey).text(count + ' selected');
        return count;
    }

    function validateSkillGroup(groupKey) {
        const count = updateSkillBadge(groupKey);
        const $group = $('[data-skill-group="' + groupKey + '"]');
        const $err = $('#err-' + groupKey);

        if (count === 0) {
            $group.removeClass('is-valid').addClass('is-invalid');
            $err.text('Select or enter at least one option.');
            return false;
        }
        $group.removeClass('is-invalid').addClass('is-valid');
        $err.text('');
        return true;
    }

    function validateWorkMode() {
        const selected = $('input[name="work_mode"]:checked').val();
        const $group = $('#work_mode_group');
        const $err = $('#err-work_mode');

        if (!selected) {
            $group.addClass('is-invalid');
            $err.text('Please choose a preferred work mode.');
            return false;
        }
        $group.removeClass('is-invalid');
        $err.text('');
        return true;
    }

    function updateReasonCounter() {
        const len = ($('#reason').val() || '').toString().length;
        $('#reason-counter').text(len + ' / 1000 characters');
    }

    function updateCompletionProgress() {
        let completed = 0;
        const total = REQUIRED_FIELDS.length + SKILL_GROUPS.length + 1;

        REQUIRED_FIELDS.forEach(function (name) {
            const val = ($('#' + name).val() || '').toString().trim();
            if (val.length > 0) {
                completed += 1;
            }
        });

        SKILL_GROUPS.forEach(function (groupKey) {
            if (getSkillCount(groupKey) > 0) {
                completed += 1;
            }
        });

        if ($('input[name="work_mode"]:checked').length > 0) {
            completed += 1;
        }

        const percent = Math.round((completed / total) * 100);
        $('#completion-bar').css('width', percent + '%');
        $('#completion-percent').text(percent + '% Complete');
    }

    function validateStep(stepNum) {
        const fields = STEP_FIELDS[stepNum] || [];
        let errorCount = 0;
        let firstInvalidEl = null;

        fields.forEach(function (fieldName) {
            let isValid = true;
            let targetEl = null;

            if (SKILL_GROUPS.indexOf(fieldName) !== -1) {
                isValid = validateSkillGroup(fieldName);
                targetEl = document.querySelector('[data-skill-group="' + fieldName + '"]');
            } else if (fieldName === 'work_mode') {
                isValid = validateWorkMode();
                targetEl = document.getElementById('work_mode_group');
            } else {
                isValid = validateField(fieldName);
                targetEl = document.getElementById(fieldName);
            }

            if (!isValid) {
                errorCount += 1;
                if (!firstInvalidEl) {
                    firstInvalidEl = targetEl;
                }
            }
        });

        return {
            valid: errorCount === 0,
            errorCount: errorCount,
            firstInvalidEl: firstInvalidEl
        };
    }

    function scrollToFormTop() {
        const $target = $('#application-form');
        if ($target.length) {
            $('html, body').animate({ scrollTop: $target.offset().top - 84 }, 240);
        }
    }

    function scrollToErrorElement(el) {
        if (!el) {
            return;
        }
        $('html, body').animate({ scrollTop: $(el).offset().top - 104 }, 260);
        if (typeof el.focus === 'function') {
            el.focus({ preventScroll: true });
        }
    }

    $(function () {
        // Mobile navigation menu toggle
        const $navToggle = $('#nav-toggle-btn');
        const $primaryNav = $('#primary-nav');
        if ($navToggle.length && $primaryNav.length) {
            function closeMobileNav() {
                $primaryNav.removeClass('is-open');
                $navToggle.attr('aria-expanded', 'false');
            }

            $navToggle.on('click', function (event) {
                event.stopPropagation();
                const isOpen = $primaryNav.toggleClass('is-open').hasClass('is-open');
                $navToggle.attr('aria-expanded', isOpen ? 'true' : 'false');
            });

            $primaryNav.find('a').on('click', closeMobileNav);

            $(document).on('click', function (event) {
                if ($primaryNav.hasClass('is-open') && !$(event.target).closest('#primary-nav, #nav-toggle-btn').length) {
                    closeMobileNav();
                }
            });

            $(document).on('keydown', function (event) {
                if (event.key === 'Escape' && $primaryNav.hasClass('is-open')) {
                    closeMobileNav();
                    $navToggle.trigger('focus');
                }
            });
        }

        // Copy reference number on confirmation page
        const $copyBtn = $('#copy-ref-btn');
        if ($copyBtn.length) {
            $copyBtn.on('click', function () {
                const refText = ($copyBtn.data('ref') || '').toString();
                if (!refText) {
                    return;
                }
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(refText).then(function () {
                        $('#copy-ref-label').text('Copied!');
                        setTimeout(function () {
                            $('#copy-ref-label').text('Copy');
                        }, 1800);
                    });
                }
            });
        }

        const $form = $('#internship-application-form');
        if (!$form.length) {
            return;
        }

        let currentStep = Number($form.data('initial-step')) || 1;
        if (currentStep < 1 || currentStep > TOTAL_STEPS) {
            currentStep = 1;
        }

        function goToStep(stepNum, shouldScroll) {
            currentStep = stepNum;
            $('.form-step').removeClass('is-active');
            $('.form-step[data-step="' + stepNum + '"]').addClass('is-active');

            $('#stepper-current-label').text('Step ' + stepNum + ' of ' + TOTAL_STEPS);

            $('.stepper-item').each(function () {
                const $item = $(this);
                const target = Number($item.data('step-target'));
                $item.removeClass('is-active is-completed');
                if (target === stepNum) {
                    $item.addClass('is-active');
                } else if (target < stepNum) {
                    $item.addClass('is-completed');
                }
            });

            if (shouldScroll) {
                scrollToFormTop();
            }
        }

        // Initialize counters, progress, and initial step
        SKILL_GROUPS.forEach(updateSkillBadge);
        updateReasonCounter();
        updateCompletionProgress();
        goToStep(currentStep, false);

        // Next / Continue buttons
        $('.btn-next-step').on('click', function () {
            const nextStep = Number($(this).data('next-step'));
            const result = validateStep(currentStep);

            if (!result.valid) {
                $('#form-error-summary').text(
                    'Please fix ' + result.errorCount + ' highlighted field(s) in this step before continuing.'
                );
                $('#form-error-banner').removeClass('is-hidden');
                scrollToErrorElement(result.firstInvalidEl);
                return;
            }

            $('#form-error-banner').addClass('is-hidden');
            goToStep(nextStep, true);
        });

        // Previous buttons
        $('.btn-prev-step').on('click', function () {
            const prevStep = Number($(this).data('prev-step'));
            $('#form-error-banner').addClass('is-hidden');
            goToStep(prevStep, true);
        });

        // Stepper header navigation
        $('.stepper-btn').on('click', function () {
            const targetStep = Number($(this).data('step-nav'));
            if (targetStep === currentStep) {
                return;
            }

            if (targetStep < currentStep) {
                $('#form-error-banner').addClass('is-hidden');
                goToStep(targetStep, true);
                return;
            }

            // Validate current and intermediate steps before jumping forward
            for (let s = currentStep; s < targetStep; s += 1) {
                const res = validateStep(s);
                if (!res.valid) {
                    goToStep(s, false);
                    $('#form-error-summary').text(
                        'Please complete Step ' + s + ' before moving ahead.'
                    );
                    $('#form-error-banner').removeClass('is-hidden');
                    scrollToErrorElement(res.firstInvalidEl);
                    return;
                }
            }

            $('#form-error-banner').addClass('is-hidden');
            goToStep(targetStep, true);
        });

        // Field-level blur and live input validation
        const allTextFields = REQUIRED_FIELDS.concat(['github_url', 'linkedin_url']);
        allTextFields.forEach(function (name) {
            const $el = $('#' + name);
            $el.on('blur', function () {
                validateField(name);
                updateCompletionProgress();
            });
            $el.on('input change', function () {
                if (name === 'reason') {
                    updateReasonCounter();
                }
                if ($el.hasClass('is-invalid') || $el.hasClass('is-valid')) {
                    validateField(name);
                }
                updateCompletionProgress();
            });
        });

        // Skill groups
        SKILL_GROUPS.forEach(function (groupKey) {
            $('input[name="' + groupKey + '[]"]').on('change', function () {
                validateSkillGroup(groupKey);
                updateCompletionProgress();
            });
            $('#' + groupKey + '_other').on('input blur', function () {
                validateSkillGroup(groupKey);
                updateCompletionProgress();
            });
        });

        // Work mode radios
        $('input[name="work_mode"]').on('change', function () {
            validateWorkMode();
            updateCompletionProgress();
        });

        // Final form submit validation across all 5 steps
        $form.on('submit', function (event) {
            let firstInvalidStep = null;
            let firstInvalidEl = null;
            let totalErrors = 0;

            for (let s = 1; s <= TOTAL_STEPS; s += 1) {
                const res = validateStep(s);
                if (!res.valid) {
                    totalErrors += res.errorCount;
                    if (firstInvalidStep === null) {
                        firstInvalidStep = s;
                        firstInvalidEl = res.firstInvalidEl;
                    }
                }
            }

            if (totalErrors > 0) {
                event.preventDefault();
                if (firstInvalidStep !== null && firstInvalidStep !== currentStep) {
                    goToStep(firstInvalidStep, false);
                }
                $('#form-error-summary').text(
                    'Please fix ' + totalErrors + ' highlighted field(s) before submitting your application.'
                );
                $('#form-error-banner').removeClass('is-hidden');
                scrollToErrorElement(firstInvalidEl);
                return false;
            }

            $('#form-error-banner').addClass('is-hidden');
            $('#submit-app-btn').prop('disabled', true).find('span:first').text('Submitting...');
            return true;
        });

        // Clear / Reset Form button
        $('#reset-form-btn').on('click', function () {
            $form[0].reset();
            $form.find('.is-invalid, .is-valid').removeClass('is-invalid is-valid').removeAttr('aria-invalid');
            $form.find('.error-message').text('');
            $('#form-error-banner').addClass('is-hidden');
            SKILL_GROUPS.forEach(updateSkillBadge);
            updateReasonCounter();
            updateCompletionProgress();
            goToStep(1, true);
        });
    });
})(jQuery);
