// Wait until the page is fully loaded
document.addEventListener("DOMContentLoaded", function () {

    // ===============================
    // Auto Fill Today's Date
    // ===============================
    const dateInput = document.querySelector("input[name='date']");

    if (dateInput && dateInput.value === "") {
        const today = new Date().toISOString().split("T")[0];
        dateInput.value = today;
    }

    // ===============================
    // Search Transactions
    // ===============================
    const searchInput = document.getElementById("search");

    if (searchInput) {
        searchInput.addEventListener("keyup", function () {

            let filter = this.value.toLowerCase();

            let rows = document.querySelectorAll("#transactionTable tbody tr");

            rows.forEach(row => {

                let text = row.textContent.toLowerCase();

                row.style.display = text.includes(filter) ? "" : "none";

            });

        });
    }

    // ===============================
    // Confirm Delete
    // ===============================
    const deleteButtons = document.querySelectorAll(".delete-btn");

    deleteButtons.forEach(button => {

        button.addEventListener("click", function (e) {

            if (!confirm("Are you sure you want to delete this transaction?")) {

                e.preventDefault();

            }

        });

    });

    // ===============================
    // Amount Validation
    // ===============================
    const amountInput = document.querySelector("input[name='amount']");

    if (amountInput) {

        amountInput.addEventListener("input", function () {

            if (this.value < 0) {

                alert("Amount cannot be negative.");

                this.value = "";

            }

        });

    }

    // ===============================
    // Form Validation
    // ===============================
    const form = document.querySelector("form");

    if (form) {

        form.addEventListener("submit", function (e) {

            const category = document.querySelector("input[name='category']").value.trim();

            const amount = document.querySelector("input[name='amount']").value;

            if (category === "") {

                alert("Please enter a category.");

                e.preventDefault();

                return;
            }

            if (amount === "" || parseFloat(amount) <= 0) {

                alert("Please enter a valid amount.");

                e.preventDefault();

                return;
            }

        });

    }

    // ===============================
    // Format Currency
    // ===============================
    const amountCells = document.querySelectorAll(".currency");

    amountCells.forEach(cell => {

        const value = parseFloat(cell.textContent);

        if (!isNaN(value)) {

            cell.textContent = value.toLocaleString("en-PH", {

                style: "currency",

                currency: "PHP"

            });

        }

    });

});