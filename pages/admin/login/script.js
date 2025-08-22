const messageLink = document.querySelectorAll('.message a');
const form = document.querySelectorAll('form');

messageLink.forEach(link => {
  link.addEventListener('click', () => {
    console.log('clicked');
    form[1].classList.toggle('hide');
    form[0].classList.toggle('hide');
  });
});
