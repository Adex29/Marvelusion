// Get the input element
const input = document.querySelector(".number-input input");

// Get the increment and decrement buttons
const incButton = document.querySelector(".button-increment");
const decButton = document.querySelector(".button-decrement");

// Add click event listeners to the buttons
incButton.addEventListener("click", () => {
  // Increment the input value by 1
  input.value = parseInt(input.value) + 1;
});

decButton.addEventListener("click", () => {
  // Decrement the input value by 1, but don't go below 0
  input.value = parseInt(input.value) - 1;
  if (parseInt(input.value) < 0) {
    input.value = 0;
  }
});
