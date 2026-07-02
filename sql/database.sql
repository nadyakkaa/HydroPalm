CREATE DATABASE IF NOT EXISTS monitoring_biohidrogen;

USE monitoring_biohidrogen;

CREATE TABLE IF NOT EXISTS data_sensor (
    SensorID INT AUTO_INCREMENT PRIMARY KEY,
    Ph DECIMAL(4,2) NOT NULL,
    Suhu DECIMAL(5,2) NOT NULL,
    VolumeLimbah DECIMAL(10,2) NOT NULL,
    TekananGas DECIMAL(6,2) NOT NULL,
    VolumeGasTangki DECIMAL(5,2) NOT NULL DEFAULT 0,
    ProduksiBiohidrogen DECIMAL(10,2) NOT NULL,
    SumberData VARCHAR(30) DEFAULT 'Simulasi',
    WaktuPencatatan DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    Nama VARCHAR(100) NOT NULL,
    Username VARCHAR(50) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Role ENUM('admin', 'operator', 'manajer') NOT NULL DEFAULT 'operator',
    DibuatPada DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS notifikasi (
    NotifikasiID INT AUTO_INCREMENT PRIMARY KEY,
    SensorID INT NOT NULL,
    Parameter VARCHAR(30) NOT NULL,
    Level ENUM('waspada', 'bahaya') NOT NULL,
    Pesan VARCHAR(255) NOT NULL,
    SudahDibaca TINYINT(1) NOT NULL DEFAULT 0,
    DibuatPada DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (SensorID) REFERENCES data_sensor(SensorID)
);

-- Akun demo, semua dengan password: password123
INSERT INTO users (Nama, Username, Password, Role) VALUES
    ('Admin Demo', 'admin', '$2y$10$Q4r6iO1FpSOsJqMBPsXoXO2EQrlTusuBGTalbAdlKMB4G/irGru0.', 'admin'),
    ('Operator Demo', 'operator', '$2y$10$Q4r6iO1FpSOsJqMBPsXoXO2EQrlTusuBGTalbAdlKMB4G/irGru0.', 'operator'),
    ('Manajer Demo', 'manajer', '$2y$10$Q4r6iO1FpSOsJqMBPsXoXO2EQrlTusuBGTalbAdlKMB4G/irGru0.', 'manajer');
