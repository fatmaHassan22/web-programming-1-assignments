const display = document.getElementById("display");

let currentNumber = "0";
let previousNumber = "";
let operator = "";
let shouldReset = false;

function updateDisplay() {
  display.value = currentNumber;
}

function appendNumber(number) {
  if (shouldReset) {
    currentNumber = "0";
    shouldReset = false;
  }

  if (number === "." && currentNumber.includes(".")) {
    return;
  }

  if (currentNumber === "0" && number !== ".") {
    currentNumber = number;
  } else {
    currentNumber += number;
  }

  updateDisplay();
}

function appendOperator(op) {
  if (operator !== "" && !shouldReset) {
    calculate();
  }

  previousNumber = currentNumber;
  operator = op;
  shouldReset = true;
}

function calculate() {
  if (operator === "" || shouldReset) return;

  const first = Number(previousNumber);
  const second = Number(currentNumber);

  let result;

  switch (operator) {
    case "+":
      result = first + second;
      break;

    case "-":
      result = first - second;
      break;

    case "*":
      result = first * second;
      break;

    case "/":
      result = second === 0 ? "Error" : first / second;
      break;
  }

  currentNumber = String(
    typeof result === "number" ? Number(result.toPrecision(12)) : result,
  );

  operator = "";
  previousNumber = "";
  shouldReset = true;

  updateDisplay();
}

function clearDisplay() {
  currentNumber = "0";
  previousNumber = "";
  operator = "";
  shouldReset = false;

  updateDisplay();
}

function deleteNumber() {
  if (shouldReset) return;

  currentNumber = currentNumber.slice(0, -1);

  if (currentNumber === "" || currentNumber === "-") {
    currentNumber = "0";
  }

  updateDisplay();
}
