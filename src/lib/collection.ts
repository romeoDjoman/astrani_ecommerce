export interface Variant {
  id: string;
  name: string;
  leather: string;
  swatch: string;
  img: string;
}

export interface Product {
  slug: string;
  name: string;
  tagline: string;
  desc: string;
  story: string;
  price: string;
  construction: string;
  sole: string;
  origin: string;
  details: string[];
  variants: Variant[];
}

export const products: Product[] = [
  {
    slug: "florentin",
    name: "Le Florentin",
    tagline: "Signature de la Maison",
    desc: "Mocassin à tige pleine fleur, cousu Blake, semelle cuir naturel.",
    story:
      "Né dans l'atelier de Firenze en 1923, Le Florentin est notre silhouette fondatrice. Sa tige basse, ses coutures sellier apparentes et sa patine à la main en font la référence absolue du mocassin de luxe.",
    price: "€ 890",
    construction: "Cousu Blake — point sellier main",
    sole: "Cuir naturel tanné végétal, demi-semelle caoutchouc",
    origin: "Fabriqué dans les Marches, Italie",
    details: [
      "Cuir pleine fleur de veau florentin, tannage végétal 7 mois",
      "Tige montée sur forme en hêtre pendant 12 heures",
      "Doublure chevreau naturel non teint",
      "Finition à la cire d'abeille et cirage à la main",
      "Numérotée et signée par l'artisan",
    ],
    variants: [
      {
        id: "florentin-cognac",
        name: "Cognac",
        leather: "Veau Florentin",
        swatch: "#8B5E3C",
        img: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80",
      },
      {
        id: "florentin-noir",
        name: "Noir",
        leather: "Veau Box",
        swatch: "#1A1A1A",
        img: "https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?w=800&q=80",
      },
      {
        id: "florentin-miel",
        name: "Miel",
        leather: "Veau Naturel",
        swatch: "#C8944A",
        img: "https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=800&q=80",
      },
    ],
  },
  {
    slug: "romano",
    name: "Le Romano",
    tagline: "L'élégance romaine",
    desc: "Mocassin à mors pénélope, cuir de veau grainé, semelle double.",
    story:
      "Inspiré des mocassins portés sur les terrasses romaines des années 1950, Le Romano se distingue par son mors pénélope tressé à la main et sa semelle double cousue Goodyear pour un confort exceptionnel.",
    price: "€ 1 050",
    construction: "Cousu Goodyear — mors pénélope tressé main",
    sole: "Double semelle cuir, trépointe cousue main",
    origin: "Fabriqué à Rome, Italie",
    details: [
      "Cuir de veau grainé pleine fleur — tannage chrome-free",
      "Mors en métal doré 24 carats avec pénélope tressée main",
      "Contrefort renforcé pour maintien parfait",
      "Semelle double — longévité garantie 10 ans",
      "Édition limitée à 200 paires par saison",
    ],
    variants: [
      {
        id: "romano-tabac",
        name: "Tabac",
        leather: "Veau Grainé",
        swatch: "#6B4226",
        img: "https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=800&q=80",
      },
      {
        id: "romano-bordeaux",
        name: "Bordeaux",
        leather: "Veau Lisse",
        swatch: "#6B1D2B",
        img: "https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=800&q=80",
      },
      {
        id: "romano-naturel",
        name: "Naturel",
        leather: "Veau Box",
        swatch: "#D4B896",
        img: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80",
      },
    ],
  },
  {
    slug: "veneziano",
    name: "Le Veneziano",
    tagline: "Légèreté vénitienne",
    desc: "Mocassin souple, tige nappa agneau, semelle cuir ultra-fine.",
    story:
      "Le Veneziano incarne la légèreté des mocassins portés pieds nus sur les ponts vénitiens. Sa tige en nappa d'agneau d'une souplesse incomparable et sa semelle ultra-fine de 4 mm en font le compagnon idéal des journées d'été.",
    price: "€ 750",
    construction: "Monté sans couture — collé et cousu main",
    sole: "Semelle cuir 4 mm — finition bordeaux",
    origin: "Fabriqué à Venise, Italie",
    details: [
      "Nappa d'agneau sélectionnée pour sa douceur exceptionnelle",
      "Semelle ultra-fine 4 mm — sensation pieds nus",
      "Sans doublure pour légèreté maximale",
      "Teinture à la main en 3 passes successives",
      "Conditionnement en pochon en lin naturel",
    ],
    variants: [
      {
        id: "veneziano-ivoire",
        name: "Ivoire",
        leather: "Nappa Agneau",
        swatch: "#F5EDD6",
        img: "https://images.unsplash.com/photo-1494032688392-0a5f1f181f0f?w=800&q=80",
      },
      {
        id: "veneziano-kaki",
        name: "Kaki",
        leather: "Nappa Agneau",
        swatch: "#7C8C65",
        img: "https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=800&q=80",
      },
    ],
  },
  {
    slug: "imperiale",
    name: "L'Impériale",
    tagline: "Le summum de la Maison",
    desc: "Mocassin bespoke, cuir de crocodile niloticus, numéroté.",
    story:
      "L'Impériale représente le summum de notre savoir-faire. Réalisée en cuir de crocodile niloticus certifié CITES, chaque paire nécessite six semaines de travail et est livrée avec un certificat d'authenticité numéroté signé par notre directeur artistique.",
    price: "€ 3 200",
    construction: "Sur mesure — cousu sellier main 28 heures",
    sole: "Semelle crocodile assortie, cousue et collée à la main",
    origin: "Atelier exclusif Maison Vallée, Firenze",
    details: [
      "Cuir de crocodile niloticus — certification CITES incluse",
      "6 semaines de fabrication par un maître unique",
      "Numérotée de 001 à 050 par saison",
      "Certificat d'authenticité signé par le directeur artistique",
      "Service de ressemelage à vie inclus",
    ],
    variants: [
      {
        id: "imperiale-noir",
        name: "Noir",
        leather: "Crocodile Niloticus",
        swatch: "#111111",
        img: "https://images.unsplash.com/photo-1585386959984-a4155224a1ad?w=800&q=80",
      },
      {
        id: "imperiale-havane",
        name: "Havane",
        leather: "Crocodile Niloticus",
        swatch: "#5C3A1E",
        img: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80",
      },
    ],
  },
];

export function getProduct(slug: string): Product | undefined {
  return products.find((p) => p.slug === slug);
}
