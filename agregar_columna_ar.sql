-- Script para agregar la columna de realidad aumentada a la tabla productos
ALTER TABLE productos ADD COLUMN ar_disponible TINYINT(1) DEFAULT 0;
ALTER TABLE productos ADD COLUMN modelo_3d_url VARCHAR(255) DEFAULT NULL;

-- Actualizar algunos productos como ejemplo para que tengan AR disponible
UPDATE productos SET ar_disponible = 1, modelo_3d_url = 'Modelos3D/gamepad.glb' WHERE ProductoID IN (1, 2, 3, 4, 5);

-- Verificar la estructura de la tabla
DESCRIBE productos;
