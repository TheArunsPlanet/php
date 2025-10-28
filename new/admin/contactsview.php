<?php
include_once './includes/header.php';
include_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'supperadmin') {
    header("Location: ../public/login.php");
    exit();
}

$config = new Config();
$db = $config->getConnection();

// Fetch all contact messages
$query = "SELECT id, name, email, subject, message, created_at FROM contact_messages ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();

$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Contacts View</h1>

<?php if (count($contacts) > 0): ?>
<table class="contacts-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td data-label="ID"><?= htmlspecialchars($contact['id']) ?></td>
                    <td data-label="Name"><?= htmlspecialchars($contact['name']) ?></td>
                    <td data-label="Email"><?= htmlspecialchars($contact['email']) ?></td>
                    <td data-label="Subject"><?= htmlspecialchars($contact['subject']) ?></td>
                    <td data-label="Message"><?= nl2br(htmlspecialchars($contact['message'])) ?></td>
                    <td data-label="Created At"><?= htmlspecialchars($contact['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
<p class="no-contacts">No contact messages found.</p>
<?php endif; ?>

<?php
include_once './includes/footer.php';
?>
