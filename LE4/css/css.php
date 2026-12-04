<?php
$title = 'LV1 - Nicolás Iñaki Marquine Coliccini';
$basePath = '../';
include('../templates/header.tpl.php');
?>

    <h1>Malaga - Costa del Sol</h1>
    <p>Welcome to a page to discover the city of <strong>Malaga</strong> in southern <strong>Spain</strong>.</p>
    
    <hr>

    <div id="anchor">
        <h2>City Views and Symbols</h2>
        <p>Below are the flags of Malaga and Spain:</p>
        <img src="../Images/Flag_of_Malaga,_Spain.png" alt="Malaga Flag" width="150">
        <img src="../Images/Flag_of_Spain.svg" alt="Spain flag" width="150">
        <br>
        <p>Click on the image below to visit the official Malaga tourism web:</p>
        <a href="https://visita.malaga.eu/es/">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS9w7oNI2MmNB-JQPsuKqqKT17fqh0xtmuuSH4CMnEM7w&s" alt="Panoramic view of Malaga harbor" width="300">
        </a>
    </div>

    <hr>

    <div class="flex-container">
        <div>
            <h2>City Highlights and Districts</h2>
            <h3>Main Historical Attractions</h3>
            <ul>
                <li>Alcazaba Fortress</li>
                <li>Gibralfaro Castle</li>
                <li>Malaga Cathedral</li>
                <li>Roman Theatre</li>
                <li>Picasso Museum Malaga</li>
                <li>Atarazanas Market</li>
                <li>La Malagueta Beach</li>
                <li>Calle Larios</li>
                <li>Center Pompidou Malaga</li>
            </ul>
        </div>

        <div>
            <h3>Top Districts in Malaga</h3>
            <ol>
                <li>Centro Historico</li>
                <li>La Malagueta</li>
                <li>Pedregalejo</li>
                <li>El Palo</li>
                <li>Teatinos</li>
                <li>Huelin</li>
                <li>Ciudad Jardin</li>
                <li>Churriana</li>
                <li>Campanillas</li>
            </ol>
        </div>
    </div>

    <hr>

    <div>
        <h2>Visiting Information</h2>
        <p>Exploring Malaga promises a <strong>great</strong> experience with sunny days all year round. <small>If you wish to receive tourism updates, check the box below:</small></p>
        <p>
            <input type="checkbox"> <span class="highlight">I want to receive email updates about tourism in Malaga.</span>
        </p>
    </div>

    <hr>

    <div>
        <h2>Weather and tourism data</h2>
        <table>
            <tr>
                <th colspan="3">Malaga city overview</th>
            </tr>
            <tr>
                <th>Category</th>
                <th>Details</th>
                <th>Annual average</th>
            </tr>
            <tr>
                <td>Sunny days</td>
                <td>Over 300 days</td>
                <td rowspan="2">19°C Avg temp</td>
            </tr>
            <tr>
                <td>Annual visitors</td>
                <td>14 Million</td>
            </tr>
        </table>
    </div>

    <hr>

    <div>
        <h2>Contact</h2>
        <ul>
            <li>Send email to Tourism Office: <a href="mailto:info.malagaturismo@malaga.eu">Send Email</a></li>
        </ul>
    </div>

    <hr>
    <div>
        <p>Jump to the top of this page: <a href="#anchor">Back to start</a></p>
        <p>Relative link to local PDF document: <a href="LV1 - HTML.pdf">Open LV1.</a> <small>You must have the PDF downloaded in the same directory</small></p>
    </div>

<?php include('../templates/footer.tpl.php'); ?>

