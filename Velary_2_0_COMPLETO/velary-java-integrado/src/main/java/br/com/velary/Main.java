package br.com.velary;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.time.LocalDate;
import java.time.format.DateTimeParseException;
import java.util.List;
import java.util.Scanner;

/** Console Java do Velary: autentica contas criadas no PHP e opera nas mesmas tabelas MySQL. */
public final class Main {
    private static final Scanner IN = new Scanner(System.in);
    private static final AcompanhamentoDAO DAO = new AcompanhamentoDAO();

    private Main() { }

    public static void main(String[] args) {
        System.out.println("========================================");
        System.out.println("             VELARY | JAVA              ");
        System.out.println("     Mesmo MySQL utilizado pelo PHP     ");
        System.out.println("========================================");
        try {
            validarBancoEIntegracao();
            AcompanhamentoDAO.Usuario usuario = autenticar();
            if (usuario == null) {
                System.out.println("Acesso encerrado.");
                return;
            }
            System.out.println("\nBem-vinda, " + usuario.nome() + "!");
            menuPrincipal(usuario);
        } catch (Exception e) {
            System.err.println("Não foi possível iniciar o Velary Java: " + mensagemSegura(e));
            System.err.println("Confira se o MySQL está ativo, se a migração de integração foi aplicada e se as variáveis VELARY_DB_* estão configuradas.");
        }
    }

    private static void validarBancoEIntegracao() throws Exception {
        try (Connection c = ConexaoBanco.conectar()) {
            try (ResultSet rs = c.createStatement().executeQuery("SELECT DATABASE(), VERSION()")) {
                if (rs.next()) {
                    String banco = rs.getString(1);
                    System.out.println("Banco conectado: " + banco + " | MySQL " + rs.getString(2));
                    if (!"velary".equalsIgnoreCase(banco)) {
                        throw new IllegalStateException("A conexão precisa apontar para o schema velary.");
                    }
                }
            }
            String[] tabelas = {"ciclo_menstrual", "sintomas", "humor", "diario_emocional"};
            try (PreparedStatement ps = c.prepareStatement(
                    "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME='Chave'")) {
                for (String tabela : tabelas) {
                    ps.setString(1, tabela);
                    try (ResultSet rs = ps.executeQuery()) {
                        if (!rs.next() || rs.getInt(1) != 1) {
                            throw new IllegalStateException("Falta a coluna Chave em " + tabela + ". Execute database/01_vincular_registros_a_usuario.sql.");
                        }
                    }
                }
            }
        }
        System.out.println("Estrutura de integração por usuária: OK\n");
    }

    private static AcompanhamentoDAO.Usuario autenticar() throws Exception {
        for (int tentativa = 1; tentativa <= 3; tentativa++) {
            System.out.print("E-mail cadastrado no site: ");
            String email = IN.nextLine().trim();
            String senha = lerSenha("Senha: ");
            AcompanhamentoDAO.Usuario usuario = DAO.autenticar(email, senha);
            if (usuario != null) return usuario;
            System.out.println("E-mail ou senha não conferem. Tentativa " + tentativa + "/3.\n");
        }
        return null;
    }

    private static String lerSenha(String prompt) {
        java.io.Console console = System.console();
        if (console != null) {
            char[] chars = console.readPassword("%s", prompt);
            return chars == null ? "" : new String(chars);
        }
        // O console embutido do IntelliJ pode não expor java.io.Console.
        System.out.print(prompt);
        return IN.nextLine();
    }

    private static void menuPrincipal(AcompanhamentoDAO.Usuario usuario) throws Exception {
        boolean continuar = true;
        while (continuar) {
            System.out.println("\n--------------- MENU VELARY ---------------");
            System.out.println("Conta: " + usuario.email());
            System.out.println("1 - Ciclo menstrual");
            System.out.println("2 - Sintomas");
            System.out.println("3 - Humor");
            System.out.println("4 - Diário emocional");
            System.out.println("0 - Sair");
            String opcao = ler("Escolha: ");
            try {
                switch (opcao) {
                    case "1" -> menuCiclos(usuario.chave());
                    case "2" -> menuSintomas(usuario.chave());
                    case "3" -> menuHumor(usuario.chave());
                    case "4" -> menuDiarios(usuario.chave());
                    case "0" -> continuar = false;
                    default -> System.out.println("Opção inválida.");
                }
            } catch (Exception e) {
                System.out.println("Operação não concluída: " + mensagemSegura(e));
            }
        }
        System.out.println("Sessão Java finalizada. Os dados continuam no mesmo banco MySQL do site.");
    }

