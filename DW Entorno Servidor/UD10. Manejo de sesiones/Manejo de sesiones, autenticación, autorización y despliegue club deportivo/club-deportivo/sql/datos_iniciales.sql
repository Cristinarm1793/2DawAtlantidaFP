USE club_deportivo;

INSERT INTO servicios
(nombre, descripcion, duracion, precio, categoria)
VALUES
(
    'Iniciación al waterpolo',
    'Aprende las reglas y técnicas básicas del waterpolo.',
    60,
    15.00,
    'Iniciación'
),
(
    'Entrenamiento avanzado',
    'Perfeccionamiento de la técnica y estrategia de juego.',
    90,
    25.00,
    'Competición'
),
(
    'Técnica individual',
    'Entrenamiento personalizado de lanzamiento y control del balón.',
    45,
    20.00,
    'Técnica'
),
(
    'Preparación física acuática',
    'Ejercicios de resistencia, fuerza y velocidad en el agua.',
    60,
    18.00,
    'Preparación física'
),
(
    'Entrenamiento de porteros',
    'Ejercicios específicos de reflejos, colocación y defensa.',
    60,
    22.00,
    'Técnica'
),
(
    'Entrenamiento en equipo',
    'Práctica de estrategias colectivas y situaciones de partido.',
    90,
    12.00,
    'Competición'
);

INSERT INTO noticias
(titulo, contenido, imagen, fecha)
VALUES
(
    'Comienza una nueva temporada',
    'Nuestro equipo femenino inicia una nueva temporada llena de ilusión, nuevos retos y muchas ganas de competir.',
    'equipo-femenino.jpg',
    '2026-12-01'
),
(
    'Atlántida se prepara para su próximo torneo',
    'Nuestros deportistas intensifican sus entrenamientos para afrontar los próximos encuentros de la temporada.',
    'competicion.jpg',
    '2026-11-28'
),
(
    'Renovamos nuestro material deportivo',
    'El club incorpora nuevos materiales para mejorar la calidad de los entrenamientos y la experiencia de nuestros socios.',
    'material.jpg',
    '2026-11-25'
);