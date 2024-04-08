-- Criação da tabela de Usuários
CREATE TABLE Users (
    UserID INTEGER PRIMARY KEY AUTOINCREMENT,
    Username TEXT UNIQUE NOT NULL,
    PasswordHash TEXT NOT NULL,
    Email TEXT UNIQUE NOT NULL,
    FullName TEXT NOT NULL,
    IsAdmin BOOLEAN NOT NULL DEFAULT 0
);

-- Criação da tabela de Itens
CREATE TABLE Items (
    ItemID INTEGER PRIMARY KEY AUTOINCREMENT,
    SellerID INTEGER NOT NULL,
    Category TEXT NOT NULL,
    Brand TEXT NOT NULL,
    Model TEXT,
    Size TEXT NOT NULL,
    Condition TEXT NOT NULL,
    Price REAL NOT NULL,
    Description TEXT,
    FOREIGN KEY (SellerID) REFERENCES Users(UserID)
);

-- Criação da tabela de Transações
CREATE TABLE Transactions (
    TransactionID INTEGER PRIMARY KEY,
    BuyerID INTEGER NOT NULL,
    ItemID INTEGER NOT NULL,
    TransactionDate DATE NOT NULL DEFAULT CURRENT_DATE,
    TransactionAmount REAL NOT NULL,
    FOREIGN KEY (BuyerID) REFERENCES Users(UserID),
    FOREIGN KEY (ItemID) REFERENCES Items(ItemID)
);