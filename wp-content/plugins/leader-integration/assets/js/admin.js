/**
 * Leader Integration Admin Scripts
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        // Tab navigation functionality
        $('.leader-tabs .nav-tab').on('click', function(e) {
            e.preventDefault();
            
            // Update tabs
            $('.leader-tabs .nav-tab').removeClass('nav-tab-active');
            $(this).addClass('nav-tab-active');
            
            // Update content
            $('.leader-tab-content').removeClass('active');
            $($(this).attr('href')).addClass('active');
            
            // Save active tab to sessionStorage
            sessionStorage.setItem('leaderActiveTab', $(this).attr('href'));
        });
        
        // Restore active tab from sessionStorage
        var activeTab = sessionStorage.getItem('leaderActiveTab');
        if (activeTab) {
            $('.leader-tabs .nav-tab[href="' + activeTab + '"]').trigger('click');
        }
        
        // Form field validation
        $('#leader-save-settings').on('click', function(e) {
            var clientId = $('#leader_client_id').val();
            var integrationToken = $('#leader_integration_token').val();
            
            if (!clientId || !integrationToken) {
                if (!clientId) {
                    $('#leader_client_id').css('border-color', '#dc3232');
                }
                
                if (!integrationToken) {
                    $('#leader_integration_token').css('border-color', '#dc3232');
                }
                
                return false;
            }
        });
        
        // Clear validation styling on input
        $('#leader_client_id, #leader_integration_token').on('input', function() {
            $(this).css('border-color', '');
        });
        
        // Enhance log table (if present)
        if ($('.wp-list-table.logs').length) {
            // Toggle log details
            $('.toggle-row').on('click', function(e) {
                e.preventDefault();
                $(this).closest('tr').next('.leader-log-details').toggle();
            });
            
            // Initialize datepicker for log filtering (if jQuery UI is available)
            if ($.fn.datepicker) {
                $('.leader-date-filter').datepicker({
                    dateFormat: 'yy-mm-dd'
                });
            }
        }
    });
})(jQuery);
