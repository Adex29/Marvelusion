const myCheckbox = document.getElementById("openSidebarMenu");
const myDiv = document.getElementById("dashboard-content");

myCheckbox.addEventListener("click", function() {
  myDiv.classList.toggle("side-open");
});
