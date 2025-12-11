CREATE DATABASE IF NOT EXISTS carrentaldb;
USE carrentaldb;

CREATE TABLE BRANCH (
    BranchID INT NOT NULL AUTO_INCREMENT,
    ContactInformation VARCHAR(100),
    Zipcode VARCHAR(10),
    Street VARCHAR(50),
    City VARCHAR(30),
    State VARCHAR(30),
    Country VARCHAR(30),
    PRIMARY KEY (BranchID)
) ENGINE=InnoDB;

CREATE TABLE STAFF (
    EmployeeID INT NOT NULL AUTO_INCREMENT,
    BranchID INT,
    Role VARCHAR(30),
    Salary FLOAT,
    FirstName VARCHAR(30),
    LastName VARCHAR(30),
    PRIMARY KEY (EmployeeID)
) ENGINE=InnoDB;

CREATE TABLE CAR (
    CarID INT NOT NULL AUTO_INCREMENT,
    BranchID INT,
    RentalStatus VARCHAR(20),
    YearOfManufacture INT,
    Category VARCHAR(20),
    LicensePlate VARCHAR(20),
    Model VARCHAR(30),
    Brand VARCHAR(30),
    PRIMARY KEY (CarID)
) ENGINE=InnoDB;

CREATE TABLE MAINTENANCERECORD (
    MaintenanceID INT NOT NULL,
    CarID INT NOT NULL,
    DescriptionOfWork VARCHAR(200),
    MaintenanceDate DATE,
    Cost FLOAT,
    PRIMARY KEY (MaintenanceID, CarID)
) ENGINE=InnoDB;

CREATE TABLE CUSTOMER (
    CustomerID INT NOT NULL AUTO_INCREMENT,
    Zipcode VARCHAR(10),
    Street VARCHAR(50),
    City VARCHAR(30),
    State VARCHAR(30),
    Country VARCHAR(30),
    FirstName VARCHAR(20),
    LastName VARCHAR(20),
    Email VARCHAR(50),
    Phone VARCHAR(20),
    DateOfBirth DATE,
    PRIMARY KEY (CustomerID)
) ENGINE=InnoDB;

CREATE TABLE USERS (
    UserID INT NOT NULL AUTO_INCREMENT,
    CustomerID INT NOT NULL,
    Username VARCHAR(50) NOT NULL,
    PasswordHash VARCHAR(255) NOT NULL,
    Role VARCHAR(20) DEFAULT 'customer',
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (UserID),
    UNIQUE KEY uniq_username (Username),
    UNIQUE KEY uniq_customer (CustomerID)
) ENGINE=InnoDB;

CREATE TABLE RENTALAGREEMENT (
    RentalID INT NOT NULL,
    CustomerID INT NOT NULL,
    CarID INT NOT NULL,
    StartDate DATE,
    EndDate DATE,
    DailyRate INT,
    TotalCost INT,
    PRIMARY KEY (RentalID)
) ENGINE=InnoDB;

CREATE TABLE PAYMENT (
    PaymentID INT NOT NULL,
    RentalID INT NOT NULL,
    Amount FLOAT,
    Method VARCHAR(20),
    PaymentDate DATE,
    PRIMARY KEY (PaymentID, RentalID)
) ENGINE=InnoDB;

ALTER TABLE STAFF
ADD CONSTRAINT fk_staff_branch
FOREIGN KEY (BranchID)
REFERENCES BRANCH(BranchID)
ON DELETE SET NULL;

ALTER TABLE CAR
ADD CONSTRAINT fk_car_branch
FOREIGN KEY (BranchID)
REFERENCES BRANCH(BranchID)
ON DELETE SET NULL;

ALTER TABLE MAINTENANCERECORD
ADD CONSTRAINT fk_maint_car
FOREIGN KEY (CarID)
REFERENCES CAR(CarID)
ON DELETE CASCADE;

ALTER TABLE RENTALAGREEMENT
ADD CONSTRAINT fk_rental_customer
FOREIGN KEY (CustomerID)
REFERENCES CUSTOMER(CustomerID);

ALTER TABLE RENTALAGREEMENT
ADD CONSTRAINT fk_rental_car
FOREIGN KEY (CarID)
REFERENCES CAR(CarID);

ALTER TABLE PAYMENT
ADD CONSTRAINT fk_payment_rental
FOREIGN KEY (RentalID)
REFERENCES RENTALAGREEMENT(RentalID)
ON DELETE CASCADE;

ALTER TABLE USERS
ADD CONSTRAINT fk_users_customer
FOREIGN KEY (CustomerID)
REFERENCES CUSTOMER(CustomerID)
ON DELETE CASCADE;

INSERT INTO BRANCH (BranchID, ContactInformation, Zipcode, Street, City, State, Country) VALUES
(1, 'Phone: 973-596-0001 (Downtown Newark)', '07102',
 '323 Dr Martin Luther King Jr Blvd', 'Newark', 'New Jersey', 'USA'),
(2, 'Email: university.heights@carrentnj.com', '07103',
 '154 Summit St', 'Newark', 'New Jersey', 'USA'),
