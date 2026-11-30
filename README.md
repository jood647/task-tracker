# Student Task Tracker
A web-based task management application built with**Laravel** for **COMP-315 (Web Applications)** at Jazan University. It allows students to organize and track their academic tasks and projects through full CRUD operations.

## Team Members
*Student 1 Jood Ali – 202501303
*Student 2 Shahd Omar – 202503282
*Student 3 Nouf Awaji – 202502765
*Student 4 Jory Wadia – 202504588
*Student 5 Layan Abdullah - 202503299
## Technologies Used
* **Backend: Laravel Framework (PHP)
* **Frontend: HTML5, Bootstrap 5, Blade Templating Engine
* **Database: SQLite & Eloquent ORM

## Project Setup & Installation
1. Extract or clone the project folder into your local server directory (e.g., C:\xampp\htdocs\task-tracker).
2. Open the terminal inside the project folder and install dependencies (if vendor is not included):
composer install

3. Copy `.env.example` to `.env` and generate the application key:
   copy .env.example .env
   php artisan key:generate
4. Run the database migrations to create the `tasks` table:
   php artisan migrate
5. Start the local development server:
   php artisan serve
6. Open your browser and visit `http://127.0.0.1:8000`.

## Database Schema
The application uses a single `tasks` table defined via Laravel Migrations (`create_tasks_table.php`):

| Column Name | Data Type | Description |
| :--- | :--- | :--- |
| `id` | BigInteger (PK) | Auto-incrementing unique task ID |
| `title` | String | Task or project title (Required) |
| `is_completed` | Boolean | Task completion status (Default: `false` / `0`) |
| `created_at` | Timestamp | Date and time when the task was created |
| `updated_at` | Timestamp | Date and time when the task was last updated |

## Usage Instructions
1. **Add a Task (Create):** Type the task or project name into the input field and click **Add**.
2. **View Tasks (Read):** All saved tasks are automatically listed in the main table.
3. **Mark as Done / Undo (Update):** Click **Done** next to a task to mark it as completed (strikethrough), or click **Undo** to revert its status.
4. **Delete a Task (Delete):** Click **Delete** to permanently remove a task from the database.
