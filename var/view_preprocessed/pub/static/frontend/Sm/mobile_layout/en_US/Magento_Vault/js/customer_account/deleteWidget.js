/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
define([
    'jquery',
    'Magento_Ui/js/modal/modalToggle',
    'mage/translate'
], function ($, modalToggle) {
    'use strict';

    return function (config, deleteButton) {
        config.buttons = [
            {
                text: 'Annuleren',
                class: 'action secondary cancel'
            }, {
                text: 'Delete',
                class: 'action primary',

                /**
                 * Default action on button click
                 */
                click: function (event) { //eslint-disable-line no-unused-vars
                    $(deleteButton.form).submit();
                }
            }
        ];

        modalToggle(config, deleteButton);
    };
});
