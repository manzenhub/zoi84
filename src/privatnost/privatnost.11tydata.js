// Zaštita ličnih podataka: svaki dokument tipa "stranica" dobija svoju podstranicu
export default {
  tags: "privatnost",
  layout: "legal.njk",
  eleventyComputed: {
    permalink: (d) => (d.tip && d.tip !== "stranica" ? false : `${d.page.fileSlug}.html`),
  },
};
