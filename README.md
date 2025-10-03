[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/fMt3UYt0)
[![Open in Visual Studio Code](https://classroom.github.com/assets/open-in-vscode-2e0aaae1b6195c2367325f4f02e2d04e9abb55f0b24a779b69b11b9e10269abc.svg)](https://classroom.github.com/online_ide?assignment_repo_id=20688975&assignment_repo_type=AssignmentRepo)
# Base MVC

This project contains a basic setup of MVC (Model View Controller) architecture. It helps you develop faster, organize code logically, and reuse components.

## Components

| Functionality | Description | Location |
| ----------- | ----------- | ----------- |
| Routing | Decides what to do with a URL and routes to the appropriate Controller | /app.php |
| Controller | Receives a request to a method, fetches data from the model and sends it to the correct view | /Controllers/ |
| Models | Communicates with the database, executes SQL commands and returns results | /Models |
| Views | Contains the content or part of the content of a page | /views/... |
| Templates | Contains the complete layout of the page | /views/_layout/... |

## Installation

Install the required packages via [composer](https://getcomposer.org/).

```
ddev composer install
```

## Router

New pages or accessible URLs must be created via the router class. Routes can be created in `routes.php`

Here you build the URL and route it to the corresponding controller and one of its methods. Variable elements in the URL can be added via regular expressions.

For example:

```
$router->get('/characters/(\d+)', 'App\Controllers\Characters@detail');
```

> For routing I use an external library. 
> [More information about the possibilities can be found on the GitHub page](https://github.com/bramus/router)

## Controller

This controller routes the request to the appropriate method. Characters@detail means that for the URL http://localhost:8888/characters/1, the `detail` method is called in the `Characters` controller with parameter '1'.

A controller is responsible for examining the request and sending the final response.

You can do validation of data from the request URI or via a form ($_POST).
Additionally, you can also retrieve data from cookies or the session.

Depending on the type of page, the controller will need to fetch data. For example, via one or more models. E.g: `Character::find($id)`

With the help of views and the necessary data, the response HTML will be built via the `loadView` method from the `BaseController`.

```
<?php

namespace App\Controllers;
use App\Models\Character;

class Characters extends BaseController {

    public function detail ($id) {
        $character = Character::find($id);

        $this->loadView('detail', [
            'character' => $character
        ]);
    }

}
```

## Model

A model is a representation of an object from our database. In many cases, a table will have a corresponding model. If we create an empty model class and derive it from the `BaseModel`, it already contains basic methods like `getAll`, `find` or `delete`.

If we don't want these default methods, we need to create a new method in this newly created model. If you want to create a method that is usable for all models, this can be done in the `BaseModel`.

```
<?php
namespace App\Models;

class Character extends BaseModel {
    public function getCharactersByFaction($faction) {
        // custom code...
    }
}
```

## Views

The view is called from the Controller or from another view. It represents the HTML of the page.

This contains only the data, not the complete HTML. This is in the template.

Below is an example of the view `/views/detail.php`.

```
<h1><?= htmlspecialchars($character['name']); ?></h1>
<p><strong>Species:</strong> <?= htmlspecialchars($character['species']); ?></p>
<p><strong>Homeworld:</strong> <?= htmlspecialchars($character['homeworld']); ?></p>
<p><strong>Faction:</strong> <?= htmlspecialchars($character['faction']); ?></p>
<p><?= htmlspecialchars($character['description']); ?></p>
```

### Layouts

The layout encompasses the complete HTML structure with `<head>` and `<body>`. The variable `$content` is replaced by the content of the view that was called from the controller. You can modify this in `/views/_layout/main.php`. You can pass a different layout as the 3rd parameter in loadView.

```
<!DOCTYPE html>
<html lang="en">
<head>
    ...
</head>
<body>
    <main>
        <?= $content; ?>
    </main>
</body>
</html>
```
