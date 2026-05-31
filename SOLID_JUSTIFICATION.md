# SOLID Justification

This project uses simple classes so the design stays close to the covered topics:
OOP PHP, MVC, REST, ORM, namespaces, and basic dependency injection.

## S - Single Responsibility

Each class has one main job.

- `Core\Http\Request` reads request data.
- `Core\Http\Response` prepares status codes, headers, JSON, redirects, and body output.
- `Core\Http\Router` matches the HTTP method and path to a controller action.
- `Core\Database\Connection` manages the PDO connection.
- `Core\Database\QueryBuilder` builds and runs SQL through `Connection`.
- `Core\Database\Model` provides shared ORM methods.
- `App\Controllers\TaskController` handles task API requests.
- `App\Models\Task` represents the `tasks` table and validates task data.

The controller does not write SQL. The model does not handle HTTP responses.

## O - Open/Closed

Core classes can be extended without rewriting the application code.

- A new model can extend `Core\Database\Model` and only set its table name.
- A new controller can be added and registered in `routes/web.php`.
- A new view file can be rendered through `Core\View\Engine`.
- `Connection::make()` already uses a `match` expression for database driver selection.

Example:

```php
class Task extends Model
{
    protected static string $table = 'tasks';
}
```

The base ORM code stays the same when new models are added.

## L - Liskov Substitution

Child classes can be used through the behavior of their parent class.

`Task` extends `Model`, so it can use the same ORM methods:

```php
Task::all();
Task::find($id);
Task::create($data);
$task->save();
$task->delete();
```

Any future model that extends `Model` can use the same CRUD behavior.

## I - Interface Segregation

Methods are kept small and focused so classes only use what they need.

- Controllers can call `getPostParams()` without needing file upload data.
- Routes call one controller action at a time, such as `index()`, `show()`, `store()`, `update()`, or `delete()`.
- The ORM keeps read methods (`all`, `find`, `where`) separate from write methods (`create`, `save`, `delete`).

This avoids large methods that force every class to know about unrelated features.

## D - Dependency Inversion

The framework uses a small dependency injection container in `Core\Container\Container`.

The application bootstraps shared services in `public/index.php` and `Core\Application`,
then the container creates controller objects when a route is matched.

Examples:

```php
$this->container->singleton(Request::class, fn() => $this->request);
$this->container->singleton(Response::class, fn() => $this->response);
```

Database setup is also injected into the ORM base model:

```php
$connection = Connection::make($dbConfig);
Model::setConnection($connection);
```

Because of this, controllers do not create PDO connections and do not manage database setup.

## Summary

The framework follows MVC separation:

- Model: `Task` and the base ORM model
- View: `Core\View\Engine` and files in `app/Views`
- Controller: `HomeController` and `TaskController`

The active MVP uses plain PHP views for the browser CRUD pages.
Validation is done in `App\Models\Task`, not in HTML.
