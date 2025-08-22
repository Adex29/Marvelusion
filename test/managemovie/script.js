const myCheckbox = document.getElementById("openSidebarMenu");
const myDiv = document.getElementById("dashboard-content");

myCheckbox.addEventListener("click", function() {
  myDiv.classList.toggle("side-open");
});


const editLinks = document.querySelectorAll('.edit');
const container = document.getElementById('container');
const modal = document.getElementById('addMovieModal');

editLinks.forEach((editLink) => {

  editLink.addEventListener('click', () => {
    modal.classList.toggle('show');
    container.classList.toggle('active');
  });
});

/* blur */
const closeButtons = document.querySelectorAll('.close');

closeButtons.forEach(function(button) {
  button.addEventListener('click', function() {
    container.classList.toggle('active');
    modal.classList.toggle('show');
  });
});

window.addEventListener('click', function(event) {
  if (!container.contains(event.target)) {
    container.classList.remove('active');
    modal.classList.remove('show');
  }
});