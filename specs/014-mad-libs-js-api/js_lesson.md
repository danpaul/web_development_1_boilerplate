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

# JavaScript

Web Development 1 – Lecture 5

---

<!-- class: lead -->

## Today

- Announcements
  - Status check
  - Check-in regarding proposals

---

## Learning objectives

By the end of this lecture you can:

- Describe where JavaScript comes from and where it is used today
- Add JavaScript to a page and view its output in the console
- Select, change, add and remove page elements through the DOM
- Run code in response to events

---

## Contents

- JavaScript history, usage and applications
- Syntax
- Working with the DOM and events

---

## What do we know already?

What are your experiences with JavaScript?

---

<!-- class: invert -->

# JavaScript: history and usage

---

<!-- class: lead -->

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## A bit of history

![bg contain right:30%](./assets/brendan_eich.png)

- **Created in 1995** by Brendan Eich, so scripts could run in the Netscape Navigator web browser.
- **JScript:** Microsoft reverse-engineered it in 1996 and introduced JScript. Differences between browser implementations plagued web developers ever since.
- **ECMAScript:** JavaScript has been standardised as ECMAScript. Since 2015, HTML5, CSS3 and ES6 make up the basic toolset for client-side web development.

---

## Usage

![bg contain right:45% Stack Overflow Developer Survey 2026, all respondents: JavaScript is the most used language at 62.0%, ahead of SQL, HTML/CSS and Python at about 58%, with TypeScript at 43.8%](./assets/stackoverflow_languages_2026.svg)

- JavaScript is widespread: most developers work with it, or have worked with it.
- It is often described as the most popular language, which the Stack Overflow Developer Survey has confirmed for many years now.
- TypeScript (superset of JavaScript) is also widely used

<!--
Source: Stack Overflow Developer Survey 2026, "Programming, scripting, and markup languages", all respondents (n = 14,099): https://survey.stackoverflow.co/2026/technology/data/languages
The 2026 results have no separate "professional developers" tab. Note TypeScript (43.8%) compiles to JavaScript, so the JS ecosystem share is even larger.
-->

---

## Current applications of JavaScript

- In this lecture, we discuss JavaScript as it applies to scripting in web pages.
- JavaScript has more uses:
  - Server-side scripting, specifically on the Node.js platform
  - Mobile and desktop apps, through frameworks such as React Native, Cordova and Electron

---

## Quiz

Before we talk further about syntax, please visit:

