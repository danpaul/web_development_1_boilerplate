// Fills the train-ride story with the given words and returns the text.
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
  // Fill the template with the words. Nothing is sent to the server.
  return (
    `This morning I took the train from Amsterdam Centraal to Haarlem. ` +
    `Of course NS announced a delay because of a ${noun} on the tracks. ` +
    `While we waited, a conductor walked through the carriage handing out free ${pluralNoun}. ` +
    `The carriage was so ${adjective} that half the passengers started to ${verb}. ` +
    `Next to me, a ${animal} was calmly eating a ${food} as if this happened every day. ` +
    `After ${number} minutes we finally left, and everyone cheered. ` +
    `I still made it to Inholland before my first class, feeling very ${emotion}. Almost.`
  );
}
