CREATE DATABASE IF NOT EXISTS ClothingStore CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ClothingStore;

DROP TABLE IF EXISTS tblAorder;
DROP TABLE IF EXISTS tblClothes;
DROP TABLE IF EXISTS tblAdmin;
DROP TABLE IF EXISTS tblUser;

CREATE TABLE IF NOT EXISTS tblUser (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(50) NOT NULL,
    Surname VARCHAR(50) NOT NULL,
    Username VARCHAR(50) NOT NULL UNIQUE,
    Email VARCHAR(100) NOT NULL UNIQUE,
    PasswordHash VARCHAR(32) NOT NULL,
    ContactNumber VARCHAR(20) NOT NULL,
    Address VARCHAR(255) NOT NULL,
    IsVerified TINYINT(1) NOT NULL DEFAULT 0,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tblAdmin (
    AdminID INT AUTO_INCREMENT PRIMARY KEY,
    AdminName VARCHAR(100) NOT NULL,
    AdminEmail VARCHAR(100) NOT NULL UNIQUE,
    PasswordHash VARCHAR(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tblClothes (
    ClothesID INT AUTO_INCREMENT PRIMARY KEY,
    ClothesName VARCHAR(100) NOT NULL,
    Brand VARCHAR(60) NOT NULL,
    Category VARCHAR(60) NOT NULL,
    ConditionStatus VARCHAR(40) NOT NULL,
    Description VARCHAR(255) NOT NULL,
    SellPrice DECIMAL(10,2) NOT NULL,
    ImageName VARCHAR(120) NOT NULL,
    SellerID INT NOT NULL,
    IsAvailable TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_clothes_seller FOREIGN KEY (SellerID) REFERENCES tblUser(UserID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tblAorder (
    OrderID INT AUTO_INCREMENT PRIMARY KEY,
    BuyerID INT NOT NULL,
    ClothesID INT NOT NULL,
    TotalPrice DECIMAL(10,2) NOT NULL,
    OrderStatus VARCHAR(30) NOT NULL,
    OrderDate DATE NOT NULL,
    CONSTRAINT fk_order_buyer FOREIGN KEY (BuyerID) REFERENCES tblUser(UserID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_order_clothes FOREIGN KEY (ClothesID) REFERENCES tblClothes(ClothesID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tblUser (Name, Surname, Username, Email, PasswordHash, ContactNumber, Address, IsVerified) VALUES
('Lerato','Mokoena','leratoM','lerato.mokoena@pastimes.co.za','25d55ad283aa400af464c76d713c07ad','0821112345','12 Rose Street, Cape Town',1),
('John','Doe','johnD','j.doe@abc.co.za','25d55ad283aa400af464c76d713c07ad','0832223456','45 Main Road, Johannesburg',1),
('Mia','Naidoo','miaN','mia.naidoo@pastimes.co.za','25d55ad283aa400af464c76d713c07ad','0843334567','9 Green Avenue, Durban',0),
('Aiden','Smith','aidenS','aiden.smith@pastimes.co.za','25d55ad283aa400af464c76d713c07ad','0854445678','22 Market Lane, Pretoria',1),
('Zara','Peters','zaraP','zara.peters@pastimes.co.za','25d55ad283aa400af464c76d713c07ad','0865556789','3 Ocean View, Gqeberha',0);

INSERT INTO tblAdmin (AdminName, AdminEmail, PasswordHash) VALUES
('Admin User','admin@pastimes.co.za','25d55ad283aa400af464c76d713c07ad'),
('Jared Williams','jared.admin@pastimes.co.za','25d55ad283aa400af464c76d713c07ad'),
('Aashiq Petersen','aashiq.admin@pastimes.co.za','25d55ad283aa400af464c76d713c07ad'),
('Store Manager','manager@pastimes.co.za','25d55ad283aa400af464c76d713c07ad'),
('Support Admin','support@pastimes.co.za','25d55ad283aa400af464c76d713c07ad');

INSERT INTO tblClothes (ClothesName, Brand, Category, ConditionStatus, Description, SellPrice, ImageName, SellerID, IsAvailable) VALUES
('Nike Windbreaker','Nike','Jackets','Excellent','Black and green lightweight branded jacket.',650.00,'nike-windbreaker.jpg',1,1),
('Adidas Hoodie','Adidas','Hoodies','Good','Grey logo hoodie with minimal wear.',480.00,'adidas-hoodie.jpg',2,1),
('Levis Denim Jacket','Levis','Jackets','Very Good','Classic blue denim jacket.',720.00,'levis-denim-jacket.jpg',4,1),
('Puma Tracksuit Top','Puma','Sportswear','Good','Red and white zip-up tracksuit top.',390.00,'puma-tracksuit-top.jpg',1,1),
('Zara Floral Dress','Zara','Dresses','Excellent','Summer floral dress in excellent condition.',560.00,'zara-floral-dress.jpg',2,1);

INSERT INTO tblAorder (BuyerID, ClothesID, TotalPrice, OrderStatus, OrderDate) VALUES
(1,1,650.00,'Pending','2026-04-15'),
(2,2,480.00,'Confirmed','2026-04-16'),
(4,3,720.00,'Delivered','2026-04-17'),
(1,4,390.00,'Pending','2026-04-18'),
(2,5,560.00,'Confirmed','2026-04-19');
