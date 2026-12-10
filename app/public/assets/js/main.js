// createMadLib builds the story from the eight words.
import { createMadLib } from "./mad-libs";

// Look up the form inputs, the form and the result box.
const nounInput = document.getElementById("nounInput");
const pluralNounInput = document.getElementById("pluralNounInput");
const adjectiveInput = document.getElementById("adjectiveInput");
const verbInput = document.getElementById("verbInput");
const animalInput = document.getElementById("animalInput");
const foodInput = document.getElementById("foodInput");
const numberInput = document.getElementById("numberInput");
const emotionInput = document.getElementById("emotion");
const madLibForm = document.getElementById("madLibForm");
const result = document.getElementById("result");

// Reads an input's value without the surrounding spaces.
const readWord = (input) => input.value.trim();

// On submit: stop the page reload, read the words and show the story.
madLibForm.addEventListener("submit", (e) => {
  e.preventDefault();

  const noun = readWord(nounInput);
  const pluralNoun = readWord(pluralNounInput);
  const adjective = readWord(adjectiveInput);
  const verb = readWord(verbInput);
  const animal = readWord(animalInput);
  const food = readWord(foodInput);
  const number = readWord(numberInput);
  const emotion = readWord(emotionInput);
  noun = noun.toLowerCase();

  // Show a warning if any word is empty.
  if (
    !noun ||
    !pluralNoun ||
    !adjective ||
    !verb ||
    !animal ||
    !food ||
    !number ||
    !emotion
  ) {
    result.className = "alert alert-warning";
    result.textContent = "Please fill in all words";
    return;
  }

  // Build the story and show it, or show the error.
  try {
    const story = await createMadLib({
      noun,
      pluralNoun,
      adjective,
      verb,
      animal,
      food,
      number,
      emotion,
    });
    result.className = "alert alert-success";
    result.textContent = story;
  } catch (error) {
    result.className = "alert alert-danger";
    result.textContent = error.message;
  }
});
