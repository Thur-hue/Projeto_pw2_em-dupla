<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NASA Control - Mars Mission</title>
    <?php renderizarCSS(); ?>
</head>
<body>

<?php renderizarNavegacao(); ?>

<div class="container">
    <h1>🔴 Mars Exploration Rover - Perseverance</h1>
    <p>Telemetry updates from Jezero Crater, Mars:</p>
    <table border="1" style="width:100%; border-collapse: collapse; margin-top: 20px; border-color: rgba(255,255,255,0.2);">
        <tr style="background: rgba(252, 61, 33, 0.2);">
            <th style="padding: 10px;">System</th>
            <th style="padding: 10px;">Status</th>
        </tr>
        <tr>
            <td style="padding: 10px;">MOXIE (Oxygen Gen)</td>
            <td style="padding: 10px; color: #55ff55;">Nominal / Active</td>
        </tr>
        <tr>
            <td style="padding: 10px;">Sample Collection Rim</td>
            <td style="padding: 10px; color: #55ff55;">24 Vials Secured</td>
        </tr>
        <tr>
            <td style="padding: 10px;">Drive System</td>
            <td style="padding: 10px; color: #ffff55;">Standby (Sandstorm alert)</td>
        </tr>
    </table>
</div>

</body>
</html>