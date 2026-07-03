USE indel_inventario;

-- Esta tabla asume que ya existe "usuarios" (creada en el ej. 2.3)

CREATE TABLE apuntes (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id    INT NOT NULL,
    titulo        VARCHAR(200) NOT NULL,
    materia       VARCHAR(100),
    contenido     TEXT NOT NULL,
    creado_en     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE INDEX idx_apuntes_usuario ON apuntes(usuario_id);
