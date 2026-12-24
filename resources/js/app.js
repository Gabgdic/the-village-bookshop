import './bootstrap';

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const inputId = toggle.getAttribute('aria-controls');
    const input = inputId ? document.getElementById(inputId) : null;

    if (!(input instanceof HTMLInputElement)) {
        return;
    }

    const inputLabel = input.labels?.[0]?.textContent?.trim().toLowerCase() || 'password';

    toggle.addEventListener('click', () => {
        const isVisible = input.type === 'password';

        input.type = isVisible ? 'text' : 'password';
        toggle.textContent = isVisible ? toggle.dataset.hideLabel : toggle.dataset.showLabel;
        toggle.setAttribute('aria-label', `${isVisible ? 'Hide' : 'Show'} ${inputLabel}`);
        toggle.setAttribute('aria-pressed', String(isVisible));
    });
});

const passwordInput = document.querySelector('#password');
const passwordStrength = document.querySelector('[data-password-strength]');
const passwordRules = document.querySelector('[data-password-rules]');

if (passwordInput instanceof HTMLInputElement && passwordStrength && passwordRules) {
    const meter = passwordStrength.querySelector('[data-password-meter]');
    const label = passwordStrength.querySelector('[data-password-strength-label]');
    const requirements = [
        ['length', (value) => value.length >= 8],
        ['uppercase', (value) => /[A-Z]/.test(value)],
        ['number', (value) => /[0-9]/.test(value)],
        ['special', (value) => /[^A-Za-z0-9]/.test(value)],
    ];

    const updatePasswordStrength = () => {
        const value = passwordInput.value;
        const results = requirements.map(([name, check]) => {
            const isMet = check(value);
            const rule = passwordRules.querySelector(`[data-password-rule="${name}"]`);

            rule?.classList.toggle('is-met', isMet);

            return isMet;
        });
        const metCount = results.filter(Boolean).length;
        const partialLengthProgress = Math.min(value.length / 8, 1);
        const progress = Math.round(
            (partialLengthProgress + results.slice(1).filter(Boolean).length) / requirements.length * 100
        );
        const strength = ['empty', 'weak', 'fair', 'good', 'strong'][metCount];
        const strengthLabel = ['Enter a password', 'Weak', 'Fair', 'Good', 'Strong'][metCount];

        passwordStrength.dataset.strength = strength;
        label.textContent = strengthLabel;
        meter.setAttribute('aria-valuenow', String(progress));
        meter.setAttribute('aria-valuetext', metCount === 0
            ? strengthLabel
            : `${strengthLabel}: ${metCount} of ${requirements.length} requirements met`);
        meter.style.setProperty('--password-progress', `${progress}%`);
    };

    passwordInput.addEventListener('input', updatePasswordStrength);
    updatePasswordStrength();
}
