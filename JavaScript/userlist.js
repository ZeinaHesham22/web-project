document.querySelectorAll('form[action="../actions/delete_user.php"]').forEach(form => {

    form.addEventListener("submit", async function (event) {

        event.preventDefault();

        const confirmed = confirm("Are you sure you want to delete this user?");

        if (!confirmed) return;

        const button = form.querySelector(".delete");
        const row = form.closest("tr");

        button.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                credentials: "same-origin"
            });

            if (!response.ok) {
                throw new Error("Delete failed");
            }

            row.remove();

        } catch (error) {
            alert("Failed to delete user. Please try again.");
            button.disabled = false;
        }

    });

});