<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Dashboard Biohidrogen</title>

    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >
</head>

<body>
    <h1>Monitoring Biohidrogen</h1>

    <p>
        Status sumber data:
        <span id="sumberData">-</span>
    </p>

    <div class="sensor-grid">
        <div class="sensor-card">
            <h2>pH</h2>
            <p id="ph">-</p>
        </div>

        <div class="sensor-card">
            <h2>Suhu</h2>
            <p>
                <span id="suhu">-</span> °C
            </p>
        </div>

        <div class="sensor-card">
            <h2>Volume Limbah</h2>
            <p>
                <span id="volumeLimbah">-</span> liter
            </p>
        </div>

        <div class="sensor-card">
            <h2>Tekanan Gas</h2>
            <p>
                <span id="tekananGas">-</span> bar
            </p>
        </div>

        <div class="sensor-card">
            <h2>Produksi Biohidrogen</h2>
            <p>
                <span id="produksiBiohidrogen">-</span> liter
            </p>
        </div>
    </div>

    <p>
        Pembaruan terakhir:
        <span id="waktuPencatatan">-</span>
    </p>

    <script src="../assets/js/dashboard.js"></script>
</body>
</html>
