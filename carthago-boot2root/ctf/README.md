# Carthago — carthago-boot2root (challenge4)

| | |
|---|---|
| **Catégorie** | Web |
| **Difficulté** | Moyen |
| **Points** | 300 |
| **Topics** | Broken Authentication → LFI → Session Management → RCE |
| **Port** | 8004 (`http://localhost:8004`) |
| **Flag** | `UNIALONE{...}` |

## Lancement

```bash
cd /home/omar/ctf/challenge4/carthago-boot2root/ctf
docker compose up -d
```

## Scénario

**Carthago** est la console de gestion legacy de Carthage Systems, déployée en
2019 et jamais migrée. Elle tourne « dans un coin » du datacenter en attendant
son remplacement en 2027. La direction soupçonne que la console expose encore
des éléments sensibles.

Objectif : obtenir une **exécution de commande** sur la console et exfiltrer le
contenu de la variable d'environnement `FLAG` — seule trace restante de
l'ancien système de prime.

## Format du flag

```
UNIALONE{...}
```

## Notes

- La documentation de déploiement de l'époque est encore servie par le serveur
  (`/docs/`).
- Le panneau inclut des pages locales via un paramètre — l'équipe a oublié de
  restreindre ce paramètre à `pages/`.
- `open_basedir` limite la lecture au webroot et à `/tmp` — les sessions PHP y
  sont stockées.
