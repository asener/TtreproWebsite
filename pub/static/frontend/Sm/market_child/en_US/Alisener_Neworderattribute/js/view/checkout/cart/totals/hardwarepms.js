define(
    [
		'ko',
        'Alisener_Neworderattribute/js/view/checkout/summary/hardwarepms',
		'Magento_Checkout/js/model/quote',
		'Magento_Catalog/js/price-utils',
		'Magento_Checkout/js/model/totals'
    ],
    function (ko, Component,quote,priceUtils, totals) {
        'use strict';

		var custom_fee_amount = 0;

		if (totals.getSegment('hardwarepms'))
		{
			custom_fee_amount=totals.getSegment('hardwarepms').value
		}

		var hardwarepms_label = window.checkoutConfig.hardwarepms_label;

        return Component.extend({

			getFormattedPrice: ko.observable(priceUtils.formatPrice(custom_fee_amount, quote.getPriceFormat())),
			getFeeLabelHardwarepms:ko.observable(hardwarepms_label),
            isDisplayed: function () {
                return this.isFullMode() && this.getPureValue() != 0;
            }
        });
    }
);