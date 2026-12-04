function changeText() {
    document.querySelector('#title').innerHTML = 'Web is amazing!';
}

function addListElement() {
    const newElement = document.createElement('li');
    newElement.textContent = 'JavaScript';
    document.querySelector('#orderedList').appendChild(newElement);
}

function changeStyle() {
    const titleEl = document.querySelector('#title');
    titleEl.style.color = 'red';
    titleEl.style.fontSize = '48px';
}

function printEmail() {
    const displayEl = document.querySelector('#emailDisplay');
    const emailValue = document.querySelector('#email').value;
    displayEl.innerHTML = emailValue;
}

function updateTitle() {
    document.querySelector('#mainTitle').innerHTML = 'Task Manager Active!';
    document.querySelector('#welcomeMessage').innerHTML = 'Your interactive workspace is live.';
}

function highlightTitle() {
    const titleEl = document.querySelector('#mainTitle');
    titleEl.style.color = '#0066cc';
    titleEl.style.fontSize = '36px';
    titleEl.style.textTransform = 'uppercase';
}

function addNewTask() {
    const newTask = document.createElement('li');
    newTask.textContent = 'Test JavaScript DOM manipulation';
    document.querySelector('#taskList').appendChild(newTask);
}

function displayUserProfile() {
    const emailInput = document.querySelector('#userEmail').value;
    const outputDiv = document.querySelector('#profileOutput');
    
    if (emailInput.trim() === "") {
        outputDiv.innerHTML = '<span style="color: red;">Please enter a valid email address!</span>';
    } else {
        outputDiv.innerHTML = '<strong>Registered Email:</strong> ' + emailInput;
    }
}

function calculate() {
    const val1 = parseFloat(document.getElementById('num1').value);
    const val2 = parseFloat(document.getElementById('num2').value);
    const operation = document.getElementById('operation').value;
    const resultDiv = document.getElementById('calcResult');

    if (isNaN(val1) || isNaN(val2)) {
        resultDiv.textContent = 'Please enter valid numbers!';
        return;
    }

    let result = 0;
    switch (operation) {
        case 'add':
            result = val1 + val2;
            break;
        case 'subtract':
            result = val1 - val2;
            break;
        case 'multiply':
            result = val1 * val2;
            break;
        case 'divide':
            if (val2 === 0) {
                resultDiv.textContent = 'Cannot divide by zero!';
                return;
            }
            result = val1 / val2;
            break;
    }

    resultDiv.textContent = 'Result: ' + result;
}

document.addEventListener('DOMContentLoaded', function() {
    const buttonEl = document.querySelector('#changeButtonsStyle');
    if (buttonEl) {
        buttonEl.addEventListener('click', function(e) {
            const buttons = document.querySelectorAll('button');
            const isDashboard = document.querySelector('#mainTitle') !== null;

            buttons.forEach(button => {
                if (isDashboard) {
                    button.style.border = '1px solid #0056b3';
                    button.style.background = '#007bff';
                    button.style.color = '#ffffff';
                    button.style.padding = '8px 16px';
                    button.style.borderRadius = '20px';
                    button.style.boxShadow = '0 2px 5px rgba(0,0,0,0.2)';
                } else {
                    button.style.border = 'none';
                    button.style.background = '#04aa6d';
                    button.style.color = '#fff';
                    button.style.padding = '10px 15px';
                    button.style.borderRadius = '0px';
                    button.style.boxShadow = 'none';
                }
            });
        });
    }
});