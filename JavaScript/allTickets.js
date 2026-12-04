document.addEventListener("DOMContentLoaded", function () {

    const categoryFilter = document.getElementById("categoryFilter");
    const priorityFilter = document.getElementById("priorityFilter");
    const statusFilter = document.getElementById("statusFilter");
    const searchInput = document.getElementById("searchInput");

    const rows = document.querySelectorAll("#ticketsTable tbody tr");
    const noResults = document.getElementById("noResults");

    function filterTickets() {

        const selectedCategory = categoryFilter.value.toLowerCase();
        const selectedPriority = priorityFilter.value.toLowerCase();
        const selectedStatus = statusFilter.value.toLowerCase();
        const searchQuery = searchInput.value.trim().toLowerCase();

        let visibleCount = 0;

        rows.forEach(function (row) {

            const categoryText = row.cells[3].textContent.trim().toLowerCase();
            const priorityText = row.cells[4].textContent.trim().toLowerCase();
            const statusText = row.cells[5].textContent.trim().toLowerCase();

            const rowText = row.textContent.toLowerCase();

            const matchesCategory =
                selectedCategory === "all" ||
                categoryText === selectedCategory;

            const matchesPriority =
                selectedPriority === "all" ||
                priorityText === selectedPriority;

            const matchesStatus =
                selectedStatus === "all" ||
                statusText === selectedStatus;

            const matchesSearch =
                searchQuery === "" ||
                rowText.includes(searchQuery);

            if (
                matchesCategory &&
                matchesPriority &&
                matchesStatus &&
                matchesSearch
            ) {

                row.style.display = "";
                visibleCount++;

            } else {

                row.style.display = "none";

            }

        });

        noResults.style.display =
            visibleCount === 0 ? "block" : "none";

    }

    categoryFilter.addEventListener("change", filterTickets);
    priorityFilter.addEventListener("change", filterTickets);
    statusFilter.addEventListener("change", filterTickets);
    searchInput.addEventListener("input", filterTickets);

});