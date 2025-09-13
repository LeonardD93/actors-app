# 🎭 Actors App (Laravel + OpenAI, Docker)

A simple **Laravel app** where users submit a short description of an actor.  
The backend validates the input, calls the **OpenAI Responses API** to extract structured fields, stores the results in **MySQL**, and displays all past submissions.

---

## ✨ Features

- **Submission Form**: email + actor description (with helper text).
- **Validation**:
  - Email and description are required and unique.
  - Description uniqueness is ensured via `description_hash` (SHA-256).
- **OpenAI Extraction**:
  - Extracts `first_name`, `last_name`, `address`, `height`, `weight`, `gender`, `age`.
- **Custom Error Handling**:
  - If `first_name`, `last_name`, or `address` cannot be extracted:
    ```
    Please add first name, last name, and address to your description.
    ```

---

## 📄 Pages

- `/` → Tailwind + Vue (CDN) submission form  
- `/submissions` → Tailwind server-rendered table of past entries  

---

## 📡 API Endpoints

- **GET** `/api/actors/prompt-validation`  
  Returns the exact prompt template sent to OpenAI.

- **POST** `/api/submissions`  
  - Validates input  
  - Calls OpenAI  
  - Stores extracted data  

---

## 🚀 Requirements

- Docker  
- Docker Compose  

---

## ⚡ Installation

Repository: [github.com/LeonardD93/actors-app](https://github.com/LeonardD93/actors-app)

### 1) Clone the repository

```bash

# Clone via HTTPS
git clone https://github.com/LeonardD93/actors-app.git
cd actors-app

# Or via SSH
git clone git@github.com:LeonardD93/actors-app.git
cd actors-app

```

### 2) Configure environment

Copy the template `.env` and update it:

```bash

cp .env.example .env

```

Add your OpenAI settings:

```bash

OPENAI_API_KEY=...        # Your OpenAI API key
OPENAI_MODEL=gpt-5-nano
# (optional)
OPENAI_BASE_URL=https://api.openai.com

```

### 3) Start containers

```bash

docker compose up -d --build

```

- Nginx → [http://localhost:8080](http://localhost:8080)  
- MySQL → host port **3307** (container: `db:3306`)


### 4) Link the `.env` file into Laravel

```bash

ln -s ../.env laravel/.env

```

### 5) Install PHP dependencies with Composer

```bash

docker compose exec app bash -lc "cd laravel && composer install"

```


### 6) Generate app key & run migrations

```bash

docker compose exec app bash -lc "cd laravel && php artisan key:generate --force && php artisan migrate"

```

---

## 🌐 Access the app

- Form → [http://localhost:8080/](http://localhost:8080/)  
- Submissions table → [http://localhost:8080/submissions](http://localhost:8080/submissions)

---

## 🔧 API Usage

### Get the OpenAI prompt template

```bash

curl -s http://localhost:8080/api/actors/prompt-validation

```

### Create a new submission

```bash

curl -X POST http://localhost:8080/api/submissions \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{
    "email": "john@example.com",
    "description": "John Doe, 35, male, lives at 123 Main St, Los Cristianos. Height 190 cm, weight 90 kg."
  }'

```

**Expected responses**:

- `201 Created` → record stored (UI redirects to `/submissions`)  
- `422` → validation errors (duplicate/invalid inputs)  
- `422` → specific error message if name/address missing  

---

## 📂 Project structure

- `docker-compose.yml`, `Dockerfile`, `.env`, `.env.example`  
- `nginx/default.conf`  
- `laravel/` (Laravel app lives here)  
  - `.env` → symlink to `../.env`  
  - `app/Services/OpenAiExtractor.php` → OpenAI (Responses API + structured outputs)  
  - `app/Http/Controllers/SubmissionController.php` → single controller for web+API  
  - `resources/views/submissions/create.blade.php` → Tailwind + Vue form (CDN)  
  - `resources/views/submissions/index.blade.php` → Tailwind SSR table  

---

## 🧑‍💻 Development commands

Rebuild & start containers:

```bash

docker compose down
docker compose up -d --build

```

---

## 🤖 Notes on OpenAI

- Endpoint used: `POST /v1/responses` (Responses API)  
- **Structured Outputs**:  
  - `text.format` with `type: json_schema`, `name`, `strict: true`, and draft-07 schema  
- With `gpt-5-nano` → **do not send** unsupported params like `temperature`, `top_p`  
- JSON output is parsed from `output[*].content[*].text`

### Common issues

- **401/403** → check `OPENAI_API_KEY` and project setup  
- **400 Unsupported parameter: response_format** → use `text.format` instead  
- **400 Missing required parameter: text.format...** → ensure `name`, `strict`, `schema` are set  
- **MySQL UNIQUE error on TEXT** → handled via `description_hash` (`CHAR(64) UNIQUE`, SHA-256)  
- **Frontend shows extraction error despite OpenAI response** → check parsing of `output[*].content[*].text` with `json_decode`  

---

## 📜 License

MIT
