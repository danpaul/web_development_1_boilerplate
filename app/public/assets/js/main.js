import { createMadLib } from "./mad-libs.js";

const nounInput = document.getElementById("nounInput");
const adjectiveInput = document.getElementById("adjectiveInput");
const verbInput = document.getElementById("verbInput");
const generateButton = document.getElementById("generateButton");
const result = document.getElementById("result");

const readWord = (input) => input.value.trim();

generateButton.addEventListener("click", async () => {
  const noun = readWord(nounInput);
  const adjective = readWord(adjectiveInput);
  const verb = readWord(verbInput);

  if (!noun || !adjective || !verb) {
    result.className = "alert alert-warning";
    result.textContent = "Please fill in all words";
    return;
  }

  result.className = "alert alert-success";
  result.textContent = createMadLib({ noun, adjective, verb });
});
