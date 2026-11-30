-- VELARY 2.0 — campo de fase de vida no perfil de saúde
-- MySQL 8.0.46 | Script aditivo e reexecutável: não apaga tabelas nem registros.
-- Seleciona explicitamente o banco principal; não use velary_lab.
USE velary;

SET @velary_fase_vida_existe := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'perfil_saude'
      AND COLUMN_NAME = 'fase_vida'
);

SET @velary_sql := IF(
    @velary_fase_vida_existe = 0,
    'ALTER TABLE perfil_saude ADD COLUMN fase_vida VARCHAR(30) NOT NULL DEFAULT ''ciclo'' AFTER IMC',
    'SELECT ''A coluna perfil_saude.fase_vida já existe; nenhuma alteração necessária.'' AS resultado'
);

PREPARE velary_stmt FROM @velary_sql;
EXECUTE velary_stmt;
DEALLOCATE PREPARE velary_stmt;

SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'perfil_saude'
  AND COLUMN_NAME = 'fase_vida';
