define(
    [
        'jquery',
        'uiComponent',
		'knockout'
    ],
    function ($, Component, ko) {
        'use strict';

		/**
		 * @param {Function} target
		 * @param {String} maxLength
		 * @return {*}
		 */
        ko.extenders.maxReferenceLength = function (target, maxLength) {
            var timer;
			
            var result = ko.computed({
                read: target,
                write: function (val) {
                    if (maxLength > 0) {
                        clearTimeout(timer);
                        if (val.length > maxLength) {
                            var limitedVal = val.substring(0, maxLength);
                            if (target() === limitedVal) {
                                target.notifySubscribers();
                            } else {
                                target(limitedVal);
                            }
                            result.css("_error");
                            timer = setTimeout(function () { result.css(""); }, 800);
                        } else {
                            target(val);
                            result.css("");
                        }
                    } else {
                        target(val);
                    }
                }
            }).extend({ notify: 'always' });
			
            result.css = ko.observable();
            result(target());
			
            return result;
        };


        return Component.extend({
            defaults: {
                template: 'Ulmod_OrderReference/checkout/order-reference-block'
            },

            initialize: function() {
                this._super();
                var self = this;
				this.reference = ko.observable("").extend(
					{
						maxReferenceLength: this.getMaxReferenceLength()
					}
				);
                this.remainingCharacters = ko.computed(function(){
                    return self.getMaxReferenceLength() - self.reference().length;
                });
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
            },

            getDefaultReferenceFieldState: function() {
                return window.checkoutConfig.um_order_reference_default_state;
            },
			
            isDefaultReferenceFieldStateExpanded: function() {
                return this.getDefaultReferenceFieldState() === 1
            }			
        });
    }
);
