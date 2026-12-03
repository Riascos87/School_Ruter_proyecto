import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Validación visual del lado del cliente. El servidor conserva las reglas finales.
document.addEventListener('DOMContentLoaded', () => {
    const clientErrors = new WeakMap();
    let nextClientErrorId = 0;
    const loadingOverlay = document.getElementById('sr-global-loader');

    const setLoading = (isLoading) => {
        if (!loadingOverlay) return;

        document.body.classList.toggle('sr-loading-active', isLoading);
        loadingOverlay.setAttribute('aria-hidden', String(!isLoading));
    };

    window.addEventListener('pageshow', () => setLoading(false));

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

        const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!link || link.hasAttribute('download') || link.target && link.target !== '_self') return;

        const destination = new URL(link.href, window.location.href);
        const current = new URL(window.location.href);
        if (destination.origin !== current.origin) return;
        if (destination.pathname === current.pathname && destination.search === current.search && destination.hash) return;
        if (/\.(pdf|csv|xlsx?|zip)$/i.test(destination.pathname) || /\/pdf\/?$/i.test(destination.pathname)) return;

        setLoading(true);
    });

    const getValidationMessage = (field) => {
        const validity = field.validity;
        const name = field.name || field.id;

        if (validity.valueMissing) {
            return field.type === 'file'
                ? 'Selecciona un archivo para continuar.'
                : 'Completa este campo.';
        }
        if (validity.typeMismatch && field.type === 'email') {
            return 'Ingresa un correo válido, por ejemplo nombre@dominio.com.';
        }
        if (validity.patternMismatch) {
            if (name === 'document' || name === 'student_document') {
                return 'Ingresa entre 6 y 10 dígitos, sin espacios ni letras.';
            }
            if (name === 'phone') {
                return 'Ingresa exactamente 10 dígitos, sin espacios ni letras.';
            }

            return 'Ingresa el dato con el formato indicado.';
        }
        if (validity.rangeUnderflow) {
            return `Ingresa un valor igual o mayor a ${field.min}.`;
        }
        if (validity.rangeOverflow) {
            return `Ingresa un valor igual o menor a ${field.max}.`;
        }
        if (validity.tooShort) {
            return `Ingresa al menos ${field.minLength} caracteres.`;
        }
        if (validity.tooLong) {
            return `Ingresa como máximo ${field.maxLength} caracteres.`;
        }
        if (validity.badInput) {
            return 'Ingresa un valor válido.';
        }

        return 'Revisa el formato e ingresa un valor válido.';
    };

    const clearValidationMessage = (field) => {
        const state = clientErrors.get(field);
        if (!state) return;

        state.element.remove();
        state.hints.forEach(({ element, wasHidden }) => {
            element.hidden = wasHidden;
        });
        const describedBy = new Set((field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean));
        describedBy.delete(state.id);
        if (describedBy.size) {
            field.setAttribute('aria-describedby', Array.from(describedBy).join(' '));
        } else {
            field.removeAttribute('aria-describedby');
        }
        field.removeAttribute('aria-invalid');
        clientErrors.delete(field);
    };

    const updateValidationMessage = (field) => {
        if (!field.willValidate) return;
        if (field.validity.valid) {
            clearValidationMessage(field);
            return;
        }

        let state = clientErrors.get(field);
        if (!state) {
            const id = `client-validation-error-${++nextClientErrorId}`;
            const element = document.createElement('p');
            element.id = id;
            element.className = 'client-validation-error';

            const anchor = field.parentElement?.classList.contains('relative')
                ? field.parentElement
                : field;
            const hintContainer = field.parentElement?.classList.contains('relative')
                ? field.parentElement.parentElement
                : field.parentElement;
            const hints = Array.from(hintContainer?.querySelectorAll('.sr-field-hint') || [])
                .map((hint) => ({ element: hint, wasHidden: hint.hidden }));
            hints.forEach(({ element }) => {
                element.hidden = true;
            });
            anchor.insertAdjacentElement('afterend', element);
            state = { id, element, hints };
            clientErrors.set(field, state);

            const describedBy = new Set((field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean));
            describedBy.add(id);
            field.setAttribute('aria-describedby', Array.from(describedBy).join(' '));
        }

        state.element.textContent = getValidationMessage(field);
        field.setAttribute('aria-invalid', 'true');
    };

    const updateFormValidationMessages = (form) => {
        const fields = Array.from(form.elements).filter((field) => field.willValidate);
        const firstInvalid = fields.find((field) => !field.validity.valid);
        const handledRadioGroups = new Set();

        fields.forEach((field) => {
            if (field.type !== 'radio') {
                updateValidationMessage(field);
                return;
            }

            const groupName = field.name || field.id;
            if (handledRadioGroups.has(groupName)) return;
            handledRadioGroups.add(groupName);
            const group = fields.filter((radio) => radio.type === 'radio' && (radio.name || radio.id) === groupName);
            const invalidRadio = group.find((radio) => !radio.validity.valid);
            if (invalidRadio) {
                updateValidationMessage(invalidRadio);
            } else {
                group.forEach(clearValidationMessage);
            }
        });

        return firstInvalid;
    };

    document.querySelectorAll('form').forEach((form) => {
        form.noValidate = true;
        form.addEventListener('submit', (event) => {
            form.classList.add('client-validated');
            const firstInvalid = updateFormValidationMessages(form);
            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
            } else {
                const target = form.getAttribute('target');
                const action = new URL(form.action, window.location.href);
                if ((!target || target === '_self') && action.origin === window.location.origin) {
                    setLoading(true);
                }
            }
        });

        ['input', 'change'].forEach((eventName) => {
            form.addEventListener(eventName, (event) => {
                if (!form.classList.contains('client-validated')) return;

                const field = event.target;
                if (field.type === 'radio') {
                    updateFormValidationMessages(form);
                } else if (field.willValidate) {
                    updateValidationMessage(field);
                }
            });
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            button.textContent = visible ? 'Ver' : 'Ocultar';
        });
    });

    document.querySelectorAll('[data-file-name-for]').forEach((status) => {
        const input = document.getElementById(status.dataset.fileNameFor);
        if (!input) return;

        input.addEventListener('change', () => {
            status.textContent = input.files?.[0]?.name ?? 'Ningún archivo seleccionado.';
        });
    });

    document.querySelectorAll('[data-back-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const cameFromApp = document.referrer.startsWith(`${window.location.origin}/`);
            if (window.history.length > 1 && cameFromApp) {
                event.preventDefault();
                window.history.back();
            }
        });
    });

    const role = document.getElementById('role');
    if (role) {
        const syncRegistration = () => {
            const isDriver = role.value === 'driver';
            const isGuardian = role.value === 'guardian';

            document.getElementById('driver_fields')?.classList.toggle('hidden', !isDriver);
            document.getElementById('student_fields')?.classList.toggle('hidden', !isGuardian);
            document.getElementById('address_field')?.classList.toggle('hidden', !isGuardian);
            document.getElementById('administrator_role_help')?.classList.toggle('hidden', role.value !== 'administrator');

            document.querySelectorAll('[data-required-for-role="driver"]').forEach((input) => {
                input.required = isDriver;
                input.disabled = !isDriver;
            });
            document.querySelectorAll('[data-required-for-role="guardian"]').forEach((input) => {
                input.required = isGuardian;
                input.disabled = !isGuardian;
            });
        };
        role.addEventListener('change', syncRegistration);
        syncRegistration();
    }
});