(3, 'Phone: 973-555-7320 (Broad Street)', '07104',
 '890 Broad St', 'Newark', 'New Jersey', 'USA'),
(4, 'Phone: 973-555-2211 (Penn Station)', '07102',
 '4 Raymond Plaza St', 'Newark', 'New Jersey', 'USA'),
(5, 'Email: ironbound@carrentnj.com', '07105',
 '1120 Ferry St', 'Newark', 'New Jersey', 'USA');

INSERT INTO STAFF (EmployeeID, BranchID, Role, Salary, FirstName, LastName) VALUES
(101, 1, 'Manager', 91000.00, 'Safwan', 'Noor'),
(102, 1, 'Clerk', 42050.00, 'Jeremy', 'Kurian'),
(103, 2, 'Manager', 88500.00, 'Aisha', 'Rahman'),
(104, 3, 'Mechanic', 50750.00, 'Miguel', 'Santos'),
(105, 4, 'Clerk', 39900.00, 'Priya', 'Desai');

INSERT INTO CAR (CarID, BranchID, RentalStatus, YearOfManufacture, Category, LicensePlate, Model, Brand) VALUES
(1001, 1, 'Available', 2021, 'Sedan', 'NJ-6821', 'Altima', 'Nissan'),
(1002, 1, 'Rented', 2020, 'SUV', 'NJ-8377', 'Highlander', 'Toyota'),
(1003, 2, 'Available', 2023, 'Sedan', 'NJ-2031', 'Accord', 'Honda'),
(1004, 3, 'Rented', 2019, 'SUV', 'NJ-9309', 'Rogue', 'Nissan'),
(1005, 4, 'Available', 2023, 'Compact', 'NJ-7105', 'Model 3', 'Tesla');

INSERT INTO MAINTENANCERECORD (MaintenanceID, CarID, DescriptionOfWork, MaintenanceDate, Cost) VALUES
(2001, 1001, 'Oil change and inspection near NJIT campus', '2024-01-10', 115.00),
(2002, 1002, 'Tire rotation after winter driving in Newark', '2024-02-01', 72.50),
(2003, 1003, 'Front and rear brake pad replacement', '2024-03-05', 320.00),
(2004, 1004, 'Battery and alternator diagnostics', '2024-04-15', 210.00),
(2005, 1005, 'Detailing and interior deep cleaning', '2024-05-20', 69.95);

INSERT INTO CUSTOMER (CustomerID, Zipcode, Street, City, State, Country,
                      FirstName, LastName, Email, Phone, DateOfBirth) VALUES
(3001, '07102', '100 Bleecker St', 'Newark', 'New Jersey', 'USA',
 'Safwan', 'Noor', 'sn84and9@njit.edu', '9735550123', '2003-09-18'),
(3002, '07103', '28 Sussex Ave', 'Newark', 'New Jersey', 'USA',
 'Jeremy', 'Kurian', 'jk123@njit.edu', '9735550564', '2002-04-11'),
(3003, '07104', '300 Central Ave', 'Newark', 'New Jersey', 'USA',
 'Fatima', 'Ahmed', 'fa12@njit.edu', '9735550921', '2001-12-02'),
(3004, '07105', '55 Ferry St', 'Newark', 'New Jersey', 'USA',
 'Daniel', 'Lopez', 'dl218@njit.edu', '9735550198', '1997-05-29'),
(3005, '07105', '55 Ferry St', 'Newark', 'New Jersey', 'USA',
 'Emily', 'Chen', 'ec4@njit.edu', '9735550182', '2000-03-05');

INSERT INTO RENTALAGREEMENT (RentalID, CustomerID, CarID, StartDate, EndDate, DailyRate, TotalCost) VALUES
(4001, 3001, 1002, '2024-06-05', '2024-06-07', 52, 209),
(4002, 3002, 1001, '2024-06-03', '2024-06-04', 48, 96),
(4003, 3003, 1003, '2024-06-13', '2024-06-17', 47, 141),
(4004, 3004, 1004, '2024-06-10', '2024-06-15', 69, 345),
(4005, 3005, 1005, '2024-06-21', '2024-06-30', 79, 210);

INSERT INTO PAYMENT (PaymentID, RentalID, Amount, Method, PaymentDate) VALUES
(5001, 4001, 209.00, 'CreditCard', '2024-06-05'),
(5002, 4002, 96.00, 'Cash', '2024-06-04'),
(5003, 4003, 141.00, 'CreditCard', '2024-06-13'),
(5004, 4004, 315.00, 'DebitCard', '2024-06-18'),
(5005, 4004, 105.00, 'DebitCard', '2024-06-20');

CREATE OR REPLACE VIEW RentalSummary AS
SELECT 
    ra.RentalID,
    ra.CarID,
    ra.CustomerID,
    c.FirstName,
    c.LastName,
    car.Brand,
    car.Model,
    ra.StartDate,
    ra.EndDate,
    ra.TotalCost
FROM RENTALAGREEMENT ra
JOIN CUSTOMER c ON ra.CustomerID = c.CustomerID
JOIN CAR car ON ra.CarID = car.CarID;