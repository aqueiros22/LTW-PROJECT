INSERT INTO Users (_Username, _PasswordHash, _Email, _FullName, _IsAdmin)
VALUES ('user1', 'user1password1', 'user1@example.com', 'User One', 0), /*vai ter userID 1*/
       ('user2', 'user2password', 'user2@example.com', 'User Two', 0), /*vai ter userID 2*/
       ('admin', 'adminpassword', 'admin@example.com', 'Admin User', 1);

INSERT INTO Items (_SellerID, _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description)
VALUES (1, 'Shirts', 'Brand A', 'Model X', 'M', 'Used', 20.99, 2, 'Description of item 1'),
       (2, 'Pants', 'Brand B', 'Model Y', 'L', 'New', 30.50, 1, 'Description of item 2');

INSERT INTO Transactions (_BuyerID, _ItemID,  _TransactionDate, _TransactionAmount)
VALUES (1, 2, 08-04-2024, 30.50),
       (2, 1, 08-04-2024, 20.99);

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