define(
    [
        'uiComponent',
        'Magento_Checkout/js/model/payment/additional-validators',
        'Ulmod_OrderReference/js/model/checkout/order-reference-validator'
    ],
    function (Component, additionalValidators, referenceValidator) {
        'use strict';

        additionalValidators.registerValidator(referenceValidator);

        return Component.extend({});
    }
);