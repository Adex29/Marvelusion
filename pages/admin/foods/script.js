const myCheckbox = document.getElementById("openSidebarMenu");
const myDiv = document.getElementById("dashboard-content");

myCheckbox.addEventListener("click", function() {
  myDiv.classList.toggle("side-open");
});

const editLinks = document.querySelectorAll('.edit');
const deleteLinks = document.querySelectorAll('.delete');
const addLinks = document.querySelectorAll('.add');
const pageMask = document.getElementById('page-mask');
const addModal = document.getElementById('addFoodModal');
const editModal = document.getElementById('editFoodModal');
const deleteModal = document.getElementById('deleteFoodModal');

editLinks.forEach((editLink) => {
  editLink.addEventListener('click', () => {
    editModal.classList.toggle('show');
    pageMask.classList.add('page-mask');
  });
});

deleteLinks.forEach((deleteLink) => {
  deleteLink.addEventListener('click', () => {
    deleteModal.classList.add('show');
    pageMask.classList.add('page-mask');
  });
});

addLinks.forEach((addLink) => {
  addLink.addEventListener('click', () => {
    addModal.classList.add('show');
    pageMask.classList.add('page-mask');
  });
});

const closeButtons = document.querySelectorAll('.close');

closeButtons.forEach(function(button) {
  button.addEventListener('click', function() {
    pageMask.classList.remove('page-mask');
    editModal.classList.remove('show');
    deleteModal.classList.remove('show');
    addModal.classList.remove('show');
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

document.addEventListener('DOMContentLoaded', function() {
  let movieEdits = document.querySelectorAll('.edit');
  movieEdits.forEach(function(movieEdit) {
     movieEdit.addEventListener('click', function() {
          let foodID = this.getAttribute('data-food-id');
          let xhr = new XMLHttpRequest();
          xhr.open('POST', 'foodEdit.php');
          xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
          xhr.onload = function() {
              if (xhr.status === 200) {
                  document.querySelector('#edit-modal-body').innerHTML = xhr.responseText;
                  document.querySelector('#editFoodModal').classList.add('show');
                  pageMask.classList.add('page-mask');

                  fileInputs = document.querySelectorAll('input[type="file"]'); 
                  fileInputs.forEach(function(fileInput) {
                    fileInput.addEventListener('change', updateImage);
                  });
              }
              else {
                  console.error('Error: ' + xhr.statusText);
              }
          };
          xhr.onerror = function() {
              console.error('Error: ' + xhr.statusText);
          };
          xhr.send('foodID=' + foodID);
      });
  });
});

document.addEventListener('DOMContentLoaded', function() {
  let checkboxes = document.querySelectorAll('.check-box');
  checkboxes.forEach(function(checkbox) {
     checkbox.addEventListener('change', function() {
          let id = this.getAttribute('data-id');
          let isChecked = this.checked;
          let xhr = new XMLHttpRequest();
          xhr.open('POST', 'foodCheck.php');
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
  }
});

let fileInputs = document.querySelectorAll('input[type="file"]');
let updateImage = function() {
  console.log("image")
  const file = this.files[0];
  const reader = new FileReader();
  const previewId = this.getAttribute('data-preview');
  const previewImg = document.getElementById(previewId);

  reader.addEventListener('load', function() {
    previewImg.src = reader.result;
  });

  if (file) {
    reader.readAsDataURL(file);
  }
}

fileInputs.forEach(function(fileInput) {
  fileInput.addEventListener('change', updateImage);
});

/* Delete */
let ID;
const deleteButtons = document.getElementsByClassName('delete');

for (let i = 0; i < deleteButtons.length; i++) {
    deleteButtons[i].addEventListener('click', function() {
      ID = this.getAttribute('data-food-id');
    });
}

 const deleteButton = document.getElementById('delete');
 deleteButton.addEventListener('click', function() {
     window.location.href = 'delete.php?id=' + ID;
     event.preventDefault();
 });