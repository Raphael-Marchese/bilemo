# BileMo 

BileMo is a B2B API built with **Symfony**, dedicated to providing high-quality mobile phone data for our partners. This project is containerized using **Docker** and secures its endpoints using **LexikJWTAuthenticationBundle**.

## 📋 Prerequisites

* [Docker](https://www.docker.com/) & Docker Compose
* [Git](https://git-scm.com/)

## 🚀 Installation

### 1. Clone the repository

```bash
git clone git@github.com:Raphael-Marchese/bilemo.git
cd bilemo
```

### 2. Environment Configuration

Before building the project, you must configure your local environment variables (Database credentials, JWT Passphrase, etc.).

1.  Create your local configuration file by copying the example:
    ```bash
    cp .env .env.local
    ```
2.  Open `.env.local` and modify the variables to match your environment (e.g., `DATABASE_URL` if you aren't using the default Docker service names).

### 3. Build & Start Docker

Build the images and start the containers in the background:

```bash
docker compose build
docker compose up -d
```

> **Note:** Ensure ports `8000` (API) and `3306` (Database) are not already in use on your machine.

---

## ⚙️ Setup & Database

Once the containers are running, you need to set up the database and generate the security keys.

*Run the following commands inside your PHP container (e.g., `docker compose exec php bash`) or locally if you have PHP installed:*

### 1. Database Migration & Fixtures

Initialize the database schema and load the fixtures data:

```bash
# Create schema
php bin/console doctrine:migrations:migrate

# Load fixtures
php bin/console doctrine:fixtures:load
```

### 2. 🔐 JWT Configuration (LexikJWT)

This API uses JSON Web Tokens (JWT) for authentication. You must generate the SSL keys used to sign and verify the tokens.

```bash
php bin/console lexik:jwt:generate-keypair
```

> **Important:** This command will generate a public and private key in the `config/jwt/` directory. **Do not commit these keys** to the repository if you are in a production environment.

---

## 🛠 Usage

You can now access the API docs endpoints.

* **Documentation:** `http://localhost:8000/api/docs` 

### Authentication Flow

1. **Login:** POST to `/api/login_check` with this content to receive a token :

    ```
   {
        "username" : "client@amazon.com",
        "password" : "password123"
   }
    ```

2. **Request:** Add the header `Authorization: Bearer <your_token>` to access protected resources.