-- VELARY: migração aditiva para isolar registros por conta.
-- Banco esperado: velary | MySQL 8.0.46 | InnoDB
-- Faça um backup antes. O script NÃO apaga, recria ou altera valores existentes.
-- Registros antigos permanecem com Chave = NULL e não aparecem no perfil de nenhuma conta.

USE velary;

DELIMITER $$
DROP PROCEDURE IF EXISTS migrar_velary_vinculos_usuario$$
CREATE PROCEDURE migrar_velary_vinculos_usuario()
BEGIN
    -- Ciclos menstruais: cada novo ciclo passa a pertencer a uma conta.
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'ciclo_menstrual' AND COLUMN_NAME = 'Chave'
    ) THEN
        ALTER TABLE ciclo_menstrual ADD COLUMN Chave INT NULL AFTER id_ciclo;
    END IF;
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'ciclo_menstrual' AND INDEX_NAME = 'idx_ciclo_usuario'
    ) THEN
        ALTER TABLE ciclo_menstrual ADD INDEX idx_ciclo_usuario (Chave);
    END IF;
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'ciclo_menstrual' AND CONSTRAINT_NAME = 'fk_ciclo_usuario'
    ) THEN
        ALTER TABLE ciclo_menstrual ADD CONSTRAINT fk_ciclo_usuario
            FOREIGN KEY (Chave) REFERENCES usuario (Chave) ON DELETE CASCADE;
    END IF;

    -- Sintomas.
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'sintomas' AND COLUMN_NAME = 'Chave'
    ) THEN
        ALTER TABLE sintomas ADD COLUMN Chave INT NULL AFTER id_sintoma;
    END IF;
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'sintomas' AND INDEX_NAME = 'idx_sintomas_usuario'
    ) THEN
        ALTER TABLE sintomas ADD INDEX idx_sintomas_usuario (Chave);
    END IF;
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'sintomas' AND CONSTRAINT_NAME = 'fk_sintomas_usuario'
    ) THEN
        ALTER TABLE sintomas ADD CONSTRAINT fk_sintomas_usuario
            FOREIGN KEY (Chave) REFERENCES usuario (Chave) ON DELETE CASCADE;
    END IF;

    -- Humor.
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'humor' AND COLUMN_NAME = 'Chave'
    ) THEN
        ALTER TABLE humor ADD COLUMN Chave INT NULL AFTER id_humor;
    END IF;
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'humor' AND INDEX_NAME = 'idx_humor_usuario'
    ) THEN
        ALTER TABLE humor ADD INDEX idx_humor_usuario (Chave);
    END IF;
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'humor' AND CONSTRAINT_NAME = 'fk_humor_usuario'
    ) THEN
        ALTER TABLE humor ADD CONSTRAINT fk_humor_usuario
            FOREIGN KEY (Chave) REFERENCES usuario (Chave) ON DELETE CASCADE;
    END IF;

    -- Diário emocional.
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'diario_emocional' AND COLUMN_NAME = 'Chave'
    ) THEN
        ALTER TABLE diario_emocional ADD COLUMN Chave INT NULL AFTER id_diario;
    END IF;
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'diario_emocional' AND INDEX_NAME = 'idx_diario_usuario'
    ) THEN
        ALTER TABLE diario_emocional ADD INDEX idx_diario_usuario (Chave);
    END IF;
    IF NOT EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'diario_emocional' AND CONSTRAINT_NAME = 'fk_diario_usuario'
    ) THEN
        ALTER TABLE diario_emocional ADD CONSTRAINT fk_diario_usuario
            FOREIGN KEY (Chave) REFERENCES usuario (Chave) ON DELETE CASCADE;
    END IF;
END$$
DELIMITER ;

CALL migrar_velary_vinculos_usuario();
DROP PROCEDURE migrar_velary_vinculos_usuario;

-- Conferência final: devem aparecer 4 linhas com COLUMN_NAME = Chave.
SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = 'velary'
  AND TABLE_NAME IN ('ciclo_menstrual', 'sintomas', 'humor', 'diario_emocional')
  AND COLUMN_NAME = 'Chave'
ORDER BY TABLE_NAME;
