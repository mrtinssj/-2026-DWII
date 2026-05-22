 <?php
 /**
 * ════════════════════════════════════════════════════════════
 * Disciplina : Desenvolvimento Web II (DWII)
 * Projeto    : Portfólio Pessoal — versão refatorada
 * Arquivo    : includes/nav.php
 * Autor      : Joice Martins
 * Data       : 19/04/2026
 * Descrição  : Navegação global condicional do projeto.
 *              Links públicos: sempre visíveis.
 *              Links restritos (Painel, Sair): visíveis apenas
 *              quando o usuário está autenticado ($_SESSION).
 *              Link de Login: visível apenas quando NÃO autenticado.
 * ════════════════════════════════════════════════════════════
 */
  if (!isset($pagina_atual)) $pagina_atual = "";
  if (!isset($caminho_raiz)) $caminho_raiz = "./";

  function menu_class (string $item,string $atual): string{
    return ($item===$atual) ? 'class="ativo"' : '';
  } 
  $logado = isset($_SESSION['usuario']);
?>
  
<nav>
  <a href="<?php echo $caminho_raiz; ?>index.php"
    <?php echo menu_class("inicio", $pagina_atual); ?>>
    Início
  </a>
  <a href="<?php echo $caminho_raiz; ?>sobre.php"
    <?php echo menu_class("sobre", $pagina_atual); ?>>
    Sobre
  </a>
  <a href="<?php echo $caminho_raiz; ?>projetos.php"
    <?php echo menu_class("projetos", $pagina_atual); ?>>
    Projetos
  </a>
  <a href="<?php echo $caminho_raiz; ?>contato.php"
    <?php echo menu_class("contato", $pagina_atual); ?>>
    Contato
  </a>
  <a href="<?php echo $caminho_raiz; ?>catalogo.php"
    <?php echo menu_class("catalogo", $pagina_atual); ?>>
    Catálogo
  </a>
  <a href="<?php echo $caminho_raiz; ?>admin.php"
    <?php echo menu_class("crud", $pagina_atual); ?>>
    CRUD
  </a>
  <?php if ($logado): ?>
    <a href="<?php echo $caminho_raiz; ?>painel.php"
      <?php echo menu_class("painel", $pagina_atual); ?>>
      Painel
    </a>
    <a href="<?php echo $caminho_raiz; ?>logout.php">
      Sair
    </a>
  <?php else: ?>
    <a href="<?php echo $caminho_raiz; ?>login.php"
      <?php echo menu_class("login", $pagina_atual); ?>>
      Login
    </a>
  <?php endif; ?>
  </nav>
