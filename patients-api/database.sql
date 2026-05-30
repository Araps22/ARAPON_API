CREATE DATABASE IF NOT EXISTS patients_db;
USE patients_db;

CREATE TABLE IF NOT EXISTS patients (
    id          INT(11)         NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100)    NOT NULL,
    age         INT(3)          NOT NULL,
    gender      VARCHAR(10)     NOT NULL,
    blood_type  VARCHAR(5)      NOT NULL,
    diagnosis   VARCHAR(200)    NOT NULL,
    doctor      VARCHAR(100)    NOT NULL,
    status      VARCHAR(20)     NOT NULL DEFAULT 'Admitted',
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO patients (name, age, gender, blood_type, diagnosis, doctor, status) VALUES
('Maria Reyes',    45, 'Female', 'O+',  'Hypertension',      'Dr. Santos',  'Admitted'),
('Juan Cruz',      32, 'Male',   'A+',  'Pneumonia',         'Dr. Dela Cruz','Critical'),
('Ana Gonzales',   28, 'Female', 'B-',  'Appendicitis',      'Dr. Ramos',   'Recovered'),
('Pedro Bautista', 60, 'Male',   'AB+', 'Diabetes Type 2',   'Dr. Lim',     'Admitted');
