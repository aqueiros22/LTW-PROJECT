DROP TABLE IF EXISTS Users;
DROP TABLE IF EXISTS Items;
DROP TABLE IF EXISTS Transactions;
DROP TABLE IF EXISTS WishList;
DROP TABLE IF EXISTS WishListItems;
DROP TABLE IF EXISTS ShoppingCart;
DROP TABLE IF EXISTS CartItems;
DROP TABLE IF EXISTS Inquiries;
DROP TABLE IF EXISTS ShippingForms;
DROP DATABASE IF EXISTS database;
CREATE DATABASE database;
USE database;
----------------------------------------------------
--                 Create tables                  --
----------------------------------------------------



-- Criação da tabela de Usuários
CREATE TABLE Users (
    _UserID INTEGER PRIMARY KEY AUTOINCREMENT,
    _Username TEXT UNIQUE NOT NULL,
    _PasswordHash TEXT NOT NULL,
    _Email TEXT UNIQUE NOT NULL,
    _FullName TEXT NOT NULL,
    _IsAdmin BOOLEAN NOT NULL DEFAULT 0
);

-- Criação da tabela de Itens
CREATE TABLE Items (
    _ItemID INTEGER PRIMARY KEY AUTOINCREMENT,
    _SellerID INTEGER NOT NULL,
    _Category TEXT NOT NULL,
    _Brand TEXT NOT NULL,
    _Model TEXT,
    _Size TEXT NOT NULL,
    _Condition TEXT NOT NULL,
    _Price REAL NOT NULL,
    _Quantity INTEGER NOT NULL DEFAULT 1,
    _Description TEXT,
    _ImageURL TEXT,
    FOREIGN KEY (_SellerID) REFERENCES Users(_UserID)
);

-- Criação da tabela de Transações
CREATE TABLE Transactions (
    _TransactionID INTEGER PRIMARY KEY,
    _BuyerID INTEGER NOT NULL,
    _ItemID INTEGER NOT NULL,
    _TransactionDate DATE NOT NULL DEFAULT CURRENT_DATE,
    _TransactionAmount REAL NOT NULL,
    FOREIGN KEY (_BuyerID) REFERENCES Users(_UserID),
    FOREIGN KEY (_ItemID) REFERENCES Items(_ItemID)
);

-- Criação da tabela de WishList
CREATE TABLE Wishlist (
    _WishlistID INTEGER PRIMARY KEY AUTOINCREMENT,
    _UserID INTEGER NOT NULL,
    FOREIGN KEY (_UserID) REFERENCES Users(_UserID)
);

-- Criação da tabela de WishListItems
CREATE TABLE WishlistItems (
   _WishlistID INTEGER NOT NULL,
   _ItemID INTEGER NOT NULL,
   FOREIGN KEY (_WishlistID) REFERENCES Wishlist(_WishlistID),
   FOREIGN KEY (_ItemID) REFERENCES Items(_ItemID)
);

-- Criação da tabela de Shopping Cart
CREATE TABLE ShoppingCart (
   _CartID INTEGER PRIMARY KEY AUTOINCREMENT,
   _UserID INTEGER NOT NULL,
   FOREIGN KEY (_UserID) REFERENCES Users(_UserID)
);

-- Criação da tabela de CartItems
CREATE TABLE CartItems (
   _CartID INTEGER NOT NULL,
   _ItemID INTEGER NOT NULL,
   _Quantity INTEGER NOT NULL DEFAULT 1,
   FOREIGN KEY (_CartID) REFERENCES ShoppingCart(_CartID),
   FOREIGN KEY (_ItemID) REFERENCES Items(_ItemID)
);

-- Criação da tabela de Inquiries
CREATE TABLE Inquiries (
    _InquiryID INTEGER PRIMARY KEY AUTOINCREMENT,
    _SellerID INTEGER NOT NULL,
    _BuyerID INTEGER NOT NULL,
    _ItemID INTEGER NOT NULL,
    _Message TEXT NOT NULL,
    _InquiryDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (_SellerID) REFERENCES Users(_UserID),
    FOREIGN KEY (_BuyerID) REFERENCES Users(_UserID),
    FOREIGN KEY (_ItemID) REFERENCES Items(_ItemID)
);


-- Criação da tabela de ShippingForms
CREATE TABLE ShippingForms (
    _TransactionID INTEGER NOT NULL,
    _ShippingAddress TEXT NOT NULL,
    _ShippingDate DATE,
    FOREIGN KEY (_TransactionID) REFERENCES Transactions(_TransactionID)
);


----------------------------------------------------
--                 Populate tables (for tests)    --
----------------------------------------------------



INSERT INTO Users (_Username, _PasswordHash, _Email, _FullName, _IsAdmin)
VALUES ('user1', 'user1password1', 'user1@example.com', 'User One', 0), /*vai ter userID 1*/
       ('user2', 'user2password', 'user2@example.com', 'User Two', 0), /*vai ter userID 2*/
       ('admin', 'adminpassword', 'admin@example.com', 'Admin User', 1);

INSERT INTO Items (_SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description)
VALUES (1, 'Shirts', 'Brand A', 'Model X', 'M', 'Used', 20.99, 2, 'q213 of item 1'),
       (2, 'Pants', 'Brand B', 'Model Y', 'L', 'New', 30.50, 1, 'Description of item 2'),
       (3, 'Shirts', 'UrbanSport', 'FlexFit', 'S', 'New', 25.99, 3, 'UrbanSport FlexFit Shirt, perfect for everyday wear.'),
       (4, 'Pants', 'SwiftStyle', 'DuraFlex', 'M', 'Used', 35.00, 2, 'SwiftStyle DuraFlex Pants, built to withstand any adventure.'),
       (5, 'Shoes', 'TrekTech', 'TrailBlazer', '9', 'New', 45.75, 1, 'TrekTech TrailBlazer Shoes, designed for rugged terrain and ultimate comfort.'),
       (6, 'Jackets', 'FrostGear', 'ArcticShield', 'L', 'New', 89.99, 1, 'FrostGear ArcticShield Jacket, keeping you warm in the coldest conditions.'),
       (7, 'Dresses', 'EleganceEmporium', 'RoyalGlow', 'S', 'New', 65.50, 2, 'EleganceEmporium RoyalGlow Dress, making every occasion special.');


INSERT INTO Transactions (_BuyerID, _ItemID,  _TransactionDate, _TransactionAmount)
VALUES (1, 2, '08-04-2024', 30.50),
       (2, 1, '08-04-2024', 20.99);

INSERT INTO Wishlist (_UserID)
VALUES (1),
       (2);

INSERT INTO WishlistItems (_WishlistID, _ItemID)
VALUES (1, 2),  -- User 1's wishlist has item 2
       (2, 1);  -- User 2's wishlist has item 1

INSERT INTO ShoppingCart (_UserID)
VALUES (1),
       (2);

INSERT INTO CartItems (_CartID, _ItemID, _Quantity)
VALUES (1, 1, 2),  -- User 1's cart has 2 of item 1
       (2, 2, 1);  -- User 2's cart has 1 of item 2

INSERT INTO Inquiries (_SellerID, _BuyerID, _ItemID, _Message)
VALUES (1, 2, 1, 'I am interested in this item. Can you provide more details?'),
       (2, 1, 2, 'Is this item still available?');

INSERT INTO ShippingForms (_TransactionID, _ShippingAddress, _ShippingDate)
VALUES (1, '123 Main St, City, Country', '2024-03-20'),
       (2, '456 Elm St, City, Country', '2024-03-21');