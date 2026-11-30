package br.com.velary;

import java.lang.reflect.Method;
import java.sql.*;
import java.time.LocalDate;
import java.util.ArrayList;
import java.util.List;

/** DAO compartilhado com o PHP: todas as leituras e escritas filtram pela Chave da conta. */
public class AcompanhamentoDAO {
    public record Usuario(int chave, String nome, String email, String senhaHash) { }

    public Usuario autenticar(String email, String senha) throws Exception {
        String sql = "SELECT Chave, Nome, email, senha FROM usuario WHERE email = ? LIMIT 1";
        try (Connection con = ConexaoBanco.conectar(); PreparedStatement ps = con.prepareStatement(sql)) {
            ps.setString(1, email.trim().toLowerCase());
            try (ResultSet rs = ps.executeQuery()) {
                if (!rs.next()) return null;
                String hash = rs.getString("senha");
                if (!verificarSenhaBcrypt(senha, hash)) return null;
                return new Usuario(rs.getInt("Chave"), rs.getString("Nome"), rs.getString("email"), hash);
            }
        }
    }

    private boolean verificarSenhaBcrypt(String senha, String hash) throws Exception {
        // PHP password_hash() produz hashes bcrypt $2y$. A biblioteca jBCrypt usa o prefixo $2a$.
        String hashCompat = hash != null && hash.startsWith("$2y$") ? "$2a$" + hash.substring(4) : hash;
        Class<?> bcrypt = Class.forName("org.mindrot.jbcrypt.BCrypt");
        Method checkpw = bcrypt.getMethod("checkpw", String.class, String.class);
        return Boolean.TRUE.equals(checkpw.invoke(null, senha, hashCompat));
    }

