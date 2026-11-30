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


-- Tabelas novas de gestação, agenda e compartilhamento com parceiro(a).
-- VELARY 2.0 — acompanhamento gestacional, parceria e consultas
-- MySQL Server 8.0.46 | Migração aditiva e segura: não apaga tabelas nem registros.
-- Execute com o schema velary selecionado. Não execute no velary_lab.

CREATE TABLE IF NOT EXISTS velary_gestacao (
    id_gestacao INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    data_ultima_menstruacao DATE NOT NULL,
    observacoes TEXT NULL,
    ativa TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_gestacao),
    KEY idx_velary_gestacao_usuario_ativa (id_usuario, ativa),
    CONSTRAINT fk_velary_gestacao_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuario (Chave) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS velary_parceria (
    id_parceria INT NOT NULL AUTO_INCREMENT,
    id_usuario_principal INT NOT NULL,
    email_parceiro VARCHAR(150) NOT NULL,
    id_usuario_parceiro INT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_parceria),
    UNIQUE KEY uq_velary_parceria_email (id_usuario_principal, email_parceiro),
    KEY idx_velary_parceria_parceiro (id_usuario_parceiro, status),
    KEY idx_velary_parceria_email_status (email_parceiro, status),
    CONSTRAINT fk_velary_parceria_principal FOREIGN KEY (id_usuario_principal)
        REFERENCES usuario (Chave) ON DELETE CASCADE,
    CONSTRAINT fk_velary_parceria_convidado FOREIGN KEY (id_usuario_parceiro)
        REFERENCES usuario (Chave) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS velary_consulta_agendada (
    id_agendamento INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    titulo VARCHAR(120) NOT NULL,
    data_hora DATETIME NOT NULL,
    profissional VARCHAR(150) NULL,
    especialidade VARCHAR(100) NULL,
    local_atendimento VARCHAR(255) NULL,
    observacoes TEXT NULL,
    compartilhar_parceiro TINYINT(1) NOT NULL DEFAULT 0,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_agendamento),
    KEY idx_velary_consulta_usuario_data (id_usuario, data_hora),
    CONSTRAINT fk_velary_consulta_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuario (Chave) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SELECT 'Migração Velary 2.0 concluída. Tabelas aditivas verificadas.' AS resultado;
SHOW TABLES LIKE 'velary_%';