    private static void menuCiclos(int usuario) throws Exception {
        switch (submenu("CICLO MENSTRUAL")) {
            case "1" -> {
                LocalDate inicio = dataObrigatoria("Data de início (AAAA-MM-DD): ");
                LocalDate fim = dataOpcional("Data de fim (Enter para deixar em aberto): ");
                Integer duracao = inteiroOpcional("Duração em dias (opcional): ", 1, 90);
                String fluxo = ler("Fluxo (Leve/Moderado/Intenso/Variável ou Enter): ");
                String obs = ler("Observações (opcional): ");
                System.out.println("Ciclo salvo com ID " + DAO.inserirCiclo(usuario, inicio, fim, duracao, fluxo, obs));
            }
            case "2" -> imprimir(DAO.listarCiclos(usuario));
            case "3" -> {
                int id = inteiroObrigatorio("ID do ciclo: ", 1, Integer.MAX_VALUE);
                LocalDate inicio = dataObrigatoria("Nova data de início (AAAA-MM-DD): ");
                LocalDate fim = dataOpcional("Nova data de fim (Enter para limpar): ");
                Integer duracao = inteiroOpcional("Nova duração (opcional): ", 1, 90);
                String fluxo = ler("Novo fluxo (opcional): ");
                String obs = ler("Novas observações (opcional): ");
                resultado(DAO.atualizarCiclo(id, usuario, inicio, fim, duracao, fluxo, obs));
            }
            case "4" -> resultado(DAO.excluirCiclo(inteiroObrigatorio("ID do ciclo: ", 1, Integer.MAX_VALUE), usuario));
            default -> { }
        }
    }

    private static void menuSintomas(int usuario) throws Exception {
        switch (submenu("SINTOMAS")) {
            case "1" -> {
                String tipo = lerObrigatorio("Sintoma: ");
                String intensidade = intensidade();
                LocalDate data = dataObrigatoria("Data (AAAA-MM-DD): ");
                System.out.println("Sintoma salvo com ID " + DAO.inserirSintoma(usuario, tipo, intensidade, data));
            }
            case "2" -> imprimir(DAO.listarSintomas(usuario));
            case "3" -> {
                int id = inteiroObrigatorio("ID do sintoma: ", 1, Integer.MAX_VALUE);
                String tipo = lerObrigatorio("Novo sintoma: ");
                String intensidade = intensidade();
                LocalDate data = dataObrigatoria("Nova data (AAAA-MM-DD): ");
                resultado(DAO.atualizarSintoma(id, usuario, tipo, intensidade, data));
            }
            case "4" -> resultado(DAO.excluirSintoma(inteiroObrigatorio("ID do sintoma: ", 1, Integer.MAX_VALUE), usuario));
            default -> { }
        }
    }

    private static void menuHumor(int usuario) throws Exception {
        switch (submenu("HUMOR")) {
            case "1" -> {
                String tipo = lerObrigatorio("Como está se sentindo? ");
                int nivel = inteiroObrigatorio("Nível de humor (1 a 5): ", 1, 5);
                LocalDate data = dataObrigatoria("Data (AAAA-MM-DD): ");
                System.out.println("Humor salvo com ID " + DAO.inserirHumor(usuario, tipo, nivel, data));
            }
            case "2" -> imprimir(DAO.listarHumores(usuario));
            case "3" -> {
                int id = inteiroObrigatorio("ID do humor: ", 1, Integer.MAX_VALUE);
                String tipo = lerObrigatorio("Novo humor: ");
                int nivel = inteiroObrigatorio("Novo nível (1 a 5): ", 1, 5);
                LocalDate data = dataObrigatoria("Nova data (AAAA-MM-DD): ");
                resultado(DAO.atualizarHumor(id, usuario, tipo, nivel, data));
            }
            case "4" -> resultado(DAO.excluirHumor(inteiroObrigatorio("ID do humor: ", 1, Integer.MAX_VALUE), usuario));
            default -> { }
        }
    }

