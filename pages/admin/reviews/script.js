const myCheckbox = document.getElementById("openSidebarMenu");
const myDiv = document.getElementById("dashboard-content");

myCheckbox.addEventListener("click", function() {
  myDiv.classList.toggle("side-open");
});

const deleteLinks = document.querySelectorAll('.delete');
const pageMask = document.getElementById('page-mask');
const deleteModal = document.getElementById('deleteReviewModal');

deleteLinks.forEach((deleteLink) => {
  deleteLink.addEventListener('click', () => {
    deleteModal.classList.add('show');
    pageMask.classList.add('page-mask');
    console.log(1);
  });
});


const closeButtons = document.querySelectorAll('.close');

closeButtons.forEach(function(button) {
  button.addEventListener('click', function() {
    pageMask.classList.remove('page-mask');
    deleteModal.classList.remove('show');
    console.log(2);
  });
});

const cancelButton = document.querySelectorAll('.btn-default');

cancelButton.forEach(function(cancel) {
  cancel.addEventListener('click', function() {
    pageMask.classList.remove('page-mask');
    deleteModal.classList.remove('show');
  });
});

document.addEventListener('DOMContentLoaded', function() {
  let checkboxes = document.querySelectorAll('.check-box');
  checkboxes.forEach(function(checkbox) {
     checkbox.addEventListener('change', function() {
          let id = this.getAttribute('data-id');
          let isChecked = this.checked;
          let xhr = new XMLHttpRequest();
          xhr.open('POST', 'reviewCheck.php');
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
    deleteModal.classList.remove('show');
    console.log(3);
  }
});

/* Delete */
let ID;
const deleteButtons = document.getElementsByClassName('delete');

for (let i = 0; i < deleteButtons.length; i++) {
    deleteButtons[i].addEventListener('click', function() {
      ID = this.getAttribute('data-review-id');
    });
}

 const deleteButton = document.getElementById('delete');
 deleteButton.addEventListener('click', function() {
     window.location.href = 'delete.php?id=' + ID;
     event.preventDefault();
 });
