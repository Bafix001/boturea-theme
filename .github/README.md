# 🚀 Boturea Theme — GitHub Actions Workflows

Ce dossier contient les workflows d'automatisation pour le déploiement du thème Boturea.

## 📁 Structure

```
.github/
├── workflows/
│   └── deploy.yml          ← Déploiement automatisé
├── DEPLOY_GUIDE.md         ← Guide de configuration
└── secrets.example         ← Template des secrets
```

## 🎯 Workflows disponibles

### 1. **Deploy Workflow** (`workflows/deploy.yml`)

Déploie automatiquement le thème sur votre serveur WordPress.

**Déclenche sur:**
- ✅ Push sur `main` ou `production`
- ✅ Modifications de fichiers CSS, JS, PHP
- ✅ Déclenchement manuel via Actions tab

**Fonctionnalités:**
- 🔐 SSH sécurisé
- 💾 Backup automatique
- 📤 Upload via SCP
- 🔄 Vide le cache WordPress
- ✅ Vérification du déploiement
- 📢 Notifications Slack (optionnel)

## ⚙️ Configuration Requise

### GitHub Secrets

Configurez dans **Settings > Secrets and variables > Actions**:

```
SSH_PRIVATE_KEY      # Clé SSH privée
SSH_USER             # Utilisateur SSH (ex: deploy)
SERVER_HOST          # Domaine/IP du serveur
THEME_PATH           # Chemin complet du thème
SLACK_WEBHOOK        # (Optionnel) Webhook Slack
```

### Clé SSH

Générez une clé:
```bash
ssh-keygen -t rsa -b 4096 -f ~/.ssh/deploy_key -N ""
ssh-copy-id -i ~/.ssh/deploy_key.pub user@server.com
```

Puis ajoutez la clé privée dans GitHub Secrets (`SSH_PRIVATE_KEY`).

## 🚀 Premier déploiement

1. **Configuration des secrets** → Voir `DEPLOY_GUIDE.md`
2. **Commit et push** sur `main`
3. **Actions tab** → Voir le workflow s'exécuter
4. **Vérifiez** sur le serveur

## 📊 Monitoring

- **Actions tab** → Tous les workflows
- **Logs** → Détails de chaque étape
- **Slack** → Notifications auto (si configuré)

## 🔄 Rollback

En cas de problème:
```bash
ssh user@server.com
cd ~/backups
cp -r boturea-YYYYMMDD-HHMMSS/* /var/www/html/wp-content/themes/boturea-dev/_astra-child/
```

## 📖 Documentation

- [DEPLOY_GUIDE.md](./DEPLOY_GUIDE.md) — Guide complet de configuration
- [GitHub Actions Docs](https://docs.github.com/en/actions)
- [GitHub Secrets](https://docs.github.com/en/actions/security-guides/encrypted-secrets)

## ❓ Support

**Problèmes?** Consultez le dépannage dans `DEPLOY_GUIDE.md`

---

**Créé avec ❤️ pour Boturea Theme**
