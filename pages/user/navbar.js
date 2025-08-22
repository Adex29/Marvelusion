
let pageTitle = document.title.toLowerCase();
let listItems = document.getElementsByTagName('li');
const userPage = document.getElementById('user');

for (let i = 0; i < listItems.length; i++) {
  let listItemText = listItems[i].textContent.trim().toLowerCase();

  if (listItemText === pageTitle) {
    listItems[i].classList.add('current-page');
  } else if (pageTitle == 'account') {
    userPage.classList.add('current-page');
  }
}


document.addEventListener("DOMContentLoaded", function() {
    // If a link has a dropdown, add sub menu toggle.
    const dropdownLinks = document.querySelectorAll("nav ul li a:not(:only-child)");
    dropdownLinks.forEach(function(link) {
      link.addEventListener("click", function(e) {
        const dropdown = this.nextElementSibling;
        dropdown.classList.toggle("hidden");
        // Close one dropdown when selecting another
        const allDropdowns = document.querySelectorAll(".nav-dropdown");
        allDropdowns.forEach(function(dropdown) {
          if (dropdown !== this.nextElementSibling) {
            dropdown.classList.add("hidden");
          }
        });
        e.stopPropagation();
      });
    });
    // Clicking away from dropdown will remove the dropdown class
    document.addEventListener("click", function(e) {
      const allDropdowns = document.querySelectorAll(".nav-dropdown");
      allDropdowns.forEach(function(dropdown) {
        dropdown.classList.add("hidden");
      });
    });
    // Toggle open and close nav styles on click
    const navToggle = document.querySelector("#nav-toggle");
    navToggle.addEventListener("click", function() {
      const navList = document.querySelector("nav ul");
      navList.classList.toggle("open");
    });
    // Hamburger to X toggle
    navToggle.addEventListener("click", function() {
      this.classList.toggle("active");
    });
  });
  
  
  
  /* Scrolling Changes Nav Opacity */
  const navContainer = document.querySelector('.navigation');
  const childDropDown = document.querySelector('nav ul li ul li a');
  window.addEventListener("scroll", function() {
    if (window.innerWidth > 798) {
      const opacity = Math.max(0.5, 1 - window.pageYOffset / 800);
      navContainer.style.backgroundColor = `rgba(38, 38, 38, ${opacity})`;
      childDropDown.style.backgroundColor = `rgba(38, 38, 38, ${opacity})`;
      childDropDown.addEventListener('mouseover', () => {
        childDropDown.style.backgroundColor = 'rgba(255, 0, 0, 1)';
      });
      childDropDown.addEventListener('mouseout', () => {
        childDropDown.style.backgroundColor = `rgba(38, 38, 38, ${opacity})`;
      });
      
    }
  });
  
  
  /* Change Nav Logo */
  const logo = document.getElementById('logo');
  const user = document.getElementById('user-account');
  const logStatus = document.getElementById('log-status');
  window.addEventListener('resize', () => {
    if (window.innerWidth <= 899) {
      logo.src = '../../../resources/logo/logo-initial-white.png';
      user.classList.add("hidden");
      logStatus.classList.remove("hidden");
    } else {
      logo.src = '../../../resources/logo/logo-full-white.png';
      user.classList.remove("hidden");
      logStatus.classList.add("hidden");
    }
  });
  