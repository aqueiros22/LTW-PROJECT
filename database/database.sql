DROP TABLE IF EXISTS Users;
DROP TABLE IF EXISTS Items;
DROP TABLE IF EXISTS Transactions;
DROP TABLE IF EXISTS WishList;
DROP TABLE IF EXISTS WishListItems;
DROP TABLE IF EXISTS ShoppingCart;
DROP TABLE IF EXISTS CartItems;
DROP TABLE IF EXISTS Inquiries;
DROP TABLE IF EXISTS ShippingForms;
DROP TABLE IF EXISTS Sold_Items;
DROP TABLE IF EXISTS Category;
DROP TABLE IF EXISTS Size;
DROP TABLE IF EXISTS Condition;
----------------------------------------------------
--                 Create tables                  --
----------------------------------------------------

CREATE TABLE Category(
    _CategoryName TEXT NOT NULL
);

CREATE TABLE Size(
    _SizeName TEXT NOT NULL
);

CREATE TABLE Condition(
    _ConditionName TEXT NOT NULL
);

CREATE TABLE Sold_Items(
    _ItemID INTEGER PRIMARY KEY,
    _SellerID INTEGER NOT NULL,
    _BuyerID INTEGER NOT NULL,
    _Category TEXT NOT NULL,
    _Brand TEXT NOT NULL,
    _Model TEXT ,
    _Size TEXT NOT NULL,
    _Condition TEXT NOT NULL,
    _Price REAL NOT NULL,
    _Quantity INTEGER NOT NULL DEFAULT 1,
    _Description TEXT,
    _ImageURL TEXT,
    FOREIGN KEY (_Category) REFERENCES Category(_CategoryName),
    FOREIGN KEY (_Size) REFERENCES Size(_SizeName),
    FOREIGN KEY (_Condition) REFERENCES Condition(_ConditionName),
    FOREIGN KEY (_SellerID) REFERENCES Users(_UserID),
    FOREIGN KEY (_BuyerID) REFERENCES Users(_UserID)
);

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
    FOREIGN KEY (_Category) REFERENCES Category(_CategoryName),
    FOREIGN KEY (_Size) REFERENCES Size(_SizeName),
    FOREIGN KEY (_Condition) REFERENCES Condition(_ConditionName),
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
   FOREIGN KEY (_WishlistID) REFERENCES Wishlist(_UserID),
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
   FOREIGN KEY (_CartID) REFERENCES ShoppingCart(_UserID),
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
    _TransactionID INTEGER PRIMARY KEY NOT NULL,
    _ShippingAddress TEXT NOT NULL,
    _ShippingDate DATE,
    FOREIGN KEY (_TransactionID) REFERENCES Transactions(_TransactionID)
);


INSERT INTO Users (_Username, _PasswordHash, _Email, _FullName, _IsAdmin) 
VALUES ('admin', '123', 'emaildoadmin@gmail.com', 'Admin', 1);

INSERT INTO Users (_Username, _PasswordHash, _Email, _FullName, _IsAdmin) 
VALUES ('user', '123', 'emaildonaoadimin@.com', 'User', 0);