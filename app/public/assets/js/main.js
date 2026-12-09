import { createMadLib } from "./mad-libs-api.js";

const nounInput = document.getElementById("nounInput");
const pluralNounInput = document.getElementById("pluralNounInput");
const adjectiveInput = document.getElementById("adjectiveInput");
const verbInput = document.getElementById("verbInput");
const animalInput = document.getElementById("animalInput");
const foodInput = document.getElementById("foodInput");
const numberInput = document.getElementById("numberInput");
const emotionInput = document.getElementById("emotionInput");
const madLibForm = document.getElementById("madLibForm");
const result = document.getElementById("result");

const readWord = (input) => input.value.trim();

madLibForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const noun = readWord(nounInput);
  const pluralNoun = readWord(pluralNounInput);
  const adjective = readWord(adjectiveInput);
  const verb = readWord(verbInput);
  const animal = readWord(animalInput);
  const food = readWord(foodInput);
  const number = readWord(numberInput);
  const emotion = readWord(emotionInput);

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
