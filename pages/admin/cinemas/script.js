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


const cancelButton = document.querySelectorAll('.btn-default');

cancelButton.forEach(function(cancel) {
  cancel.addEventListener('click', function() {
    pageMask.classList.remove('page-mask');
    editModal.classList.remove('show');
    deleteModal.classList.remove('show');
    addModal.classList.remove('show');
  });
});

/* AJAX */
document.addEventListener('DOMContentLoaded', function() {
  let movieEdits = document.querySelectorAll('.edit');
  movieEdits.forEach(function(movieEdit) {  
     movieEdit.addEventListener('click', function() {
          let cinemaId = this.getAttribute('data-cinema-id');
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
          xhr.send('cinemaId=' + cinemaId);
      });
  });
});

document.addEventListener('DOMContentLoaded', function() {
  let checkboxes = document.querySelectorAll('.check-box');
  checkboxes.forEach(function(checkbox) {
    console.log(checkboxes);
     checkbox.addEventListener('change', function() {
          let id = this.getAttribute('data-id');
          let isChecked = this.checked;
          let xhr = new XMLHttpRequest();
          xhr.open('POST', 'cinemaCheck.php');
          xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
          xhr.onload = function() {
              if (xhr.status === 200) {
                  /* document.querySelector('#alert').innerHTML = xhr.responseText; */
              }
              else {
                  console.error('Error: ' + xhr.statusText);
              }
          };
          xhr.onerror = function() {
              console.error('Error: ' + xhr.statusText);
          };
          xhr.send('id=' + id + '&active=' + isChecked);
          console.log(11)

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


/* Delete */
let ID;
const deleteButtons = document.getElementsByClassName('delete');

for (let i = 0; i < deleteButtons.length; i++) {
    deleteButtons[i].addEventListener('click', function() {
      ID = this.getAttribute('data-cinema-id');
    });
}

 const deleteButton = document.getElementById('delete');
 deleteButton.addEventListener('click', function() {
     window.location.href = 'delete.php?id=' + ID;
     event.preventDefault();
 });