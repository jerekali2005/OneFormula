<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live F1 Race Intervals</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>F1 Live Race Intervals</h1>
    </header>

    <section>
        <table id="intervals-table">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Driver Number</th>
                    <th>Interval to Leader (s)</th>
                    <th>Gap to Leader (s)</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be populated here via JavaScript -->
            </tbody>
        </table>
    </section>

    <footer>
        <p>Data provided by OpenF1 API</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
