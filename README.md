# 🚀 Cloud-Native Employee Directory

A resilient, 3-tier web application deployed on AWS using **EC2**, **RDS (MySQL)**, and **S3** for object storage. The application is containerized with **Docker** and features an automated **Cross-Region Disaster Recovery (DR)** strategy using AWS Backup.

![Project Status](https://img.shields.io/badge/Status-Live-success)
![Docker](https://img.shields.io/badge/Docker-Containerized-blue)
![AWS](https://img.shields.io/badge/AWS-S3%20%7C%20RDS%20%7C%20EC2-orange)

## 🏗 Architecture
* **Frontend/Backend:** PHP 8.1 + Apache (Running on Amazon Linux 2023 / RHEL 9).
* **Database:** AWS RDS (MySQL) for structured employee data (Name, Dept, Salary).
* **Storage:** AWS S3 for unstructured data (Employee Profile Photos).
* **Disaster Recovery:** Automated AWS Backup plan that snapshots the RDS instance in `us-east-1` and copies it to `us-west-1` (Cross-Region).

## 🌟 Key Features
* **Hybrid Storage:** Separates hot data (DB) from cold media (S3) for cost optimization.
* **Containerization:** Fully Dockerized application for consistent deployment across environments.
* **Secure Access:** Uses IAM Roles (Least Privilege) instead of hardcoded AWS keys.
* **Modern UI:** Responsive dashboard with Grid View and Toggle functionality.

## 🛠 Tech Stack
* **Language:** PHP 8.1
* **Infrastructure:** Terraform (Planned) / AWS Console
* **Container:** Docker
* **Dependencies:** AWS SDK for PHP (via Composer)

## 🚀 How to Run (Docker)
1. **Clone the repo:**
   ```bash
   git clone [https://github.com/YOUR_USERNAME/employee-directory.git](https://github.com/YOUR_USERNAME/employee-directory.git)
   cd employee-directory
   ```
2. **Configure Database:**
   Rename db-config.sample.php to db-config.php and add your RDS credentials.

3. **Run with Docker:** 
   ```bash
   docker build -t employee-app .
   docker run -d -p 8080:80 employee-app  
   http://server_ip:8080 
   ```






