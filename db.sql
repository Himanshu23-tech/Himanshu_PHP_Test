create database test;

use test;

create table users(id int primary key auto_increment, name varchar(50),email varchar(50),password varchar(255),mobile bigint, dob date, food enum('Vegetarian','Non-Vegetarian'),city enum('Mumbai','Pune','Nashik'), address varchar(50));

create table menus(name varchar(50),dish varchar(50),cat varchar(50),food enum('Vegetarian','Non-Vegetarian','others'),price decimal(10,2),available_date date,description varchar(50));