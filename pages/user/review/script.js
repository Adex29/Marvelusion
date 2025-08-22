const addReview = document.querySelector('.btn-review');
const review = document.querySelector('.add-review-container')
const pageMask = document.getElementById('page-mask');

addReview.addEventListener('click', () => {
    review.classList.add('show');
    pageMask.classList.add('page-mask');
});

const closeButtons = document.querySelectorAll('.close');

closeButtons.forEach(function(button) {
  button.addEventListener('click', function() {
    pageMask.classList.remove('page-mask');
    review.classList.remove('show');
  });
});

const container = document.getElementById('page-mask');
window.addEventListener('click', function(event) {
  if (container.contains(event.target)) {
    pageMask.classList.remove('page-mask');
    review.classList.remove('show');
  }
});