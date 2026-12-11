/* =====================================================================
   SmartRecipe Hub – kontrola formulárov na strane klienta
   ---------------------------------------------------------------------
   Formulár s atribútom data-validate sa kontroluje pred odoslaním aj počas písania.
   Pravidlá sa čítajú z HTML atribútov poľa, takže klient aj server používajú rovnaké obmedzenia:
     required, minlength, maxlength, min, max, pattern (+ data-msg-pattern),
     type="number" (celé číslo), data-decimal (kladné desatinné číslo, aj s čiarkou),
     data-match="#id" (+ data-msg-match), accept + data-max-size pri súboroch,
     data-username-check (AJAX overenie, či je používateľské meno voľné).
   Formulár môže mať doplnkovú kontrolu data-validate-extra="recipe" (ingrediencie a kroky).
   Server kontroluje všetky vstupy znova – klientska kontrola slúži len na rýchlu spätnú väzbu.
   ===================================================================== */
'use strict';

(() => {
    const MESSAGES = {
        required: label => label ? `Vyplň pole „${label}“.` : 'Toto pole je povinné.',
        requiredChoice: () => 'Vyber jednu z možností.',
        minlength: n => `Zadaj aspoň ${n} ${plural(n, 'znak', 'znaky', 'znakov')}.`,
        maxlength: n => `Najviac ${n} ${plural(n, 'znak', 'znaky', 'znakov')}.`,
        integer: () => 'Zadaj celé číslo.',
        range: (min, max) => `Zadaj číslo od ${min} do ${max}.`,
        min: min => `Najmenšia povolená hodnota je ${min}.`,
        max: max => `Najväčšia povolená hodnota je ${max}.`,
        decimal: () => 'Zadaj kladné číslo, napr. 200 alebo 0,5.',
        pattern: () => 'Hodnota nemá správny formát.',
        match: () => 'Hodnoty sa nezhodujú.',
        fileType: () => 'Podporované sú len obrázky JPG, PNG a WEBP.',
        fileSize: mb => `Súbor môže mať najviac ${mb} MB.`,
    };

    function plural(n, one, few, many) {
        if (n === 1) return one;
        return n >= 2 && n <= 4 ? few : many;
    }

    /** Text popisu poľa (label alebo aria-label) bez hviezdičky a doplnkov v zátvorke. */
    function labelOf(field) {
        const label = field.id ? document.querySelector(`label[for="${field.id}"]`) : null;
        const text = label ? label.textContent : (field.getAttribute('aria-label') || '');
        return text.replace(/\*/g, '').replace(/\(.*?\)/g, '').trim();
    }

    /**
     * Skontroluje jedno pole. Vráti chybovú hlášku alebo prázdny reťazec.
     */
    function check(field) {
        if (field.disabled || field.type === 'hidden' || field.closest('[hidden]')) return '';

        // Skupina prepínačov (radio) – stačí, aby bol vybraný jeden
        if (field.type === 'radio') {
            if (!field.required) return '';
            const group = field.form.querySelectorAll(`input[type="radio"][name="${CSS.escape(field.name)}"]`);
            return [...group].some(r => r.checked) ? '' : MESSAGES.requiredChoice();
        }

        if (field.type === 'file') {
            const file = field.files[0];
            if (!file) return field.required ? MESSAGES.required(labelOf(field)) : '';
            const accept = (field.getAttribute('accept') || '').split(',').map(s => s.trim()).filter(Boolean);
            if (accept.length && !accept.includes(file.type)) return MESSAGES.fileType();
            const maxSize = parseInt(field.dataset.maxSize || '0', 10);
            if (maxSize && file.size > maxSize) return MESSAGES.fileSize(Math.round(maxSize / 1024 / 1024));
            return '';
        }

        const value = field.value.trim();
        if (value === '') {
            return field.required ? MESSAGES.required(labelOf(field)) : '';
        }

        const minLength = parseInt(field.getAttribute('minlength') || '0', 10);
        const maxLength = parseInt(field.getAttribute('maxlength') || '0', 10);
        if (minLength && value.length < minLength) return MESSAGES.minlength(minLength);
        if (maxLength && value.length > maxLength) return MESSAGES.maxlength(maxLength);

        if (field.type === 'number') {
            if (!/^-?\d+$/.test(value)) return MESSAGES.integer();
            const number = parseInt(value, 10);
            const min = field.getAttribute('min');
            const max = field.getAttribute('max');
            if ((min !== null && number < +min) || (max !== null && number > +max)) {
                if (min !== null && max !== null) return MESSAGES.range(min, max);
                return min !== null && number < +min ? MESSAGES.min(min) : MESSAGES.max(max);
            }
        }

        if (field.hasAttribute('data-decimal')) {
            const normalized = value.replace(',', '.');
            if (!/^\d+([.]\d+)?$/.test(normalized) || parseFloat(normalized) <= 0 || parseFloat(normalized) > 100000) {
                return MESSAGES.decimal();
            }
        }

        const pattern = field.getAttribute('pattern');
        if (pattern && !new RegExp(`^(?:${pattern})$`, 'u').test(value)) {
            return field.dataset.msgPattern || MESSAGES.pattern();
        }

        if (field.dataset.match) {
            const other = field.form.querySelector(field.dataset.match);
            if (other && other.value !== field.value) return field.dataset.msgMatch || MESSAGES.match();
        }

        // Výsledok asynchrónnej kontroly (napr. obsadené používateľské meno)
        if (field.dataset.asyncError) return field.dataset.asyncError;

        return '';
    }

    /** Kam vložiť chybovú hlášku – pri prepínačoch pod celú skupinu. */
    function anchorOf(field) {
        if (field.type === 'radio') {
            return field.closest('.segmented, .star-input, .picker-list, [role="radiogroup"]') || field;
        }
        return field;
    }

    function showError(field, message) {
        const anchor = anchorOf(field);
        let box = anchor.nextElementSibling;
        // serverovú chybu pri poli nahradíme klientskou, aby sa nezobrazovali dve
        if (box && box.classList.contains('field-error') && !box.hasAttribute('data-client-error')) {
            box.remove();
            box = anchor.nextElementSibling;
        }
        const hasBox = box && box.hasAttribute('data-client-error');
        const targets = field.type === 'radio'
            ? field.form.querySelectorAll(`input[type="radio"][name="${CSS.escape(field.name)}"]`)
            : [field];

        targets.forEach(t => {
            t.classList.toggle('is-invalid', message !== '');
            t.setAttribute('aria-invalid', message !== '' ? 'true' : 'false');
        });
        anchor.classList.toggle('is-invalid-group', message !== '' && field.type === 'radio');

        if (message === '') {
            if (hasBox) box.remove();
            return;
        }
        if (!hasBox) {
            box = document.createElement('div');
            box.className = 'field-error';
            box.setAttribute('data-client-error', '');
            box.setAttribute('role', 'alert');
            anchor.insertAdjacentElement('afterend', box);
        }
        box.innerHTML = '<i class="bi bi-exclamation-circle"></i> ';
        box.append(document.createTextNode(message));
    }

    function validateField(field) {
        const message = check(field);
        showError(field, message);
        return message === '';
    }

    function fieldsOf(form) {
        return [...form.elements].filter(el => el.matches('input, select, textarea') && el.name);
    }

    /* ------------------------------------------------------------ doplnkové kontroly formulárov */

    const EXTRA = {
        /** Recept: aspoň jedna ingrediencia s názvom a aspoň jeden úplný krok postupu */
        recipe(form) {
            let ok = true;

            const ingredientRows = [...form.querySelectorAll('[data-dyn-list="ingredients"] [data-dyn-row]')];
            const filledIngredients = ingredientRows.filter(row => {
                const [amount, , name] = row.querySelectorAll('input');
                return amount.value.trim() !== '' || name.value.trim() !== '';
            });
            let ingredientMessage = '';
            filledIngredients.forEach(row => {
                const name = row.querySelectorAll('input')[2];
                const missing = name.value.trim() === '';
                name.classList.toggle('is-invalid', missing);
                if (missing) ingredientMessage = 'Každá ingrediencia musí mať názov suroviny.';
            });
            if (filledIngredients.length === 0) ingredientMessage = 'Pridaj aspoň jednu ingredienciu.';
            groupMessage(form.querySelector('[data-dyn-list="ingredients"]'), ingredientMessage);
            ok = ok && ingredientMessage === '';

            const stepRows = [...form.querySelectorAll('[data-dyn-list="steps"] [data-dyn-row]')];
            const filledSteps = stepRows.filter(row => [...row.querySelectorAll('input, textarea')].some(el => el.value.trim() !== ''));
            let stepMessage = '';
            filledSteps.forEach(row => {
                row.querySelectorAll('input, textarea').forEach(el => {
                    const missing = el.value.trim() === '';
                    el.classList.toggle('is-invalid', missing);
                    if (missing) stepMessage = 'Každý krok musí mať nadpis aj popis.';
                });
            });
            if (filledSteps.length === 0) stepMessage = 'Pridaj aspoň jeden krok postupu.';
            groupMessage(form.querySelector('[data-dyn-list="steps"]'), stepMessage);
            ok = ok && stepMessage === '';

            const prep = form.querySelector('[name="prep_time"]');
            const cook = form.querySelector('[name="cook_time"]');
            if (prep && cook && validateField(prep) && validateField(cook)
                && (parseInt(prep.value || '0', 10) + parseInt(cook.value || '0', 10)) === 0) {
                showError(cook, 'Zadaj aspoň čas prípravy.');
                ok = false;
            }
            return ok;
        },
    };

    function groupMessage(list, message) {
        let box = list.nextElementSibling;
        if (box && box.classList.contains('field-error') && !box.hasAttribute('data-client-error')) {
            box.remove();
            box = list.nextElementSibling;
        }
        const hasBox = box && box.hasAttribute('data-client-error');
        if (message === '') {
            if (hasBox) box.remove();
            return;
        }
        if (!hasBox) {
            box = document.createElement('div');
            box.className = 'field-error';
            box.setAttribute('data-client-error', '');
            box.setAttribute('role', 'alert');
            list.insertAdjacentElement('afterend', box);
        }
        box.textContent = message;
    }

    function validateForm(form) {
        let firstInvalid = null;
        const checkedRadioGroups = new Set();
        fieldsOf(form).forEach(field => {
            if (field.type === 'radio') {
                if (checkedRadioGroups.has(field.name)) return;
                checkedRadioGroups.add(field.name);
            }
            if (!validateField(field) && !firstInvalid) firstInvalid = field;
        });
        const extra = EXTRA[form.dataset.validateExtra];
        if (extra && !extra(form) && !firstInvalid) {
            firstInvalid = form.querySelector('.is-invalid');
        }
        if (firstInvalid) {
            firstInvalid.focus({preventScroll: true});
            firstInvalid.scrollIntoView({behavior: 'smooth', block: 'center'});
        }
        return firstInvalid === null;
    }

    /* ------------------------------------------------------------ AJAX: je používateľské meno voľné? */

    function initUsernameCheck(field) {
        const url = field.dataset.usernameCheck;
        const hint = document.createElement('div');
        hint.className = 'field-hint';
        hint.setAttribute('aria-live', 'polite');
        field.insertAdjacentElement('afterend', hint);
        let timer = null;
        let controller = null;

        field.addEventListener('input', () => {
            clearTimeout(timer);
            delete field.dataset.asyncError;
            hint.textContent = '';
            if (check(field) !== '') return; // najprv musí prejsť formát
            timer = setTimeout(async () => {
                controller?.abort();
                controller = new AbortController();
                try {
                    const response = await fetch(url + '&username=' + encodeURIComponent(field.value.trim()), {
                        headers: {'X-Requested-With': 'XMLHttpRequest'},
                        signal: controller.signal,
                    });
                    const data = await response.json();
                    if (data.available) {
                        hint.innerHTML = '<i class="bi bi-check-circle"></i> Meno je voľné.';
                        hint.className = 'field-hint is-ok';
                    } else {
                        field.dataset.asyncError = data.message || 'Toto meno nie je možné použiť.';
                        hint.textContent = '';
                    }
                    validateField(field);
                } catch (e) {
                    /* pri chybe siete rozhodne server po odoslaní formulára */
                }
            }, 350);
        });
    }

    /* ------------------------------------------------------------ počítadlo znakov */

    function initCounter(field) {
        const max = parseInt(field.getAttribute('maxlength'), 10);
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        field.insertAdjacentElement('afterend', counter);
        const update = () => {
            counter.textContent = `${field.value.length} / ${max}`;
            counter.classList.toggle('is-near', field.value.length > max * 0.9);
        };
        field.addEventListener('input', update);
        update();
    }

    /* ------------------------------------------------------------ napojenie na formuláre */

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('form[data-validate]').forEach(form => {
            form.noValidate = true; // vlastné hlásenia namiesto natívnych bublín prehliadača
            form.querySelectorAll('[data-username-check]').forEach(initUsernameCheck);
            form.querySelectorAll('textarea[data-counter][maxlength]').forEach(initCounter);
        });
    });

    // Kontrola pri opustení poľa a priebežne pri písaní, ak už bolo pole označené ako chybné
    document.addEventListener('focusout', event => {
        const field = event.target;
        if (field.form && field.form.matches('[data-validate]') && field.matches('input, select, textarea')
            && field.type !== 'radio' && field.value !== '') {
            validateField(field);
        }
    });
    document.addEventListener('input', event => {
        const field = event.target;
        if (!field.form || !field.form.matches('[data-validate]')) return;
        if (field.classList.contains('is-invalid') && field.matches('[name]') && !field.closest('[data-dyn-row]')) {
            validateField(field);
        }
        // pri zmene hesla prekontrolujeme aj pole „Heslo znova“
        field.form.querySelectorAll(`[data-match="#${CSS.escape(field.id || '')}"]`).forEach(other => {
            if (other.value !== '') validateField(other);
        });
        if (field.closest('[data-dyn-row]')) field.classList.remove('is-invalid');
    });
    document.addEventListener('change', event => {
        const field = event.target;
        if (field.form && field.form.matches('[data-validate]') && field.matches('input[type="radio"], input[type="file"], select')) {
            validateField(field);
        }
    });

    // Odoslanie: capture fáza, aby sa kontrola vykonala pred ostatnými handlermi (AJAX, potvrdenie)
    document.addEventListener('submit', event => {
        const form = event.target;
        if (!form.matches('form[data-validate]')) return;
        if (!validateForm(form)) {
            event.preventDefault();
            event.stopImmediatePropagation();
            if (typeof showToast === 'function') showToast('Skontroluj označené polia');
        }
    }, true);

    // Pre ďalšie skripty (napr. po pridaní riadku do formulára)
    window.FormValidation = {validateForm, validateField};
})();
