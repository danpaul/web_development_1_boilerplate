# Exercise 1: Bug hunt

The Mad Libs form should turn eight words into a funny train-ride story. In this exercise the story is built in the browser by `createMadLib` in `mad-libs.js`; no API is used. Right now the form doesn't work: the JavaScript has bugs. Your job is to find and fix them.

## Work in pairs

Pair-program on all 4 bugs: one of you types (the driver), the other reads along, checks the console and suggests what to try (the navigator). Swap roles after each bug.

## Instructions

1. Start the app with `docker compose up` and open `http://localhost`.
2. Open DevTools (F12) and go to the **Console** tab.
3. There are **4 bugs**, all in `app/public/assets/js/`. Fix them **one at a time**:
   1. Read the error in the console. Click the file name next to it to see the line.
   2. Fix that bug.
   3. Reload the page (Ctrl+F5) and look at the console again.
4. Some errors only show up when you submit the form. Fill in **all eight words** and click the button.
5. Only fix the bugs. Don't add features or rewrite the code.

## Hints

Each hint names the slide in the JavaScript lesson that helps you, in the order the console shows the bugs.

1. **`async` and `await`**: `await` only works in a certain kind of function. Look at the function that contains the `await`.
2. **JavaScript modules / `export` and `import`**: the browser loads each import as a file from the server. Look at the request that fails and compare the path with the real file name.
3. **Interacting with the DOM / Example: read an input on click**: `getElementById` returns `null` when no element has that id. Compare the ids in `main.js` with the ids in the form.
4. **Variables: `var`, `let` and `const`**: a `const` can't be reassigned. Is the line that reassigns it needed at all?

## Done when

- All eight words filled in → a green alert with the story.
- An empty field → a yellow alert "Please fill in all words".
- The console shows no errors.
- The **Network** tab shows no request to `/api/mad-libs` (the story is built in the browser).

---

# Solution

Fix the bugs in this order; after each fix, reload the page to see the next error.

## Step 1: `async` handler

Error (on page load):

```text
Uncaught SyntaxError: Unexpected reserved word
```

In a module, `await` is a reserved word that only works inside an `async` function (this is Chrome's message; Firefox says "await is only valid in async functions, async generators and modules"). The submit handler uses `await createMadLib(...)`, but the arrow function isn't `async`. In `main.js`, change:

```js
madLibForm.addEventListener("submit", (e) => {
```

to:

```js
madLibForm.addEventListener("submit", async (e) => {
```

## Step 2: import path

Error (on page load):

```text
GET http://localhost/assets/js/mad-libs net::ERR_ABORTED 404 (Not Found)
```

The browser requests the import path exactly as written, and there is no file called `mad-libs`. Relative imports need the `.js` extension. In `main.js`, change:

```js
import { createMadLib } from "./mad-libs";
```

to:

```js
import { createMadLib } from "./mad-libs.js";
```

## Step 3: element id

Error (on submit):

```text
Uncaught TypeError: Cannot read properties of null (reading 'value')
```

`readWord` reads `input.value`, but `emotionInput` is `null`: the form has no element with the id `emotion`. The input's id is `emotionInput`. In `main.js`, change:

```js
const emotionInput = document.getElementById("emotion");
```

to:

```js
const emotionInput = document.getElementById("emotionInput");
```

## Step 4: reassigning a `const`

Error (on submit):

```text
Uncaught TypeError: Assignment to constant variable.
```

`noun` is a `const`, so it can't get a new value. The line isn't needed (the story uses the word as typed), so **delete it**; don't change `const` to `let`. In `main.js`, change:

```js
  const emotion = readWord(emotionInput);
  noun = noun.toLowerCase();
```

to:

```js
  const emotion = readWord(emotionInput);
```

Reload, fill in all eight words and submit: the story shows in a green alert and the console has no errors.
