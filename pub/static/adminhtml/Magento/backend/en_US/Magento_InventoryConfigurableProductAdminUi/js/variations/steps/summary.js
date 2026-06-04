/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

define([
    'Magento_ConfigurableProduct/js/variations/steps/summary',
    'jquery',
    'mage/translate'
], function (Summary, $) {
    'use strict';

    return Summary.extend({
        defaults: {
            attributesName: [
                'Images',
                'SKU',
                'Quantity Per Source',
                'Price'],
            quantityFieldName: 'quantityPerSource'
        }
    });
});
