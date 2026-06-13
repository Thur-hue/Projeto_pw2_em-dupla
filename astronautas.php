<?php 
require_html_templates: 
require_once 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NASA Control - Astronauts</title>
    <?php renderizarCSS(); ?>
</head>
<body>

<?php renderizarNavegacao(); ?>

<div class="container">
    <h1>👨‍🚀 International Space Station - Active Crew</h1>
    <p>Welcome to the active personnel registry. Currently, the ISS houses astronauts performing critical research in microgravity.</p>
    <ul>
        <li><strong>Expedition 71 Commander:</strong> Alexander Grebenkin</li>
        <li><strong>Flight Engineer:</strong> Tracy C. Dyson</li>
        <li><strong>Payload Specialist:</strong> Matthew Dominick</li>
    </ul>
    <p><em>Security Warning: This session will self-terminate in 3 minutes if no page switches occur.</em></p>
</div>

</body>
</html>