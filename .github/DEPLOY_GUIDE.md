# GitHub Actions Deployment Guide

## 📋 Configuration du Workflow Deploy

Ce workflow automatise le déploiement du thème Boturea vers votre serveur WordPress.

### 🔑 Secrets GitHub Required

Configurez ces secrets dans **Settings > Secrets and Variables > Actions**:

| Secret | Description | Exemple |
|--------|-------------|---------|
| `SSH_PRIVATE_KEY` | Clé SSH privée | `-----BEGIN RSA PRIVATE KEY-----...` |
| `SSH_USER` | Utilisateur SSH | `ubuntu` ou `deploy` |
| `SERVER_HOST` | Adresse IP/Domaine du serveur | `example.com` ou `192.168.1.1` |
| `THEME_PATH` | Chemin du thème sur le serveur | `/var/www/html/wp-content/themes/boturea-dev/_astra-child` |
| `SLACK_WEBHOOK` | (Optionnel) Webhook Slack | `https://hooks.slack.com/services/...` |

### 🚀 Comment configurer

#### 1. Générer une clé SSH (si nécessaire)
```bash
ssh-keygen -t rsa -b 4096 -f ~/.ssh/deploy_key -N ""
```

#### 2. Ajouter la clé publique au serveur
```bash
ssh-copy-id -i ~/.ssh/deploy_key.pub user@server.com
```

#### 3. Copier la clé privée dans GitHub Secrets
```bash
cat ~/.ssh/deploy_key | pbcopy  # macOS
# ou
cat ~/.ssh/deploy_key            # Puis copier manuellement
```

#### 4. Ajouter les autres secrets dans GitHub
- Allez dans Settings > Secrets and variables > Actions
- Cliquez "New repository secret"
- Ajoutez chaque secret

### 📅 Déclencheurs du Workflow

Le workflow s'active automatiquement sur:

✅ **Push sur `main` ou `production`** avec modifications:
- Fichiers `.css`, `.js`, `.php`
- `functions.php`
- Ce workflow lui-même

✅ **Déclenchement manuel** via Actions tab

### 🔄 Ce que fait le Workflow

1. **Checkout** — Récupère le code
2. **SSH Setup** — Configure la connexion sécurisée
3. **Backup** — Crée une sauvegarde du thème
4. **Deploy** — Upload les fichiers via SCP
5. **Cache Clear** — Vide le cache WordPress
6. **Verify** — Vérifie que les fichiers sont bien déployés
7. **Notify** — Envoie une notification Slack (optionnel)

### 🔐 Sécurité

- ✅ La clé SSH est supprimée après chaque déploiement
- ✅ Seule la branche `main` ou `production` déclenche le déploiement
- ✅ Les secrets ne sont jamais affichés dans les logs
- ✅ SSH key scanning pour éviter les attaques MITM

### 📊 Monitoring

**Consultez les logs:**
1. Allez dans l'onglet **Actions**
2. Sélectionnez un run
3. Consultez chaque step

### 🐛 Dépannage

**Erreur: "Permission denied (publickey)"**
- Vérifiez que la clé SSH publique est bien sur le serveur
- Testez manuellement: `ssh -i ~/.ssh/deploy_key user@server.com`

**Erreur: "scp: not found"**
- SCP doit être disponible sur le serveur
- Vérifiez: `ssh user@server.com which scp`

**Erreur: "Theme path not found"**
- Vérifiez le chemin dans `THEME_PATH`
- SSH sur le serveur et vérifiez le chemin

**Workflow ne déclenche pas?**
- Vérifiez que vous pushez sur `main` ou `production`
- Vérifiez que les fichiers modifiés matchent les patterns

### 📝 Exemples de Configuration

#### Configuration minimale (.env)
```bash
SSH_USER=deploy
SERVER_HOST=boturea.com
THEME_PATH=/home/deploy/www/wp-content/themes/boturea-dev/_astra-child
```

#### Avec Slack notifications
1. Créez un Slack app: https://api.slack.com/apps
2. Activez "Incoming Webhooks"
3. Créez un nouveau webhook pour votre canal
4. Copiez l'URL du webhook dans `SLACK_WEBHOOK`

### ✅ Test du Workflow

**Test sans déploiement réel:**
1. Modifiez un fichier CSS
2. Commit et push sur `main`
3. Allez dans Actions et regardez le run

### 🔄 Rollback en cas de problème

Si quelque chose se passe mal:
```bash
ssh user@server.com
cd ~/backups
ls -la  # Trouvez le backup
cp -r boturea-YYYYMMDD-HHMMSS /var/www/html/wp-content/themes/boturea-dev/_astra-child
```

---

**Questions?** Consultez la [Documentation GitHub Actions](https://docs.github.com/en/actions)
