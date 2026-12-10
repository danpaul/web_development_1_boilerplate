# Exercise 2: Connecting to the API

In exercise 1 the story was built in the browser. Now the story comes from the server: the browser sends the eight words as JSON to `POST /api/mad-libs`, the PHP controller checks them and answers with the story as JSON. The route, the service (which picks one of three train-ride stories) and the form are already there. The code that sends and reads the JSON is missing on both sides.

## Work in pairs

- **Student A: front end.** Switch the import in `main.js` and write `createMadLib` in `app/public/assets/js/mad-libs-api.js`.
- **Student B: back end.** Finish `create` in `app/src/Controllers/MadLibController.php`.
- When you're both done, **explain your solution to each other**: what your code sends or receives, and why.

## Start

1. Both of you start from the solved exercise 1 (pull or sync it).
2. Student A: in `app/public/assets/js/main.js`, change the import so it uses the API client:

   ```js
   import { createMadLib } from "./mad-libs-api.js";
   ```

## Front-end TODOs (student A, `mad-libs-api.js`)

`createMadLib({...})` keeps its name and parameters. Write its body:

- Send the eight words to `POST /api/mad-libs` with `fetch` (method, a `Content-Type: application/json` header, and a `JSON.stringify` body).
- Read the response body with `response.json()`.
- If the server can't be reached or the response isn't JSON, `throw new Error("Something went wrong")`.
- If `response.ok` is `false`, throw an `Error` with the response's `error` message (or "Something went wrong").
- Return the story from the response.

`main.js` already shows a thrown error's message in a red alert.

## Back-end TODOs (student B, `MadLibController::create`)

- Read the raw request body (`php://input`) and decode the JSON into an associative array called `$data` (`json_decode(..., true)`).
- Send `{"error": "Invalid JSON"}` as JSON (`echo json_encode(...)`).
- Send `{"error": "Please fill in all words"}` as JSON.
- Send `{"story": ...}` as JSON, with the story from `$this->madLibService->create($words)`.

Already written: the `Content-Type: application/json` header, the `is_array` check, the validation loop and the `http_response_code(...)` calls.

## Lesson slides to review (AJAX lesson)

- **POST requests with Fetch** (student A)
- **Handling form submit** (student A)
- **Working with data on the server** (student B)
- **Sending JSON to the browser** (student B)

## Test

Back end (student B), with `docker compose up` running, in Git Bash:

```sh
curl -i -X POST http://localhost/api/mad-libs -H "Content-Type: application/json" -d '{"noun":"cow","pluralNoun":"stroopwafels","adjective":"sticky","verb":"dance","animal":"goose","food":"bitterbal","number":"42","emotion":"proud"}'
```

- The body above → `200` with `{"story":"..."}` containing all eight words.
- `-d 'not json'` → `400` with `{"error":"Invalid JSON"}`.
- The same body without `"noun":"cow",` → `400` with `{"error":"Please fill in all words"}`.

Front end (student A), in the browser with DevTools open:

- Submit all eight words → **Network** tab shows `POST /api/mad-libs` with a JSON request payload and a `{"story": ...}` response.
- API errors show in a red alert (before student B is done, you'll see "Something went wrong").

## Done when

- The app behaves like at the end of exercise 1 (story, "Please fill in all words", no console errors), but the story now comes from `POST /api/mad-libs`.
- You've explained your solution to each other.

---

# Solution

## Step 1: switch the import (front end)

In `app/public/assets/js/main.js`, change:

```js
import { createMadLib } from "./mad-libs.js";
```

to:

```js
import { createMadLib } from "./mad-libs-api.js";
```

## Step 2: `createMadLib` (front end)

In `app/public/assets/js/mad-libs-api.js`, replace the TODO comments with:

```js
  let response;
  let data;
  try {
    response = await fetch("/api/mad-libs", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        noun,
        pluralNoun,
        adjective,
        verb,
        animal,
        food,
        number,
        emotion,
      }),
    });
    data = await response.json();
  } catch {
    // Server unreachable, or the response is not JSON (e.g. the plain-text 405/500).
    throw new Error("Something went wrong");
  }

  if (!response.ok) {
    throw new Error(data.error || "Something went wrong");
  }

  return data.story;
```

## Step 3: read the JSON body (back end)

In `app/src/Controllers/MadLibController.php`, replace the first TODO in `create` with:

```php
        $data = json_decode(file_get_contents('php://input'), true);
```

## Step 4: send the JSON responses (back end)

Replace each of the other three TODOs with its `echo json_encode(...)` line:

```php
            echo json_encode(['error' => 'Invalid JSON']);
```

```php
                echo json_encode(['error' => 'Please fill in all words']);
```

```php
        echo json_encode(['story' => $this->madLibService->create($words)]);
```

Test again with `curl` and in the browser.
