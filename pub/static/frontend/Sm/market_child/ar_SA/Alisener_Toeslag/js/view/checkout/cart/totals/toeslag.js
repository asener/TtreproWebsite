define(
    [
		'ko',
        'Alisener_Toeslag/js/view/checkout/summary/toeslag',
		'Magento_Checkout/js/model/quote',
		'Magento_Catalog/js/price-utils',
		'Magento_Checkout/js/model/totals'
    ],
    function (ko, Component,quote,priceUtils, totals) {
        'use strict';

		var custom_fee_amount = 0;

		if (totals.getSegment('toeslag'))
		{
			custom_fee_amount=totals.getSegment('toeslag').value
		}

		var toeslag_label = window.checkoutConfig.toeslag_label;

        return Component.extend({

			getFormattedPrice: ko.observable(priceUtils.formatPrice(custom_fee_amount, quote.getPriceFormat())),
			getFeeLabelToeslag:ko.observable(toeslag_label),
            isDisplayed: function () {
                return this.isFullMode() && this.getPureValue() != 0;
            }
        });
    }
);