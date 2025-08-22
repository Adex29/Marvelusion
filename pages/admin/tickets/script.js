const myCheckbox = document.getElementById("openSidebarMenu");
const myDiv = document.getElementById("dashboard-content");

myCheckbox.addEventListener("click", function() {
  myDiv.classList.toggle("side-open");
  console.log(1);
});

const editLinks = document.querySelectorAll('.edit');
const deleteLinks = document.querySelectorAll('.delete');
const addLinks = document.querySelectorAll('.add');
const pageMask = document.getElementById('page-mask');
const addModal = document.getElementById('addCinemaModal');
const editModal = document.getElementById('editCinemaModal');
const deleteModal = document.getElementById('deleteCinemaModal');

/* editLinks.forEach((editLink) => {
  editLink.addEventListener('click', () => {
    editModal.classList.toggle('show');
    pageMask.classList.add('page-mask');
    console.log(1);
  });
}); */

deleteLinks.forEach((deleteLink) => {
  deleteLink.addEventListener('click', () => {
    deleteModal.classList.add('show');
    pageMask.classList.add('page-mask');
    console.log(1);
  });
});

addLinks.forEach((addLink) => {
  addLink.addEventListener('click', () => {
    addModal.classList.add('show');
    pageMask.classList.add('page-mask');
    console.log(1);
  });
});

const closeButtons = document.querySelectorAll('.close');

closeButtons.forEach(function(button) {
  button.addEventListener('click', function() {
    pageMask.classList.remove('page-mask');
    editModal.classList.remove('show');
    deleteModal.classList.remove('show');
    addModal.classList.remove('show');
    console.log(2);
  });
});

function submitForm() {
  location.reload();
}

/* AJAX */
document.addEventListener('DOMContentLoaded', function() {
  let movieEdits = document.querySelectorAll('.edit');
  movieEdits.forEach(function(movieEdit) {
     movieEdit.addEventListener('click', function() {
          let movieID = this.getAttribute('data-movie-id');
          let xhr = new XMLHttpRequest();
          xhr.open('POST', 'cinemaEdit.php');
          xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
          xhr.onload = function() {
              if (xhr.status === 200) {
                  document.querySelector('#edit-modal-body').innerHTML = xhr.responseText;
                  document.querySelector('#editCinemaModal').classList.add('show');
                  pageMask.classList.add('page-mask');
              }
              else {
                  console.error('Error: ' + xhr.statusText);
              }
          };
          xhr.onerror = function() {
              console.error('Error: ' + xhr.statusText);
          };
          xhr.send('movieID=' + movieID);
      });
  });
});

const container = document.getElementById('page-mask');
window.addEventListener('click', function(event) {
  if (container.contains(event.target)) {
    pageMask.classList.remove('page-mask');
    editModal.classList.remove('show');
    deleteModal.classList.remove('show');
    addModal.classList.remove('show');
    console.log(3);
  }
});