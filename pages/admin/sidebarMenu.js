let pageTitle = document.title.toLowerCase();
let listItems = document.getElementsByTagName('li');

for (let i = 0; i < listItems.length; i++) {
  let listItemText = listItems[i].textContent.trim().toLowerCase();

  if (listItemText === pageTitle) {
    listItems[i].classList.add('current-page');
  }
}