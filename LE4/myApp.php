<?php
require_once('lib/db.php');

$title = 'Travel Log & Road Trip Planner';
$header = 'Travel Log / Road Trip Planner';

$alertType = 'info';
$feedback = 'Welcome to your travel planner. Register visited destinations or planned itineraries below.';

if (isset($_POST['save_trip'])) {
    $destination = isset($_POST['destination']) ? trim($_POST['destination']) : '';
    $user_email  = isset($_POST['user_email']) ? trim($_POST['user_email']) : '';
    $travel_date = isset($_POST['travel_date']) ? trim($_POST['travel_date']) : '';
    $notes       = isset($_POST['notes']) ? trim($_POST['notes']) : '';

    if (!empty($destination) && !empty($user_email) && !empty($travel_date)) {
        $sqlInsert = "INSERT INTO trips (destination, user_email, travel_date, notes) 
                      VALUES (
                          '".$db->real_escape_string($destination)."',
                          '".$db->real_escape_string($user_email)."',
                          '".$db->real_escape_string($travel_date)."',
                          '".$db->real_escape_string($notes)."'
                      )";

        if ($db->query($sqlInsert)) {
            $alertType = 'success';
            $feedback = 'Trip to <strong>' . htmlspecialchars($destination) . '</strong> successfully saved for traveler <strong>' . htmlspecialchars($user_email) . '</strong>!';
        } else {
            $alertType = 'error';
            $feedback = 'Error saving trip: ' . htmlspecialchars($db->error);
        }
    } else {
        $alertType = 'warning';
        $feedback = 'Please complete all required fields (Destination, Email, and Travel Date).';
    }
}

$sqlTrips = "SELECT tripID, destination, user_email, travel_date, notes FROM trips ORDER BY travel_date ASC, tripID ASC";
$resultTrips = $db->query($sqlTrips);

$trips = [];
if ($resultTrips) {
    while ($row = $resultTrips->fetch_assoc()) {
        $trips[] = $row;
    }
}
?>
<?php include('templates/header.tpl.php'); ?>

<main class="main-content">
    <div class="card-panel">
        <h2>Register New Trip / Itinerary</h2>
        <div class="alert-box">
            <?=$feedback?>
        </div>

        <form action="myApp.php" method="post">
            <div class="form-group">
                <label for="destination">Destination (e.g., Dolomites, Warsaw, Amalfi Coast):</label>
                <input type="text" id="destination" name="destination" placeholder="City, region, or road trip route" required>
            </div>

            <div class="form-group">
                <label for="user_email">Traveler Email:</label>
                <input type="email" id="user_email" name="user_email" placeholder="traveler@example.com" required>
            </div>

            <div class="form-group">
                <label for="travel_date">Travel Date:</label>
                <input type="date" id="travel_date" name="travel_date" required>
            </div>

            <div class="form-group">
                <label for="notes">Notes & Recommendations (itinerary stops, tips, gear):</label>
                <textarea id="notes" name="notes" rows="4" placeholder="E.g., Hike around Tre Cime di Lavaredo, visit Lake Braies, pack mountain boots..."></textarea>
            </div>

            <input type="submit" name="save_trip" value="Save Trip Itinerary" class="btn-submit">
        </form>
    </div>

    <div class="card-panel">
        <h2>Planned Itineraries & Routes (Chronological Order)</h2>
        <?php if (empty($trips)) { ?>
            <p><strong>No trips recorded yet. Be the first to add an itinerary using the form above!</strong></p>
        <?php } else { ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th>Destination</th>
                        <th>Scheduled Date</th>
                        <th>Traveler / Contact</th>
                        <th>Notes & Recommendations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trips as $t) { ?>
                        <tr>
                            <td>#<?=intval($t['tripID'])?></td>
                            <td><strong><?=htmlspecialchars($t['destination'])?></strong></td>
                            <td>
                                <span class="badge-date"><?=date('Y-m-d', strtotime($t['travel_date']))?></span>
                            </td>
                            <td>
                                <a href="mailto:<?=htmlspecialchars($t['user_email'])?>"><?=htmlspecialchars($t['user_email'])?></a>
                            </td>
                            <td><?=nl2br(htmlspecialchars($t['notes']))?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
</main>

<?php include('templates/footer.tpl.php'); ?>
