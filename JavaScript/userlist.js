var deleteButtons = document.querySelectorAll(".delete");

for (var i = 0; i < deleteButtons.length; i++) {
<<<<<<< HEAD

    deleteButtons[i].addEventListener("click", function (event) {

        event.preventDefault();

        var check = confirm("Are you sure you want to delete this user?");

        if (check == true) {

            var row = this.closest("tr");

            row.remove();

        }

    });

=======
  deleteButtons[i].addEventListener("click", function () {
    var check = confirm("Are you sure you want to delete this user?");
    if (check == true) {
      var row = this.parentElement.parentElement;
      row.remove();
    }
  });
>>>>>>> 9e1eae0e2512806ed1097da89b69180509ad6a40
}