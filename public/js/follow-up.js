(() => {
    document.querySelectorAll("[data-print-follow-up]").forEach((button) => {
        button.hidden = false;
        button.addEventListener("click", () => window.print());
    });

    document.querySelectorAll("[data-exclusive-choices]").forEach((group) => {
        const exclusiveValues = group.dataset.exclusiveChoices.split(",");

        group.addEventListener("change", (event) => {
            const selected = event.target;

            if (!(selected instanceof HTMLInputElement) || !selected.checked) {
                return;
            }

            const selectedIsExclusive = exclusiveValues.includes(selected.value);

            group.querySelectorAll('input[type="checkbox"]').forEach((input) => {
                if (input === selected) return;

                if (selectedIsExclusive || exclusiveValues.includes(input.value)) {
                    input.checked = false;
                }
            });

            group.querySelectorAll("input").forEach((input) => {
                input.setCustomValidity("");
            });
        });
    });

    const form = document.querySelector("[data-follow-up-form]");
    if (!form) return;

    const emergency = document.getElementById("follow-up-emergency");

    function updateEmergency() {
        const hasEmergency = [...form.querySelectorAll(
            'input[name="red_flags[]"]:checked'
        )].some((input) => input.value !== "none");

        if (emergency) {
            emergency.hidden = !hasEmergency;
        }
    }

    form.addEventListener("change", updateEmergency);

    const requiredGroups = [
        ...form.querySelectorAll("[data-required-choice-group]"),
    ];

    requiredGroups.forEach((group) => {
        group.addEventListener("change", () => {
            group.querySelectorAll("input").forEach((input) => {
                input.setCustomValidity("");
            });
        });
    });

    form.addEventListener("submit", (event) => {
        for (const group of requiredGroups) {
            if (!group.querySelector("input:checked")) {
                event.preventDefault();

                const firstInput = group.querySelector("input");

                firstInput?.setCustomValidity(
                    "Pilih setidaknya satu jawaban. Pilih tidak ada jika sesuai."
                );

                firstInput?.reportValidity();
                firstInput?.focus();
                return;
            }
        }

        const button = form.querySelector("[data-submit-follow-up]");

        if (button) {
            button.disabled = true;
            button.textContent = "Mengirim jawaban…";
        }
    });

    window.addEventListener("pageshow", () => {
        const button = form.querySelector("[data-submit-follow-up]");

        if (button) {
            button.disabled = false;
            button.textContent = "Kirim follow-up";
        }
    });

    updateEmergency();
})();