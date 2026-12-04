document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("form");
  const titleField = document.querySelector('[name="title"], #title, #ticketTitle, #subject');
  const descriptionField = document.querySelector('[name="description"], #description, #ticketDescription');
  const categoryField = document.querySelector('[name="category"], #category, #ticketCategory');
  const priorityField = document.querySelector('[name="priority"], #priority, #ticketPriority');

  if (!form) return;

  form.addEventListener("submit", (event) => {
    const errors = [];

    const titleValue = titleField ? titleField.value.trim() : "";
    const descriptionValue = descriptionField ? descriptionField.value.trim() : "";
    const categoryValue = categoryField ? categoryField.value.trim() : "";
    const priorityValue = priorityField ? priorityField.value.trim() : "";

    if (!titleValue) {
      errors.push("من فضلك اكتب عنوان التذكرة.");
    }

    if (!descriptionValue) {
      errors.push("من فضلك اكتب وصف المشكلة.");
    }

    if (!categoryValue) {
      errors.push("من فضلك اختر Category.");
    }

    if (!priorityValue) {
      errors.push("من فضلك اختر Priority.");
    }

    if (errors.length > 0) {
      event.preventDefault();
      alert(errors.join("\n"));
    }
  });
});