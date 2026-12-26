// Dados demonstrativos de referência organológica (baseados no MVIM e na revisão MIMO 2011 de Hornbostel-Sachs)

export const hornbostelSachsClasses = [
  {
    code: '1',
    name: 'Idiofones',
    englishName: 'Idiophones',
    icon: 'fa-solid fa-bell',
    summary:
      'Instrumentos cujo próprio corpo sólido, rígido e elástico vibra para produzir o som, sem necessidade de cordas ou membranas tensionadas.',
    examples: ['Agogô (111.242)', 'Matraca (112.24)', 'Harpa de Boca (121.2)'],
    subclassesCount: 4,
  },
  {
    code: '2',
    name: 'Membranofones',
    englishName: 'Membranophones',
    icon: 'fa-solid fa-drum',
    summary:
      'Instrumentos em que o som é gerado pela vibração de uma ou mais membranas fortemente esticadas sobre uma caixa ou aro.',
    examples: ['Pandeiro (211.311)', 'Alfaia / Surdo (211.212)', 'Cuíca (231.11)'],
    subclassesCount: 4,
  },
  {
    code: '3',
    name: 'Cordofones',
    englishName: 'Chordophones',
    icon: 'fa-solid fa-guitar',
    summary:
      'Instrumentos nos quais uma ou mais cordas tensionadas entre pontos fixos são percutidas, beliscadas ou friccionadas.',
    examples: ['Berimbau (311.121)', 'Violão (321.322)', 'Rabeca (321.322-71)'],
    subclassesCount: 2,
  },
  {
    code: '4',
    name: 'Aerofones',
    englishName: 'Aerophones',
    icon: 'fa-solid fa-wind',
    summary:
      'Instrumentos em que o próprio ar em movimento ou uma coluna de ar confinada é o agente primário da vibração sonora.',
    examples: ['Flauta Pífano (421.121)', 'Clarinete (422.211)', 'Sanfona / Acordeão (412.132)'],
    subclassesCount: 2,
  },
  {
    code: '5',
    name: 'Eletrofones',
    englishName: 'Electrophones',
    icon: 'fa-solid fa-wave-square',
    summary:
      'Instrumentos incorporados na revisão MIMO (2011) cujo som é produzido, modificado ou amplificado por circuitos elétricos ou síntese digital.',
    examples: ['Guitarra Elétrica (52 / 321.322)', 'Theremin (513)', 'Sintetizador (53)'],
    subclassesCount: 3,
  },
]

export const showcaseInstruments = [
  {
    id: 'berimbau',
    name: 'Berimbau de Barriga',
    hsCode: '311.121',
    classCode: '3',
    className: 'Cordofones',
    subcategory: 'Arco musical simples com ressonador de cabaça',
    origin: 'Brasil (tradição afro-brasileira)',
    materials: 'Madeira (biriba), arame de aço, cabaça, pedra/dobrão, caxixi',
    description:
      'Cordofone de uma única corda tensionada em arco de madeira, percutida com baqueta e modulada por uma cabaça apoiada contra o corpo do instrumentista.',
    icon: 'fa-solid fa-music',
  },
  {
    id: 'violao-brasileiro',
    name: 'Violão Clássico de 6 Cordas',
    hsCode: '321.322',
    classCode: '3',
    className: 'Cordofones',
    subcategory: 'Alaúde composto de braço com caixa de ressonância',
    origin: 'Tradição ibero-brasileira',
    materials: 'Cedro, jacarandá, abeto, cordas de náilon',
    description:
      'Cordofone composto beliscado com caixa de ressonância em formato de oito e braço trastejado, amplamente presente na música popular e de concerto.',
    icon: 'fa-solid fa-guitar',
  },
  {
    id: 'pandeiro',
    name: 'Pandeiro Brasileiro',
    hsCode: '211.311',
    classCode: '2',
    className: 'Membranofones',
    subcategory: 'Tambor de moldura rasa com platinelas',
    origin: 'Brasil',
    materials: 'Aro de madeira, pele animal ou sintética, platinelas metálicas',
    description:
      'Membranofone percutido diretamente com a mão que combina membrana tensionada em aro raso e soalhas metálicas laterais (idiofones acoplados).',
    icon: 'fa-solid fa-drum',
  },
  {
    id: 'agogo',
    name: 'Agogô Duplo',
    hsCode: '111.242',
    classCode: '1',
    className: 'Idiofones',
    subcategory: 'Conjunto de sinos de percussão direta sem badalo',
    origin: 'Brasil / África Ocidental',
    materials: 'Folha de ferro ou aço soldada, baqueta de madeira',
    description:
      'Idiofone percutido composto por duas campânulas metálicas de tamanhos distintos unidas por uma haste curva, produzindo duas alturas contrastantes.',
    icon: 'fa-solid fa-bell',
  },
  {
    id: 'pifano',
    name: 'Pífano Nordestino',
    hsCode: '421.121.12',
    classCode: '4',
    className: 'Aerofones',
    subcategory: 'Flauta transversal cilíndrica com furos digitais',
    origin: 'Nordeste do Brasil',
    materials: 'Taboca (bambu) ou PVC',
    description:
      'Aerofone de sopro lateral sem palheta, confeccionado tradicionalmente em taquara ou bambu, com embocadura aberta e seis orifícios tonais.',
    icon: 'fa-solid fa-wind',
  },
  {
    id: 'theremin',
    name: 'Theremin',
    hsCode: '513',
    classCode: '5',
    className: 'Eletrofones',
    subcategory: 'Instrumento eletroacústico/eletrônico controlado por campo eletromagnético',
    origin: 'Rússia / Internacional',
    materials: 'Circuitos osciladores de radiofrequência, antenas metálicas, gabinete',
    description:
      'Eletrofone executado sem contato físico, no qual a proximidade das mãos às antenas altera a capacitância e controla altura e amplitude sonora.',
    icon: 'fa-solid fa-wave-square',
  },
]
