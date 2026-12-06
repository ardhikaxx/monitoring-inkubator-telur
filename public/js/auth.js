/**
 * Sistem Monitoring Inkubator Telur Bebek Berbasis IoT
 * Authentication Form & 4-Digit PIN Interaction
 * Vanilla JavaScript + SweetAlert2
 */
(function () {
    'use strict';

    function showFlashNotifications() {
        if (typeof Swal === 'undefined') {
            return;
        }

        const statusMsg = document.body.getAttribute('data-flash-status');
        const errorMsg = document.body.getAttribute('data-flash-error');

        if (statusMsg) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: statusMsg,
                showConfirmButton: false,
                timer: 2800
            });
        } else if (errorMsg) {
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: errorMsg,
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#D15102'
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        showFlashNotifications();

        const form = document.getElementById('loginForm');
        const nameInput = document.getElementById('namaLengkapInput');
        const nameGroup = nameInput ? nameInput.closest('.ds-auth-input-group') : null;
        const nameError = document.getElementById('namaLengkapError');
        const pinInputs = Array.from(document.querySelectorAll('.ds-pin-digit'));
        const pinHidden = document.getElementById('pinHiddenInput');
        const pinError = document.getElementById('pinError');
        const togglePinBtn = document.getElementById('togglePinVisibilityBtn');
        const togglePinIcon = document.getElementById('togglePinIcon');
        const togglePinText = document.getElementById('togglePinText');
        const submitBtn = document.getElementById('loginSubmitBtn');

        if (!form || !nameInput || pinInputs.length !== 4 || !pinHidden) {
            return;
        }

        let isSubmitting = false;

        function syncHiddenPin() {
            const digits = pinInputs.map((input) => input.value.replace(/\D/g, '').slice(0, 1));
            pinHidden.value = digits.join('');

            pinInputs.forEach((input, idx) => {
                input.value = digits[idx];
                input.classList.toggle('is-filled', digits[idx] !== '');
            });

            return pinHidden.value;
        }

        function setFieldError(errorEl, message, targets) {
            if (!errorEl) {
                return;
            }
            if (message) {
                errorEl.textContent = message;
                errorEl.classList.remove('d-none');
                targets.forEach((el) => el && el.classList.add('is-invalid'));
            } else {
                errorEl.textContent = '';
                errorEl.classList.add('d-none');
                targets.forEach((el) => el && el.classList.remove('is-invalid'));
            }
        }

        function validateName() {
            const normalized = nameInput.value.replace(/\s+/g, ' ').trim();
            if (!normalized) {
                setFieldError(nameError, 'Nama lengkap wajib diisi.', [nameInput, nameGroup]);
                return false;
            }
            if (normalized.length > 100) {
                setFieldError(nameError, 'Nama lengkap maksimal 100 karakter.', [nameInput, nameGroup]);
                return false;
            }
            setFieldError(nameError, '', [nameInput, nameGroup]);
            return true;
        }

        function validatePin() {
            const pinValue = syncHiddenPin();
            if (!/^\d{4}$/.test(pinValue)) {
                setFieldError(pinError, 'PIN keamanan harus terdiri dari tepat 4 digit angka.', pinInputs);
                return false;
            }
            setFieldError(pinError, '', pinInputs);
            return true;
        }

        nameInput.addEventListener('input', () => {
            if (!nameError.classList.contains('d-none')) {
                validateName();
            }
        });

        pinInputs.forEach((input, index) => {
            input.addEventListener('focus', () => {
                input.select();
            });

            input.addEventListener('input', () => {
                const digitsOnly = input.value.replace(/\D/g, '');
                if (digitsOnly.length > 1) {
                    const chars = digitsOnly.slice(0, 4).split('');
                    chars.forEach((char, offset) => {
                        if (pinInputs[index + offset]) {
                            pinInputs[index + offset].value = char;
                        }
                    });
                    syncHiddenPin();
                    const nextIdx = Math.min(index + chars.length, 3);
                    pinInputs[nextIdx].focus();
                } else {
                    input.value = digitsOnly;
                    syncHiddenPin();
                    if (digitsOnly && index < 3) {
                        pinInputs[index + 1].focus();
                    }
                }

                if (!pinError.classList.contains('d-none') && /^\d{4}$/.test(pinHidden.value)) {
                    setFieldError(pinError, '', pinInputs);
                }
            });

            input.addEventListener('keydown', (e) => {
                const allowedControlKeys = [
                    'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                    'ArrowLeft', 'ArrowRight', 'Home', 'End'
                ];

                if (e.ctrlKey || e.metaKey || e.altKey) {
                    return;
                }

                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    if (index > 0) {
                        pinInputs[index - 1].focus();
                    }
                    return;
                }

                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    if (index < 3) {
                        pinInputs[index + 1].focus();
                    }
                    return;
                }

                if (e.key === 'Backspace') {
                    if (input.value === '' && index > 0) {
                        e.preventDefault();
                        pinInputs[index - 1].value = '';
                        syncHiddenPin();
                        pinInputs[index - 1].focus();
                    }
                    return;
                }

                if (allowedControlKeys.includes(e.key)) {
                    return;
                }

                if (!/^\d$/.test(e.key)) {
                    e.preventDefault();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pastedText = (e.clipboardData || window.clipboardData).getData('text') || '';
                const digits = pastedText.replace(/\D/g, '').slice(0, 4).split('');

                if (digits.length === 0) {
                    return;
                }

                pinInputs.forEach((box, idx) => {
                    box.value = digits[idx] || '';
                });

                syncHiddenPin();

                const focusIndex = Math.min(digits.length, 4) - 1;
                if (focusIndex >= 0 && pinInputs[focusIndex]) {
                    pinInputs[focusIndex].focus();
                }

                if (!pinError.classList.contains('d-none') && /^\d{4}$/.test(pinHidden.value)) {
                    setFieldError(pinError, '', pinInputs);
                }
            });
        });

        if (togglePinBtn) {
            togglePinBtn.addEventListener('click', () => {
                const currentlyHidden = pinInputs[0].type === 'password';
                const nextType = currentlyHidden ? 'text' : 'password';

                pinInputs.forEach((box) => {
                    box.type = nextType;
                });

                togglePinBtn.setAttribute('aria-pressed', String(currentlyHidden));
                if (togglePinIcon) {
                    togglePinIcon.className = currentlyHidden ? 'bi bi-eye-slash me-1' : 'bi bi-eye me-1';
                }
                if (togglePinText) {
                    togglePinText.textContent = currentlyHidden ? 'Sembunyikan' : 'Tampilkan';
                }
            });
        }

        form.addEventListener('submit', (e) => {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }

            const isNameValid = validateName();
            const isPinValid = validatePin();

            if (!isNameValid || !isPinValid) {
                e.preventDefault();
                if (!isNameValid) {
                    nameInput.focus();
                } else {
                    const firstEmpty = pinInputs.find((box) => box.value === '') || pinInputs[0];
                    firstEmpty.focus();
                }
                return;
            }

            nameInput.value = nameInput.value.replace(/\s+/g, ' ').trim();
            syncHiddenPin();
            isSubmitting = true;

            if (submitBtn) {
                submitBtn.disabled = true;
                const defaultState = submitBtn.querySelector('.ds-btn-default');
                const loadingState = submitBtn.querySelector('.ds-btn-loading');
                if (defaultState) {
                    defaultState.classList.add('d-none');
                }
                if (loadingState) {
                    loadingState.classList.remove('d-none');
                    loadingState.classList.add('d-inline-flex');
                }
            }
        });
    });
})();
