define(
    [
		'ko',
        'Alisener_Neworderattribute/js/view/checkout/summary/softwarepms',
		'Magento_Checkout/js/model/quote',
		'Magento_Catalog/js/price-utils',
		'Magento_Checkout/js/model/totals'
    ],
    function (ko, Component,quote,priceUtils, totals) {
        'use strict';

		var custom_fee_amount = 0;

		if (totals.getSegment('softwarepms'))
		{
			custom_fee_amount=totals.getSegment('softwarepms').value
		}

		var softwarepms_label = window.checkoutConfig.softwarepms_label;

        return Component.extend({

			getFormattedPrice: ko.observable(priceUtils.formatPrice(custom_fee_amount, quote.getPriceFormat())),
			getFeeLabelSoftwarepms:ko.observable(softwarepms_label),
            isDisplayed: function () {
                return this.isFullMode() && this.getPureValue() != 0;
            }
        });
    }
);