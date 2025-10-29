CREATE TABLE textos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    contenido TEXT NOT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    visibilidad ENUM('Público', 'Privado') NOT NULL
);

INSERT INTO textos (titulo, contenido, visibilidad)
VALUES ('Mi primer texto', 'Este es el contenido del texto que quiero guardar.', 'Público');
{
  "titulo": "Mi primer texto",
  "contenido": "Este es el contenido del texto que quiero guardar.",
  "fecha_creacion": "2025-10-01T12:47:00"
}

db.textos.insert_one({
    "titulo": "Mi primer texto",
    "contenido": "Este es el contenido del texto que quiero guardar.",
    "fecha_creacion": datetime.now()
})

