/* window.addEventListener('scroll', function() {
    var scrollTop = window.pageYOffset;
    var scrollHeight = document.body.scrollHeight - window.innerHeight;
    if (scrollTop == scrollHeight) {
      var nextScrollTop = document.getElementById('next-scrollbar').offsetTop;
      window.scrollTo(0, nextScrollTop);
    }
  }); */
const seatInput = document.getElementById("seats")
let buyTicket = function (){
  let seatsString = clickedSeats.join(", ");
  seatInput.value = seatsString;
}
function formatSeats(){
  let seats = document.querySelectorAll('.seat');
  for (let i = 0; i < seats.length; i++) {
    if ((i+1) % 9 == 2) {
        seats[i].classList.add('aisle-right')
    } else if ((i+1) % 9 == 8) {
        seats[i].classList.add('aisle-left')
    } 
    if (i+1 > rowStart(3) && i+1 < rowEnd(3)) {
        seats[i].classList.add('aisle-bottom')
    }
    if (i+1 > rowStart(6) && i+1 < rowEnd(6)) {
        seats[i].classList.add('aisle-bottom')
    }
  }
  seats.forEach(function(seat) {
    seat.addEventListener("click", function() {
      // Get the ID of the clicked div
      let seatID = seat.getAttribute("data-seat-id");
      // If the clicked div is not already in the array, add it
      if (!clickedSeats.includes(seatID) && !takenSeatsID.includes(seatID)) {
          clickedSeats.push(seatID);
      } else {
          if(!takenSeatsID.includes(seatID)){
             clickedSeats = removeNumberFromArray(clickedSeats, seatID);
          }
          
      }
      seats.forEach(seat => {
          const id = seat.getAttribute("data-seat-id");
          if (clickedSeats.includes(id)) {
              seat.classList.add("clicked");
          } else {
              seat.classList.remove("clicked");
          }
        });
  
      // Update the count of unique clicked seats
      count = clickedSeats.length;
      currentTotal = count * rate;
      updateTotal();
      console.log(clickedSeats);
  
    });
  });
  let takenSeats = document.querySelectorAll('.taken');

  takenSeats.forEach(seat => {
    const seatId = seat.getAttribute("data-seat-id");
    takenSeatsID.push(seatId);
  });
  
}

function rowStart(row) {
    return row * 9 - 9;
}
function rowEnd(row) {
    return rowStart(row) + 10;
}
let updateTotal = function() {
  foodTotal = (isNaN(foodTotal)) ? 0 : foodTotal;
  total.innerHTML = currentTotal + foodTotal;
}
let updateTotalFoodPrices = function() {
  let foodTotal = 0;
  for(let i = 0; i < inputValues.length; i++) {
    totalFoodPrices[i] = inputValues[i] * foodPrices[i];
    foodTotal += totalFoodPrices[i]
  }
  return foodTotal;
}




/* Seating */
//remove number from array
function removeNumberFromArray(arr, num) {
    const index = arr.indexOf(num);
    if (index !== -1) {
      arr.splice(index, 1);
    }
    return arr;
  }
// Create an empty array to store the IDs of the clicked divs
let clickedSeats = [];
let takenSeatsID = [];
let count = 0;
const rate = document.getElementById('rate').innerHTML;
const total = document.getElementById('total');
let currentTotal = 0;



/* console.log(seatIds); */
console.log(takenSeatsID);
// Add a click event listener to each seat div



/* next back */
/* const form = document.querySelector('form'); */
const btnNext = document.getElementById("btn-next");
const btnBack = document.getElementById("btn-back");
const btnSpan = document.getElementById("btn-span");
const page1 = document.getElementById("ticket-page-1");
const page2 = document.getElementById("ticket-page-2");

