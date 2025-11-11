<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /php/harpy/api/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your API Key</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="getkey.php">Get Key</a></li>
            <li><a href="endpoints.php">View Endpoints</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <h1>Your API Key</h1>
    
    <p id="info-text">Click the button below to generate your key if you don’t have one yet:</p>
    
    <button id="generate-key">Get Key</button>
    <!-- copy button -->
    <div style="margin-top: 20px;">
        <span id="key-display" style="font-weight: bold; margin-right: 10px;"></span>
        <button id="copy-button" style="display: none;" onclick="copyApiKey()">Copy Key</button>
        <span id="copy-status" style="margin-left: 10px; color: green; display: none;">Copied!</span>
    </div>

    <script>
        async function fetchApiKey() {
            try {
                const response = await fetch("generate_key.php", {
                    method: "POST",
                    credentials: "include"
                });
                const data = await response.json();
                const display = document.getElementById("key-display");
                
                if (data.api_key) {
                    display.textContent = "Your API Key: " + data.api_key;
                    document.getElementById("info-text").textContent = "Here is your API key (persistent):";
                    // Show copy button and hide generate button
                    document.getElementById("copy-button").style.display = "inline-block";
                    document.getElementById("generate-key").style.display = "none";
                } else {
                    display.textContent = data.message || "Something went wrong.";
                }
            } catch (err) {
                document.getElementById("key-display").textContent = "Error fetching API key.";
            }
        }

        // Function to copy API key to clipboard
        function copyApiKey() {
            const keyText = document.getElementById("key-display").textContent.replace("Your API Key: ", "");
            navigator.clipboard.writeText(keyText).then(() => {
                const status = document.getElementById("copy-status");
                status.style.display = "inline";
                setTimeout(() => {
                    status.style.display = "none";
                }, 2000);
            }).catch(err => {
                console.error('Failed to copy text: ', err);
            });
        }

        // Fetch key on page load
        fetchApiKey();

        // Also allow manual generation if button is clicked (only if key doesn't exist yet)
        document.getElementById("generate-key").addEventListener("click", fetchApiKey);
    </script>
</body>
</html>
