'use strict';

import FormValidator from './modules/validate_form.js';
import { createUser } from './modules/fetch.js';
const formValidator = new FormValidator();

const csrfToken = document.querySelector('[name=csrf]');
const eMailInput = document.querySelector('#emailInput');
const pass0Input = document.querySelector('#passwordInput0');
const pass1Input = document.querySelector('#passwordInput1');
const registerBtn = document.querySelector('#registerBtn');
const warningsDiv = document.querySelector('#warnings');

const postalCodeInput = document.querySelector('#postalCode');
const houseNumberInput = document.querySelector('#houseNumber');
const fillAddressBtn = document.querySelector('#fillAddress');
const streetNameInput = document.querySelector('#streetName');
const cityInput = document.querySelector('#city');
let warnings = [];
let warning;

registerBtn.addEventListener('click', function () {
    // clear warnings
    warnings = [];
    warningsDiv.innerHTML = '';
    // check if inputs are filled
    if (
        !eMailInput.value ||
        !pass0Input.value ||
        !pass1Input.value ||
        !postalCodeInput.value ||
        !houseNumberInput.value ||
        !streetNameInput.value ||
        !cityInput.value
    ) {
        warning = 'Vul alle velden in!';
        warnings.push(warning);
        warningsDiv.appendChild(formValidator.createWarningElement(warning));
    }

    if (pass0Input.value) {
        const passwordValidation = formValidator.validatePassword(
            pass0Input.value,
        );
        if (!passwordValidation[0]) {
            warning = passwordValidation[1];
            warnings.push(warning);
            warningsDiv.appendChild(
                formValidator.createWarningElement(warning),
            );
        }
    }

    // CHECK IF PASSWORDS MATCH
    const passwordsMatch = pass0Input.value === pass1Input.value ? true : false;

    if (!passwordsMatch) {
        warning = 'Wachtwoorden zijn niet hetzelfde.';
        warnings.push(warning);
        warningsDiv.appendChild(formValidator.createWarningElement(warning));
    }

    // CHECK IF NO WARNINGS.
    if (warnings.length === 0) {
        // SEND POST REQUEST
        createUser(
            eMailInput.value,
            pass0Input.value,
            postalCodeInput.value,
            houseNumberInput.value,
            streetNameInput.value,
            cityInput.value,
            csrfToken.value,
        );
    }
});

// postalCodeInput.addEventListener('onblur', function () {
//     console.log('onblur');
//     formValidator.postalCodeValid(postalCodeInput.value);
//     // TODO IMPLEMENT THIS CORRECTLY
// });

fillAddressBtn.addEventListener('click', function () {
    streetNameRequest(postalCodeInput.value, houseNumberInput.value);
});

async function streetNameRequest(postalCode, houseNum) {
    if (
        formValidator.postalCodeValid(postalCodeInput.value) &&
        houseNumberInput.value
    ) {
        try {
            const response = await fetch('/api/get_address.php', {
                method: 'GET',
                headers: {
                    postalCode: postalCode,
                    houseNumber: houseNum,
                },
            });
            if (!response.ok) {
                console.log();
                throw new Error(`Response status: ${response.status}`);
            }
            const result = await response.json();
            console.log(result);
            if (result['street'] && result['city']) {
                streetNameInput.value = result['street'];
                cityInput.value = result['city'];
            }
        } catch (error) {
            console.error(error.message);
        }
    } else {
        warning = 'Controleer postcode en huisnummer.';
        warnings.push(warning);
        warningsDiv.appendChild(formValidator.createWarningElement(warning));
    }
}
