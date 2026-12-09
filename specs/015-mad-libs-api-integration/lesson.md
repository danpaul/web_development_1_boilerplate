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

# AJAX

Web Development 1 – Lecture 6

---

<!-- class: lead -->

## Learning objectives

By the end of this lecture you can:

- Explain what AJAX, SPAs and APIs are
- Build a PHP endpoint that returns JSON
- Load JSON with `fetch()` and display it on the page safely
- Send form data to the server as JSON and read it in PHP

---

## Contents

- AJAX, SPAs and APIs
- REST APIs and JSON
- Fetching data on the client
- Sending data to the server

---

<!-- class: invert -->

# AJAX, SPAs and APIs

---

<!-- class: lead -->

## AJAX and SPAs

- **AJAX** = Asynchronous JavaScript and XML.
- A term for loading or sending data with JavaScript, instead of a full server round trip to load a new page.
- A **SPA** (Single Page Application) is one HTML page where JavaScript provides all functionality, using these techniques.
- **This term:** implement AJAX on our website.
- **Next term:** create a SPA with a framework such as Vue.

<!--
Despite the name, almost nobody uses XML for this any more: JSON has replaced it.
-->

---

## Some examples

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px">
<div>

- Microsoft 365
- Gmail
- Google Maps
- Google Drive
- OneDrive

</div>
<div>

- WhatsApp Web
- Facebook
- Instagram
- X (Twitter)
- Reddit

</div>
<div>

- YouTube
- Netflix
- Airbnb
- GitHub
- Trello

</div>
</div>

And many more…

<!--
Ask students to open one of these with DevTools > Network > Fetch/XHR and watch the requests appear while they click around. The page never fully reloads.
-->

---

## API

- **API** = Application Programming Interface, a general term.
- A way for one program to communicate with another program.
- Everything can have APIs: operating systems, games, web apps, browsers, business software, payment providers…
- Today we use two types of API:
  - **REST APIs:** web apps send and receive data (no formatting, just the data).
  - **Web APIs:** the browser lets you use features of the device, like the camera or location.

---

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## Browser Web APIs

