


CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  is_done TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tasks (title, is_done) VALUES
('Comprobar que la web conecta con la base de datos', 0),
('Verificar que este listado viene de la tabla tasks', 0),
('Probar persistencia reiniciando contenedores', 0);
