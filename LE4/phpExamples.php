<?php 
require_once('lib/db.php'); 
$title = 'PHP Examples - Laboratory Exercise IV'; 
$header = 'PHP Examples & Database Integration';

$info = 'Please enter your details:'; 

if (isset($_POST['submitted'])) { 
    $email   = isset($_POST['email']) ? trim($_POST['email']) : ''; 
    $message = isset($_POST['message']) ? trim($_POST['message']) : ''; 
 
    if (!empty($email) && !empty($message)) {         
        $sql = "INSERT INTO messages (email, message) 
            VALUES ( 
                '".$db->real_escape_string($email)."', 
                '".$db->real_escape_string($message)."' 
            )"; 
        $db->query($sql); 
        $info = 'Thank you for your message:<br>' . htmlspecialchars($message) . '<br><br> We will reply to: ' . htmlspecialchars($email); 
    } else {
        $info = 'Please fill out both email and message fields.';
    }
} 

$sql = "SELECT * FROM messages ORDER BY messageID DESC"; 
$result = $db->query($sql); 
$messages = []; 
if ($result) {
    while ($row = $result->fetch_array(MYSQLI_ASSOC)) { 
        $messages[] = $row; 
    } 
}
?>
<?php include('templates/header.tpl.php'); ?>

<main class="main-content">
    <div class="card-panel">
        <h2>Section 3.2 & 3.5: Contact Form (messages)</h2>
        <div class="alert-box">
            <?=$info?>
        </div>

        <form action="phpExamples.php" method="post"> 
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="4" required></textarea>
            </div>
            <input type="submit" name="submitted" value="Send Message" class="btn-submit"> 
        </form>
    </div>

    <div class="card-panel">
        <h2>Section 3.5: Stored Messages in Database</h2>
        <?php if (empty($messages)) { ?> 
            <p><strong>The database is empty!</strong></p> 
        <?php } else { ?> 
            <table class="data-table"> 
                <thead>
                    <tr> 
                        <th>Message ID</th> 
                        <th>E-mail</th> 
                        <th>Message</th> 
                    </tr> 
                </thead>
                <tbody>
                    <?php foreach ($messages as $item) { ?> 
                        <tr> 
                            <td><?=intval($item['messageID'])?></td> 
                            <td><?=htmlspecialchars($item['email'])?></td> 
                            <td><?=nl2br(htmlspecialchars($item['message']))?></td> 
                        </tr> 
                    <?php } ?> 
                </tbody>
            </table> 
        <?php } ?>
    </div>
</main>

<?php include('templates/footer.tpl.php'); ?>
