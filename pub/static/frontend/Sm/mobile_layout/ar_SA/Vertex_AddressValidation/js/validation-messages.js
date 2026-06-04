/*
 * @copyright  Vertex. All rights reserved.  https://www.vertexinc.com/
 * @author     Mediotype                     https://www.mediotype.com/
 */
define(['mage/translate'], function ($t) {
    'use strict';

    /**
     * Messages here may not be the final version.  Please check the module's
     * i18n.csv file for final english versions.
     *
     * Messages are kept here as-is for backwards compatibility with translations
     */
    return {
        noChangesNecessary: 'The address is valid',
        noAddressFound: 'The address could not be validated.  Please ensure it is correct before continuing.',
        changesFound: 'We found potential improvements for this address:',
        adminChangesFound: 'The intended address could be:',
        addressUpdated: 'The address was updated',
        streetAddressUpdateWarning: '<strong>Warning:</strong> Updating the address will replace <em>all</em> street address fields.'
    };
})
