<?php

$conn = new PDO("odbc:Driver={SQL Server};Server=192.168.0.23\SQLEXPRESS;Database=att2000SQL1;", 'sa', 'sa', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));  // works with proper driver for ODBC and PHP ODBC.

$conn2 = new PDO("odbc:Driver={SQL Server};Server=192.168.0.23\SQLEXPRESS;Database=att2000SQL1;", 'sa', 'sa', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));  // works with proper driver for ODBC and PHP ODBC.


$connbck = new PDO("odbc:Driver={SQL Server};Server=192.168.0.23\SQLEXPRESS;Database=att2000SQL23;", 'sa', 'sa', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));  // works with proper driver for ODBC and PHP ODBC.

$connbck2 = new PDO("odbc:Driver={SQL Server};Server=192.168.0.23\SQLEXPRESS;Database=att2000SQL23;", 'sa', 'sa', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));  // works with proper driver for ODBC and PHP ODBC.





?>

