async function ambilDataTerbaru() {
    try {
        const response = await fetch(
            "../api/sensor/latest.php"
        );

        const result = await response.json();

        if (!result.success || !result.data) {
            return;
        }

        const data = result.data;

        document.getElementById("ph").textContent =
            data.Ph;

        document.getElementById("suhu").textContent =
            data.Suhu;

        document.getElementById(
            "volumeLimbah"
        ).textContent = data.VolumeLimbah;

        document.getElementById(
            "tekananGas"
        ).textContent = data.TekananGas;

        document.getElementById(
            "produksiBiohidrogen"
        ).textContent = data.ProduksiBiohidrogen;

        document.getElementById(
            "sumberData"
        ).textContent = data.SumberData;

        document.getElementById(
            "waktuPencatatan"
        ).textContent = data.WaktuPencatatan;
    } catch (error) {
        console.error(
            "Gagal mengambil data:",
            error
        );
    }
}

ambilDataTerbaru();

setInterval(
    ambilDataTerbaru,
    5000
);
