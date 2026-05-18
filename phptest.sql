Windows PowerShell
Copyright (C) Microsoft Corporation. All rights reserved.

Install the latest PowerShell for new features and improvements! https://aka.ms/PSWindows

PS D:\apps\xamppp\mysql> start mysql
PS D:\apps\xamppp\mysql> mysql -uroot -p
Enter password:
Welcome to the MariaDB monitor.  Commands end with ; or \g.
Your MariaDB connection id is 9
Server version: 10.4.32-MariaDB mariadb.org binary distribution

Copyright (c) 2000, 2018, Oracle, MariaDB Corporation Ab and others.

Type 'help;' or '\h' for help. Type '\c' to clear the current input statement.

MariaDB [(none)]> show databases;
+----------------------+
| Database             |
+----------------------+
| i2                   |
| i2_php               |
| import_export_system |
| information_schema   |
| mysql                |
| performance_schema   |
| phpmyadmin           |
| test                 |
+----------------------+
8 rows in set (0.032 sec)

MariaDB [(none)]> create database php_test;
Query OK, 1 row affected (0.002 sec)

MariaDB [(none)]> use php_test;
Database changed
MariaDB [php_test]> create table user_details(fullname varchar(30),username varchar(30),email varchar(30),phone varchar(30),password varchar(30));
Query OK, 0 rows affected (0.009 sec)

MariaDB [php_test]> create table book(booktitle varchar(30), authorname varchar(30), genre varchar(30), totalcopies int,availablecopies int);
Query OK, 0 rows affected (0.013 sec)

MariaDB [php_test]>  