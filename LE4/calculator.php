<?php
$title = 'Calculator';
include('templates/header.tpl.php');
?>

<h2>Calculator</h2>

<div class="calculator-card" style="border: 1px solid #ccc; padding: 20px; width: 300px; margin-top: 20px;">
    <div class="result" id="calcResult" style="font-size: 20px; font-weight: bold; color: blue; margin-bottom: 15px;">Result: 0</div>

    <div class="field" style="margin-bottom: 10px;">
        <input type="number" id="num1" placeholder="First number" style="padding: 6px; width: 100%; box-sizing: border-box;">
    </div>

    <div class="field" style="margin-bottom: 10px;">
        <select id="operation" style="padding: 6px; width: 100%;">
            <option value="add">+</option>
            <option value="subtract">-</option>
            <option value="multiply">*</option>
            <option value="divide">/</option>
        </select>
    </div>

    <div class="field" style="margin-bottom: 10px;">
        <input type="number" id="num2" placeholder="Second number" style="padding: 6px; width: 100%; box-sizing: border-box;">
    </div>

    <button onclick="calculate()" class="btn-submit" style="cursor: pointer;">Calculate</button>
</div>

<script>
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
</script>

<?php include('templates/footer.tpl.php'); ?>

