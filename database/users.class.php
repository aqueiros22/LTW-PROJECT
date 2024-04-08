<?php
  declare(strict_types = 1);

  class User {
    public int $_UserID;
    public string $_Username;
    public string $_PasswordHash;
    public string $_Email;
    public string $_FullName;
    public boolean $_IsAdmin;

    public function __construct(int $_UserID, string $_Username, string $_PasswordHash, string $_Email, string $_FullName,  $_)
    {
      $this->_UserID = $_UserID;
      $this->_Username = $_Username;
      $this->_PasswordHash= $_PasswordHash;
      $this->_Email = $_Email;
      $this->_FullName = $_FullName;
      $this->_isAdmin = $_isAdmin;
    }
  }
?>