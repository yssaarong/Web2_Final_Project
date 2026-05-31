# Task Manager - PHP MVC Framework

A simple PHP 8.3 MVC framework with a plain PHP Task Manager CRUD app.

The project keeps the code close to the topics covered: OOP PHP, MVC, REST routes,
ORM-style models, PSR-4 autoloading, and simple backend validation.

## Project Structure

```text
app/
  Controllers/
    HomeController.php
    TaskController.php
  Models/
    Task.php
  Views/
core/
  Container/
    Container.php
  Database/
    Connection.php
    Model.php
    QueryBuilder.php
  Http/
    Request.php
    Response.php
    Router.php
  View/
    Engine.php
config/
  app.php
  database.php
public/
  index.php
routes/
  web.php
composer.json
init_db.php
SOLID_JUSTIFICATION.md
```

## Setup

1. Install Composer dependencies.

```bash
composer install
```

2. Create the SQLite database.

```bash
php init_db.php
```

3. Start the PHP server.

```bash
php -S localhost:8000 -t public
```

## Routes

```text
GET     /                  Home page
GET     /tasks             List all tasks
GET     /tasks/create      Show create form
POST    /tasks             Create a task
GET     /tasks/{id}        Show one task
GET     /tasks/{id}/edit   Show edit form
POST    /tasks/{id}        Update a task without PUT support
PUT     /tasks/{id}        Update a task
DELETE  /tasks/{id}        Delete a task
POST    /tasks/{id}/delete Delete a task without DELETE support
```

## Pages

Open `http://localhost:8000` in the browser.

- Use `/tasks` to view all tasks.
- Use `/tasks/create` to add a task.
- Use `/tasks/{id}` to view one task.
- Use `/tasks/{id}/edit` to update a task.
- Use the delete button to remove a task.

## Backend Validation

Validation is handled in `App\Models\Task`, not in HTML:

- `title` is required.
- `title` must not be more than 255 characters.
- `status` must be `pending` or `completed`.

Invalid form submissions return to the form and show the backend errors.

## ORM Usage

The base ORM model is in `core/Database/Model.php`.

Examples used by the app:

```php
Task::all();
Task::find($id);
Task::create($data);
$task->save();
$task->delete();
```

Controllers use the model methods instead of writing SQL directly.

## Notes

- `public/index.php` is the front controller and the only entry point.
- `composer.json` defines PSR-4 autoloading for `Core\` and `App\`.
- SQLite is used so the project stays simple.
- The UI is intentionally plain HTML with no CSS.
- Forms do not use HTML `required` or `maxlength`; validation is done in PHP.