    private static void menuDiarios(int usuario) throws Exception {
        switch (submenu("DIÁRIO EMOCIONAL")) {
            case "1" -> {
                String humor = ler("Humor (opcional): ");
                String desabafo = ler("Desabafo/desafio (opcional): ");
                LocalDate data = dataObrigatoria("Data (AAAA-MM-DD): ");
                String gratidao = ler("Gratidão (opcional): ");
                Integer energia = inteiroOpcional("Energia de 1 a 5 (opcional): ", 1, 5);
                String obs = ler("Observações (opcional): ");
                System.out.println("Diário salvo com ID " + DAO.inserirDiario(usuario, humor, desabafo, data, gratidao, energia, obs));
            }
            case "2" -> imprimir(DAO.listarDiarios(usuario));
            case "3" -> {
                int id = inteiroObrigatorio("ID do diário: ", 1, Integer.MAX_VALUE);
                String humor = ler("Novo humor (opcional): ");
                String desabafo = ler("Novo desabafo (opcional): ");
                LocalDate data = dataObrigatoria("Nova data (AAAA-MM-DD): ");
                String gratidao = ler("Nova gratidão (opcional): ");
                Integer energia = inteiroOpcional("Nova energia de 1 a 5 (opcional): ", 1, 5);
                String obs = ler("Novas observações (opcional): ");
                resultado(DAO.atualizarDiario(id, usuario, humor, desabafo, data, gratidao, energia, obs));
            }
            case "4" -> resultado(DAO.excluirDiario(inteiroObrigatorio("ID do diário: ", 1, Integer.MAX_VALUE), usuario));
            default -> { }
        }
    }

    private static String submenu(String titulo) {
        System.out.println("\n--- " + titulo + " ---");
        System.out.println("1 - Cadastrar | 2 - Listar | 3 - Atualizar | 4 - Excluir | 0 - Voltar");
        return ler("Ação: ");
    }

    private static String intensidade() {
        while (true) {
            String value = ler("Intensidade (Leve/Moderada/Intensa): ");
            if (List.of("Leve", "Moderada", "Intensa").contains(value)) return value;
            System.out.println("Informe Leve, Moderada ou Intensa.");
        }
    }

    private static void imprimir(List<String> linhas) {
        if (linhas.isEmpty()) System.out.println("Nenhum registro encontrado para esta conta.");
        else linhas.forEach(System.out::println);
    }

    private static void resultado(boolean atualizado) {
        System.out.println(atualizado ? "Operação concluída." : "Registro não encontrado nesta conta.");
    }

    private static String ler(String prompt) {
        System.out.print(prompt);
        return IN.nextLine().trim();
    }

    private static String lerObrigatorio(String prompt) {
        while (true) {
            String value = ler(prompt);
            if (!value.isBlank()) return value;
            System.out.println("Este campo é obrigatório.");
        }
    }

    private static LocalDate dataObrigatoria(String prompt) {
        while (true) {
            try { return LocalDate.parse(ler(prompt)); }
            catch (DateTimeParseException e) { System.out.println("Use o formato AAAA-MM-DD, por exemplo 2026-11-27."); }
        }
    }

    private static LocalDate dataOpcional(String prompt) {
        while (true) {
            String value = ler(prompt);
            if (value.isBlank()) return null;
            try { return LocalDate.parse(value); }
            catch (DateTimeParseException e) { System.out.println("Use o formato AAAA-MM-DD ou pressione Enter."); }
        }
    }

    private static Integer inteiroOpcional(String prompt, int min, int max) {
        while (true) {
            String value = ler(prompt);
            if (value.isBlank()) return null;
            try {
                int number = Integer.parseInt(value);
                if (number >= min && number <= max) return number;
            } catch (NumberFormatException ignored) { }
            System.out.println("Informe um número entre " + min + " e " + max + ", ou Enter.");
        }
    }

    private static int inteiroObrigatorio(String prompt, int min, int max) {
        while (true) {
            Integer value = inteiroOpcional(prompt, min, max);
            if (value != null) return value;
            System.out.println("Este número é obrigatório.");
        }
    }

    private static String mensagemSegura(Exception e) {
        String msg = e.getMessage();
        if (msg == null || msg.isBlank()) return e.getClass().getSimpleName();
        // Não exibe stack trace nem credenciais na tela de apresentação.
        return msg.replaceAll("(?i)(password|senha)=([^&\\s]+)", "$1=***");
    }
}
