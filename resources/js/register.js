document.addEventListener("alpine:init", () => {
    Alpine.data("registerForm", () => ({
        step: 1,
        loading: false,
        showWarningModal: false,
        missingFields: [],
        showBackWarning: false,
        pendingStepChange: null,
        beforeUnloadHandler: null,

        init() {
            this.beforeUnloadHandler = (e) => {
                if (this.loading) return;

                e.preventDefault();
                e.returnValue = "";
            };

            window.addEventListener("beforeunload", this.beforeUnloadHandler);
        },

        destroy() {
            window.removeEventListener(
                "beforeunload",
                this.beforeUnloadHandler,
            );
        },

        checkOptionalFields() {
            this.missingFields = [];

            const optionalFields = [
                {
                    name: "Business Phone",
                    value: document.getElementById("business_phone")?.value,
                },
                {
                    name: "Identification Number",
                    value: document.getElementById("identification")?.value,
                },
                {
                    name: "Business Address",
                    value: document.getElementById("business_address")?.value,
                },
                {
                    name: "City",
                    value: document.getElementById("business_city")?.value,
                },
                {
                    name: "State",
                    value: document.getElementById("business_state")?.value,
                },
                {
                    name: "Postal Code",
                    value: document.getElementById("business_postal_code")
                        ?.value,
                },
            ];

            optionalFields.forEach((field) => {
                if (!field.value || field.value.trim() === "") {
                    this.missingFields.push(field.name);
                }
            });

            if (this.missingFields.length > 0) {
                this.showWarningModal = true;
                return;
            }

            this.startSubmission();
        },

        continueSubmission() {
            this.showWarningModal = false;

            this.startSubmission();
        },

        startSubmission() {
            this.loading = true;

            setTimeout(() => {
                this.loading = false;
            }, 120000);

            this.$nextTick(() => {
                this.$refs.registerForm.submit();
            });
        },
    }));
});
