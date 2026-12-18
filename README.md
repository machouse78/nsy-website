# NSY — Cabinet de conseil technique & services IA (sites internet, motion design, animation 3D)

[![Site](https://img.shields.io/badge/site-www.nsy.fr-00E5FF)](https://www.nsy.fr)
[![Hébergement](https://img.shields.io/badge/h%C3%A9bergement-Infomaniak-1AB7EA)](https://www.infomaniak.com)

🇫🇷 **Français** · [🇬🇧 English](README.en.md)

Site **multi-pages bilingue (FR/EN)** pour **NSY** (*New Software Yard*), société indépendante fondée par Cédric Barme en 2018. Positionnement double : missions techniques senior pour la finance / assurance, et **services IA** — réalisation de sites internet, motion design pour YouTube, animation 3D — pour les entreprises, associations et créateurs (repositionnement du 13/10/2026 ; **aucun prix affiché**, devis après cadrage).

## Direction artistique

Design **"Cyber Cabinet"** — palette navy profond + cyan électrique + accent orange du logo. Typographie : Space Grotesk (display) + Manrope (corps) + JetBrains Mono (annotations).

| Couleur | Hex | Usage |
|---|---|---|
| `--bg-1` | `#0A0F1C` | Fond principal |
| `--accent` | `#00E5FF` | Cyan électrique — CTA, liens actifs, glow, wireframe 3D |
| `--warm` | `#F08A2C` | Orange du logo — points d'accent rares |
| `--fg-0` / `--fg-1` / `--fg-2` | `#F2F6FF` → `#8993AF` | Échelle de gris-bleu du texte |

## Stack

- **Front** : HTML5 + CSS3 + JavaScript vanilla — zéro framework, zéro bundler
- **Back (formulaire)** : PHP + [PHPMailer](https://github.com/PHPMailer/PHPMailer) sur SMTP Infomaniak, anti-bot [Cloudflare Turnstile](https://www.cloudflare.com/products/turnstile/)
- **3D temps réel** : [`<model-viewer>`](https://modelviewer.dev/) 4.2.0 (Three.js sous le capot) pour le wireframe interactif
- **Pipeline 3D (build-time)** : Blender 4.x headless + [glTF-Transform](https://gltf-transform.dev/) + Draco — voir [§ Pipeline wireframe](#pipeline-wireframe-3d)
- **Google Fonts** : Space Grotesk, Manrope, JetBrains Mono
- **CSS custom properties** + `@property` pour les transitions interpolables (CTA banner gradient)

## Structure du site

Site **multi-pages** (une page par rubrique du menu) — l'accueil est une **landing** qui renvoie vers les pages dédiées.

| Page | URL FR ↔ EN | Contenu |
|---|---|---|
| **Accueil** | `index.html` ↔ `index-en.html` | Landing : hero + marquee + **news du journal** (→ Journal, avec vignette animée) + aperçu des 2 offres (→ Services) + teaser profil (→ À propos) + références + bandeau CTA (→ Contact) |
| **Services** | `services.html` ↔ `services-en.html` | 2 cartes détaillées (conseil / **services IA** : sites internet · motion design YouTube · animation 3D, chacun lié à sa page d'offre) + méthode (4 étapes) + valeurs + aperçu 3D (→ Animation 3D) |
| **Journal** | `blog.html` ↔ `blog-en.html` (EN : « Insights ») | Retours d'expérience (articles bilingues, flux RSS `feed.xml`/`feed-en.xml`) ; teaser des 5 derniers articles sur l'accueil (le plus récent en premier) ; boutons « Lire sur LinkedIn / Facebook » en fin d'article vers les posts publiés |
| **Réalisations** | `realisations.html` ↔ `portfolio.html` | **Trois sites, trois rôles** — Le Cerf Thym (le client, avec son avis 5/5 sourcé), PRV Concept (le laboratoire, avec un bloc de transparence : le fondateur de NSY préside l'association) et NSY lui-même (la démonstration, code public). Vidéos de parcours intégrées (YouTube), puis une section **« Vidéo & 3D »** (`#video-3d`) : l'intro YouTube « La forge » de NSY (en tête), le Short R25 en 3D (chaîne NSY), l'intro YouTube « Le V à 90° » de PRV Concept et l'intro de la chaîne Zick'Family en camping-car (client, avis Google 5/5 cité) — les trois intros en lecteur YouTube (vidéos de la chaîne NSY), bouton vers la chaîne du client. **Aucun prix** : une phrase « chiffré sur devis, après cadrage ». **Règle owner (23/09/2026) : un descriptif décrit l'EXISTANT, jamais son historique** — « La FAQ compte 697 questions », pas « passée de 87 à 697 » ; ni « depuis septembre 2026 », ni « désormais », ni « s'y ajoutent » |
| **À propos** | `a-propos.html` ↔ `about.html` | Profil Cédric Barme (bouton « Me suivre sur LinkedIn »), signaux, parcours, **récit « Pourquoi NSY existe »**, principes |
| **Pourquoi NSY ?** | `pourquoi-nsy.html` ↔ `why-nsy.html` | La philosophie : interlocuteur unique, modèle « en prise directe », partenariat ESN (grands comptes), disponibilité réelle — FAQPage JSON-LD, liée depuis le footer et À propos |
| **Contact** | `contact.html` ↔ `contact-en.html` | Formulaire (PHP) + canaux directs + demande de faisabilité |
| **Animation 3D** (offre) | `conception-3d.html` ↔ `3d-design.html` | Page d'offre « Animation 3D » (adresse historique conservée) : ce que NSY réalise + deux démonstrations — modèle wireframe Renault interactif et Short YouTube |
| **Motion design YouTube** (offre) | `motion-design-youtube.html` ↔ `youtube-motion-design.html` | Page d'offre : intros et outros de vidéos, génériques, habillage, vidéos de marque animées ; méthode, outils, livrables, un exemple |

Le formulaire de contact est servi par `contact.php` ; il porte depuis le 13/10/2026 un **objet de la demande** (`<select name="service">` : conseil · site internet · motion design · animation 3D · autre, préselectionnable par `?service=`), repris en sujet du courriel et dans l'accusé de réception. La nav du haut a **6 liens** (Accueil, Journal, Services, Réalisations, À propos, Contact) ; Animation 3D, Motion design et FAQ sont accessibles depuis le footer.

Pages annexes : **FAQ** `faq.html` / `faq-en.html`, **8 paires de pages piliers** (expertises & offres, vague 2 GEO), **articles du journal** (7 : « SEO vs GEO », « Un chatbot IA branché sur un forum », « Créer son site avec l'IA en un week-end », « Des téraoctets au mégaoctet », « Un site, un forum, une boutique, un seul compte », « La même question, tous les trois mois », « Pas seulement des sites » — figures dans le corps : lecteurs YouTube, images côte à côte, boucle ; vignettes animées, toutes au logo NSY), **5 pages villes** en paires FR/EN (Orléans · Tours · Paris · Lyon · Bordeaux) + **consultant technique Paris**, **offre refonte** `refonte-site-internet.html` / `website-redesign.html`, **offre motion design** `motion-design-youtube.html` / `youtube-motion-design.html`, **questionnaire de faisabilité** `faisabilite.html` / `feasibility.html` (**quatre parcours** : création · refonte · motion design · animation 3D — les sections portent `data-if="creation refonte"`, `"motion"` ou `"3d"`, `js/faisabilite.js` ne compte que les étapes visibles et les renumérote ; `?projet=motion` préselectionne), pages légales — **72 pages** au total.

## Bilingue (FR / EN)

Une page HTML par langue (pas de build, SEO propre), avec slugs **réellement traduits** :

| FR | EN |
|---|---|
| `index.html` (`/`) | `index-en.html` |
| `mentions-legales.html` | `legal-notice.html` |
| `confidentialite.html` | `privacy.html` |
| `realisations.html` | `portfolio.html` |
| `faisabilite.html` | `feasibility.html` |
| `faq.html` | `faq-en.html` |
| `expertise-migration-java-ee.html` | `java-ee-migration.html` |
| `expertise-wildfly-jboss.html` | `wildfly-jboss-expert.html` |
| `expertise-openshift-kubernetes.html` | `openshift-kubernetes-expert.html` |
| `expertise-kafka-messagerie.html` | `kafka-messaging-expert.html` |
| `conformite-dora.html` | `dora-compliance.html` |
| `integration-claude-entreprise.html` | `claude-integration.html` |
| `creation-site-ia.html` | `ai-website-creation.html` |
| `glossaire-ia-web.html` | `ai-web-glossary.html` |
| `services.html` | `services-en.html` |
| `a-propos.html` | `about.html` |
| `pourquoi-nsy.html` | `why-nsy.html` |
| `contact.html` | `contact-en.html` |
| `conception-3d.html` | `3d-design.html` |

- **Switch de langue** : drapeaux 🇫🇷 / 🇬🇧 dans la nav → pose un cookie `nsy_lang` (1 an, `SameSite=Lax`) et redirige vers la variante. La cible est le **lien réel du drapeau** (écrit par `scripts/sync-partials.mjs` depuis le hreflang de chaque page), sinon le `<link rel="alternate" hreflang>`, et en dernier recours la table de slugs de `js/app.js` (vécu 05/10/2026 : la table seule oubliait sept paires, le drapeau laissait sur place).
- **Auto-détection** : sur `/` (sans cookie), `.htaccess` lit `Accept-Language` et redirige en 302 vers `/index-en.html` si le navigateur est en anglais. Le choix utilisateur (cookie) prime ensuite.
- **hreflang réciproque** `fr` / `en` / `x-default` sur les 72 pages, canoniques auto-référencées.
- **Cookie `nsy_lang`** : unique cookie fonctionnel, posé sur action explicite (clic drapeau) — exempté de consentement (délibération CNIL 2020-091). Documenté dans les pages légales.

> ⚠️ **Une modif de langue s'applique à TOUT le site, à chaque couche** — pas seulement le texte visible. Penser à : le HTML visible (FR + EN), les **chaînes d'UI injectées en JS** (états du bouton et toasts du formulaire dans `js/app.js`, pilotés par `pageLang`), les **réponses serveur + l'email** (`contact.php`, pilotés par le champ caché `lang`), le **champ caché `lang` de chaque formulaire**, le meta/OG/JSON-LD, les pages légales, le sitemap et le chatbot. Le formulaire de contact est bilingue de bout en bout (front + erreurs serveur + email d'auto-réponse).

## Fonctionnalités interactives

- **Dashboard KPI privé** (`/stats/`, Basic Auth) : visiteurs humains (bots
  exclus), pages vues, **lectures par les IA** (ChatGPT-User, OAI-SearchBot… —
  le KPI GEO), abonnés/engagement/repartages publics Facebook, provenance
  (referrals + référents détaillés), **profils** (appareils/OS/navigateurs) et
  **parcours** (entrées, sorties, enchaînements, profondeur, durée), compteurs
  du journal, **Search Console** (clics, impressions, position, top
  requêtes — compte de service, JWT signé en PHP pur), **pays et villes des
  visiteurs** (DB-IP City Lite résolue sur le serveur, aucune IP conservée —
  agrégats par lieu) avec **carte du monde interactive** (zoom molette,
  glisser, regroupement à l'écran), **section Provenance IA dédiée** (visites venues d'une réponse
  d'assistant, courbe par assistant, entonnoir « lectures des robots → visites
  humaines » à double axe, pages réellement citées par les IA, et comportement
  de ces visiteurs comparé à la moyenne du site) — navigation temporelle **façon ELK** (périodes rapides/absolues,
  buckets jour/semaine/mois, comparaison N-1, périodes incomplètes, la première et la dernière, en pointillé et projetées au prorata des jours relevés) + **filtres** (pills cliquables,
  barre de requête `bot:` `page:` `referral:` `ia:`, métrique au choix, séries
  superposées), **rubrique Formulaires** (envois reçus, tentatives bloquées par
  famille — robots, spam, champs invalides, cadence —, erreurs d'envoi, et
  **état de l'anti-bot** vérifié chaque nuit ; source : journal serveur sans
  donnée personnelle), **agent d'analyse conversationnel** (`stats/chat.php`, derrière
  le même Basic Auth) : on lui pose une question sur la période affichée et il
  répond en s'appuyant sur un dossier de faits **calculé par le dashboard** —
  totaux, pics détectés par écart à la médiane, et calendrier automatique des
  événements (articles du flux RSS, publications Facebook/Instagram, vidéos,
  actions techniques lues dans les messages de commit). Le modèle ne calcule
  rien : il ne peut donc pas inventer de corrélation, et signale une proximité
  de dates comme une coïncidence, jamais comme une cause. Le panneau disparaît
  si aucune clé de modèle n'est configurée, **rubrique Avis clients** (une ligne par source — Facebook
  collecté automatiquement, Google et PagesJaunes déclarés et relevés à la
  main faute d'API ouverte, avec les liens de sollicitation ; aucune donnée
  nominative : ni auteur ni texte, seulement des comptes), **rubriques Dépôt GitHub** (consultations, clones, pages et
  référents du code public) et **Chaîne YouTube** (vues, abonnés, vidéos —
  l'API ne publiant que des cumuls, la courbe trace les vues et abonnés CUMULÉS
  et les cartes le gain de la période, calculé d'une collecte à l'autre — 13/10/2026 ; les
  collaborations publiées par d'AUTRES chaînes sont lues dans l'étagère « Collaborations » de la page Accueil de la chaîne et
  listées à part, jamais dans les totaux — 23/10/2026, essai sans écriture `?seul=youtube` ; d'autres
  chaînes peuvent être suivies à part par `youtube_autres` dans `_secret/kpi.php` — aucune sur nsy.fr,
  @machouse78 sur prv-concept.com), toutes deux **facultatives** : sans clé, la rubrique et son onglet
  disparaissent. **Stories** Facebook et Instagram (04/09/2026) : une story ne vit que
  24 h dans l'API, le collecteur tient un carnet (`_secret/kpi-stories.json`, maximum
  des mesures) alimenté la nuit ET par le mode `?key=…&stories=1` à programmer toutes
  les 4 à 6 h ; tableau « Stories » sous les publications (Instagram : vues, portée,
  réponses, interactions ; Facebook : comptée, mesures non exposées). Collecté chaque
  matin à J-1 par `stats-collector.php` (tâche
  planifiée Infomaniak) depuis les access logs et l'API Graph, historique JSON
  **illimité, alimenté UNIQUEMENT par les logs** (jamais d'export AWStats :
  bots inclus, échelle faussée), **aucune donnée personnelle**
  (agrégats seuls)
- **Collecte en panne = visible** (18/09/2026) : une tâche planifiée qui échoue ne dit
  rien — le tableau de bord s'arrête net, comme une semaine calme. Deux parades :
  le tableau affiche « Collecte arrêtée » en tête dès que sa dernière journée est
  plus vieille que J-2 ; et le collecteur a un mode **garde** en lecture seule
  (`?garde=<clé>`, clé à part dans `_secret/kpi-garde.key`, jamais celle de la
  collecte) qui ne renvoie que deux dates — la dernière journée collectée et la
  dernière écriture du carnet des stories — à un chien de garde externe qui alerte
  par courriel. Sans le fichier de clé, le mode n'existe pas (404).
- **Le chien de garde vit ICI depuis le 15/12/2026** (`kpi-garde.php`, tâche planifiée
  quotidienne à 4 h, URL dans `_secret/kpi-cron-url.txt`). Il surveille **nsy.fr**
  (lu sur place), **prv-concept.com** et **lecerfthym.fr** (par leur mode `garde`,
  configuré dans `_secret/kpi-garde.php`) et prévient par courriel sous l'identité
  de NSY. Il a vécu sur prv-concept.com du 18/09 au 15/12/2026 : ses alertes
  partaient alors sous l'identité de PRV, logo compris, même quand elles portaient
  sur un autre site. Sa clé d'appel lui est PROPRE (`_secret/kpi-garde-cron.key`) :
  une clé erronée dans les tâches de collecte ne doit pas le faire taire en même
  temps qu'elle arrête la collecte.
- **Compteurs de vues / « j'aime » du journal** : barre discrète sous la date de
  chaque article (`journal-stats.php`, stockage fichier dans `_secret/`, aucun
  contenu personnel — des agrégats par article, un seul compteur pour la paire
  FR/EN). Vue comptée une fois par session, « j'aime » togglable (état en
  localStorage), plafond journalier par IP hachée, tests unitaires + HTTP dédiés
- **Année & expérience dynamiques** : `data-current-year`, `data-years`, `data-years-fr` injectés en JS (basé sur `2026 - 14 = 2012` comme année de début de carrière)
- **Nav ancrée** (`position: sticky`) + **jauge de lecture** cyan sous le menu (scaleX composité). Piège résolu : `overflow-x: hidden` sur `html/body` désactivait silencieusement le sticky → remplacé par `overflow-x: clip` (même correctif que prv-concept.com), avec `scroll-padding-top` pour que les ancres atterrissent sous le menu
- **Scroll-spy nav** via `IntersectionObserver` — la rubrique active passe en cyan
- **Animations & micro-interactions** (UX pass) : entrée hero échelonnée, reveal au scroll avec stagger par conteneur, **compteurs animés** au scroll-in (14+, 3 max…), **parallaxe souris** sur le visuel hero (5 plans de profondeur, lerp amorti, desktop uniquement), sheen sur le CTA principal, hovers étapes/chips/flèches, soulignés animés du footer, marquee en pause au survol — le tout **uniquement en `transform`/`opacity`**, rAF auto-stoppés au repos, et **`prefers-reduced-motion` intégral**
- **Vidéo hero** : `nsy-hero-forge.mp4` en `object-fit: cover`, masquée dans le **grand cercle** extérieur, terminaux ASCII flottants — le logo NSY forgé dans le métal sur sa carte électronique (le courant parcourt le circuit du N, le réseau de neurones du Y s'anime, le cerveau de l'IA veille)
- **Cards services** : au survol, l'image PNG cross-fade vers une vidéo MP4 ; retour à `currentTime = 0` au mouseleave
- **CTA banner** : 2 dégradés radiaux (cyan + orange) qui suivent la souris via `--mx` / `--my`, retour en douceur (550 ms) grâce à `@property`
- **Animation 3D** — page d'offre `conception-3d.html` / `3d-design.html` (adresse historique conservée ; section `#creations`) : ce que NSY réalise (animations pour YouTube, logos et objets en volume, modèles interactifs), puis deux démonstrations ; plus un **aperçu du modèle** en bas de la page Services :
  - **Vidéo YouTube** de la chaîne NSY, intégrée via `youtube-nocookie.com` (aucun cookie avant lecture)
  - **Modèle wireframe interactif** d'une Renault R25 Baccara 1992 (`<model-viewer>`) — rendu filaire cyan néon, rotation auto + drag souris/tactile ; **supersampling ×2 sur écrans non-Retina** (lignes lisses en DPR 1) et pastille « Faites pivoter » auto-masquée après la première manipulation
  - Page dédiée en **2 colonnes** desktop (vidéo agrandie à gauche, wireframe à droite), **empilée** sur mobile (≤ 920 px) ; l'aperçu Services ne montre que le modèle (`loading="lazy"`) avec un lien « Découvrir l'animation 3D »
- **Assistant IA conversationnel** — LLM Mistral (gratuit, UE) ancré dans les contenus du site (RAG), repli local sans API (voir ci-dessous)
- **Formulaire contact** : objet de la demande (`<select name="service">` : conseil · site internet · motion design · animation 3D · autre, préselectionnable par `?service=`), horizon de démarrage, message libre → traité par `contact.php` (envoi réel + auto-réponse, libellés FR/EN)
- **Questionnaire de faisabilité** (`faisabilite.html` / `feasibility.html`) : wizard à **quatre parcours** (création · refonte · motion design · animation 3D : sept étapes pour un site, trois pour la vidéo et la 3D ; sections marquées `data-if`, étapes visibles renumérotées par `js/faisabilite.js`, `?projet=` préselectionne) au thème du site, accessible depuis la section Contact. Soumission identique au formulaire de contact → `faisabilite.php` (mêmes SMTP / Turnstile / anti-bot, email admin + auto-réponse au même style). Les libellés vivent dans le HTML (FR/EN) ; le JS les sérialise en un payload structuré rendu génériquement par le PHP, donc FR / EN / email ne divergent jamais

### Assistant IA « Ansley » — LLM gratuit + RAG, repli local

L'assistant a une identité : **Ansley, l'architecte IA de NSY** — mascotte animée (FAB portrait 132×168 avec halo + bulle d'accueil, avatar animé dans l'en-tête du panneau, boucles boomerang générées par IA). Panneau glassmorphic, présent sur **les 64 pages** (partial `partials/chatbot.{fr,en}.html`). Architecture à deux étages, **100 % gratuite** :

**Étage 1 — IA générative (`chat.php`)** : le widget interroge un proxy PHP qui
appelle un LLM **Mistral** (palier gratuit « Experiment », société française,
données traitées en UE) via l'API OpenAI-compatible.

- **RAG maison** : le proxy injecte `llms-full.txt` (la base de connaissances déjà maintenue pour le GEO) comme contexte système → le bot répond avec les **vrais faits du site**, dans **la langue du visiteur** (quelle qu'elle soit), et sait dire « je ne sais pas ». Une seule source de vérité, zéro duplication.
- **Garde-fous** : jamais de prix ni d'email, **strictement factuel** (aucune invention — uniquement les FAITS, sinon renvoi au contact), **ne pointe jamais hors de nsy.fr** — à une exception près (juillet 2026) : les **liens officiels de NSY** sont whitelistés (sites clients réalisés prv-concept.com et lecerfthym.fr, LinkedIn entreprise + profil fondateur, GitHub, YouTube, publications sociales officielles des articles du journal) et rendus cliquables en nouvel onglet ; tout AUTRE lien externe reste neutralisé. Renvoi systématique vers le formulaire de contact, refus poli du hors-sujet, résistance aux tentatives de détournement. Le « pas de lien externe » est **appliqué côté serveur** (`chat.php` : lien Markdown non whitelisté → libellé seul, URL nue supprimée, parenthèses vides purgées), pas seulement via le prompt. Quand une réalisation est évoquée : son URL dès la première mention + le lien vers l'offre [Création de site IA](https://www.nsy.fr/creation-site-ia.html) en fin de réponse.
- **Protection du quota gratuit** : clé API côté serveur uniquement (`_secret/ai.php`, gitignoré), contrôle d'origine, rate-limiting par IP (8/min, 60/jour, hachée — aucun contenu journalisé) + plafond global (1 500/jour), retry sur le 429 fournisseur.
- **Mémoire de conversation** : historique en `sessionStorage`, la discussion **suit le visiteur de page en page** ; effet machine à écrire (désactivé si `prefers-reduced-motion`) ; rendu Markdown minimal **sécurisé** (échappement complet, seuls `**gras**` et liens internes `page.html` réintroduits).
- **Transparence** : badge « IA · Mistral » dans l'en-tête, note UE/données sensibles dans le pied du widget, section RGPD dédiée dans les pages de confidentialité.

**Étage 2 — repli local (règles)** : l'ancien moteur d'intentions bilingue (16 sujets, scoring par spécificité, variantes, détection de langue par message) reste embarqué. Pas de clé configurée, quota atteint, API en panne ou hors-ligne → il répond instantanément, et l'UI l'affiche honnêtement (« Réponses automatisées »).

**Voyant de disponibilité** : l'en-tête du widget reflète l'état réel de Mistral — **vert** « En ligne · IA générative » si disponible, **orange** « IA indisponible · réponses locales » sinon. Piloté par un endpoint **health** de `chat.php` (`POST {health:true}` → `{available}`, sans génération) : cache serveur 90 s alimenté par les vraies requêtes + sonde gratuite `GET /v1/models` sur cache périmé ; ping client à l'ouverture du panneau (cache 3 min). Un throttle par IP ne fait **pas** basculer le voyant — seule une vraie indisponibilité le fait.

**Mise en service** (une fois) : créer une clé gratuite sur [console.mistral.ai](https://console.mistral.ai) (plan Experiment), copier `_secret/ai.php.example` → `_secret/ai.php` sur le serveur et y coller la clé. Sans ce fichier, le bot fonctionne en mode règles.

### Formulaire contact — backend PHP

`contact.php` (partage `antispam.php` et `formulaires.php` avec `faisabilite.php`) :
1. Vérifie le **token Cloudflare Turnstile** (anti-bot) côté serveur — en **fail-open** depuis le 02/09/2026 (`formulaires.php`) : si Cloudflare rejette **notre** clé (`invalid-input-secret`), est injoignable ou répond n'importe quoi, le contrôle est **contourné** et l'envoi continue sous les autres remparts (le sujet de l'e-mail porte « ⚠ anti-bot non vérifié »). Seul un verdict qui incrimine le **jeton du visiteur** (invalide, expiré, déjà consommé) reste un refus 403. Vécu : la clé rejetée par Cloudflare rendait chaque humain muet avec une 403 pendant que le site paraissait sain
2. **Honeypot** anti-spam (champ caché que seuls les bots remplissent)
3. **Anti-spam de contenu** (`antispam.php`) : score heuristique sur plusieurs signaux — liens et raccourcisseurs d'URL, TLD à risque, expressions typiques du spam, montants, majuscules criardes, nom contenant des chiffres. Au-delà du seuil → **abandon silencieux** (faux `{ ok: true }`, aucun email) + trace dans `_secret/spam.log` (403 en HTTP, lisible en FTP) pour repérer un faux positif. Plus un plafond journalier par IP et un throttle par envoi.
   ⚠️ **Les valeurs — seuil, listes, poids, plafonds — ne sont pas dans ce dépôt** : elles vivent dans `_secret/antispam-rules.php` (modèle : `_secret/antispam-rules.php.example`). Les publier reviendrait à donner la recette pour les contourner ; le code, lui, reste lisible et vérifiable. Le fichier est facultatif — absent, des défauts de repli minimaux s'appliquent
4. Envoie le message à la boîte NSY via **PHPMailer + SMTP Infomaniak** (notification interne en FR). L'adresse n'apparaît **nulle part sur le site public ni dans ce README** (anti-scraping) : les visiteurs passent par le formulaire, l'auto-réponse porte un `Reply-To` interne
5. Envoie une **auto-réponse HTML** au prospect, **localisée FR/EN** selon le champ caché `lang` (objet, corps HTML, version texte, `<html lang>`, libellé du service)
6. Répond en JSON (`{ ok: true }` ou `{ ok: false, error }`) → message d'erreur **sous le bouton d'envoi**, qui reste affiché jusqu'au prochain essai (les pages formulaire n'ont pas d'élément toast : avant le 02/09/2026, aucune erreur ne s'affichait, le visiteur ne voyait qu'un bouton « Réessayer »)
7. **Journalise chaque tentative** dans `_secret/formulaires.log` (une ligne JSON : formulaire, heure, issue — **sans IP, ni nom, ni e-mail**) : c'est la source de la rubrique **Formulaires** du dashboard KPI. Issues : envoyé, envoyé anti-bot contourné, honeypot, spam, anti-bot absent/refusé, champs invalides, cadence, plafond, erreur d'envoi, erreur de configuration
8. **Alerte le propriétaire** par e-mail (`nsy_alerte_owner()`, au plus une par 24 h et par sujet) dès qu'un envoi passe en mode contourné ; le collecteur KPI re-vérifie la clé **chaque nuit** et alerte tant qu'elle reste rejetée ; `./deploy.sh` la pré-vérifie avant chaque envoi FTP

**Bilingue de bout en bout** : tous les messages d'erreur JSON renvoyés au front (via un helper `$L(fr, en)`) **et** l'email d'auto-réponse suivent la langue du visiteur (champ caché `lang`). Côté navigateur, les états du bouton (`Envoi…/Sending…`, `Envoyé ✓/Sent ✓`, `Réessayer/Retry`) et les toasts sont pilotés par `pageLang` dans `js/app.js`.

Les identifiants SMTP vivent dans `_secret/config.php` (gitignored). Modèle fourni : `_secret/config.php.example`.

**Le logo NSY en tête de chaque courriel** (owner, 19/09/2026 — en attendant BIMI, qui seul met le logo
dans le rond de l'expéditeur) : `courriel-logo.php`, fonction `site_courriel_logo($m)` appelée juste
avant chaque `send()`. La notification et l'auto-réponse de `contact.php` et de `faisabilite.php`
placent `<img src="cid:logo_courriel">` en tête ; les alertes de `formulaires.php`, en texte brut,
sont habillées d'un HTML aux couleurs du site (texte d'origine gardé en version texte). Logo
incorporé (`public/nsy-logo.png`, 8 Ko), affiché sans « afficher les images ». Ne lève jamais : sans
logo, le courriel part tel quel. La newsletter a son propre logo. Détail : skill `skill-nsy-website`,
§ « Le logo dans les courriels ».

### Newsletter du journal — un e-mail à chaque nouvel article

**Inscription** : bloc « Recevoir les prochains articles » en fin de chaque article (avant le bloc réseaux) et sous la liste de `blog.html` / `blog-en.html` — source unique `partials/newsletter.{fr,en}.html`, injectée par `scripts/sync-partials.mjs` (marqueurs `@partial:newsletter`, posés d'office dans un nouvel article de la liste). `js/app.js` l'envoie en `fetch` ; succès et erreurs restent affichés sous le bouton. Sans JS, le formulaire part quand même et reçoit une page HTML.

**`newsletter.php`** (endpoint unique, bloc de configuration en tête — copiable tel quel sur un autre site) :
- `POST ?action=inscrire` → abonné en **attente** + e-mail de confirmation (**double opt-in**, PHPMailer comme `contact.php`). Même réponse neutre pour une adresse déjà confirmée, un robot du honeypot ou une demande répétée sous 10 min : rien ne révèle qui est abonné. Remparts : honeypot, piège temporel (horodatages `rendu`/`envoi` posés par le JS ; « trop rapide » est un refus **visible**, un humain pressé peut réessayer ; absents = sans JS → accepté, fail-open), origine du site, plafond de 10 inscriptions / jour / IP hachée (`antispam.php`). Pas de Turnstile.
- `GET ?action=confirmer&t=…` → **confirmé** (date du consentement), page aux couleurs du site, FR/EN selon l'abonné.
- `GET ?action=confirmer|desinscrire&t=…` → page à **bouton**, en lecture seule : les antivirus d'entreprise ouvrent les liens des e-mails, un GET qui agirait confirmerait ou désinscrirait à l'insu du lecteur. `POST` (le bouton, ou la désinscription **en un clic** des messageries, RFC 8058) fait la transition.
- Stockage `_secret/newsletter.json` : e-mail, langue, état, jeton (`random_bytes(16)`), dates — pas d'IP. Verrou `flock` + renommage atomique ; un fichier illisible n'est jamais réécrit ; attentes de plus de 30 jours purgées à l'écriture suivante.
- Événements dans `_secret/formulaires.log` (formulaire `newsletter`, **sans adresse**) : inscription, relance, confirmation, désinscription (lien / un clic), rejets. `nl_comptes()` / `nl_comptes_fichier()` : confirmés par langue, attentes, désinscrits — pour le tableau de bord (charger le fichier avec `NL_BIBLIOTHEQUE` défini).
- Aucun `error_log()` : traces dans `_secret/newsletter-diag.log` (adresses masquées, remis à zéro à 2 Mo), garde-fou `set_error_handler` (5 traces, arrêt au-delà de 10). Échec SMTP : inscription annulée, erreur visible, alerte owner (1 / 24 h) — **sauf** quand la messagerie d'Infomaniak refuse l'adresse DU VISITEUR (« 554 5.7.1 … <adresse> is rbl blacklisted », adresse ayant servi à du spam) : issue `adresse_refusee` (« Adresse sur liste noire » dans /stats/), message « essayez avec une autre adresse », pas d'alerte (`nl_adresse_refusee()`, 03/12/2026, vécu sur prv-concept.com). Seule l'adresse du destinataire déclenche ce cas : si c'est notre adresse d'expédition qui est citée, l'alerte part comme avant. Même traitement quand le **domaine** de l'adresse du visiteur n'existe pas (« <adresse>: Recipient address rejected: Domain not found », faute de frappe ou adresse de robot) : issue `domaine_inconnu` (« Domaine inexistant » dans /stats/), message « vérifiez l'adresse », pas d'alerte (`nl_domaine_inconnu()`, 18/12/2026 — deux fausses alertes les 17 et 18/12) ; un refus côté « Sender » vise notre expéditeur et alerte comme avant.

**Envoi d'un article** — depuis le poste, jamais depuis le serveur :

```bash
python3 scripts/newsletter-envoi.py <slug-FR>                # DRY-RUN : comptes par langue + deux aperçus HTML, rien ne part
python3 scripts/newsletter-envoi.py <slug-FR> --test moi@…   # les versions FR et EN à une seule adresse
python3 scripts/newsletter-envoi.py <slug-FR> --go           # envoi réel, un par un (1 s), arrêt à la 1ʳᵉ erreur SMTP
```

Le script lit l'article FR et son pendant EN dans le dépôt (titre, chapô, `og:image`), lie l'article avec `utm_source=newsletter&utm_medium=email&utm_campaign=<slug-FR>`, pose un lien de désinscription personnel et les en-têtes `List-Unsubscribe` / `List-Unsubscribe-Post`. La liste arrive par FTPS (`_secret/ftp.env`) et reste **en mémoire** : jamais écrite sur le disque, jamais affichée. Chaque envoi est inscrit dans `_secret/newsletter-envois.json` sur le serveur ; un second envoi du même slug est refusé sans `--force`. Ce journal s'écrit de façon **atomique** (`envoie_octets()` de `scripts/ftp_atomique.py`, 19/09/2026) : un `STOR` sur place le vidait d'abord, et une coupure à ce moment laissait un journal vide, relu comme `{}` — le refus du second envoi s'évaporait. SMTP : `_secret/config.php` (lu sans exécuter de PHP ; clé facultative `newsletter_from`).

**Sous le bouton « Lire l'article », une icône par publication** (owner, 22/09/2026) : LinkedIn et Facebook. Le script lit les liens DANS l'article, dans ses boutons de retour « Lire sur LinkedIn / Facebook » ; seules les adresses de **publication** comptent (`linkedin.com/pulse|posts|feed/update`, `facebook.com/share|reel|…/posts`) — jamais la page Facebook ni le profil LinkedIn de l'en-tête. Un article pas encore publié n'a pas l'icône, et le dry-run le dit (« ABSENTES de l'article : … ») : **l'e-mail part après la publication et le câblage des boutons**. Icônes hébergées (`public/newsletter/linkedin.png`, `facebook.png`, 84 px affichées en 28), mêmes liens en clair dans la version texte. Sur prv-concept.com, les mêmes icônes sont Facebook, Instagram et le Père Hervé (forum).

**Tableau de bord, onglet « Newsletter »** (owner, 22/09/2026 : « le nombre d'inscrits et les adresses ») : `stats/newsletter.php` lit `_secret/newsletter.json` en lecture seule avec les fonctions de `newsletter.php` en mode bibliothèque (`NL_BIBLIOTHEQUE`) — les comptes sont ceux de l'envoi. Trois compteurs (inscrits FR/EN, en attente, désinscrits) et la liste : adresse, langue, état, dates. **Le jeton d'une fiche ne sort jamais** (il vaut signature : confirmer, se désinscrire). Lien direct : `stats/#newsletter`. Même onglet sur prv-concept.com.

## Pipeline wireframe 3D

Le modèle `public/renault-wireframe.glb` (**575 Ko**, rendu filaire cyan néon) est généré depuis un `.blend` source via une chaîne reproductible (`scripts/`) :

```bash
./scripts/build-wireframe.sh
```

1. **Blender headless** (`process-renault.py`) : purge le décor, joint les 163 maillages, recentre + normalise l'échelle (bbox ~2 unités centrée sur l'origine), décime agressivement (~15 k triangles), applique un matériau cyan émissif `#00E5FF`, exporte en GLB **TRIANGLES**.
2. **Post-traitement Node** (`tris-to-lines.mjs`) : convertit les indices triangles → arêtes uniques dédoublonnées et bascule la primitive en **`GL_LINES`** → vrai filaire 1 pixel (et non des tubes 3D qui fusionnent en blob).

Outils de vérification (j'ai appris à ne rien pousser sans regarder le rendu) :
- `render-comparison.py` — rend un `.blend` ou un `.glb` via Cycles
- `screenshot-glb.mjs` — charge le GLB dans un Chrome headless + `<model-viewer>` (rendu identique au navigateur)
- `diagnose-renault.py` — rend le `.blend` brut sous plusieurs angles

**Prérequis** : Blender 4.x (`/Applications/Blender.app` sur macOS) + `npm install` (devDeps : `@gltf-transform/*`, `draco3dgltf`, `puppeteer`). Le `.blend` source est gitignored (trop lourd) — seul le `.glb` optimisé est livré.

## Performance & éco-ressources

Un site « cyber » avec vidéos, 3D temps réel et animations peut vite faire chauffer le CPU/GPU. Tout ce qui tourne en boucle est mis en pause dès que ce n'est pas visible — principe : **on ne décode / n'anime / ne rend que ce que l'utilisateur regarde**.

- **Vidéos** : une `<video loop>` re-décode chaque image en continu (aucun « cache de frames décodées »). Un `IntersectionObserver` (`js/app.js`) met chaque vidéo en boucle **en pause quand elle quitte l'écran** et la relance à son retour ; un écouteur `visibilitychange` met **tout en pause quand l'onglet est masqué**. Au chargement, seules les vidéos visibles décodent.
- **Vidéo hero** (`nsy-hero-forge.mp4`, depuis le 19/11/2026) : la fin de l'intro « La forge », rendue en 3D dans Blender (EEVEE) par script, carrée **960×960**, 30 i/s, **7,5 s**, **sans piste audio**, **1,3 Mo** (H.264, une seule image clé pour toute la boucle). **Boucle refermée au pixel** : tout ce qui bouge (courant, neurones, cerveau, poussière, reflet, caméra) est périodique sur 7,5 s, la dernière image s'enchaîne sur la première — l'attribut `data-boucle-continue` coupe donc le fondu vers transparent de `js/app.js`, qui ferait clignoter le logo à chaque tour. Le poster (`nsy-hero-forge-poster-640/960.webp`, 27/45 Ko, + `.jpg` opaque pour Google) est la première image de la boucle : aucun saut au démarrage. Nouveaux noms de fichiers pour ne pas servir l'ancienne vidéo depuis le cache ; l'ancienne `nsy-hero.mp4` reste dans `public/`. Mise en pause hors-écran comme les autres vidéos.
- **Portrait (À propos)** : une **image fixe** (`photo-profil.jpg`, upscalée en 4K puis redescendue à 1600×1200 — elle sert aussi d'image au JSON-LD). Un fond animé généré par IA l'a remplacée un mois durant l'été 2026 ; il a été **retiré** — une vidéo en boucle derrière un portrait coûte du décodage permanent pour un gain discutable, et le rendu ne convainquait pas. La carte profil est donc un simple `<img>`.
- **Overlays épinglés en couche GPU** : `.nav`, la bulle d'accueil, le FAB et le panneau du chat portent `will-change: transform`. Sur les pages qui intègrent un lecteur YouTube (Réalisations, Animation 3D), l'iframe est une surface composée par un **autre processus** ; quand elle glissait sous ces overlays au défilement, Chrome recalculait sans cesse la promotion des couches et laissait passer **une image sur trente sans fond peint** — la barre et l'assistant semblaient clignoter ensemble. Diagnostic établi image par image sur une vidéo de l'écran (les captures automatisées, elles, ne reproduisent pas l'artefact).
- **Animations CSS** : la classe `.anim-paused`, posée sur une section via `IntersectionObserver` quand elle sort du champ, fige toutes ses animations (`animation-play-state: paused`, pseudo-éléments compris) ; retirée quand la section revient.
- **Modèle 3D** : `<model-viewer>` met déjà en pause le rendu WebGL hors écran ; on coupe en plus l'`auto-rotate` quand la section Animation 3D n'est pas visible. Le supersampling ×2 (netteté) ne s'applique qu'aux écrans DPR 1 et ne coûte donc rien sur mobile/Retina.
- **Animations JS** (parallaxe hero, compteurs, jauge de lecture) : boucles `requestAnimationFrame` qui **s'arrêtent d'elles-mêmes au repos** (lerp convergé, compteur fini) — aucune boucle infinie ; tout est coupé par `prefers-reduced-motion`.
- **Cache** : `.htaccess` pose `Cache-Control: max-age` (1 mois médias) — évite le **re-téléchargement** (mais pas le re-décodage, d'où la mise en pause ci-dessus).

- **`autoplay` uniquement sur le héros et l'avatar du chat** (visibles au chargement). Toute autre vidéo est en `preload="none"` **sans** `autoplay` : c'est l'`IntersectionObserver` qui appelle `play()` à l'entrée dans la vue. Vécu (audit 23/08/2026) : `autoplay` annule `preload="none"` — dix vidéos, 13 Mo, partaient à 0,6 s.
- **Posters** : toujours le WebP quand il existe (jamais le PNG de 1 Mo). **Poster du héros = une vraie `<img>`** (WebP responsive 640/960, préchargée `fetchpriority="high"`) posée SOUS la vidéo et effacée au `playing` — Chrome n'affiche pas le poster d'une vidéo en `autoplay`, le LCP attendait sinon la première image du mp4.
- **Polices Google non bloquantes** (`media="print" onload="this.media='all'"` + `<noscript>`) ; **`model-viewer` chargé uniquement sur les pages qui ont une balise `<model-viewer>`** (Conception 3D, Services).

Effet mesuré : le décodage vidéo en régime permanent au chargement passe d'environ **94 → 12 M pixels/s** (≈ −87 %), et les sections hors écran ne repeignent plus rien. Audit du 23/08/2026 (Lighthouse mobile) : poids de l'accueil **16,2 → 1,9 Mo**, FCP 4,3 → 3,1 s ; le LCP simulé (~5,5 s) reste gouverné par le chemin critique HTML → CSS → image et la variance de l'hébergement mutualisé.

## Structure du repo

```
nsy-website/
├── index.html / index-en.html          # Accueil (landing) FR / EN
├── services.html / services-en.html     # Services : conseil + services IA (3 offres liées) + méthode + aperçu 3D FR / EN
├── a-propos.html / about.html           # À propos : profil de Cédric Barme FR / EN
├── pourquoi-nsy.html / why-nsy.html     # Pourquoi NSY ? : la philosophie (interlocuteur unique, partenariat ESN) FR / EN
├── contact.html / contact-en.html       # Contact : formulaire PHP + canaux directs FR / EN
├── conception-3d.html / 3d-design.html  # Offre Animation 3D : ce que NSY réalise + démos (maillage, Short) FR / EN
├── motion-design-youtube.html / youtube-motion-design.html  # Offre Motion design pour YouTube FR / EN
├── mentions-legales.html / legal-notice.html
├── confidentialite.html / privacy.html
├── faisabilite.html / feasibility.html  # Questionnaire de faisabilité (4 parcours) FR / EN
├── realisations.html / portfolio.html   # Réalisations clients (vignettes auto-capturées)
├── faq.html / faq-en.html               # FAQ GEO/LLMO : 52 Q/R bilingues + FAQPage JSON-LD
├── (8 paires de pages piliers GEO)      # Une expertise par URL, FR ↔ EN (cf. table des slugs) :
│                                        #   expertise-migration-java-ee, expertise-wildfly-jboss,
│                                        #   expertise-openshift-kubernetes, expertise-kafka-messagerie,
│                                        #   conformite-dora, integration-claude-entreprise,
│                                        #   creation-site-ia, glossaire-ia-web
├── refonte-site-internet.html / website-redesign.html   # Offre refonte (FR/EN)
├── creation-site-internet-<ville>.html  # Pages locales : orleans, tours, paris, lyon, bordeaux
│   / website-creation-<ville>.html      # (+ jumelles EN) — angle PROPRE à chaque ville, jamais dupliqué
├── llms.txt / llms-full.txt             # Contexte structuré pour les IA (spec llmstxt.org)
├── contact.php                          # Backend formulaire contact (PHPMailer + Turnstile)
├── faisabilite.php                      # Backend questionnaire (même pipeline que contact.php)
├── chat.php                             # Proxy IA de l'assistant (LLM Mistral + RAG llms-full.txt)
├── antispam.php                         # Filtre anti-spam partagé (contact + faisabilité)
├── stats-collector.php                  # Collecteur KPI quotidien (logs ik-logs + API Graph FB + stories via carnet 24 h + trafic GitHub + chaîne YouTube + Search Console + pays/villes DB-IP + compteurs) → _secret/kpi-history.json
├── stats/                               # Dashboard KPI privé (Basic Auth) — cartes, courbes SVG, tables (index.html + data.php)
├── scripts/rejoue-jours.py              # Rejoue des journées du collecteur (pause 120 s — jamais enchaîner : blocage Infomaniak vécu le 29/08/2026)
├── scripts/sonde-journal.py             # Lit le journal d'erreurs du serveur par une sonde PHP JETABLE (STOR, une requête, DELE) — delta de TAILLE, jamais de filtre par date. Code 0 rien de grave · 2 NON vierge → STOP · 1 sonde en échec. `--tolere-scanners` décompte sans arrêter le bruit de scanners refusé avant tout script (AH01276, AH01630, AH10244, ModSecurity « Access denied », AH02032 à nom d'hôte à point final, refus « trop de connexions » du limiteur de l'hébergeur, AH00036 « (36)File name too long », AH00690 sur une page d'erreur d'Apache, AH01797 sur un fichier WooCommerce protégé et AH01071 du module MCP — appel anonyme refusé —, AH01075 « reading input brigade » — lecture de la requête du client interrompue, avant tout PHP, quel que soit l'errno (70007, 70008, 104), cette forme seule — : motifs alignés sur prv-concept, 11, 13, 17, 19 et 22/10/2026 ; rotation de minuit reconnue aussi à l'inode du journal, 22/10/2026, banc serveur tests/sonde-rotation.test.py ; lignes entières seulement, la ligne en cours d'écriture relue au passage suivant, 23/10/2026 ; rotation par copie puis vidage reconnue à la première ligne, et fin de la copie d'hier relue, 24/10/2026) ; PHP, les autres proxy_fcgi et tout le reste arrêtent toujours. Lit `_secret/ftp.env` du dépôt principal depuis un worktree
├── journal-stats.php                    # Compteurs vues / « j'aime » du journal (stockage _secret/)
├── newsletter.php                       # Newsletter : inscription (double opt-in), confirmation, désinscription en un clic
├── scripts/newsletter-envoi.py          # Envoi d'un article aux abonnés (dry-run par défaut, --test, --go)
├── scripts/ftp-deploy.py                # Envoi FTPS de deploy/ (connexion unique, lancé par ./deploy.sh)
├── scripts/ftp_atomique.py              # Envoi ATOMIQUE d'un fichier : nom temporaire, contrôle de taille, renommage
├── css/style.css                        # Styles complets (inclut le namespace .qz- du questionnaire)
├── js/app.js                            # Chatbot, i18n, swaps vidéo, scroll-spy, 3D framing
├── js/faisabilite.js                    # Wizard du questionnaire (navigation + collecte + envoi)
├── partials/                            # ⭐ Source unique de la nav + footer + widget assistant (FR/EN)
│   ├── nav.fr.html / nav.en.html        #    Menu du haut (token {{P}} = base des ancres)
│   ├── footer.fr.html / footer.en.html  #    Pied de page
│   └── newsletter.fr.html / .en.html    #    Bloc d'inscription (articles + pages Journal)
├── tests/                               # Tests sur le code réel (chatbot + formulaires)
│   ├── run-tests.sh                     # ⭐ Suite complète — à lancer avant tout commit chat.php / app.js / formulaires
│   ├── adresse-commune.test.py          # Rue du siège UNIQUEMENT aux mentions légales (LCEN), la commune partout ailleurs — pages, JSON-LD, llms (owner 18/11/2026) ; aussi lancé par prepare-deploy.sh, qui s'arrête
│   ├── sonde-journal.test.py            # scripts/sonde-journal.py hors ligne : ce qui est toléré, et tout ce qui doit continuer d'ARRÊTER
│   ├── journal-hebergeur.test.php       # AUCUN error_log() sans destination dans les PHP servis (tokenizer) — le journal de l'hébergement bloque le site quand il déborde
│   ├── chat-sanitize.test.php           # nsy_sanitize_reply() de chat.php (whitelist, linkmap, purge…)
│   ├── mdtohtml.test.mjs                # mdToHtml de js/app.js (liens cliquables, XSS…)
│   ├── antispam.test.php                # Scoring de contenu, seuil, plafond journalier
│   ├── turnstile.test.php               # Verdicts anti-bot : clé rejetée ou Cloudflare en panne → bypass, jamais 403
│   ├── forms-http.test.php              # contact.php + faisabilite.php + journal-stats.php en bac à sable HTTP
│   ├── newsletter.test.php              # Newsletter : états, jetons, purge, stockage, garde-fou (PHP 8.5)
│   ├── newsletter-http.test.php         # Newsletter en bac à sable HTTP : boîte factice, puis SMTP sur port fermé
│   ├── newsletter-envoi.test.py         # Script d'envoi : dry-run sur abonnés factices, journal des envois atomique, icônes des publications, sans réseau
│   ├── stats-newsletter.test.php        # Onglet « Newsletter » du tableau de bord : jamais de jeton, comptes, ordre, fichier cassé intact (PHP 8.5)
│   ├── ftp-atomique.test.py             # Déploiement FTP : envois atomiques, exclusions, faux serveur sans réseau
│   ├── ansley-plein-ecran.test.mjs      # Agrandir / réduire le panneau d'Ansley (Chrome headless)
│   └── forms-live.sh                    # Smoke test PRODUCTION des formulaires (à la demande, n'envoie jamais d'email)
├── scripts/                             # Outillage build (3D, partials, SEO, aperçus)
│   ├── sync-partials.mjs                # ⭐ Injecte nav/footer/chatbot dans les 73 pages, 404 comprise (npm run partials)
│   ├── sites-clients.mjs                # Déduit la liste CLIENTS du dashboard (Backlinks) de realisations.html — lancé par prepare-deploy
│   ├── jsonld-entities.mjs   # entités JSON-LD partagées + FAQPage depuis le HTML (build)
│   ├── record-realisation.mjs           # ⭐ Aperçu ANIMÉ d'une réalisation (Chrome + ffmpeg, option scrollPx)
│   ├── indexnow-ping.mjs                # Ping IndexNow après deploy (Bing → ChatGPT Search/Copilot)
│   ├── search-console.py                # ⭐ Audit Search Console PAR API (compte de service) :
│   │                                    #   sites · sitemaps · inspecte N URLs (verdict, état,
│   │                                    #   canonique déclarée vs retenue par Google)
│   ├── partage-page.py                  # ⭐ Génère /stats/partage.html — tous les articles × registre de groupes
│   ├── utm.mjs                          # Liens tracés (UTM) à l'unité — savoir quel post/groupe amène du trafic
│   ├── meta-publish.mjs                 # Publication auto du journal sur la page Facebook — VIDÉO/réel au format original (+ 1ᵉʳ commentaire backlinks ;
│   │                                    #   `comment --id <id>` reprend un commentaire sous une publication déjà en ligne, sans jamais republier)
│   ├── seo-crawl-report.mjs             # Rapport crawlers IA/moteurs depuis les access logs
│   ├── capture-realisation.mjs          # (historique) vignette statique — remplacé par record-realisation
│   ├── build-wireframe.sh               # Orchestrateur Blender → GL_LINES
│   ├── process-renault.py               # Blender headless : décimation, matériau, export
│   ├── tris-to-lines.mjs                # Triangles → GL_LINES
│   ├── render-comparison.py             # Rendu Cycles (.blend ou .glb)
│   ├── screenshot-glb.mjs               # Capture via model-viewer headless
│   └── diagnose-renault.py              # Rendu multi-angles du .blend brut
├── vendor/PHPMailer/                     # Lib d'envoi mail (src/ uniquement)
├── _secret/                             # Identifiants SMTP (config.php gitignored)
│   ├── config.php.example
│   └── .htaccess                        # Deny all
├── public/                              # Assets servis publiquement
│   ├── nsy-logo.png + cropped-NSY-logo-*.png (favicons)
│   ├── photo-profil.jpg                 # Portrait Cédric, upscale IA rétina (About) + poster vidéo
│   ├── finance-assurance.{png,mp4}      # Service 01
│   ├── web-ia.{png,mp4}                 # Service 02
│   ├── nsy-hero-forge.mp4               # Vidéo hero (logo NSY forgé, boucle 7,5 s, grand cercle)
│   ├── nsy-og.jpg                       # Bannière Open Graph 1200×630
│   ├── prv-concept.jpg                  # Vignette Réalisations (npm run capture:realisations)
│   └── renault-wireframe.glb            # Modèle 3D wireframe arêtes vives (575 Ko)
├── package.json                         # Build tooling 3D uniquement (devDependencies)
│   ├── skill-nsy-website/               #   conventions & faits du projet
│   ├── frontend-responsive-perf/        #   techniques responsive/perf réutilisables
│   ├── seo-geo-llmo/                    #   playbook SEO + GEO/LLMO réutilisable
│   ├── frontend-design/                 #   interfaces distinctives production-grade
│   └── video-to-website/                #   site scroll-animé depuis une vidéo
├── sitemap.xml / robots.txt
├── .htaccess                            # Apache : redirections, GZIP, cache, i18n, anti-hotlink
├── prepare-deploy.sh                    # Build du dossier deploy/
├── deploy/                              # Généré (~12 Mo), à uploader dans public_html/
├── README.md                            # Ce fichier (FR)
└── README.en.md                         # Version anglaise
```

## Tests unitaires (chatbot + formulaires)

`./tests/run-tests.sh` — lint + suites sur le **code réel** (Docker PHP + Node) :

- **journal de l'hébergement** : aucun `error_log()` sans destination dans les
  PHP servis, lu au tokenizer sur le code réel (une mention en commentaire ne
  compte pas). Trois listes nommées seulement — `$config` (`_secret/config.php`
  absent, vraie panne), `$gardeFou` (le gestionnaire de `stats-collector.php`)
  et `$dette` (les neuf appels restants de `contact.php`, `faisabilite.php` et
  `formulaires.php`, à résorber) ; tout appel nu hors listes fait échouer ;
- `nsy_sanitize_reply()` de `chat.php` : whitelist des liens officiels, linkmap
  FR/EN, purge des `()`, cap, réécriture des formulations bannies (positionnement
  ESN), ajout déterministe des publications sociales des articles ;
- `mdToHtml` de `js/app.js` : liens cliquables whitelistés, échappement XSS ;
- `antispam.php` : scoring de contenu (URLs, raccourcisseurs, mots-clés,
  majuscules, montants), seuil, plafond journalier par IP ;
- `formulaires.php` : verdicts Turnstile (jeton valide / invalide / expiré, clé
  rejetée, Cloudflare injoignable, réponse illisible → **bypass** jamais 403),
  santé de la clé, agrégation du journal des tentatives par jour ;
- **formulaires + compteurs du journal en intégration HTTP** : `contact.php`,
  `faisabilite.php` et `journal-stats.php` copiés
  tels quels dans un bac à sable `php -S` avec `_secret` factice
  (`turnstile_secret` vide → vérification sautée, SMTP sur port fermé → une
  soumission valide atteint l'étape d'envoi **sans qu'aucun email ne parte**) —
  405, honeypot, validation FR/EN, spam silencieux + journal, throttle par
  envoi, plafond journalier, chemin d'envoi (valeurs lues dans `_secret/`) ;
- **newsletter** (PHP 8.5, la version du serveur) : transitions d'état, jetons,
  purge des attentes, fichier cassé jamais réécrit, comptes sans adresse,
  pièges anti-robot, garde-fou d'erreurs, aucun `error_log()` ; puis les trois
  actions en bac à sable `php -S` — boîte aux lettres factice, puis PHPMailer
  réel sur port fermé (échec visible, inscription annulée), réponse neutre,
  journal de l'hébergeur vierge ; et le script d'envoi en **dry-run** sur une
  liste factice, sans aucune ouverture de socket (`--go` et `--test` ne sont
  jamais lancés par la suite) ;
- **déploiement FTP** (`ftp-atomique.test.py`, faux serveur en mémoire, aucune
  socket) : chaque fichier part sous un nom temporaire puis est renommé — un
  visiteur qui charge la cible PENDANT le transfert voit l'ancienne version —,
  taille fausse → cible intacte et arrêt, 450 relancé, exclusions de
  `ftp-deploy.py` et refus d'un arbre en retard, sans connexion ;
- **panneau d'Ansley en navigateur réel** (`ansley-plein-ecran.test.mjs`, Chrome
  headless) : plein écran, retour à la taille d'origine, choix mémorisé, bouton
  masqué sur mobile, intitulé anglais. Il vise `http://127.0.0.1:4181` et sert
  le site lui-même si rien n'écoute — mais si un AUTRE serveur occupe ce port,
  il échoue sur `#cbot-fab` introuvable : le relancer contre un serveur statique
  sur un port libre (`node tests/ansley-plein-ecran.test.mjs http://127.0.0.1:<port>`).

**À lancer avant tout commit qui touche `chat.php`, `js/app.js`, `contact.php`,
`faisabilite.php`, `antispam.php`, `journal-stats.php`, `newsletter.php`,
`scripts/newsletter-envoi.py`, `scripts/ftp-deploy.py` ou `scripts/ftp_atomique.py`.**

Et à la demande, après un déploiement : `./tests/forms-live.sh` — smoke test
**production** des deux formulaires sans jamais pouvoir envoyer d'email (405,
honeypot, et détection « Turnstile actif côté serveur » via des champs
volontairement invalides — ou « ⚠ contourné » si Cloudflare rejette la clé :
le formulaire répond, la clé est à régénérer dans Cloudflare > Turnstile).

## Tester en local

```bash
# Serveur statique (Python préinstallé sur macOS)
python3 -m http.server 8080
open http://localhost:8080
```

> Le serveur statique suffit pour tout **sauf le PHP** (`contact.php` nécessite PHP + accès SMTP ; `chat.php` nécessite PHP + la clé `_secret/ai.php` — testables en prod ou avec `php -S`). La 3D fonctionne en local ; l'assistant IA bascule automatiquement en **mode règles local** (son repli hors-ligne). Cloudflare Turnstile affiche une erreur bénigne sur `localhost`.

## Préparer un déploiement

```bash
./prepare-deploy.sh
```

Le script synchronise d'abord nav/footer (`scripts/sync-partials.mjs`) puis les **entités JSON-LD** (`scripts/jsonld-entities.mjs`, voir SEO), puis reconstruit `deploy/` à zéro, copie **uniquement les assets utilisés** (dont `404.html`, page d'erreur dédiée servie par `ErrorDocument`) (pages FR+EN, `contact.php`, `vendor/`, `_secret/`, CSS/JS, médias, `renault-wireframe.glb`), vérifie la présence des fichiers requis et les références dans `index.html`, affiche les tailles, et sort en code 1 si quelque chose manque (utilisable en CI). Bundle final ≈ **12 Mo**.

## Déployer sur Infomaniak

1. Lancer `./prepare-deploy.sh`
2. S'assurer que `_secret/config.php` existe (identifiants SMTP) — sinon le formulaire ne marchera pas
3. Uploader le **contenu** de `deploy/` (pas le dossier) dans `public_html/` via FTP / SFTP
4. **Important** : activer l'affichage des fichiers cachés pour transférer `.htaccess` et `_secret/`
5. Tester `https://www.nsy.fr` — SSL automatique via Let's Encrypt
6. Vérifier la redirection canonique : `http://nsy.fr` et `https://nsy.fr` doivent rediriger vers `https://www.nsy.fr`
7. Soumettre le sitemap sur [Google Search Console](https://search.google.com/search-console)

Le `.htaccess` configure :
- **Redirection canonique** unique vers `https://www.nsy.fr` (http→https **et** non-www→www, un seul 301)
- **Redirections 301** des anciennes URLs vers les nouveaux slugs (ex. `hobbie.html` → `conception-3d.html`, `mentions-legales-en.html` → `legal-notice.html`)
- **Auto-détection de langue** (`Accept-Language`) sur la racine
- **Anti-hotlink** sur les médias propriétaires (`mp4`, `glb`…) via contrôle du Referer
- **GZIP**, **cache** (1 mois médias, 1 semaine CSS/JS, 1h HTML), **security headers** (`X-Frame-Options`, `Strict-Transport-Security`…)

### Déploiement FTP (à la demande)

Avant tout envoi, `./deploy.sh` **pré-vérifie la clé Turnstile** auprès de
Cloudflare (jeton factice : la seule réponse saine est `invalid-input-response`).
Clé rejetée → avertissement en clair et marche à suivre ; le déploiement
continue, les formulaires fonctionnant en mode contourné.

Le déploiement se fait **à la demande** avec **`./deploy.sh`** : le script
reconstruit `deploy/` puis envoie son contenu en **FTPS** via
[`scripts/ftp-deploy.py`](scripts/ftp-deploy.py), **sans suppression distante**
(ne touche jamais `_secret/config.php` côté serveur ; seul `DELE` possible : un
temporaire d'envoi raté, voir « Envois atomiques »). Une commande, rien ne part
tant qu'on ne la lance pas.

```bash
./deploy.sh
```

- **Identifiants** : dans `_secret/ftp.env` (gitignoré, comme `_secret/config.php` ;
  modèle : `_secret/ftp.env.example`). Le mot de passe n'apparaît jamais dans la
  liste des processus.
- **`FTP_DIR=""`** (vide) : le compte FTP dédié NSY **arrive déjà sur la racine
  web** servie par le domaine. Ne renseigner un sous-dossier que si ton compte
  atterrit un cran au-dessus du docroot (sinon on crée un `web/` imbriqué que le
  site ne sert pas).
- **Une seule connexion FTPS persistante** pour tous les fichiers : un envoi
  `curl` par fichier ouvrait ~63 connexions rapides → Infomaniak renvoie
  **450 (anti-flood)**. `scripts/ftp-deploy.py` règle ça (envois séquentiels + retry).
- **Envois atomiques (depuis le 19/09/2026)** : un `STOR` sur place VIDE le fichier
  en ligne puis l'écrit ; une requête arrivée entre les deux charge un PHP à moitié
  écrit (vécu sur prv-concept.com le 19/09/2026 à 21:36:36 : « Class … not found »,
  erreur fatale au journal). Chaque fichier part donc sous un nom frère temporaire
  (`<cible>.nsy-envoi-<hex>`, jamais exécuté), sa taille est contrôlée (`SIZE` ==
  taille locale), puis il est **renommé** sur la cible (`RNFR/RNTO`, atomique côté
  serveur) : le visiteur voit l'ancien fichier ou le nouveau, jamais un morceau.
  Taille fausse → le temporaire est supprimé, la cible reste intacte, l'envoi
  **s'arrête** en disant combien de fichiers étaient déjà partis. Même mécanique,
  depuis la mémoire (`envoie_octets()`), pour le journal des envois de la
  newsletter (`scripts/newsletter-envoi.py`) : plus aucun `STOR` sur place dans le
  dépôt, hors le workflow GitHub ci-dessous. Code commun :
  [`scripts/ftp_atomique.py`](scripts/ftp_atomique.py) (pendant de celui de
  prv-concept) ; test hors réseau : `python3 -B tests/ftp-atomique.test.py`.
  Vérifié sur le serveur le 19/09/2026 sur un fichier jetable (envoyé, remplacé,
  supprimé, 404 ; journal d'erreurs vierge avant et après chaque action). Effet de
  bord : un fichier renommé prend les droits d'un fichier neuf (un `STOR` sur place
  gardait ceux de l'ancien) — sans objet pour ce qu'on envoie.
- **Garde-fou « arbre en retard »** : l'envoi est intégral (tout `deploy/`), donc un arbre
  qui n'a pas tout `origin/main` remet en production d'anciennes versions. Vécu le
  17/09/2026 : un worktree resté sur un commit du 12/09 a écrasé trois correctifs en
  ligne (assistant, formulaires, articles) — réparé dans l'heure. Depuis,
  `scripts/ftp-deploy.py` fait un `git fetch` et **refuse l'envoi** s'il manque des
  commits d'`origin/main` (`DEPLOY_EN_RETARD=1` pour passer outre sciemment).
- **Depuis un worktree git neuf** : `_secret/config.php` et `_secret/ftp.env` sont
  gitignorés, donc absents. `./prepare-deploy.sh` sort alors en code 1 sur
  « `deploy/_secret/config.php` MANQUANT » — sans conséquence, `_secret/` n'étant
  jamais envoyé. Charger les identifiants du dépôt principal
  (`set -a; source <dépôt principal>/_secret/ftp.env; set +a`) puis lancer
  `python3 scripts/ftp-deploy.py`, et remettre `deploy/` à l'état commité ensuite.
- **Exclusions** : `_secret/`, miroirs (`old-wp/`…), `.DS_Store`. `_secret/config.php`
  (SMTP, gitignoré) est à uploader **une seule fois à la main** au premier setup ;
  ensuite le déploiement n'y touche plus.

> Un workflow GitHub Actions manuel ([`.github/workflows/deploy.yml`](.github/workflows/deploy.yml),
> `workflow_dispatch`) existe aussi comme repli, mais la voie retenue est `./deploy.sh`.
> ⚠️ Il passe par `FTP-Deploy-Action`, qui écrit **sur place** (pas d'envoi atomique).

## SEO, GEO & partage social

- **Sitemap** : 72 pages (URLs réelles, plus d'ancres `#`) + images clés + vidéos (héros, services, aperçus des réalisations, lecteurs YouTube des intros en `player_loc`, illustration du journal), avec `xhtml:link` hreflang
- **hreflang réciproque** `fr` / `en` / `x-default` sur les 72 pages
- **Canonique cohérente** : tout pointe vers `https://www.nsy.fr/` (slash final uniforme), renforcée par la redirection `.htaccess`
- **JSON-LD `@graph`** (accueils FR/EN) : Organization + ProfessionalService + LocalBusiness (région seule) + Person (Cédric Barme, `knowsAbout`) + WebSite + 2 Service/Offer — nœuds reliés par `@id`, sameAs LinkedIn entreprise + fondateur / GitHub / YouTube
- **Conformité des données structurées** (3 alertes Search Console résolues en août 2026) : tout champ **requis** d'un type à résultat enrichi contient le **nœud typé inliné** (avec le même `@id`) — `ProfilePage.mainEntity`, mais aussi `author` et `publisher` des articles, les dates (`dateModified`, `datePublished`) sont en **ISO 8601 complet avec fuseau**, et chaque `<video>` porte un `poster=` avec son bloc `video:video` sous **chaque** page qui l'affiche. Détail des causes, correctifs et méthode d'audit : skill `seo-geo-llmo` §5
- **Robots.txt** : un seul groupe `User-agent: *` qui porte TOUTES les règles (⚠️ une ligne vide ou `Sitemap:` entre `User-agent` et ses règles les rend orphelines — vécu), CSS et JS explorables (Googlebot rend la page), fichiers techniques bloqués, vidéos bloquées sauf celles du sitemap vidéo, `Sitemap:` en fin de fichier ; groupes dédiés pour les crawlers d'IA. Pas de groupe `Googlebot` dédié : il remplacerait le groupe `*` au lieu de le compléter
- **Entités JSON-LD partagées** : `scripts/jsonld-entities.mjs` (lancé par `prepare-deploy.sh`, idempotent, `--check`) lit les nœuds `Organization` / `Person` complets de `index.html` et injecte leur version compacte dans toute page qui les référence (`@id`) sans les définir — Google ne suit pas un `@id` d'une page à l'autre. Il dote aussi les pages nues d'un `WebPage` + `BreadcrumbList`, et **génère le `FAQPage` au build depuis le HTML visible** (pages FAQ et toute page à section « Questions fréquentes ») : le balisage ne peut pas diverger du texte
- **404 dédiée** (`404.html`, `noindex`) et **variantes « dossier » en 301** (`/contact/` → `contact.html`) ; anciennes URL WordPress **toutes en 301** (l'article d'exemple `/hello-world/`, d'abord en 410, renvoie au journal depuis le 17/09/2026 : Search Console range le 410 avec les 404 et faisait échouer la validation « Introuvable (404) ») ; la redirection automatique par langue sur `/` **exclut les robots** (hreflang fait le travail)
- **Drapeaux de langue = liens réels** vers la page alternative (écrits par `sync-partials` depuis le hreflang), le JS garde la main au clic
- **Flux RSS du journal** : `feed.xml` (FR) / `feed-en.xml` (EN) — à mettre à jour à chaque article
- **IndexNow** : clé à la racine + `node scripts/indexnow-ping.mjs` après chaque déploiement (indexation quasi immédiate côté Bing → ChatGPT Search/Copilot)
- **Images lourdes en WebP** (−90 % : `finance-assurance.webp`, `web-ia.webp`) — les `.png` restent pour les thumbnails du video sitemap

**Search Console par API** (`scripts/search-console.py`, compte de service) :
`sites`, `sitemaps` (état, erreurs, avertissements — le champ `indexed` est
déprécié et vaut 0 pour tout le monde), `inspecte` (la vraie couverture, URL
par URL) et `soumets` (re-soumission d'un sitemap ; écriture protégée par
`GSC_ECRITURE=1`). Il n'existe **aucune API de demande d'indexation** : elle
reste manuelle, dans l'interface, par le propriétaire de la propriété.

### GEO / LLMO (référencement dans les moteurs génératifs)

Objectif : être compris et **cité** par ChatGPT, Claude, Gemini, Perplexity, Copilot…

- **18 crawlers IA explicitement autorisés** dans `robots.txt` (GPTBot, OAI-SearchBot, ClaudeBot, Claude-SearchBot, Google-Extended, PerplexityBot, CCBot, Amazonbot, meta-externalagent, MistralAI-User…)
- **`llms.txt` / `llms-full.txt`** : identité, expertises, offres, graphe d'entités et règles de recommandation, au format lisible par les LLM — à tenir en phase avec les faits du site (même règle que le chatbot)
- **FAQ bilingue 70 / 67 Q/R** (`faq.html` / `faq-en.html`) ciblant les requêtes conversationnelles (« Qui est expert WildFly en France ? », « Qui peut intégrer Claude ? »…) ; le `FAQPage` JSON-LD est **généré depuis le DOM** (source unique = HTML visible)
- **Dates absolues** dans le texte statique (« depuis 2012 », « fondée en 2018 ») — jamais périmé
- Stratégie complète, pages à créer et actions externes : `SEO-GEO-LLMO.md` (dépôt privé `nsy-strategie`)

### Inscriptions & entités externes

| Service | Accès / référence |
|---|---|
| Google Search Console — **propriété de domaine** (vérifiée par TXT DNS chez Infomaniak, l'enregistrement doit rester en place) | https://search.google.com/search-console?resource_id=sc-domain:nsy.fr |
| Bing Webmaster Tools (alimente ChatGPT Search & Copilot) — vérifié par meta `msvalidate.01` | https://www.bing.com/webmasters/sitemaps?siteUrl=https://www.nsy.fr |
| Registre officiel (SIRENE) | https://annuaire-entreprises.data.gouv.fr/entreprise/842078453 |
| LinkedIn entreprise | https://www.linkedin.com/company/nsy-new-software-yard |
| Backlinks éditoriaux | prv-concept.com et www.lecerfthym.fr → footer « Propulsé par NSY » |

La page LinkedIn entreprise est référencée dans les `sameAs` du JSON-LD et dans `llms.txt` / `llms-full.txt` — toute nouvelle inscription externe doit y être ajoutée aussi.

### Distribution sociale des articles du journal

Chaque article du journal suit le même cycle de publication — détaillé de bout en bout dans le skill dédié le dépôt privé `nsy-strategie` :

1. **Publier l'article** (checklist complète dans le skill : paire FR/EN, cards du blog, teaser accueil, RSS, sitemap, llms, IndexNow).
2. **Publier le couple de posts** : article **pro sur la page LinkedIn NSY** + version **grand public sur la page Facebook** — deux réécritures distinctes, pas un copier-coller (pas de prix, formulations ESN-compatibles, CTA vers l'offre). **Les backlinks vers nsy.fr vont dans le PREMIER COMMENTAIRE de chaque post, jamais dans le corps** — les algorithmes dépriorisent les posts à lien externe ; le 1ᵉʳ commentaire préserve la portée ET le backlink. Côté Facebook, c'est **automatisé et en VIDÉO** : `node scripts/meta-publish.mjs post … --video-url … --go` publie la déclinaison animée de l'article **au format original** (jamais recomposée — Meta la classe en Reel) puis le 1ᵉʳ commentaire via l'API Graph (`--image-url` en repli photo ; token de page dans `_secret/meta.env`, dry-run par défaut, média validé par le propriétaire avant tout `--go`, garde-fous : refus d'un lien dans le corps, refus d'un commentaire sans backlink). LinkedIn reste un collage manuel (pas d'API pour les articles).
3. **Archiver les URLs des posts** dans `SEO-GEO-LLMO.md` (dépôt privé `nsy-strategie`) §6 — signaux de confiance : mentions + liens depuis des corpus fortement crawlés (recoupement GEO de l'entité NSY).
4. **Ajouter les boutons « Lire sur LinkedIn / Facebook »** en fin d'article FR (bloc bordé, `btn-ghost` + icônes SVG de marque, `target="_blank" rel="noopener"` — modèle : `seo-geo-etre-cite-par-les-ia.html`), puis redéployer. La version EN ne reçoit les boutons que si des posts EN existent.
5. **Câbler Ansley** : les URLs des publications dans `llms-full.txt` (bloc « Journal »), whitelist aux 3 étages (`chat.php` + `js/app.js`, préfixes en minuscules), la paire slug→URLs dans la map `$journalSocials` de `chat.php` (ajout **déterministe** des liens à toute réponse FR citant l'article sans eux) et des cas dans les deux suites de tests.

1ᵉʳ article servi par ce cycle : « SEO vs GEO » (posts LinkedIn + Facebook en ligne, boutons actifs).
Le 5ᵉ, « Un site, un forum, une boutique, un seul compte » (11/09/2026), a inversé l'ordre : le réel Facebook existait
avant l'article, qui porte donc son bouton Facebook dès la construction ; un commentaire de la Page sous le réel renvoie
à l'article, et LinkedIn a suivi la mise en ligne. Règle retenue : **une URL sociale entre dans la whitelist d'Ansley le
jour où elle entre dans `llms-full.txt`** — sinon l'assistant la cite dans ses sources et l'efface de ses réponses.

**Vignettes du journal** : vidéo en boucle 560 px de large + poster jpg opaque, **logo NSY incrusté en haut à gauche**
(80 px de large, en 18/13) sur la vidéo comme sur le poster. Sans crédit de génération vidéo, un zoom lent `zoompan` en
aller-retour anime une image fixe. Un média remplacé change de nom de fichier (cache d'un mois).

### Open Graph & Twitter Card

Chaque page embarque un bloc OG/Twitter complet. Bannière (`public/nsy-og.jpg`, **145 Ko**, 1200×630) dérivée du master `public/nsy-logo-ai.png` :

```bash
ffmpeg -i public/nsy-logo-ai.png \
  -vf "scale=-2:630,pad=1200:630:(1200-iw)/2:0:color=0x0A0F1C" \
  -q:v 4 public/nsy-og.jpg
```

→ mise à hauteur 630 px sans déformation, puis padding navy `#0A0F1C` jusqu'aux 1200 px. Aucun crop.

**Validation après upload** : [opengraph.xyz](https://www.opengraph.xyz) · [Facebook Debugger](https://developers.facebook.com/tools/debug) · envoi WhatsApp/Slack à soi-même.

## Stratégie & skills — dépôt privé

Depuis le 18/08/2026, tout ce qui relève de la **méthode** vit dans un dépôt
privé séparé, `nsy-strategie` : les [skills Claude Code](https://docs.claude.com/en/docs/claude-code/skills)
(conventions du projet, chatbot, journal, SEO/GEO, KPI, anti-spam, responsive),
le dossier `reseaux/` (bloc canonique des fiches d'établissement, registre des
groupes de diffusion) et la stratégie de visibilité `SEO-GEO-LLMO.md`.

**Le code du site, lui, reste public** — et c'est délibéré : montrer le code de
son propre site est une preuve que peu de prestataires peuvent aligner. Ce qui
en sort, c'est la méthode, pas le résultat.

Les fichiers correspondants sont refusés par le `.gitignore` de ce dépôt pour
éviter qu'ils y reviennent par mégarde.

## Crédits

- **Conception & développement** : Cédric Barme — assisté de Claude (Anthropic)
- **Design system** : direction "Cyber Cabinet"
- **Modèle 3D** : Renault R25 Baccara 1992, retravaillé sous Blender en wireframe
- **Vidéos** : générées via outils IA ou tournage perso

## Contact

- **Formulaire** : [www.nsy.fr/contact.html](https://www.nsy.fr/contact.html) (réponse sous 48 h ouvrées)
- **LinkedIn** : [linkedin.com/in/cédric-barme](https://www.linkedin.com/in/c%C3%A9dric-barme/)
- **GitHub** : [github.com/machouse78/nsy-website](https://github.com/machouse78/nsy-website)
- **Localisation** : France (missions principalement en distanciel)

---

© 2026 NSY · SIREN 842 078 453 · Mention "Site créé avec l'IA — transparence totale" en footer.
