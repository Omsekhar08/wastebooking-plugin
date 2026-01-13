/**
 * GoWaste Booking Admin JavaScript
 */

jQuery(document).ready(function($) {
    
    // Edit service pricing
    $(document).on('click', '.edit-service', function(e) {
        e.preventDefault();
        var serviceId = $(this).data('id');
        // Open modal or form to edit service
        alert('Edit service #' + serviceId);
    });

    // Cancel booking
    $(document).on('click', '.btn-cancel-booking', function(e) {
        e.preventDefault();
        var bookingId = $(this).data('booking');
        
        $.ajax({
            url: gowaste_ajax_obj.ajax_url,
            type: 'POST',
            data: {
                action: 'gowaste_cancel_booking',
                booking_id: bookingId,
                nonce: gowaste_ajax_obj.nonce
            },
            success: function(response) {
                if (response.success) {
                    alert('Booking cancelled successfully');
                    location.reload();
                } else {
                    alert('Error: ' + response.data.message);
                }
            }
        });
    });

    // Delete booking confirmation
    $(document).on('click', '.button-link-delete', function(e) {
        if (!confirm('Are you sure you want to delete this booking? This action cannot be undone.')) {
            e.preventDefault();
        }
    });

});
