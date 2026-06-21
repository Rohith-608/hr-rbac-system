/* PeopleHub HR — client-side behaviour & jQuery validation */
(function ($) {
    'use strict';

    var policy = (window.APP && window.APP.passwordPolicy) || {
        min_length: 8, require_upper: true, require_lower: true, require_digit: true, require_symbol: true
    };

    // ---- Custom password-policy validator ------------------------------
    $.validator.addMethod('strongPassword', function (value, element) {
        if (this.optional(element)) { return true; } // allow blank on optional (edit) fields
        return value.length >= policy.min_length
            && (!policy.require_upper  || /[A-Z]/.test(value))
            && (!policy.require_lower  || /[a-z]/.test(value))
            && (!policy.require_digit  || /[0-9]/.test(value))
            && (!policy.require_symbol || /[^A-Za-z0-9]/.test(value));
    }, 'Password does not meet the security policy.');

    $.validator.addMethod('phoneFormat', function (value, element) {
        return this.optional(element) || /^[0-9+\-\s]{7,15}$/.test(value);
    }, 'Enter a valid phone number.');

    // Default look & feel for all validators.
    var baseConfig = {
        errorClass: 'error',
        errorElement: 'label',
        highlight: function (el) { $(el).addClass('error'); },
        unhighlight: function (el) { $(el).removeClass('error'); },
        errorPlacement: function (error, element) {
            if (element.parent('.input-group').length) {
                error.insertAfter(element.parent());
            } else {
                error.insertAfter(element);
            }
        }
    };

    function buildPasswordHints(value) {
        var checks = [
            { ok: value.length >= policy.min_length, text: 'At least ' + policy.min_length + ' characters' },
            { ok: /[A-Z]/.test(value), text: 'One uppercase letter', on: policy.require_upper },
            { ok: /[a-z]/.test(value), text: 'One lowercase letter', on: policy.require_lower },
            { ok: /[0-9]/.test(value), text: 'One number', on: policy.require_digit },
            { ok: /[^A-Za-z0-9]/.test(value), text: 'One special character', on: policy.require_symbol }
        ];
        var html = '<ul>';
        checks.forEach(function (c) {
            if (c.on === false) { return; }
            html += '<li class="' + (c.ok ? 'ok' : 'no') + '">' +
                '<i class="bi bi-' + (c.ok ? 'check-circle-fill' : 'circle') + '"></i> ' + c.text + '</li>';
        });
        return html + '</ul>';
    }

    $(function () {
        // ---- Login form ----
        $('#loginForm').validate($.extend({}, baseConfig, {
            rules: { login: 'required', password: 'required' },
            messages: { login: 'Enter your username or email', password: 'Enter your password' }
        }));

        // ---- Employee create/edit form ----
        var $emp = $('#employeeForm');
        if ($emp.length) {
            var pwRequired = $('#password').prop('required');
            $emp.validate($.extend({}, baseConfig, {
                ignore: [], // validate fields on hidden tabs too
                rules: {
                    employee_code: 'required', first_name: 'required', last_name: 'required',
                    phone: { phoneFormat: true },
                    department: 'required', designation: 'required', date_of_joining: 'required',
                    base_salary: { number: true, min: 0 },
                    username: { required: true, minlength: 3 },
                    email: { required: true, email: true },
                    password: { required: pwRequired, strongPassword: true },
                    password_confirmation: { equalTo: '#password' },
                    role_id: 'required'
                },
                messages: {
                    password_confirmation: { equalTo: 'Passwords do not match.' }
                },
                invalidHandler: function (e, validator) {
                    // Jump to the first tab that contains an error.
                    if (validator.errorList.length) {
                        var el = validator.errorList[0].element;
                        var pane = $(el).closest('.tab-pane');
                        if (pane.length) {
                            var tabBtn = $('[data-bs-target="#' + pane.attr('id') + '"]');
                            if (tabBtn.length && window.bootstrap) {
                                bootstrap.Tab.getOrCreateInstance(tabBtn[0]).show();
                            }
                        }
                    }
                }
            }));
        }

        // ---- Change-password form ----
        $('#passwordForm').validate($.extend({}, baseConfig, {
            rules: {
                current_password: 'required',
                password: { required: true, strongPassword: true },
                password_confirmation: { required: true, equalTo: '#password' }
            },
            messages: { password_confirmation: { equalTo: 'Passwords do not match.' } }
        }));

        // ---- Leave form ----
        $('#leaveForm').validate($.extend({}, baseConfig, {
            rules: {
                leave_type: 'required',
                start_date: 'required',
                end_date: { required: true, greaterOrEqualDate: '#start_date' }
            }
        }));
        $.validator.addMethod('greaterOrEqualDate', function (value, element, param) {
            var start = $(param).val();
            return this.optional(element) || !start || value >= start;
        }, 'End date must be on or after the start date.');

        // ---- Timesheet form ----
        $('#timesheetForm').validate($.extend({}, baseConfig, {
            rules: {
                work_date: 'required',
                project: 'required',
                hours: { required: true, number: true, min: 0.5, max: 24 }
            }
        }));

        // ---- New role form ----
        $('#roleForm').validate($.extend({}, baseConfig, { rules: { name: { required: true, minlength: 2 } } }));

        // ---- Password strength hints (live) ----
        $('#password').on('input', function () {
            $(this).closest('.col-md-6, .mb-3').find('.password-hints').html(buildPasswordHints(this.value));
        });

        // ---- Show / hide password ----
        $(document).on('click', '.toggle-password', function () {
            var target = $($(this).data('target'));
            var type = target.attr('type') === 'password' ? 'text' : 'password';
            target.attr('type', type);
            $(this).find('i').toggleClass('bi-eye bi-eye-slash');
        });

        // ---- Tab next / prev buttons ----
        $(document).on('click', '.next-tab', function () {
            var t = $('[data-bs-target="' + $(this).data('next') + '"]')[0];
            if (t && window.bootstrap) { bootstrap.Tab.getOrCreateInstance(t).show(); }
        });
        $(document).on('click', '.prev-tab', function () {
            var t = $('[data-bs-target="' + $(this).data('prev') + '"]')[0];
            if (t && window.bootstrap) { bootstrap.Tab.getOrCreateInstance(t).show(); }
        });

        // ---- Permission select-all / clear ----
        $(document).on('click', '.select-all', function () {
            $(this).closest('form').find('input[type=checkbox]').prop('checked', true);
        });
        $(document).on('click', '.clear-all', function () {
            $(this).closest('form').find('input[type=checkbox]').prop('checked', false);
        });

        // ---- Demo credential pills ----
        $('.demo-pill').on('click', function (e) {
            e.preventDefault();
            $('input[name=login]').val($(this).data('user'));
            $('input[name=password]').val($(this).data('pass'));
        });

        // ---- Live clock on attendance page ----
        var $clock = $('#liveClock');
        if ($clock.length) {
            setInterval(function () {
                var d = new Date();
                var h = d.getHours(), m = d.getMinutes(), s = d.getSeconds();
                var ap = h >= 12 ? 'PM' : 'AM';
                h = h % 12 || 12;
                var pad = function (n) { return n < 10 ? '0' + n : n; };
                $clock.text(pad(h) + ':' + pad(m) + ':' + pad(s) + ' ' + ap);
            }, 1000);
        }
    });
})(jQuery);
