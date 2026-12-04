var deleteButtons = document.querySelectorAll(".delete");

for (var i = 0; i < deleteButtons.length; i++) {

    deleteButtons[i].addEventListener("click", function (event) {

        event.preventDefault();

        var check = confirm("Are you sure you want to delete this user?");

        if (check == true) {

            var row = this.closest("tr");

            row.remove();

        }

    });

}