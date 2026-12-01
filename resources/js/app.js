import "./bootstrap";

import Alpine from "alpinejs";
import "./register";
import './invoice-create';
window.Alpine = Alpine;

Alpine.data("expenseUploader", () => ({
    previews: [],
    files: [],
    scanning: false,
    scanError: "",
    scanSuccess: "",
    scanLimit: window.__expenseScanLimit || 0,

    handleSelect(event) {
        this.processFiles(event.target.files);
    },

    handleDrop(event) {
        this.processFiles(event.dataTransfer.files);
    },

    processFiles(fileList) {
        let selected = Array.from(fileList);

        selected.forEach((file) => {
            this.files.push(file);

            this.previews.push({
                url: URL.createObjectURL(file),
                type: file.type,
            });
        });
    },

    removeFile(index) {
        this.files.splice(index, 1);
        this.previews.splice(index, 1);
    },

    handleScanSelect(event) {
        const file = event.target.files[0];
        if (file) this.scanFile(file);
        event.target.value = "";
    },

    handleScanDrop(event) {
        const file = event.dataTransfer.files[0];
        if (file) this.scanFile(file);
    },

    async scanFile(file) {
        this.scanError = "";
        this.scanSuccess = "";
        this.scanning = true;

        try {
            const url = window.__expenseScanUrl;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value;

            const formData = new FormData();
            formData.append("file", file);

            const res = await fetch(url, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrf,
                    Accept: "application/json",
                },
                body: formData,
            });


            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                throw new Error(err.error || "Could not scan invoice.");
            }

            const data = await res.json();
            this.applyScanResult(data);

            // Also attach the scanned file to the expense so it's saved on submit
            const input = this.$refs.fileInput;
            if (input) {
                const dt = new DataTransfer();
                if (input.files) {
                    for (const f of input.files) dt.items.add(f);
                }
                dt.items.add(file);
                input.files = dt.files;
            }
            this.files.push(file);
            this.previews.push({
                url: URL.createObjectURL(file),
                type: file.type,
            });

            this.scanSuccess = "Invoice scanned — please review the fields.";
            this.scanLimit = data.new_scan_limit ?? this.scanLimit;
        } catch (e) {
            this.scanError = e.message || "Could not scan invoice.";
        } finally {
            this.scanning = false;
        }
    },

    applyScanResult(data) {
        const setVal = (id, value) => {
            const el = document.getElementById(id);
            if (el && value !== null && value !== undefined && value !== "") {
                el.value = value;
                el.dispatchEvent(new Event("input", { bubbles: true }));
                el.dispatchEvent(new Event("change", { bubbles: true }));
            }
        };

        setVal("expense_name", data.expense_name);
        setVal("amount", data.amount);
        setVal("date", data.date);
        setVal("reference_no", data.reference_no);
        setVal("note", data.note);

        if (data.currency_id) {
            const sel = document.getElementById("currency");
            if (sel && [...sel.options].some((o) => o.value == data.currency_id)) {
                sel.value = data.currency_id;
                sel.dispatchEvent(new Event("change", { bubbles: true }));
            }
        }
    },
}));

Alpine.start();

if (document.getElementById("dashboard-onboarding") != undefined) {
    const onboarding = import("./dashboard");
}

window.openAttachments = function (expenseId) {
    fetch(`/en/expenses/${expenseId}/attachments`)
        .then((res) => res.json())
        .then((attachments) => {
            const container = document.getElementById(
                "attachments-slider-body",
            );
            container.innerHTML = "";

            if (attachments.length === 0) {
                container.innerHTML =
                    '<p class="text-gray-500 text-sm">No attachments found.</p>';
                document
                    .getElementById("attachments-slider")
                    .classList.remove("translate-x-full");

                return;
            }

            attachments.forEach((att) => {
                // Wrap the file in a clickable link
                const link = document.createElement("a");
                link.href = att.url; // points to the storage URL
                link.target = "_blank"; // opens in a new tab
                link.download = att.original_name; // triggers download

                // Content inside link
                let content = "";
                if (att.file_type.startsWith("image")) {
                    content = `<img src="${att.url}" class="h-24 w-full object-cover rounded">`;
                } else {
                    // For PDFs/others, show a box with filename
                    content = `<div class="h-24 flex items-center justify-center bg-gray-200 text-xs rounded p-1">
                                   ${att.original_name}
                               </div>`;
                }
                link.innerHTML = content;

                // Wrap in slider card container
                const card = document.createElement("div");
                card.className = "relative border rounded-lg p-1 bg-gray-50";
                card.appendChild(link);

                container.appendChild(card);
            });

            // Show slider
            document
                .getElementById("attachments-slider")
                .classList.remove("translate-x-full");
        });
};

window.closeSlider = function () {
    document
        .getElementById("attachments-slider")
        .classList.add("translate-x-full");
};
