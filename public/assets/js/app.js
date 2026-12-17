/**
 * ONLINE SCHOOL ALUMNI MANAGEMENT SYSTEM - Interactive Client Behavior
 * Vanilla JavaScript + jQuery (Zero frontend frameworks)
 */
(function ($) {
    'use strict';

    $(function () {
        const csrfToken = $('meta[name="csrf-token"]').attr('content') || '';

        if (csrfToken) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': csrfToken
                }
            });
        }

        // 1. Public responsive mobile menu toggle
        $('#mobileMenuToggle').on('click', function () {
            $('#publicNav').toggleClass('open');
        });

        // 2. Portal & Admin Sidebar Collapse + Mobile Drawer
        const $shell = $('#appShell');
        try {
            if (window.innerWidth > 992 && localStorage.getItem('osams_sidebar_collapsed') === '1') {
                $shell.addClass('sidebar-collapsed');
            }
        } catch (err) { /* ignore storage restrictions */ }

        $('#sidebarToggleBtn').on('click', function () {
            if (window.innerWidth <= 992) {
                $shell.toggleClass('mobile-sidebar-open');
            } else {
                $shell.toggleClass('sidebar-collapsed');
                try {
                    localStorage.setItem('osams_sidebar_collapsed', $shell.hasClass('sidebar-collapsed') ? '1' : '0');
                } catch (err) { /* ignore */ }
            }
        });

        $('#sidebarOverlay').on('click', function () {
            $shell.removeClass('mobile-sidebar-open');
        });

        // 3. Topbar Dropdowns (Notifications & Profile)
        $('[data-dropdown-toggle]').on('click', function (e) {
            e.stopPropagation();
            const targetId = $(this).data('dropdown-toggle');
            const $target = $('#' + targetId);
            $('.dropdown-panel').not($target).removeClass('open');
            $target.toggleClass('open');
        });

        $(document).on('click', function () {
            $('.dropdown-panel').removeClass('open');
        });

        $('.dropdown-panel').on('click', function (e) {
            e.stopPropagation();
        });

        // 4. Dismissible Flash Alerts
        $(document).on('click', '.alert-close', function () {
            $(this).closest('.alert').fadeOut(180, function () {
                $(this).remove();
            });
        });

        // 5. Modern Modal Dialogs (`data-modal-open` / `data-modal-close`)
        $(document).on('click', '[data-modal-open]', function (e) {
            e.preventDefault();
            const modalId = $(this).data('modal-open');
            $('#' + modalId).addClass('open');
        });

        $(document).on('click', '[data-modal-close]', function () {
            $(this).closest('.modal-backdrop').removeClass('open');
        });

        $(document).on('click', '.modal-backdrop', function (e) {
            if (e.target === this) {
                $(this).removeClass('open');
            }
        });

        // 6. Confirm Delete / Destructive Action Prompts
        $(document).on('submit', 'form[data-confirm]', function (e) {
            const msg = $(this).data('confirm') || 'Are you sure you want to proceed?';
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });

        // 7. Donation Delete Modal Trigger (populates donation ID & label)
        $(document).on('click', '.js-delete-donation-btn', function () {
            const actionUrl = $(this).data('action');
            const refCode = $(this).data('ref');
            $('#deleteDonationForm').attr('action', actionUrl);
            $('#deleteDonationRef').text(refCode);
            $('#deleteDonationModal').addClass('open');
        });

        // 8. AJAX Mark Notification as Read
        $(document).on('click', '.js-mark-notif-read', function (e) {
            e.preventDefault();
            const $btn = $(this);
            const postUrl = $btn.data('url');
            const $row = $btn.closest('.js-notif-item');

            $.post(postUrl, { _csrf_token: csrfToken }, function (res) {
                if (res && res.success) {
                    $row.removeClass('unread-row').css('opacity', '0.78');
                    $btn.replaceWith('<span class="badge badge-success"><i class="fa-solid fa-check"></i> Read</span>');
                    const $badge = $('#headerUnreadBadge');
                    if (res.unread_count > 0) {
                        $badge.text(res.unread_count);
                    } else {
                        $badge.remove();
                    }
                }
            }, 'json');
        });

        // 9. AJAX View Activity Log Detail Modal
        $(document).on('click', '.js-view-log-detail', function (e) {
            e.preventDefault();
            const detailUrl = $(this).data('url');
            const $modal = $('#logDetailModal');
            const $body = $('#logDetailBody');

            $body.html('<div class="empty-state"><i class="fa-solid fa-circle-notch fa-spin"></i><p>Loading audit log entry...</p></div>');
            $modal.addClass('open');

            $.getJSON(detailUrl, function (res) {
                if (res && res.success && res.log) {
                    const l = res.log;
                    const actor = l.full_name ? ( $('<div>').text(l.full_name + ' (@' + l.username + ' · ' + l.role + ')').html() ) : 'Guest / System';
                    const html = [
                        '<table class="data-table">',
                        '<tr><th style="width:160px;">Log ID</th><td>#' + Number(l.log_id) + '</td></tr>',
                        '<tr><th>Timestamp</th><td>' + $('<div>').text(l.created_at).html() + '</td></tr>',
                        '<tr><th>Actor</th><td>' + actor + '</td></tr>',
                        '<tr><th>Module</th><td><span class="badge badge-navy">' + $('<div>').text(l.module).html() + '</span></td></tr>',
                        '<tr><th>Action Code</th><td><code>' + $('<div>').text(l.action).html() + '</code></td></tr>',
                        '<tr><th>Description</th><td>' + $('<div>').text(l.description).html() + '</td></tr>',
                        '<tr><th>IP Address</th><td>' + $('<div>').text(l.ip_address || '-').html() + '</td></tr>',
                        '<tr><th>User Agent</th><td class="text-small text-muted">' + $('<div>').text(l.user_agent || '-').html() + '</td></tr>',
                        '</table>'
                    ].join('');
                    $body.html(html);
                } else {
                    $body.html('<p class="field-error">Unable to load audit log record.</p>');
                }
            }).fail(function () {
                $body.html('<p class="field-error">Error retrieving log details.</p>');
            });
        });

        // 10. Broadcast Audience Toggle in Admin Notifications
        $('#audienceSelect').on('change', function () {
            if ($(this).val() === 'specific_user') {
                $('#specificUserGroup').slideDown(150);
            } else {
                $('#specificUserGroup').slideUp(150);
            }
        });

        // 11. Role Selector Warning / Password Confirmation Toggle in User Edit
        $('#userRoleSelect').on('change', function () {
            const orig = $(this).data('original-role');
            if (orig && $(this).val() !== orig) {
                $('#roleConfirmGroup').slideDown(150);
            } else if (!orig && $(this).val() === 'admin') {
                $('#createAdminConfirmGroup').slideDown(150);
            } else {
                $('#roleConfirmGroup, #createAdminConfirmGroup').slideUp(150);
            }
        });

        // 12. Copy Reset Link Button
        $(document).on('click', '.js-copy-text', function () {
            const target = $(this).data('copy-target');
            const val = $(target).val() || $(target).text();
            if (navigator.clipboard && val) {
                navigator.clipboard.writeText(val);
                const $btn = $(this);
                const origHtml = $btn.html();
                $btn.html('<i class="fa-solid fa-check"></i> Copied');
                setTimeout(function () { $btn.html(origHtml); }, 1800);
            }
        });
    });
})(jQuery);
