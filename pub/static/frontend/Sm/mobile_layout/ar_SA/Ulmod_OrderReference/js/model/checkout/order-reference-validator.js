define(
    [
        'jquery',
        'Magento_Customer/js/model/customer',
        'Magento_Checkout/js/model/quote',
        'Magento_Checkout/js/model/url-builder',
        'mage/url',
        'Magento_Checkout/js/model/error-processor',
        'Magento_Ui/js/model/messageList',
        'mage/translate'		
    ],
	function ($, customer, quote, urlBuilder, urlFormatter, errorProcessor, messageContainer, __) {			
        'use strict';

        return {

            /**
             * Make an ajax PUT request to save order reference in the quote.
             *
             * @returns {Boolean}
             */
            validate: function () {
                var isCustomer = customer.isLoggedIn();
                var form = $('.payment-method input[name="payment[method]"]:checked').parents('.payment-method').find('form.order-reference-form');

                var quoteId = quote.getQuoteId();
                var url;
				
                // validate max length
                var reference = form.find('.input-text.order-reference').val();
                if (this.hasMaxReferenceLength() && reference.length > this.getMaxReferenceLength()) {
                    messageContainer.addErrorMessage({ message: __("The order reference entered exceeded the limit") });
                    return false;
                }
				
                if (isCustomer) {
                    url = urlBuilder.createUrl('/carts/mine/set-order-reference', {})
                } else {
                    url = urlBuilder.createUrl('/guest-carts/:cartId/set-order-reference', {cartId: quoteId});
                }

                var payload = {
                    cartId: quoteId,
                    orderReference: {
                        reference: reference
                    }
                };

                if (!payload.orderReference.reference) {
                    return true;
                }

                var result = true;

                $.ajax({
                    url: urlFormatter.build(url),
                    data: JSON.stringify(payload),
                    global: false,
                    contentType: 'application/json',
                    type: 'PUT',
                    async: false
                }).done(
                    function (response) {
                        result = true;
                    }
                ).fail(
                    function (response) {
                        result = false;
                        errorProcessor.process(response);
                    }
                );

                return result;
            },	
	
            /**
             * Is order reference has max length
             *
             * @return {Boolean}
             */			
            hasMaxReferenceLength: function() {
                 return window.checkoutConfig.max_length > 0;
            },
			
            /**
             * Retrieve order reference length limit
             *
             * @return {String}
             */			
            getMaxReferenceLength: function () {
                 return window.checkoutConfig.max_length;
            }		
        };
    }
);