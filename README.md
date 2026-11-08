# Nextcloud / ownCloud Security Hardening

<div align="center">
  <p>Elite B2B Security & Scaling Configurations for Nextcloud Private Cloud Infrastructure.</p>
  <p>
    <a href="#english">🇺🇸 English</a> | 
    <a href="#português">🇧🇷 Português</a>
  </p>
</div>

---

<a id="english"></a>
## 🇺🇸 English

### Corporate Cloud Security
This repository contains the official **TAVARDT Agency** hardening templates for corporate Nextcloud / ownCloud environments. B2B clients host their own clouds to protect highly confidential data (legal, medical, financial). These configurations ensure the platform is impenetrable from basic directory leaks and scales efficiently with memory caching.

### Contents
- **`.htaccess-secure`**: Advanced Apache and Header rules to protect the `data/` directory, block access to the internal `occ` command tool, and enforce strict HSTS and XSS protections.
- **`config-secure.php`**: Snippets for `config/config.php` that establish a Hybrid Cache architecture using **APCu** for fast local memory and **Redis** for distributed file locking, preventing database deadlocks when multiple users edit files.
- **`system-cron.sh`**: Documentation and wrapper script for replacing the default (slow) AJAX cron with a native OS-level Cron job execution, ensuring smooth desktop synchronization.

### Implementation Guide
1. **Critical:** Never expose your `data/` directory. If possible, move it completely outside of your web root (e.g., `/var/nextcloud_data`).
2. Ensure you have the PHP modules for `apcu` and `redis` installed before applying the cache configurations.

### Contact & Services
Looking for elite B2B infrastructure and high-ticket digital engineering?
- **Website:** [ag.tavardt.com](https://ag.tavardt.com/)
- **Email:** contact@tavardt.com

---

<a id="português"></a>
## 🇧🇷 Português

### Segurança em Nuvem Corporativa
Este repositório contém os templates oficiais de "Hardening" (blindagem) da **TAVARDT** para ambientes corporativos Nextcloud / ownCloud. Clientes B2B hospedam suas próprias nuvens para proteger dados altamente confidenciais (jurídicos, médicos, financeiros). Estas configurações garantem que a plataforma seja impenetrável contra vazamentos de diretórios básicos e escale eficientemente usando cache em memória.

### Conteúdo
- **`.htaccess-secure`**: Regras avançadas de Apache e Cabeçalhos HTTP para proteger o diretório `data/`, bloquear o acesso à ferramenta interna `occ` e aplicar proteções rigorosas de HSTS e XSS.
- **`config-secure.php`**: Trechos para o `config/config.php` que estabelecem uma arquitetura de Cache Híbrida usando **APCu** para memória local ultrarrápida e **Redis** para bloqueio distribuído de arquivos (File Locking), prevenindo *deadlocks* no banco de dados quando múltiplos usuários editam arquivos.
- **`system-cron.sh`**: Documentação e script base para substituir o cron AJAX padrão (lento) por uma execução nativa no nível do SO, garantindo sincronização fluida dos aplicativos de Desktop.

### Guia de Implementação
1. **Crítico:** Nunca exponha seu diretório `data/`. Se possível, mova-o completamente para fora da raiz web pública (ex: `/var/nextcloud_data`).
2. Certifique-se de ter os módulos PHP para `apcu` e `redis` instalados antes de aplicar as configurações de cache.

### Contato & Serviços
Procurando por infraestrutura B2B de elite e engenharia digital high-ticket?
- **Site:** [ag.tavardt.com/br/](https://ag.tavardt.com/br/)
- **E-mail:** contato@tavardt.com