btnNext.addEventListener("click", () => {
    page1.classList.add("fade-out");
    page2.classList.add("fade-out");
    page2.classList.remove("opacity0");
    btnSpan.classList.add("slide-up");
    if(foodPrices === undefined || foodPrices.length == 0) {
      foodContainer.forEach(container => {
        foodPrices.push(container.innerText);
      });
    }
});
btnBack.addEventListener("click", () => {
    page1.classList.remove("fade-out");
    page2.classList.remove("fade-out");
    page2.classList.add("opacity0");
    btnSpan.classList.remove("slide-up");
});
/* form.addEventListener('submit', event => {
  event.preventDefault();
});

let submitForm = function() {
  form.submit();
} */

/* Input Type Number */
const inputValues = [];
const foodPrices = [];
const totalFoodPrices = [];
const numberInputContainers = document.querySelectorAll(".number-input-container");
const foodContainer = document.querySelectorAll("h3.food-price");




let foodTotal = 0;



numberInputContainers.forEach(container => {
  const input = container.querySelector(".number-input input");
  const incButton = container.querySelector(".button-increment");
  const decButton = container.querySelector(".button-decrement");

  let index = inputValues.length;

  incButton.addEventListener("click", () => {
    input.value = parseInt(input.value) + 1;
    inputValues[index] = parseInt(input.value);
    foodTotal = updateTotalFoodPrices();
    updateTotal();
  });

  decButton.addEventListener("click", () => {
    input.value = parseInt(input.value) - 1;
    if (parseInt(input.value) < 0) {
      input.value = 0;
    }
    inputValues[index] = parseInt(input.value);
    foodTotal = updateTotalFoodPrices();
    updateTotal();
  });

  input.addEventListener("focusout", () => {
    inputValues[index] = parseInt(input.value);
    foodTotal = updateTotalFoodPrices();
    updateTotal();
  });

  // Store initial value in inputValues array
  inputValues.push(parseInt(input.value));
  index = inputValues.length - 1;
});

/* Taken Seats */
let ticketmodal = document.getElementById('ticket-modal');
let cinemaID = ticketmodal.getAttribute('data-cinema-id');
let schedule = "";
let date = "";



const dateInput = document.getElementById('date');
dateInput.addEventListener('change', () => {
  clickedSeats = [];
  const selectedDateStr = dateInput.value;
  const selectedDate = new Date(selectedDateStr);
  const formattedDate = selectedDate.toLocaleDateString("en-US", {
    year: "numeric",
    month: "2-digit",
    day: "2-digit"
  }).split('/').reverse().join('-');
  date = formattedDate;
});

const radioButtonGroup = document.getElementsByName("schedule");
radioButtonGroup.forEach(radioButton => {
  radioButton.addEventListener("click", () => {
    clickedSeats = [];
    if (radioButton.checked) {
      const selectedValue = radioButton.value;
      schedule = selectedValue;
    }
  });
});

document.addEventListener('DOMContentLoaded', function() {
  radioButtonGroup.forEach(function(radioButton) {
    radioButton.addEventListener('change', function() {
          let xhr = new XMLHttpRequest();
          xhr.open('POST', 'buy-ticket/takenSeats.php');
          xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
          xhr.onload = function() {
              if (xhr.status === 200) {
                  document.querySelector('#seats-container').innerHTML = xhr.responseText;
                  formatSeats();
              }
              else {
                  console.error('Error: ' + xhr.statusText);
              }
          };
          xhr.onerror = function() {
              console.error('Error: ' + xhr.statusText);
          };
          xhr.send('cinemaid=' + cinemaID + '&date=' + date + '&schedule=' + schedule);

      });
  });
  dateInput.addEventListener('change', function() {
        let xhr = new XMLHttpRequest();
        xhr.open('POST', 'buy-ticket/takenSeats.php');
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.querySelector('#seats-container').innerHTML = xhr.responseText;
                formatSeats();
            }
            else {
                console.error('Error: ' + xhr.statusText);
            }
        };
        xhr.onerror = function() {
            console.error('Error: ' + xhr.statusText);
        };
        xhr.send('cinemaid=' + cinemaID + '&date=' + date + '&schedule=' + schedule);

    });
});
