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

# Exercise 1: Bug hunt

Web Development 1

---

<!-- class: lead -->

## Goal

- The Mad Libs form turns eight words into a funny train-ride story
- The story is built in the browser by `createMadLib` in `mad-libs.js`; no API
- Right now the form doesn't work: the JavaScript has bugs
- Find them and fix them

---

## Work in pairs

- Pair-program on all 4 bugs
- **Driver**: types
- **Navigator**: reads along, checks the console, suggests what to try
- Swap roles after each bug

---

## Instructions

1. `docker compose up`, open `http://localhost`
2. Open DevTools (F12) → **Console**
3. There are **4 bugs**, all in `app/public/assets/js/`. Fix them **one at a time**:
   1. Read the console error; click the file name to see the line
   2. Fix that bug
   3. Reload (Ctrl+F5) and check the console again

---

## Instructions (continued)

- Some errors only show up when you submit the form
  - Fill in **all eight words** and click the button
- Only fix the bugs
  - Don't add features or rewrite the code

---

## Hints

In the order the console shows the bugs; each names a JavaScript lesson slide.

1. **`async` and `await`**: `await` only works in a certain kind of function. Look at the function that contains the `await`.
2. **JavaScript modules / `export` and `import`**: the browser loads each import as a file. Look at the request that fails and compare the path with the real file name.

---

## Hints (continued)

3. **Interacting with the DOM / Example: read an input on click**: `getElementById` returns `null` when no element has that id. Compare the ids in `main.js` with the ids in the form.
4. **Variables: `var`, `let` and `const`**: a `const` can't be reassigned. Is the line that reassigns it needed at all?

---

## Done when

- All eight words filled in → a green alert with the story
- An empty field → a yellow alert "Please fill in all words"
- The console shows no errors
- The **Network** tab shows no request to `/api/mad-libs`

---

<!-- class: invert -->

# Solution

---

<!-- class: lead -->

## Step 1: `async` handler

Error (on page load):

```text
Uncaught SyntaxError: Unexpected reserved word
```

`await` only works in an `async` function; the handler isn't `async`. In `main.js`:

```js
// before
madLibForm.addEventListener("submit", (e) => {
// after
madLibForm.addEventListener("submit", async (e) => {
```

---

## Step 2: import path

Error (on page load):

```text
GET http://localhost/assets/js/mad-libs net::ERR_ABORTED 404 (Not Found)
```

There is no file called `mad-libs`; relative imports need `.js`. In `main.js`:

```js
// before
import { createMadLib } from "./mad-libs";
// after
import { createMadLib } from "./mad-libs.js";
```

---

## Step 3: element id

Error (on submit):

```text
Uncaught TypeError: Cannot read properties of null (reading 'value')
```

No element has the id `emotion`; the input's id is `emotionInput`. In `main.js`:

```js
// before
const emotionInput = document.getElementById("emotion");
// after
const emotionInput = document.getElementById("emotionInput");
```

---

<style scoped>
  section {
    font-size: 24px;
  }
</style>

## Step 4: reassigning a `const`

Error (on submit):

```text
Uncaught TypeError: Assignment to constant variable.
```

`noun` is a `const`. The line isn't needed, so **delete it** (don't change `const` to `let`). In `main.js`:

```js
// before
  const emotion = readWord(emotionInput);
  noun = noun.toLowerCase();
// after
  const emotion = readWord(emotionInput);
```

Reload, fill in all eight words and submit: the story shows and the console is clean.
