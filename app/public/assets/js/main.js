import { createMadLib } from "./mad-libs.js";

// Word name → id of the input it comes from.
const fields = {
  noun: "nounInput",
  pluralNoun: "pluralNounInput",
  adjective: "adjectiveInput",
  verb: "verbInput",
  animal: "animalInput",
  food: "foodInput",
  number: "numberInput",
  emotion: "emotionInput",
};

const generateButton = document.getElementById("generateButton");
const result = document.getElementById("result");

const readWord = (id) => document.getElementById(id).value.trim();

generateButton.addEventListener("click", async () => {
  const words = {};
  for (const [name, id] of Object.entries(fields)) {
    words[name] = readWord(id);
  }

  if (Object.values(words).some((word) => !word)) {
    result.className = "alert alert-warning";
    result.textContent = "Please fill in all words";
    return;
  }

  result.className = "alert alert-success";
  result.textContent = await createMadLib(words);
});
