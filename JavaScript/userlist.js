var deleteButtons = document.querySelectorAll(".delete-btn");

for (var i = 0; i < deleteButtons.length; i++) {
    deleteButtons[i].addEventListener("click", function () {
        var check = confirm("متأكد إنك عايز تحذف المستخدم ده؟");
        if (check == true) {
            var row = this.parentElement.parentElement;
            row.remove();
        }
    });
}