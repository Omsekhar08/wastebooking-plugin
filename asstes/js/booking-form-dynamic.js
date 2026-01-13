/**
 * GoWaste Booking - Dynamic Form Handler
 * Handles dynamic service/category/size loading and price calculation
 */

jQuery(document).ready(function($) {
    const stepList = document.getElementById('booking-step-list');
    const items = Array.from(stepList.querySelectorAll('.step-item'));
    const panels = Array.from(document.querySelectorAll('.form-section[data-step]'));
    const orderedSteps = items.map(i => i.dataset.step);

    // ===== STEP NAVIGATION =====
    function showStep(step) {
        const idx = orderedSteps.indexOf(step);
        if (idx === -1) return;

        items.forEach((it, i) => {
            it.classList.toggle('active', i === idx);
            it.classList.toggle('completed', i < idx);
        });

        panels.forEach(p => {
            const pIdx = orderedSteps.indexOf(p.dataset.step);
            if (pIdx <= idx) {
                p.style.display = 'block';
            } else {
                p.style.display = 'none';
            }
        });
    }

    function goToNext(currentStep) {
        const idx = orderedSteps.indexOf(currentStep);
        if (idx < 0) return;
        const next = orderedSteps[idx + 1];
        if (next) showStep(next);
    }

    // Initial display
    showStep('step-address');
    items.forEach(it => it.addEventListener('click', () => showStep(it.dataset.step)));

    // ===== ADDRESS STEP =====
    const addressInput = document.querySelector('input[name="address"]');
    if (addressInput) {
        let addrTimer;
        addressInput.addEventListener('input', function() {
            clearTimeout(addrTimer);
            addrTimer = setTimeout(() => {
                if (addressInput.value && addressInput.value.trim().length > 2) {
                    goToNext('step-address');
                }
            }, 350);
        });
    }

    // ===== SERVICE STEP =====
    const serviceRadios = document.querySelectorAll('input[name="service_id"]');
    serviceRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const serviceId = this.value;
            loadCategories(serviceId);
            goToNext('step-service');
        });
    });

    // ===== CATEGORY STEP =====
    function loadCategories(serviceId) {
        $.post(goWasteAjaxUrl, {
            action: 'gowaste_get_categories',
            service_id: serviceId
        }, function(response) {
            if (response.success) {
                $('#category-options').html(response.data.html);
                // Clear size options
                $('#size-options').html('');
            }
        });
    }

    $(document).on('change', 'input[name="category_id"]', function() {
        const categoryId = this.value;
        loadSizes(categoryId);
        goToNext('step-category');
    });

    // ===== SIZE STEP =====
    function loadSizes(categoryId) {
        $.post(goWasteAjaxUrl, {
            action: 'gowaste_get_sizes',
            category_id: categoryId
        }, function(response) {
            if (response.success) {
                $('#size-options').html(response.data.html);
            }
        });
    }

    $(document).on('change', 'input[name="size_id"]', function() {
        goToNext('step-size');
        calculatePrice();
    });

    // ===== DATE STEP =====
    const dropInput = document.querySelector('input[name="drop_off_date"]');
    const pickInput = document.querySelector('input[name="pickup_date"]');

    function checkDates() {
        if (dropInput && pickInput && dropInput.value && pickInput.value) {
            calculatePrice();
            goToNext('step-dates');
        }
    }

    if (dropInput) dropInput.addEventListener('change', checkDates);
    if (pickInput) pickInput.addEventListener('change', checkDates);

    // ===== CUSTOMER STEP =====
    const firstName = document.querySelector('input[name="first_name"]');
    const email = document.querySelector('input[name="email"]');
    const phone = document.querySelector('input[name="phone"]');

    function checkCustomer() {
        if ((firstName && firstName.value.trim()) && 
            (email && email.value.trim()) && 
            (phone && phone.value.trim())) {
            goToNext('step-customer');
            // Automatically go to payment step if it exists
            if (orderedSteps.includes('step-payment')) {
                goToNext('step-payment');
            }
        }
    }

    [firstName, email, phone].forEach(el => {
        if (el) el.addEventListener('input', checkCustomer);
    });

    // ===== PRICE CALCULATION =====
    function calculatePrice() {
        const sizeId = document.querySelector('input[name="size_id"]:checked');
        const dropDate = dropInput ? dropInput.value : '';
        const pickDate = pickInput ? pickInput.value : '';

        if (!sizeId || !dropDate || !pickDate) {
            return;
        }

        $.post(goWasteAjaxUrl, {
            action: 'gowaste_calculate_price',
            size_id: sizeId.value,
            drop_off_date: dropDate,
            pickup_date: pickDate
        }, function(response) {
            if (response.success) {
                const data = response.data;
                
                // Display formatted prices from backend, always use NZ$
                $('#base-price').text(data.formatted_base ? data.formatted_base.replace(/^[£$]/, '$') : ('$' + parseFloat(data.base_price).toFixed(2)));
                $('#total-price').text(data.formatted_total ? data.formatted_total.replace(/^[£$]/, '$') : ('$' + parseFloat(data.total_price).toFixed(2)));

                const extraDaysItem = document.getElementById('extra-days-item');
                if (data.extra_price > 0) {
                    $('#extra-days-price').text(data.formatted_extra ? data.formatted_extra.replace(/^[£$]/, '$') : ('NZ$' + parseFloat(data.extra_price).toFixed(2)));
                    extraDaysItem.style.display = 'block';
                } else {
                    extraDaysItem.style.display = 'none';
                }

                // Add hire days info
                const daysInfo = document.createElement('div');
                daysInfo.className = 'price-item hire-days-info';
                daysInfo.innerHTML = '<span class="price-label">Hire Days:</span><span class="price-value">' + data.hire_days + ' days</span>';

                // Update or insert days info (using class instead of :has/:contains)
                let existingDaysInfo = document.querySelector('.price-item.hire-days-info');
                if (existingDaysInfo) {
                    existingDaysInfo.replaceWith(daysInfo);
                } else {
                    const priceBreakdown = document.querySelector('.price-breakdown');
                    if (priceBreakdown) {
                        priceBreakdown.insertBefore(daysInfo, document.querySelector('.price-item.total'));
                    }
                }

                // Store total price in form for submission
                const form = document.getElementById('gowaste-booking-form');
                if (form) {
                    const priceInput = form.querySelector('input[name="total_price"]');
                    if (priceInput) {
                        priceInput.value = data.total_price;
                    } else {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'total_price';
                        input.value = data.total_price;
                        form.appendChild(input);
                    }
                }
            } else {
                console.error('Price calculation error:', response.data.message);
            }
        }).fail(function() {
            console.error('AJAX error calculating price');
        });
    }

    // ===== FORM SUBMISSION =====
    $('#gowaste-booking-form').on('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        formData.append('action', 'gowaste_submit_booking');
        formData.append('nonce', goWasteNonce);

        $.ajax({
            type: 'POST',
            url: goWasteAjaxUrl,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    const messageEl = document.getElementById('booking-message');
                    let msg = (response.data && response.data.message) ? response.data.message : '';
                    let bookingId = (response.data && response.data.booking_id) ? response.data.booking_id : '';
                    messageEl.innerHTML = '<div class="notice notice-success"><p><strong>Success!</strong> ' + msg + (bookingId ? ' Your booking ID: #' + bookingId : '') + '</p></div>';
                    messageEl.style.display = 'block';
                    // Reset form
                    setTimeout(() => {
                        form.reset();
                        location.reload();
                    }, 3000);
                } else {
                    const messageEl = document.getElementById('booking-message');
                    let msg = (response.data && response.data.message) ? response.data.message : 'Unknown error';
                    messageEl.innerHTML = '<div class="notice notice-error"><p><strong>Error!</strong> ' + msg + '</p></div>';
                    messageEl.style.display = 'block';
                }
            },
            error: function() {
                const messageEl = document.getElementById('booking-message');
                messageEl.innerHTML = '<div class="notice notice-error"><p><strong>Error!</strong> An error occurred. Please try again.</p></div>';
                messageEl.style.display = 'block';
            }
        });
    });
});
