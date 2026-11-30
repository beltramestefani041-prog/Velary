package br.com.velary;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.SQLException;

/** Abre conexão JDBC no MESMO schema MySQL usado pelo PHP. */
public final class ConexaoBanco {
    private ConexaoBanco() { }

    public static Connection conectar() throws SQLException {
        String url = env("VELARY_DB_URL",
                "jdbc:mysql://127.0.0.1:3306/velary?serverTimezone=America/Sao_Paulo&characterEncoding=UTF-8");
        String usuario = env("VELARY_DB_USER", "root");
        String senha = env("VELARY_DB_PASSWORD", "");
        return DriverManager.getConnection(url, usuario, senha);
    }

    private static String env(String nome, String padrao) {
        String valor = System.getenv(nome);
        return valor == null || valor.isBlank() ? padrao : valor;
    }
}
