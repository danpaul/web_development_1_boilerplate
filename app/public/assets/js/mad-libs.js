// Fills the train-ride story with the given words and returns the text.
export function createMadLib({ noun, adjective, verb }) {
  return (
    `This morning I took the train from Amsterdam Centraal to Haarlem. ` +
    `Of course NS announced a delay because of a ${noun} on the tracks. ` +
    `The carriage was so ${adjective} that half the passengers started to ${verb}. ` +
    `Twenty minutes later we finally left, and I still made it to Inholland before my first class. Almost.`
  );
}
