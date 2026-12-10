document.addEventListener("DOMContentLoaded", function () {
    // Print button
    const printBtn = document.getElementById("printBtn");
    if (printBtn) {
        printBtn.addEventListener("click", function () {
            window.print();
        });
    }

    // Auto-print (ពេលភ្ជាប់ printer — បើ ?auto=1)
    if (window.PRINT_CONFIG && window.PRINT_CONFIG.autoPrint) {
        window.addEventListener("load", function () {
            setTimeout(function () {
                window.print();
            }, 500);
        });
    }
});
