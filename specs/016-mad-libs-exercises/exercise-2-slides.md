---
marp: true
theme: default
paginate: true
---

<style>
@media screen {
  /* Hide not current fragments */
  [data-marpit-fragment]:not([data-marpit-fragment]:current) {
    display: none;
  }
}
</style>

<!-- class: invert -->

# Exercise 2: Connecting to the API

Web Development 1

---

<!-- class: lead -->

## Goal

- In exercise 1 the story was built in the browser
- Now it comes from the server:
  - the browser sends the eight words as JSON to `POST /api/mad-libs`
  - the PHP controller checks them and answers with the story as JSON
- Route, service and form are already there
- The code that sends and reads the JSON is missing on both sides

---

## Work in pairs

- **Student A: front end**
  - switch the import in `main.js`
  - write `createMadLib` in `app/public/assets/js/mad-libs-api.js`
- **Student B: back end**
  - finish `create` in `app/src/Controllers/MadLibController.php`
- When you're both done, **explain your solution to each other**

---

## Start

1. Both: start from the solved exercise 1 (pull or sync it)
2. Student A: in `main.js`, switch the import to the API client:

```js
import { createMadLib } from "./mad-libs-api.js";
```

---

## Front-end TODOs (student A, `mad-libs-api.js`)

Keep the name and parameters of `createMadLib({...})`; write its body:

- `fetch` `POST /api/mad-libs`: method, `Content-Type: application/json` header, `JSON.stringify` body
- Read the body with `response.json()`
- Server unreachable or not JSON → `throw new Error("Something went wrong")`
- `response.ok` is `false` → throw an `Error` with the response's `error` (or "Something went wrong")
- Return the story

---

## Back-end TODOs (student B, `MadLibController::create`)

- Read `php://input` and decode the JSON into an associative array `$data` (`json_decode(..., true)`)
- Send `{"error": "Invalid JSON"}` as JSON (`echo json_encode(...)`)
- Send `{"error": "Please fill in all words"}` as JSON
- Send `{"story": ...}` with the story from `$this->madLibService->create($words)`

Already written: the JSON header, the `is_array` check, the validation loop, the `http_response_code(...)` calls.

---

## Lesson slides to review (AJAX lesson)

- **POST requests with Fetch** (student A)
- **Handling form submit** (student A)
- **Working with data on the server** (student B)
- **Sending JSON to the browser** (student B)

---

## Test: back end (student B)

With `docker compose up` running, in Git Bash:

```sh
curl -i -X POST http://localhost/api/mad-libs \
  -H "Content-Type: application/json" \
  -d '{"noun":"cow","pluralNoun":"stroopwafels","adjective":"sticky","verb":"dance","animal":"goose","food":"bitterbal","number":"42","emotion":"proud"}'
```

- The body above → `200` `{"story":"..."}` with all eight words
- `-d 'not json'` → `400` `{"error":"Invalid JSON"}`
- Without `"noun":"cow",` → `400` `{"error":"Please fill in all words"}`

---

## Test: front end (student A)

In the browser with DevTools open:

- Submit all eight words → **Network** tab shows `POST /api/mad-libs`
  - JSON request payload
  - `{"story": ...}` response
- API errors show in a red alert
  - before student B is done: "Something went wrong"

---

## Done when

- The app behaves like at the end of exercise 1
  - story, "Please fill in all words", no console errors
- But the story now comes from `POST /api/mad-libs`
- You've explained your solution to each other

---

<!-- class: invert -->

# Solution

---

<!-- class: lead -->

## Step 1: switch the import (front end)

In `app/public/assets/js/main.js`:

```js
// before
import { createMadLib } from "./mad-libs.js";
// after
import { createMadLib } from "./mad-libs-api.js";
```

---

<style scoped>
  section {
    font-size: 20px;
  }
</style>

## Step 2: `createMadLib` (front end, 1/2)

In `mad-libs-api.js`, replace the TODO comments with:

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
```

---

## Step 2: `createMadLib` (front end, 2/2)

```js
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

---

## Step 3: read the JSON body (back end)

In `MadLibController::create`, replace the first TODO with:

```php
        $data = json_decode(file_get_contents('php://input'), true);
```

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## Step 4: send the JSON responses (back end)

Replace each of the other three TODOs with its line:

```php
            // TODO: send {"error": "Invalid JSON"} as JSON.
            echo json_encode(['error' => 'Invalid JSON']);

                // TODO: send {"error": "Please fill in all words"} as JSON.
                echo json_encode(['error' => 'Please fill in all words']);

        // TODO: send {"story": ...} as JSON, ...
        echo json_encode(['story' => $this->madLibService->create($words)]);
```

Test again with `curl` and in the browser.
