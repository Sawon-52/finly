# Finly

A lightweight SaaS Personal Finance & Budget Tracker built from scratch using **Pure PHP (OOP MVC)**, **PostgreSQL**, and **Docker**.

> **Status:** In active development (learning-focused build without frameworks).

## Tech Stack
- **Backend:** PHP 8.3 (Pure OOP & Custom MVC)
- **Database:** PostgreSQL 16
- **Environment:** Docker & Docker Compose

## Core Goals (v1)
- Multi-user authentication & isolated user data (SaaS-ready)
- Income & expense transaction tracking
- Category-based monthly budgets
- Clean MVC architecture with direct SQL queries

## Local Setup (Another PC)

### Prerequisites
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (with Docker Compose)
- Git

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/<your-username>/finly.git
   cd finly
   ```

2. **Create environment file**
   - Linux / macOS / Git Bash:
     ```bash
     cp .env.example .env
     ```
   - Windows PowerShell:
     ```powershell
     Copy-Item .env.example .env
     ```

3. **Set database password in `.env`**
   Open `.env` and set a password for `DB_PASSWORD`:
   ```env
   DB_PASSWORD=your_password_here
   ```

4. **Build and start the Docker containers**
   ```bash
   docker compose up -d --build
   ```

5. **Verify everything is running**
   ```bash
   docker compose ps
   ```
   Then open **`http://localhost:8080`** in your browser. You should see PHP 8.3 and **PostgreSQL: Connected**.

### Database Client (DBeaver / pgAdmin)
- **Host:** `localhost`
- **Port:** `5432`
- **Database:** `finly_DB`
- **Username:** `finly_user`
- **Password:** *(same `DB_PASSWORD` you set in `.env`)*

### Useful Commands
- Stop containers (keeps database data): `docker compose down`
- Stop containers and reset database volume: `docker compose down -v`
- View logs: `docker compose logs -f`
