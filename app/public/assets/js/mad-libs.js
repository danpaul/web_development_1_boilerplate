// Sends the words to the API and returns the story it builds.
export async function createMadLib({
  noun,
  pluralNoun,
  adjective,
  verb,
  animal,
  food,
  number,
  emotion,
}) {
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
}