    // CICLOS MENSTRUAIS -------------------------------------------------------
    public int inserirCiclo(int usuario, LocalDate inicio, LocalDate fim, Integer duracao, String fluxo, String obs) throws SQLException {
        String sql = "INSERT INTO ciclo_menstrual (Chave,data_inicio,data_fim,duracao_ciclo,fluxo,observacaoes) VALUES (?,?,?,?,?,?)";
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql, Statement.RETURN_GENERATED_KEYS)) {
            p.setInt(1, usuario); p.setDate(2, Date.valueOf(inicio)); setDate(p, 3, fim); setInt(p, 4, duracao); setString(p, 5, fluxo); setString(p, 6, obs); p.executeUpdate(); return generatedId(p);
        }
    }
    public List<String> listarCiclos(int usuario) throws SQLException {
        return listar("SELECT id_ciclo,data_inicio,data_fim,duracao_ciclo,fluxo,observacaoes FROM ciclo_menstrual WHERE Chave=? ORDER BY data_inicio DESC,id_ciclo DESC", usuario,
                rs -> "ID " + rs.getInt("id_ciclo") + " | início " + rs.getDate("data_inicio") + " | fim " + rs.getDate("data_fim") + " | duração " + rs.getObject("duracao_ciclo") + " | fluxo " + rs.getString("fluxo") + " | obs " + rs.getString("observacaoes"));
    }
    public boolean atualizarCiclo(int id, int usuario, LocalDate inicio, LocalDate fim, Integer duracao, String fluxo, String obs) throws SQLException {
        String sql = "UPDATE ciclo_menstrual SET data_inicio=?,data_fim=?,duracao_ciclo=?,fluxo=?,observacaoes=? WHERE id_ciclo=? AND Chave=?";
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql)) { p.setDate(1, Date.valueOf(inicio)); setDate(p, 2, fim); setInt(p, 3, duracao); setString(p, 4, fluxo); setString(p, 5, obs); p.setInt(6, id); p.setInt(7, usuario); return p.executeUpdate() > 0; }
    }
    public boolean excluirCiclo(int id, int usuario) throws SQLException { return excluir("DELETE FROM ciclo_menstrual WHERE id_ciclo=? AND Chave=?", id, usuario); }

    // SINTOMAS ----------------------------------------------------------------
    public int inserirSintoma(int usuario, String tipo, String intensidade, LocalDate data) throws SQLException {
        String sql = "INSERT INTO sintomas (Chave,tipo_sintoma,intensidade,data_registro) VALUES (?,?,?,?)";
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql, Statement.RETURN_GENERATED_KEYS)) { p.setInt(1, usuario); p.setString(2, tipo); p.setString(3, intensidade); p.setDate(4, Date.valueOf(data)); p.executeUpdate(); return generatedId(p); }
    }
    public List<String> listarSintomas(int usuario) throws SQLException {
        return listar("SELECT id_sintoma,tipo_sintoma,intensidade,data_registro FROM sintomas WHERE Chave=? ORDER BY data_registro DESC,id_sintoma DESC", usuario,
                rs -> "ID " + rs.getInt("id_sintoma") + " | " + rs.getString("tipo_sintoma") + " | " + rs.getString("intensidade") + " | " + rs.getDate("data_registro"));
    }
    public boolean atualizarSintoma(int id, int usuario, String tipo, String intensidade, LocalDate data) throws SQLException {
        String sql = "UPDATE sintomas SET tipo_sintoma=?,intensidade=?,data_registro=? WHERE id_sintoma=? AND Chave=?";
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql)) { p.setString(1, tipo); p.setString(2, intensidade); p.setDate(3, Date.valueOf(data)); p.setInt(4, id); p.setInt(5, usuario); return p.executeUpdate() > 0; }
    }
    public boolean excluirSintoma(int id, int usuario) throws SQLException { return excluir("DELETE FROM sintomas WHERE id_sintoma=? AND Chave=?", id, usuario); }

    // HUMOR -------------------------------------------------------------------
    public int inserirHumor(int usuario, String tipo, int nivel, LocalDate data) throws SQLException {
        String sql = "INSERT INTO humor (Chave,tipo_humor,nivel_humor,data_registro) VALUES (?,?,?,?)";
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql, Statement.RETURN_GENERATED_KEYS)) { p.setInt(1, usuario); p.setString(2, tipo); p.setInt(3, nivel); p.setDate(4, Date.valueOf(data)); p.executeUpdate(); return generatedId(p); }
    }
    public List<String> listarHumores(int usuario) throws SQLException {
        return listar("SELECT id_humor,tipo_humor,nivel_humor,data_registro FROM humor WHERE Chave=? ORDER BY data_registro DESC,id_humor DESC", usuario,
                rs -> "ID " + rs.getInt("id_humor") + " | " + rs.getString("tipo_humor") + " | nível " + rs.getInt("nivel_humor") + "/5 | " + rs.getDate("data_registro"));
    }
    public boolean atualizarHumor(int id, int usuario, String tipo, int nivel, LocalDate data) throws SQLException {
        String sql = "UPDATE humor SET tipo_humor=?,nivel_humor=?,data_registro=? WHERE id_humor=? AND Chave=?";
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql)) { p.setString(1, tipo); p.setInt(2, nivel); p.setDate(3, Date.valueOf(data)); p.setInt(4, id); p.setInt(5, usuario); return p.executeUpdate() > 0; }
    }
    public boolean excluirHumor(int id, int usuario) throws SQLException { return excluir("DELETE FROM humor WHERE id_humor=? AND Chave=?", id, usuario); }

    // DIÁRIO EMOCIONAL --------------------------------------------------------
    public int inserirDiario(int usuario, String humor, String desabafo, LocalDate data, String gratidao, Integer energia, String obs) throws SQLException {
        String sql = "INSERT INTO diario_emocional (Chave,humor,desabafo,data_registro,gratidao,energia,observacao) VALUES (?,?,?,?,?,?,?)";
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql, Statement.RETURN_GENERATED_KEYS)) { p.setInt(1, usuario); setString(p, 2, humor); setString(p, 3, desabafo); p.setDate(4, Date.valueOf(data)); setString(p, 5, gratidao); setInt(p, 6, energia); setString(p, 7, obs); p.executeUpdate(); return generatedId(p); }
    }
    public List<String> listarDiarios(int usuario) throws SQLException {
        return listar("SELECT id_diario,humor,desabafo,data_registro,gratidao,energia,observacao FROM diario_emocional WHERE Chave=? ORDER BY data_registro DESC,id_diario DESC", usuario,
                rs -> "ID " + rs.getInt("id_diario") + " | " + rs.getDate("data_registro") + " | humor " + rs.getString("humor") + " | energia " + rs.getObject("energia") + " | desafio " + rs.getString("desabafo") + " | gratidão " + rs.getString("gratidao") + " | obs " + rs.getString("observacao"));
    }
    public boolean atualizarDiario(int id, int usuario, String humor, String desabafo, LocalDate data, String gratidao, Integer energia, String obs) throws SQLException {
        String sql = "UPDATE diario_emocional SET humor=?,desabafo=?,data_registro=?,gratidao=?,energia=?,observacao=? WHERE id_diario=? AND Chave=?";
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql)) { setString(p, 1, humor); setString(p, 2, desabafo); p.setDate(3, Date.valueOf(data)); setString(p, 4, gratidao); setInt(p, 5, energia); setString(p, 6, obs); p.setInt(7, id); p.setInt(8, usuario); return p.executeUpdate() > 0; }
    }
    public boolean excluirDiario(int id, int usuario) throws SQLException { return excluir("DELETE FROM diario_emocional WHERE id_diario=? AND Chave=?", id, usuario); }

    // UTILITÁRIOS -------------------------------------------------------------
    @FunctionalInterface private interface RowMapper { String map(ResultSet rs) throws SQLException; }
    private List<String> listar(String sql, int usuario, RowMapper mapper) throws SQLException {
        List<String> linhas = new ArrayList<>();
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql)) {
            p.setInt(1, usuario);
            try (ResultSet rs = p.executeQuery()) { while (rs.next()) linhas.add(mapper.map(rs)); }
        }
        return linhas;
    }
    private boolean excluir(String sql, int id, int usuario) throws SQLException {
        try (Connection c = ConexaoBanco.conectar(); PreparedStatement p = c.prepareStatement(sql)) { p.setInt(1, id); p.setInt(2, usuario); return p.executeUpdate() > 0; }
    }
    private int generatedId(PreparedStatement p) throws SQLException {
        try (ResultSet keys = p.getGeneratedKeys()) { if (keys.next()) return keys.getInt(1); }
        throw new SQLException("O MySQL não retornou o identificador criado.");
    }
    private void setDate(PreparedStatement p, int index, LocalDate value) throws SQLException { if (value == null) p.setNull(index, Types.DATE); else p.setDate(index, Date.valueOf(value)); }
    private void setInt(PreparedStatement p, int index, Integer value) throws SQLException { if (value == null) p.setNull(index, Types.INTEGER); else p.setInt(index, value); }
    private void setString(PreparedStatement p, int index, String value) throws SQLException { if (value == null || value.isBlank()) p.setNull(index, Types.VARCHAR); else p.setString(index, value); }
}
