// Get references to the input fields and button
const inputs = document.querySelectorAll('input[data-length]');
const myButton = document.querySelector('button[type="submit"]');

// Function to check if all input values have length 3 or greater
function checkInputLength() {
  for (const input of inputs) {
    if (input.value.length < parseInt(input.dataset.length)) {
      return false;
    }
  }
  return true;
}

// Function to enable or disable button based on input values
function updateButtonState() {
  if (checkInputLength()) {
    myButton.disabled = false;
    myButton.style.opacity = "1";
    myButton.style.pointerEvents = "auto";
  } else {
    myButton.disabled = true;
    myButton.style.opacity = ".65";
    myButton.style.pointerEvents = "none";
  }
}

// Call the updateButtonState function whenever an input field changes
inputs.forEach((input) => {
  input.addEventListener('input', updateButtonState);
});


const submitButtons = document.querySelectorAll('button[type="submit"]');

document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
        submitButtons.forEach(button => button.disabled = true);
    });
});
