CREATE DATABASE IF NOT EXISTS monitoring_biohidrogen;

USE monitoring_biohidrogen;

CREATE TABLE IF NOT EXISTS data_sensor (
    SensorID INT AUTO_INCREMENT PRIMARY KEY,
    Ph DECIMAL(4,2) NOT NULL,
    Suhu DECIMAL(5,2) NOT NULL,
    VolumeLimbah DECIMAL(10,2) NOT NULL,
    TekananGas DECIMAL(6,2) NOT NULL,
    ProduksiBiohidrogen DECIMAL(10,2) NOT NULL,
    SumberData VARCHAR(30) DEFAULT 'Simulasi',
    WaktuPencatatan DATETIME DEFAULT CURRENT_TIMESTAMP
);
