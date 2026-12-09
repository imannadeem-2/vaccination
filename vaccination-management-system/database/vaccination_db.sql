CREATE DATABASE IF NOT EXISTS vaccination_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE vaccination_db;

CREATE TABLE users (
  user_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  role ENUM('admin','parent','hospital') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE hospitals (
  hospital_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  hospital_name VARCHAR(150) NOT NULL,
  address VARCHAR(255) NOT NULL,
  location VARCHAR(150) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT hospitals_user_fk FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE children (
  child_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  parent_id INT NOT NULL,
  child_name VARCHAR(100) NOT NULL,
  gender ENUM('Male','Female','Other') NOT NULL,
  date_of_birth DATE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY(parent_id),
  CONSTRAINT children_parent_fk FOREIGN KEY (parent_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE vaccines (
  vaccine_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  vaccine_name VARCHAR(100) NOT NULL,
  description TEXT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE hospital_vaccines (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  hospital_id INT NOT NULL,
  vaccine_id INT NOT NULL,
  availability ENUM('Available','Unavailable') DEFAULT 'Available',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY hospital_vaccine_unique (hospital_id,vaccine_id),
  KEY(vaccine_id),
  CONSTRAINT hv_hospital_fk FOREIGN KEY (hospital_id) REFERENCES hospitals(hospital_id) ON DELETE CASCADE,
  CONSTRAINT hv_vaccine_fk FOREIGN KEY (vaccine_id) REFERENCES vaccines(vaccine_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bookings (
  booking_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  parent_id INT NOT NULL,
  child_id INT NOT NULL,
  hospital_id INT NOT NULL,
  vaccine_id INT NOT NULL,
  requested_date DATE NOT NULL,
  status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  requested_time TIME NOT NULL DEFAULT '09:00:00',
  KEY(parent_id), KEY(child_id), KEY(hospital_id), KEY(vaccine_id),
  CONSTRAINT bookings_parent_fk FOREIGN KEY (parent_id) REFERENCES users(user_id),
  CONSTRAINT bookings_child_fk FOREIGN KEY (child_id) REFERENCES children(child_id),
  CONSTRAINT bookings_hospital_fk FOREIGN KEY (hospital_id) REFERENCES hospitals(hospital_id),
  CONSTRAINT bookings_vaccine_fk FOREIGN KEY (vaccine_id) REFERENCES vaccines(vaccine_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE vaccination_records (
  record_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL UNIQUE,
  vaccination_status ENUM('Vaccinated','Not Vaccinated') DEFAULT 'Not Vaccinated',
  vaccination_date DATE DEFAULT NULL,
  remarks TEXT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT vaccination_record_booking_fk FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE vaccine_schedule (
  schedule_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  vaccine_id INT NOT NULL,
  age_label VARCHAR(50) NOT NULL,
  age_in_days INT NOT NULL,
  dose_number INT DEFAULT 1,
  KEY(vaccine_id),
  CONSTRAINT vaccine_schedule_vaccine_fk FOREIGN KEY (vaccine_id) REFERENCES vaccines(vaccine_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
