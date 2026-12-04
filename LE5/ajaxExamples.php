<?php
$title = 'AJAX Examples';
$header = 'AJAX Examples (Section 1)';
include 'templates/header.php';
?>

<div class="card-panel">
    <h3>1.1. Native JavaScript AJAX (XMLHttpRequest)</h3>
    <p>
        Current server time: <span id="serverTime" style="font-weight: bold; color: #0066cc;">-</span><br><br>
        <button id="getServerTime" class="btn-submit">Fetch Data</button>
    </p>
</div>

<div class="card-panel">
    <h3>1.2. jQuery AJAX</h3>
    <p>
        <button id="getServerTime2" class="btn-submit" style="background-color: #28a745;">Fetch Data (jQuery)</button>
    </p>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/ajax.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('#getServerTime').addEventListener('click', function() {
        ajaxRequest('ajaxExample', 'showServerTime');
    });
});

function showServerTime(data) {
    data = JSON.parse(data);
    document.querySelector('#serverTime').innerHTML = data['date'] + ' ' + data['time'];
}

$('#getServerTime2').click(function() {
    $.ajax({
        url: 'ajaxData/ajaxExample.php',
        success: function(result) {
            result = JSON.parse(result);
            $('#serverTime').html(result['date'] + ' ' + result['time']);
        }
    });
});
</script>

<?php
include 'templates/footer.php';
?>