[https://www.w3schools.com/quiztest/quiztest.asp?qtest=JS](https://www.w3schools.com/quiztest/quiztest.asp?qtest=JS)

And share your score!

---

<!-- class: invert -->

# Syntax

---

<!-- class: lead -->

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## Syntax

- Based on Java (which is based on C) and various other languages, notably Self for its OO implementation. Notable features are weak and dynamic typing.
- **Prototype OO:** the original OO implementation of JavaScript is quite different from Java and C#. It started out with a prototype-based syntax, where objects are based on other objects, not on classes.
- **Classes:** classes were introduced in 2015 (!) with the ES6 standard, but already in 2012 TypeScript was released to provide a more "type-safe" alternative.

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## Variables: `var`, `let` and `const`

<div style="display:grid;grid-template-columns:3fr 2fr;gap:24px">
<div>

```js
var oldStyle = "avoid"; // function-scoped, can be redeclared
let count = 0; // block-scoped, can be reassigned
const name = "Alice"; // block-scoped, cannot be reassigned

if (true) {
  var a = 1;
  let b = 2;
}
console.log(a); // 1
console.log(b); // ReferenceError: b is not defined

count = count + 1; // fine
name = "Bob"; // TypeError: Assignment to constant variable
```

</div>
<div>

- `var` is the original keyword. It ignores `{ }` blocks, which causes bugs.
- `let` and `const` (ES6, 2015) are scoped to the block, like Java and C#.
- **Rule of thumb:** use `const` by default, `let` when the value changes, and never `var`.

</div>
</div>

<!--
let and const were added in ES2015 (ES6). var is still valid, and you'll see it in older code and tutorials.
-->

---

## Check: `const` and arrays

Does this code work, or does it throw an error?

```js
const fruits = ["apple", "banana"];
fruits.push("cherry");
console.log(fruits);
```

<!--
Answer: it works and logs ["apple", "banana", "cherry"].
const stops you from reassigning the variable (fruits = [...] throws), but the array or object it points to can still change.
-->

---

<style scoped>
  section {
    font-size: 20px;
  }
</style>

## Destructuring objects and arrays

<div style="display:grid;grid-template-columns:3fr 2fr;gap:24px">
<div>

```js
const user = { name: "Alice", age: 21, city: "Haarlem" };

// Object destructuring: match on property name
const { name, age } = user;
console.log(name, age); // Alice 21

// Rename and set a default value
const { city: town, country = "NL" } = user;

// Array destructuring: match on position
const [first, second] = ["red", "green", "blue"];
console.log(first); // red

// Swap two variables
let x = 1,
  y = 2;
[x, y] = [y, x];

// Destructure function parameters
function greet({ name }) {
  return `Hi ${name}!`;
}
```

</div>
<div>

- Unpack values into variables in one line.
- Objects unpack by **property name**, arrays by **position**.
- Very common in modern code, for example with API data and React props.

</div>
</div>

<!--
Destructuring was added in ES2015 (ES6). PHP has a similar feature for arrays: [$a, $b] = $array;
-->

---

<style scoped>
  section {
    font-size: 20px;
  }
</style>

## Anonymous and arrow functions

<div style="display:grid;grid-template-columns:3fr 2fr;gap:24px">
<div>

```js
// Named function
function add(a, b) {
  return a + b;
}

// Anonymous function stored in a variable
const subtract = function (a, b) {
  return a - b;
};

// Arrow function (lambda)
const multiply = (a, b) => a * b;

// Arrow function with a body
const divide = (a, b) => {
  if (b === 0) return null;
  return a / b;
};

// Passed as a callback
const doubled = [1, 2, 3].map((n) => n * 2); // [2, 4, 6]
button.addEventListener("click", () => console.log("Clicked!"));
```

</div>
<div>

- Functions are values: store them in variables and pass them to other functions.
- Arrow functions (ES6) are a short syntax, similar to lambdas in C# and Java.
- With one expression and no `{ }`, the result is returned automatically.
- You'll use them all the time as callbacks for events and array methods.

</div>
</div>

<!--
Arrow functions were added in ES2015 (ES6). One difference beyond syntax: arrow functions don't get their own `this`, they use the `this` of the surrounding code. Mention only if students ask; it matters more once they work with classes.
-->

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## `async` and `await`

<div style="display:grid;grid-template-columns:3fr 2fr;gap:24px">
<div>

```js
// Old style: chained callbacks with .then()
fetch("/api/products")
  .then((response) => response.json())
  .then((products) => console.log(products))
  .catch((error) => console.error(error));

// Modern style: async/await
async function loadProducts() {
  try {
    const response = await fetch("/api/products");
    const products = await response.json();
    console.log(products);
  } catch (error) {
    console.error(error);
  }
}

loadProducts();
```

</div>
<div>

- Network requests take time. JS doesn't block the page while it waits.
- `fetch()` returns a **Promise**: a value that arrives later.
- `await` pauses the `async` function until the Promise is done, so the code reads top to bottom.
- Handle errors with a normal `try`/`catch`.

</div>
</div>

<!--
Promises were added in ES2015, async/await in ES2017. fetch() is a browser API, not part of the language itself.
We'll use fetch next time when we combine JavaScript with PHP.
-->

---

## 2 ways to use JavaScript

On a web page, we can use JavaScript between script tags:

```html
<script>
  // some code goes here
</script>
```

Or by including a separate `.js` file containing the code:

```html
<script src="somejavascriptfile.js"></script>
```

---

## JavaScript modules

- Big projects don't fit in one `.js` file, but many plain `<script>` tags share **one global scope**: names can clash.
- A **module** is a `.js` file with its own scope. It shares only what it `export`s.
- Other modules `import` what they need.
- Works natively in all modern browsers, no build tools needed:

```html
<script type="module" src="./assets/js/main.js"></script>
```

<!--
ES modules (ESM) were standardised in ES2015 and have been supported in all major browsers since around 2018.
Before that, people used patterns like IIFEs, or bundlers (webpack etc.) to combine files. Bundlers like Vite still exist, but we don't need them to use modules.
Only the entry file needs a script tag; the browser fetches the imported files itself.
-->

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## `export` and `import`

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
<div>

`assets/js/cart.js`

```js
// Named exports: share several things
export const VAT = 0.21;

export function totalPrice(items) {
  const sum = items.reduce((t, i) => t + i.price, 0);
  return sum * (1 + VAT);
}

// Not exported: private to this file
function log(message) {
  console.log(`[cart] ${message}`);
}

// Default export: one "main" thing per file
export default class Cart {
  items = [];
}
```

</div>
<div>

`assets/js/main.js`

```js
// Named imports use { } and the exact name
import { totalPrice, VAT } from "./cart.js";

// Default import: no { }, you pick the name
import Cart from "./cart.js";

// Rename with "as"
import { totalPrice as total } from "./cart.js";

const cart = new Cart();
cart.items.push({ name: "Mug", price: 10 });
console.log(totalPrice(cart.items)); // 12.1
```

</div>
</div>

<!--
Point out: log() is not exported, so main.js can't use it. That's the "own scope" benefit.
Named vs default: named exports are easier to search and refactor; many teams prefer named exports only.
You can also import everything as an object: import * as cart from "./cart.js";
-->

---

<style scoped>
  section {
    font-size: 23px;
  }
</style>

## What changes with `type="module"`

- **Paths:** start with `./` or `../` and include `.js`.
  `import ... from "cart"` fails, `from "./cart.js"` works.
- **Needs a web server:** opening the HTML file directly (`file://`) blocks modules. Use `localhost`.
- **Deferred:** runs after the HTML is parsed, so the DOM is ready.
- **Own scope:** top-level variables are not globals, so `onclick="doSomething()"` in HTML can't see them. Use `addEventListener`.
- **Strict mode** is always on, and each module runs only once, even if imported many times.
- **Top-level `await`** works: no `async` function needed.

<!--
"cart" without ./ is a "bare specifier". Browsers only resolve those with an import map (<script type="importmap">), which is how you'd use npm-style names without a bundler. Mention it, don't go deep.
file:// fails in Chrome because module scripts are fetched with CORS and a file:// page has a null origin. Our Docker setup serves from localhost, so this is fine.
Deferred: same as adding the defer attribute to a classic script.
Top-level await links back to the async/await slide: const products = await (await fetch("/api/products")).json(); works directly in a module.
-->

---

## Check: why doesn't this work?

```html
<script type="module" src="./assets/js/main.js"></script>
<button onclick="addToCart()">Add to cart</button>
```

```js
// main.js
import { totalPrice } from "cart.js";

function addToCart() {
  /* ... */
}
```

<!--
Answer: two problems.
1. "cart.js" is a bare specifier: it must be "./cart.js".
2. addToCart lives in the module's own scope, so the inline onclick can't find it. Give the button an id and use document.querySelector(...).addEventListener("click", addToCart) inside main.js.
-->

---

## Viewing JS output

- To output using JS, use `console.log("some message or data");`
- You can view this output in the Chrome inspector, under the Console tab.

![w:850 Chrome DevTools Console tab showing console.log output with the file and line number of each message](./assets/chrome_console.png)

---

<!-- class: invert -->

# Working with the DOM and events

---

<!-- class: lead -->

## Interacting with the DOM

JavaScript is often used to interact with the DOM of a web page, that is: dynamically add, remove or modify page elements.

Example of element modification:

```html
<p id="changeMe">This will change!</p>

<script>
  document.getElementById("changeMe").innerHTML = "Hello World!";
</script>
```

---

## Responding to events

To run code in response to an event, we can write JavaScript in the standard HTML event attributes (`onclick`, `onchange`, `onmouseover`, `onload` and so on).

You could call a function:

```html
<button onclick="callFunction()">Click me!</button>
```

Or write the script code inline:

```html
<button onclick="this.innerHTML='Hello!'">Click me!</button>
```

---

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## Element modification

Elements can be retrieved with:

- `document.getElementById(id)`
- `document.getElementsByTagName(name)`
- `document.getElementsByClassName(name)`

Every element has:

- `.innerHTML`
- Any `.attribute` that the actual HTML element has (`img` has `.src`, `a` has `.href`, all have `.style` and so on)

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## Example: read an input on click

<div style="display:grid;grid-template-columns:3fr 2fr;gap:24px">
<div>

```html
<label for="nameInput">Your name:</label>
<input id="nameInput" type="text" />
<button id="greetButton">Greet me</button>
<p id="output"></p>

<script>
  const input = document.getElementById("nameInput");
  const button = document.getElementById("greetButton");
  const output = document.getElementById("output");

  button.addEventListener("click", () => {
    output.textContent = `Hello, ${input.value}!`;
  });
</script>
```

</div>
<div>

![w:420 Browser showing a "Your name" input containing Alice and a Greet me button, with the text "Hello, Alice!" displayed below](./assets/greeting_demo.png)

- `.value` reads what the user typed.
- `addEventListener("click", ...)` runs the arrow function on every click.
- `.textContent` shows the text as plain text, not HTML.

</div>
</div>

<!--
Full demo: assets/greeting_demo.html. Open it and try it live.
Why textContent and not innerHTML: user input in innerHTML is interpreted as HTML, so typing <img src=x onerror=alert(1)> would run code (XSS). textContent is safe for user input.
addEventListener is the preferred alternative to the onclick attribute from the previous slides, and it also works inside modules.
-->

---

<style scoped>
  section {
    font-size: 22px;
  }
</style>

## Adding and removing elements

<div style="display:grid;grid-template-columns:3fr 2fr;gap:24px">
<div>

```js
function addElement() {
  // create a new div element
  const newDiv = document.createElement("div");

  // and give it some content
  const newContent = document.createTextNode("Hi there and greetings!");

  // add the text node to the newly created div
  newDiv.appendChild(newContent);

  // add the newly created element and its content into the DOM
  const currentDiv = document.getElementById("div1");
  document.body.insertBefore(newDiv, currentDiv);
}
```

```html
<div id="div1">The text above has been created dynamically.</div>
```

</div>
<div>

This function:

- Creates a div
- Creates a text node
- Adds the text to the div
- Adds the div to the body (above `div1`)

</div>
</div>

---

## Adding and removing elements: methods

These methods add and remove elements to and from the page:

- `document.createElement(tagName)`
- `parent.appendChild(child)`
- `parent.removeChild(child)`
- `parent.replaceChild(newChild, oldChild)`
- `document.write(text)` (legacy, avoid)

---

<style scoped>
  section {
    font-size: 20px;
  }
</style>

## Using a template literal to create nested HTML

<div style="display:grid;grid-template-columns:3fr 1fr;gap:24px">
<div>

```js
// Use arrow function with a template literal to create HTML structure
const cardHTML = (description) => `
    <div class="col-md-6 col-xxl-4">
        <div class="card">
            <div class="card-body">
                <p>${description}</p>
            </div>
        </div>
    </div>
`;

// Function to convert HTML string to DOM element
function createElementFromHTML(htmlString) {
  // Template element is an invisible container for HTML
  const template = document.createElement("template");
  template.innerHTML = htmlString.trim();
  return template.content.firstChild;
}

// Create a new card element using functions created above
const element = createElementFromHTML(cardHTML("Dynamic text goes here!"));

// Append the new element to the body
document.body.appendChild(element);
```

</div>
<div>

- JS supports template literals (backticks).
- They can be multi-line and allow interpolating variables with `${...}`.
- This example uses one to create nested HTML and add it to the DOM.

</div>
</div>

---

## Homework

For now, continue with your end assignment. Try to get a significant feature working, for example:

- Image uploading
- Shopping cart
- Searching/filtering data

Next time we'll combine JavaScript with PHP.

---

## Recap

- JavaScript started in the browser in 1995 and is standardised as ECMAScript.
- Add it with a `<script>` tag, preferably linking a separate `.js` file, and debug with `console.log`.
- Use `getElementById()` and friends to find elements, then change `.innerHTML`, attributes and styles.
- Create elements with `createElement()` or template literals, and react to events with `addEventListener()`.

---

<!-- class: invert -->

# Any questions?
