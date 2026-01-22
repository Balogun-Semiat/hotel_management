function enableEdit() {
  const form = document.getElementById("bookingForm");
  const inputs = form.querySelectorAll("input");
  const updateBtn = document.getElementById("updateBtn");
  const editBtn = document.getElementById("editBtn");
  const cancel = document.getElementById("cancel");

  inputs.forEach((input) => input.removeAttribute("readonly"));
  updateBtn.classList.remove("hidden");
  cancel.classList.remove("hidden");
  editBtn.classList.add("hidden");
}
