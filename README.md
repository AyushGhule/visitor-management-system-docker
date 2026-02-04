\# Visitor Management System (Containerized)



A containerized Visitor Management System built using PHP and MySQL, designed for security personnel to record and manage visitor entries for Sycatel Telecom facilities.



The application allows guards to record visitor details, store them securely, and retrieve visitor records using filters.



This project demonstrates containerized application deployment using Docker and Docker Compose.



---



\## Features



\- Add new visitor entries

\- Store visitor details in MySQL database

\- View all visitor records

\- Filter visitors based on visit reason

\- Automatic timestamp capture

\- Multi-container setup using Docker Compose

\- Clean and responsive web interface



---



\## Tech Stack



\- PHP 8 + Apache

\- MySQL 8

\- Docker

\- Docker Compose

\- HTML/CSS



---



\## Project Structure



visitor-management-app/

│

├── app/

│ ├── db.php

│ ├── index.php

│ ├── add\_visitor.php

│ ├── fetch\_all.php

│ ├── fetch\_by\_reason.php

│ └── Dockerfile

│

├── mysql/

│ ├── Dockerfile

│ └── init.sql

│

└── docker-compose.yml 




---



\## System Architecture



Browser

↓

PHP Apache Container

↓

MySQL Container 



Docker Compose orchestrates both containers and manages networking.



---



\## Running the Application



\### Prerequisites

\- Docker installed

\- Docker Compose installed



\### Steps



Clone the repository:



```bash

git clone <your-repo-url>

cd visitor-management-app