Web APIs give JavaScript access to browser (and OS) features. MDN lists them all: [https://developer.mozilla.org/en-US/docs/Web/API](https://developer.mozilla.org/en-US/docs/Web/API)

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px">
<div>

- Clipboard
- Drag and Drop
- **Fetch**
- File
- Fullscreen

</div>
<div>

- Gamepad
- Geolocation
- History
- IndexedDB
- Screen Orientation

</div>
<div>

- Vibration
- Web Storage
- WebSockets
- Web Workers
- `XMLHttpRequest`

</div>
</div>

<!--
Today we only need Fetch. XMLHttpRequest is the older way to do AJAX; you'll still see it in old code and tutorials.
Some APIs are not supported in every browser (Battery Status, Vibration). Check the browser compatibility table at the bottom of each MDN page.
-->

---

<!-- class: invert -->

# REST APIs and JSON

---

<!-- class: lead -->

## How a REST API fits in

![w:900 Diagram: the client sends GET, POST, PUT or DELETE requests to a REST API, the REST API talks to the database, and returns JSON or XML to the client](./assets/rest_api_flow.png)

- The **backend** receives and sends data through a REST API.
- The **frontend** talks to this API with JavaScript.

---

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## JSON

Data between backend and frontend is usually exchanged as **JSON** (JavaScript Object Notation).

<div style="display:grid;grid-template-columns:3fr 2fr;gap:24px">
<div>

```json
{
  "employees": [
    { "firstName": "John", "lastName": "Doe" },
    { "firstName": "Anna", "lastName": "Smith" },
    { "firstName": "Peter", "lastName": "Jones" }
  ]
}
```

</div>
<div>

- `{ }` the main object
- `[ ]` an array
- 3 individual objects, each with key/value pairs

</div>
</div>

<!--
Keys must be in double quotes. No trailing commas, no comments, no functions: JSON is data only.
-->

---

## Example: a public REST API

- JSONPlaceholder is a free fake REST API for testing: [https://jsonplaceholder.typicode.com/](https://jsonplaceholder.typicode.com/)
- [https://jsonplaceholder.typicode.com/posts](https://jsonplaceholder.typicode.com/posts) returns a JSON array of all posts.
- [https://jsonplaceholder.typicode.com/posts/1](https://jsonplaceholder.typicode.com/posts/1) returns one post, the post with id 1.
- We can also make these requests with an API client such as Postman or Insomnia.
- **Can we create an API endpoint like this for our own project?**

<!--
Open both endpoints in the browser and show the raw JSON. Firefox and Chrome both have a JSON viewer ("pretty print").
Point out the pattern: /posts is the collection, /posts/1 is a single item from it.
Then send the same GET request from Postman or Insomnia. An API client also lets you send POST, PUT and DELETE requests, which a browser address bar can't do.
JSONPlaceholder fakes writes: a POST returns a response but nothing is saved.
-->

---

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## Generating JSON with PHP

Convert objects and arrays to and from JSON with `json_encode()` and `json_decode()`.

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
<div>

```php
<?php
$myObj = new stdClass();
$myObj->name = "John";
$myObj->age = 30;
$myObj->city = "New York";

$myJSON = json_encode($myObj);

echo $myJSON;
```

</div>
<div>

Output:

```json
{ "name": "John", "age": 30, "city": "New York" }
```

</div>
</div>

Docs: [https://www.php.net/manual/en/function.json-encode](https://www.php.net/manual/en/function.json-encode)

<!--
The new stdClass() line is needed since PHP 8: assigning a property to an undefined variable throws an error.
-->

---

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## Sending JSON to the browser

- Echoing `json_encode()` data sends it back to the client (the browser).
- Set the `Content-Type` header so the client knows it's JSON.

```php
$article = ["id" => 1, "title" => "Sample Article", "content" => "This is a sample article."];
header('Content-Type: application/json');
echo json_encode($article);
```

Result at `localhost/api/article`:

```json
{ "id": 1, "title": "Sample Article", "content": "This is a sample article." }
```

<!--
header() must be called before any output, otherwise PHP gives a "headers already sent" warning.
-->

---

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## Note: JSON and private properties

`json_encode()` skips private properties, but that's easy to fix. Implement the `JsonSerializable` interface:

```php
class Article implements \JsonSerializable
{
    private int $id;
    private string $title;

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
}
```

Docs: [https://www.php.net/manual/en/class.jsonserializable.php](https://www.php.net/manual/en/class.jsonserializable.php)

<!--
get_object_vars($this) called inside the class returns private properties too, so every property ends up in the JSON.
The ": mixed" return type avoids a deprecation notice since PHP 8.1.
You can also return a hand-picked array, for example to leave out a password hash.
-->

---

<!-- class: invert -->

# Fetching data on the client

---

<!-- class: lead -->

## Switching to the client side

- We can call an API endpoint from a HTML page, using JavaScript.
- We could also call it from:
  - A desktop application
  - A mobile app
  - Another web application backend
- These are out of scope for today.

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## The Fetch API

<div style="display:grid;grid-template-columns:3fr 2fr;gap:24px">
<div>

```js
// With .then() chaining
fetch("https://swapi.dev/api/people/1")
  .then((response) => response.json())
  .then((data) => {
    console.log("Output: ", data);
  })
  .catch((error) => console.error(error));

// The same with async/await
async function loadPerson() {
  try {
    const response = await fetch("https://swapi.dev/api/people/1");
    const data = await response.json();
    console.log("Output: ", data);
  } catch (error) {
    console.error(error);
  }
}
```

</div>
<div>

- `fetch()` is the easy way to call a server from JavaScript.
- It returns a **Promise**.
- `response.json()` parses the JSON body into a JS object.
- Both styles do the same thing. For new projects, prefer async/await. For existing projects, try to maintain consistency.

</div>
</div>

<!--
Link back to the Browser Web APIs slide: Fetch was one of the APIs in that list.
Point out the function chaining and the Promise response object. async/await was covered last week in the JavaScript lecture.
fetch() only rejects on network errors. A 404 or 500 still resolves, so check response.ok in real code.
-->

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## CORS: what's happening?

Let's load data from our API with JavaScript:

```js
fetch("http://localhost/api/article")
  .then((res) => res.json())
  .then((out) => {
    console.log("Output: ", out);
  })
  .catch((err) => console.error(err));
```

Result:

![w:880 Console error: Access to fetch at http://localhost/api/article from origin 'null' has been blocked by CORS policy: No 'Access-Control-Allow-Origin' header is present on the requested resource](./assets/cors_error.png)

<!--
Origin 'null' here means the test page was opened as a file (file://), not from a web server.
-->

---

## The CORS problem

- By default, browsers block cross-origin requests other than so-called simple requests.
- This is intended: JavaScript on `site-a.com` should not be able to make requests to `site-b.com`. That would open up some interesting security risks.
- A backend developer should always specify the origins that requests are allowed to come from.
- Read more: [https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS](https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS)

<!--
CORS = Cross-Origin Resource Sharing. An origin is scheme + host + port, so http://localhost:8080 and http://localhost are different origins.
Two fixes for the assignment (let students find them first):
1. Serve the page from the same origin as the API (the boilerplate's article.js is already served by the same server).
2. Let the API allow the origin: header('Access-Control-Allow-Origin: http://localhost:8080'); Avoid "*" for anything that uses cookies or logins.
-->

---

## Generating markup from JS: reminder

![bg contain right:35% Man on a sofa saying "I'm just having a bit of a hard time visualizing it"](./assets/hard_time_visualizing.gif)

Earlier we used a few key methods to select elements and add new content to the page:

- `document.getElementById("...")` to select an element by id
- `element.innerHTML = "<div>foo</div>";` to add an HTML string inside another element
- Template literals to create an HTML string with data mixed in (next slide)

---

<style scoped>
  section {
    font-size: 20px;
  }
</style>

## Template literal example

```js
function articleCard(article) {
  return `
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <h5 class="card-title mb-0">${article.title}</h5>
          <span class="badge bg-primary">${article.category}</span>
        </div>
        <div class="text-muted small mb-3">
          <span class="me-3">By ${article.author}</span>
          <span>Published: ${article.publishedDate}</span>
        </div>
        <p class="card-text">${article.content}</p>
        <div class="d-flex gap-2">
          <a href="article/${article.id}" class="btn btn-outline-primary btn-sm">Read More</a>
          <button class="btn btn-outline-danger btn-sm" onclick="deleteArticle(${article.id})">Delete</button>
        </div>
      </div>
    </div>
  `;
}
```

<!--
Bootstrap card markup with the article data mixed in. Ask: what happens if an article title contains <script> or an <img onerror=...>? That leads into the next slide.
-->

---

## XSS prevention in JS

- In PHP we use `htmlspecialchars()` to sanitize output, so nobody can add malicious scripts to our page.
- The same risk exists in JavaScript when you put data into `innerHTML`.
- Use `textContent` for plain text.
- When you need HTML, sanitize it with a library like DOMPurify: [https://github.com/cure53/DOMPurify](https://github.com/cure53/DOMPurify)

```js
container.innerHTML = DOMPurify.sanitize(articleCard(article));
```

<!--
XSS = Cross-Site Scripting. DOMPurify strips scripts and event handler attributes such as onerror and onclick.
Note this also strips the onclick="deleteArticle(...)" from the previous slide's template. Use addEventListener for buttons instead, as we saw last week.
-->

---

## Check: is this safe?

```js
const response = await fetch("/api/articles");
const articles = await response.json();

articles.forEach((article) => {
  list.innerHTML += `<li>${article.title}</li>`;
});
```

<!--
Answer: no. The titles come from the database, so a user could have saved a title like <img src=x onerror=alert(1)>. innerHTML would run it.
Fix: create the li with document.createElement and set textContent, or sanitize the HTML with DOMPurify.
Data from "our own" API is still user input.
-->

---

<!-- class: invert -->

# Sending data to the server

---

<!-- class: lead -->

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## POST requests with Fetch

You can also send POST requests, to submit data to the server without a page refresh:

```js
const data = { username: "example" };

const response = await fetch("https://example.com/profile", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify(data),
});
// ...and of course some result and error handling
```

Study the docs: [Using the Fetch API – MDN](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch)

<!--
JSON.stringify turns a JS object into a JSON string. It's the opposite of response.json() / JSON.parse.
-->

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## Handling form submit

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
<div>

To handle a form submit in JS:

1. Get a reference to the form (e.g. `document.getElementById`)
2. Stop the normal submit with `e.preventDefault()`
3. Get the data out of each field with `element.value`
4. Put the data in a JS object
5. Convert it to JSON
6. Send it to the API with `fetch`

</div>
<div>

```js
form.addEventListener("submit", async function (e) {
  e.preventDefault(); // Prevent default form submission

  const formData = {
    title: document.getElementById("title").value.trim(),
    //... other fields
  };
  //... use the fetch API to send data to the server
});
```

</div>
</div>

<!--
Demo this live.
-->

---

## Working with data on the server

![bg contain right:35% Data, the android from Star Trek, standing in front of a supercomputer](./assets/data.jpg)

Unlike form data, JSON posted to PHP is **not** in `$_POST`. Read and parse the request body directly:

```php
// Get the request body and decode it
// into an associative array
$data = json_decode(
    file_get_contents('php://input'),
    true
);
```

<!--
php://input is a read-only stream with the raw request body.
The second argument (true) gives an associative array instead of a stdClass object.
json_decode returns null if the body is not valid JSON, so check for that before using $data.
-->

---

## Check: why is `$_POST` empty?

```js
fetch("/api/articles", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ title: "Hello" }),
});
```

```php
var_dump($_POST); // array(0) {}
```

<!--
Answer: PHP only fills $_POST for form encodings (application/x-www-form-urlencoded and multipart/form-data). For a JSON body, read php://input and json_decode it, as on the previous slide.
-->

---

## Demo: sending form data as JSON

![w:500 America Online dial-up connection screen showing "Dialing..."](./assets/aol_dialing.gif)

<!--
Demo code: web_development_1_demo_code\2025_week_06
-->

---

## API development and testing

![bg contain right:35% A printer printing a page that says TEST](./assets/test_print.gif)

- An API client like Insomnia or Postman lets you save requests and data while you build endpoints.
- No more filling in the same form data over and over while testing.
- Insomnia: [https://insomnia.rest/](https://insomnia.rest/)
- Postman: [https://www.postman.com/](https://www.postman.com/)

<!--
VS Code also has extensions for this (REST Client, Thunder Client) if students prefer to stay in the editor.
-->

---

## Recap

- AJAX loads and sends data with JavaScript without reloading the page.
- A REST API exchanges data, usually as JSON.
- PHP: `json_encode()` plus a `Content-Type: application/json` header.
- JS: `fetch()` and `response.json()` to load, `JSON.stringify()` to send.
- CORS blocks cross-origin requests unless the server allows them.
- Sanitize API data before you put it in `innerHTML`, and read posted JSON from `php://input`.

<!--
Link each bullet back to the learning objectives.
-->

---

<!-- class: invert -->

# Any questions?
