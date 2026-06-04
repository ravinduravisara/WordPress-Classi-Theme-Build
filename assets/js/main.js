document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("mobileMenuToggle");
    const menuArea = document.getElementById("headerMenuArea");

    if (menuToggle && menuArea) {
        menuToggle.addEventListener("click", function () {
            menuArea.classList.toggle("active");

            if (menuArea.classList.contains("active")) {
                menuToggle.textContent = "×";
            } else {
                menuToggle.textContent = "☰";
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const chatbotToggle = document.getElementById("chatbotToggle");
    const chatbotBox = document.getElementById("chatbotBox");
    const chatbotClose = document.getElementById("chatbotClose");
    const chatbotForm = document.getElementById("chatbotForm");

    if (chatbotToggle && chatbotBox) {
        chatbotToggle.addEventListener("click", function () {
            chatbotBox.classList.toggle("active");

            if (chatbotBox.classList.contains("active")) {
                chatbotToggle.textContent = "×";
            } else {
                chatbotToggle.textContent = "💬";
            }
        });
    }

    if (chatbotClose && chatbotBox && chatbotToggle) {
        chatbotClose.addEventListener("click", function () {
            chatbotBox.classList.remove("active");
            chatbotToggle.textContent = "💬";
        });
    }

    if (chatbotForm) {
        chatbotForm.addEventListener("submit", function (e) {
            e.preventDefault();

            alert("Thank you! Your message has been received.");

            chatbotForm.reset();
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.querySelector('#phone');

    if (phoneInput) {
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: 'lk',
            separateDialCode: true,
            utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@18/build/js/utils.js'
        });

        const updatePhonePaddingForDialCode = () => {
            const itiContainer = phoneInput.closest('.iti');
            if (!itiContainer) return;

            // Only apply when a country UI exists (covers separateDialCode + allowDropdown modes)
            const countryContainer =
                itiContainer.querySelector('.iti__country-container') ||
                itiContainer.querySelector('.iti__selected-country') ||
                itiContainer.querySelector('.iti__selected-flag');

            if (!countryContainer) return;

            const inputRect = phoneInput.getBoundingClientRect();
            if (!inputRect.width) return;

            // Prefer the dial-code element when present; otherwise fall back to the whole selected-country button.
            const dialCodeEl = itiContainer.querySelector('.iti__selected-dial-code');
            const measureEl = dialCodeEl || countryContainer;
            const measureRect = measureEl.getBoundingClientRect();

            // Padding = distance from input left edge to end of dial-code UI + a small gap.
            const gap = 12;
            const leftPadding = Math.max(0, Math.ceil(measureRect.right - inputRect.left + gap));
            if (!leftPadding) return;

            phoneInput.style.setProperty('padding-left', `${leftPadding}px`, 'important');
            phoneInput.style.setProperty('box-sizing', 'border-box', 'important');
        };

        // Initial layout pass (run a couple times to catch late-applied styles/fonts)
        requestAnimationFrame(updatePhonePaddingForDialCode);
        setTimeout(updatePhonePaddingForDialCode, 0);
        setTimeout(updatePhonePaddingForDialCode, 150);
        window.addEventListener('load', () => requestAnimationFrame(updatePhonePaddingForDialCode));

        phoneInput.addEventListener('countrychange', () => {
            requestAnimationFrame(updatePhonePaddingForDialCode);
        });

        window.addEventListener('resize', () => {
            requestAnimationFrame(updatePhonePaddingForDialCode);
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const marketingConsent = document.getElementById('marketing_consent');
    const nonMarketingConsent = document.getElementById('non_marketing_consent');
    const messageEl = document.getElementById('consentTermsMessage');

    if (!messageEl || (!marketingConsent && !nonMarketingConsent)) return;

    const updateMessage = () => {
        const isChecked =
            (marketingConsent && marketingConsent.checked) ||
            (nonMarketingConsent && nonMarketingConsent.checked);

        messageEl.hidden = !isChecked;
    };

    if (marketingConsent) marketingConsent.addEventListener('change', updateMessage);
    if (nonMarketingConsent) nonMarketingConsent.addEventListener('change', updateMessage);
    updateMessage();
});