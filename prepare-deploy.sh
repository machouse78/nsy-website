#!/bin/bash
# NSY — Préparation déploiement Infomaniak
# Reconstruit le dossier deploy/ avec les fichiers à uploader dans public_html/.

set -e

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

echo "🚀 Préparation du déploiement NSY Website pour Infomaniak..."
echo "   Source : $ROOT"

# ───── Nav + footer : resynchronise toutes les pages depuis partials/ ─────
# (source unique ; voir scripts/sync-partials.mjs). Idempotent.
if command -v node >/dev/null 2>&1; then
  node scripts/sync-partials.mjs >/dev/null && echo "🧩 Nav/footer synchronisés depuis partials/"
  node scripts/jsonld-entities.mjs >/dev/null && echo "🧬 Entités JSON-LD (Organization/Person/FAQPage) à jour"
  node scripts/sites-clients.mjs >/dev/null && echo "🔗 Sites clients du tableau de bord déduits de la page Réalisations"
  # garde-fou : la rue du siège ne sort jamais des mentions légales (owner 18/11/2026)
  python3 -B tests/adresse-commune.test.py || { echo "❌ adresse du siège hors des mentions légales — déploiement arrêté"; exit 1; }
else
  echo "  ⚠️  node introuvable — nav/footer NON resynchronisés."
  echo "      Après édition de partials/, lance : node scripts/sync-partials.mjs"
fi

# Reset propre — MAIS on préserve les miroirs non versionnés de l'ancien site
# (old-wp, boutique, forum, _old) qui doivent rester dans deploy/ pour l'upload
# FTP. On vide donc deploy/ de tout SAUF ces dossiers.
mkdir -p deploy
find deploy -mindepth 1 -maxdepth 1 \
  ! -name 'old-wp' ! -name 'boutique' ! -name 'forum' ! -name '_old' \
  -exec rm -rf {} +

# ───── Fichiers racine ─────
echo "📁 Copie des fichiers racine (FR)..."
cp index.html            deploy/
cp mentions-legales.html deploy/
cp confidentialite.html  deploy/
cp faisabilite.html      deploy/
cp realisations.html     deploy/
cp services.html         deploy/
cp a-propos.html         deploy/
cp contact.html          deploy/
cp conception-3d.html    deploy/
cp faq.html              deploy/
cp expertise-migration-java-ee.html    deploy/
cp expertise-wildfly-jboss.html        deploy/
cp expertise-openshift-kubernetes.html deploy/
cp expertise-kafka-messagerie.html     deploy/
cp conformite-dora.html                deploy/
cp integration-claude-entreprise.html  deploy/
cp creation-site-ia.html               deploy/
cp motion-design-youtube.html          deploy/   # offre motion design (13/10/2026)
cp glossaire-ia-web.html               deploy/
cp contact.php           deploy/
cp faisabilite.php       deploy/
cp chat.php              deploy/
cp antispam.php          deploy/   # filtre anti-spam partage (contact + faisabilite)
cp courriel-logo.php     deploy/   # logo en tête des courriels (alertes, formulaires) — 19/09/2026
cp formulaires.php       deploy/   # socle formulaires : verdict Turnstile (bypass si clé rejetée), journal, alertes
cp journal-stats.php     deploy/   # compteurs vues / j'aime du journal
cp newsletter.php        deploy/   # newsletter du journal : inscription (double opt-in), confirmation, désinscription
cp sitemap.xml           deploy/
cp robots.txt            deploy/
# favicon.ico : emplacement historique interrogé par Google en secours du
# <link rel="icon">. Sans cette ligne il n'est jamais déployé (vécu 20/08/2026).
cp favicon.ico           deploy/
cp llms.txt              deploy/
cp llms-full.txt         deploy/
cp feed.xml              deploy/   # flux RSS du journal (FR)
cp feed-en.xml           deploy/   # flux RSS du journal (EN)
cp d41a70502f0e94a59a054e4eecc623c8.txt deploy/   # clé IndexNow (ping Bing après deploy)
cp .htaccess             deploy/

echo "📁 Copie des fichiers racine (EN)..."
cp index-en.html             deploy/
cp legal-notice.html  deploy/
cp privacy.html   deploy/
cp feasibility.html   deploy/
cp portfolio.html   deploy/
cp services-en.html deploy/
cp about.html       deploy/
cp contact-en.html  deploy/
cp 3d-design.html   deploy/
cp faq-en.html    deploy/
cp java-ee-migration.html           deploy/
cp wildfly-jboss-expert.html        deploy/
cp openshift-kubernetes-expert.html deploy/
cp kafka-messaging-expert.html      deploy/
cp dora-compliance.html             deploy/
cp claude-integration.html          deploy/
cp ai-website-creation.html         deploy/
cp youtube-motion-design.html       deploy/
cp ai-web-glossary.html             deploy/
cp blog.html                        deploy/
cp blog-en.html                     deploy/
cp seo-geo-etre-cite-par-les-ia.html deploy/
cp chatbot-ia-forum-base-de-connaissances.html deploy/
cp seo-geo-getting-cited-by-ai.html deploy/
cp ai-chatbot-forum-knowledge-base.html deploy/
cp superviser-production-teraoctets-megaoctet.html deploy/
cp production-monitoring-terabytes-megabyte.html deploy/
cp reunir-site-forum-boutique-compte-unique.html deploy/
cp one-site-forum-shop-single-account.html deploy/
cp forum-base-de-connaissances-reseaux-sociaux.html deploy/
cp forum-knowledge-base-social-media.html deploy/
cp pas-seulement-des-sites-video-3d-ia.html deploy/
cp not-just-websites-video-3d-ai.html deploy/
cp site-ia-en-un-week-end.html deploy/
cp ai-website-in-a-weekend.html deploy/
cp stats-collector.php deploy/
cp kpi-garde.php       deploy/   # chien de garde des collectes KPI (déplacé de prv-concept.com le 15/12/2026)
mkdir -p deploy/stats
# Tout ce que stats/index.html appelle doit figurer ici — la vérification en fin
# de script (« références broken dans stats/index.html ») le rappelle à l'ordre.
cp stats/.htaccess stats/index.html stats/data.php stats/html2canvas.min.js deploy/stats/
cp stats/carte-monde.js deploy/stats/   # fond de carte du dashboard (généré par tools/carte-monde.py)
cp stats/chat.php       deploy/stats/   # agent d'analyse PRIVÉ du dashboard (≠ /chat.php public)
cp stats/newsletter.php deploy/stats/   # onglet « Newsletter » : abonnés du journal, sans leurs jetons (22/09/2026)
[ -f stats/partage.html ] && cp stats/partage.html deploy/stats/   # page « Partager » (kits par groupe)
cp consultant-technique-paris.html  deploy/
cp technical-consultant-paris.html  deploy/
cp 404.html                            deploy/   # page d'erreur dédiée (ErrorDocument 404)
cp creation-site-internet-loiret.html  deploy/
cp creation-site-internet-orleans.html deploy/
cp creation-site-internet-tours.html deploy/
cp creation-site-internet-paris.html deploy/
cp creation-site-internet-lyon.html deploy/
cp creation-site-internet-bordeaux.html deploy/
cp refonte-site-internet.html deploy/
cp pourquoi-nsy.html                deploy/
cp website-creation-loiret.html     deploy/
cp website-creation-orleans.html    deploy/
cp website-creation-tours.html    deploy/
cp website-creation-paris.html    deploy/
cp website-creation-lyon.html    deploy/
cp website-creation-bordeaux.html    deploy/
cp website-redesign.html           deploy/
cp why-nsy.html                     deploy/

# ───── Dossiers CSS, JS, vendor (PHPMailer) ─────
echo "📁 Copie de css/, js/, vendor/..."
cp -R css deploy/
cp -R js  deploy/
cp -R vendor deploy/

# ───── Secrets (gitignored, mais copiés dans deploy/ pour upload FTP) ─────
echo "📁 Copie de _secret/ (credentials SMTP)..."
mkdir -p deploy/_secret
cp _secret/.htaccess          deploy/_secret/
cp _secret/config.php.example deploy/_secret/
cp _secret/ai.php.example     deploy/_secret/
cp _secret/kpi.php.example    deploy/_secret/
if [ -f _secret/kpi.php ] && ! grep -q "CHANGE_ME" _secret/kpi.php; then
  cp _secret/kpi.php deploy/_secret/
else
  echo "  🛡  _secret/kpi.php absent ou incomplet — NON expédié (collecteur KPI inactif)."
fi
if [ -f _secret/.htpasswd ]; then
  cp _secret/.htpasswd deploy/_secret/
fi
if [ -f _secret/config.php ]; then
  if grep -q "CHANGE_ME_SET_THE_TURNSTILE_SECRET_KEY" _secret/config.php; then
    # Garde-fou (13/08/2026) : la clé Turnstile a été posée DIRECTEMENT sur le
    # serveur ; expédier une config locale encore en CHANGE_ME l'écraserait et
    # redésactiverait le captcha en silence (vécu — c'est comme ça qu'il est
    # tombé). L'upload FTP n'efface rien à distance : ne pas copier = le
    # serveur garde sa config complète.
    echo "  🛡  _secret/config.php local INCOMPLET (turnstile_secret=CHANGE_ME) — NON expédié, le serveur garde sa config."
  else
    cp _secret/config.php deploy/_secret/
  fi
else
  echo "  ⚠️  _secret/config.php absent — le formulaire ne fonctionnera PAS sans ce fichier."
fi

# ───── Public : on ne copie QUE les assets réellement utilisés ─────
echo "📁 Copie des assets utilisés (public/)..."
mkdir -p deploy/public

# Images
cp public/nsy-logo.png                  deploy/public/
cp public/nsy-og.jpg                    deploy/public/
cp public/nsy-hero-forge-poster.jpg     deploy/public/   # vignette OPAQUE du hero (GSC refuse l'alpha)
cp public/nsy-hero-forge-poster-640.webp deploy/public/  # poster LCP du héros = 1re image de la boucle
cp public/nsy-hero-forge-poster-960.webp deploy/public/
cp public/photo-profil.jpg              deploy/public/
cp public/finance-assurance.png         deploy/public/
cp public/finance-assurance.webp        deploy/public/   # version allégée (-90%) chargée par les pages
cp public/web-ia.png                    deploy/public/
cp public/web-ia.webp                   deploy/public/   # (les .png restent : thumbnails du video sitemap)
cp public/prv-concept.jpg               deploy/public/
cp public/cropped-NSY-logo-32x32.png    deploy/public/
cp public/cropped-NSY-logo-180x180.png  deploy/public/
cp public/cropped-NSY-logo-192x192.png  deploy/public/
cp public/cropped-NSY-logo-270x270.png  deploy/public/
mkdir -p deploy/public/newsletter
cp public/newsletter/linkedin.png       deploy/public/newsletter/   # icônes de la newsletter : une par publication
cp public/newsletter/facebook.png       deploy/public/newsletter/   # de l'article, sous « Lire l'article » (22/09/2026)

# Vidéos
cp public/nsy-hero-forge.mp4            deploy/public/   # boucle « forge » refermée au pixel (19/11/2026)
cp public/finance-assurance.mp4         deploy/public/
cp public/web-ia.mp4                    deploy/public/
cp public/prv-concept.mp4               deploy/public/   # apercu anime PRV Concept (page realisations)
cp public/le-cerf-thym.jpg              deploy/public/   # poster Le Cerf Thym (page realisations)
cp public/le-cerf-thym.mp4              deploy/public/   # apercu anime Le Cerf Thym (page realisations)
cp public/seo-geo-thumb.jpg             deploy/public/   # poster vignette animee du journal
cp public/seo-geo-thumb.mp4             deploy/public/   # vignette ANIMEE des cartes du journal
cp public/seo-geo-article.jpg           deploy/public/   # infographie FR dans l'article (+ OG)
cp public/seo-geo-article-en.jpg        deploy/public/   # infographie EN dans l'article (+ OG)
cp public/chatbot-forum-thumb.jpg       deploy/public/   # poster vignette article chatbot & forum
cp public/chatbot-forum-thumb.mp4       deploy/public/   # vignette ANIMEE article chatbot & forum
cp public/chatbot-forum-article.jpg     deploy/public/   # infographie FR article chatbot & forum (+ OG)
cp public/chatbot-forum-article-en.jpg  deploy/public/   # infographie EN article chatbot & forum (+ OG)
cp public/weekend-site-thumb.jpg        deploy/public/   # poster vignette article site IA week-end
cp public/weekend-site-thumb.mp4        deploy/public/   # vignette ANIMEE article site IA week-end
cp public/weekend-site-article.jpg      deploy/public/   # infographie FR article site IA week-end (+ OG)
cp public/weekend-site-article-en.jpg   deploy/public/   # infographie EN article site IA week-end (+ OG)
cp public/weekend-site-video.mp4        deploy/public/   # video pleine res article week-end (publication Facebook)
cp public/supervision-thumb.jpg         deploy/public/   # poster vignette article supervision
cp public/supervision-thumb.mp4         deploy/public/   # vignette ANIMEE article supervision
cp public/supervision-article.jpg       deploy/public/   # infographie FR article supervision (+ OG)
cp public/supervision-article-en.jpg    deploy/public/   # infographie EN article supervision (+ OG)
cp public/supervision-video.mp4         deploy/public/   # video pleine res article supervision (publication Facebook)
cp public/compte-unique-anim-thumb.jpg       deploy/public/   # poster vignette article compte unique
cp public/compte-unique-anim-thumb.mp4       deploy/public/   # vignette ANIMEE article compte unique
cp public/compte-unique-article.jpg     deploy/public/   # infographie FR article compte unique (+ OG)
cp public/compte-unique-article-en.jpg  deploy/public/   # infographie EN article compte unique (+ OG)
cp public/forum-classe-thumb.jpg        deploy/public/   # poster vignette article forum classé (05/10/2026)
cp public/forum-classe-thumb.mp4        deploy/public/   # vignette ANIMEE article forum classé (boucle continue)
cp public/forum-classe-article.jpg      deploy/public/   # infographie FR article forum classé (+ OG)
cp public/forum-classe-article-en.jpg   deploy/public/   # infographie EN article forum classé (+ OG)
cp public/services-ia-thumb.jpg         deploy/public/   # poster vignette article 7 « Pas seulement des sites » (20/11/2026)
cp public/services-ia-thumb.mp4         deploy/public/   # vignette ANIMEE article 7 (extrait de « La forge », boomerang)
cp public/services-ia-infographie-fr.jpg deploy/public/  # infographie FR article 7 (+ OG)
cp public/services-ia-infographie-en.jpg deploy/public/  # infographie EN article 7 (+ OG)
cp public/services-ia-r25-limousine-intro.jpg      deploy/public/   # figures de l'article 7 (images tirées des réalisations)
cp public/services-ia-r25-limousine-conclusion.jpg deploy/public/
cp public/services-ia-culasse-trop-serre.jpg       deploy/public/
cp public/services-ia-culasse-came.jpg             deploy/public/
cp public/services-ia-vilebrequin.jpg              deploy/public/
cp public/services-ia-r25-fil-de-fer.jpg           deploy/public/
cp public/services-ia-video.mp4         deploy/public/   # « La forge » 1080p60 avec sa musique — publication Facebook de l'article 7 (20/11/2026)
cp public/forum-classe-video.mp4        deploy/public/   # video pleine res article forum classé (publication Facebook, boucle continue + piste silencieuse)
cp public/intro-nsy-la-forge.jpg        deploy/public/   # vignette sitemap vidéo de l'intro NSY « La forge » (lecteur YouTube sur la page)
cp public/intro-prv-concept.jpg         deploy/public/   # vignette sitemap vidéo de l'intro PRV « Le V à 90° » (lecteur YouTube sur la page)
cp public/intro-zick-family.jpg         deploy/public/   # vignette sitemap vidéo de l'intro Zick'Family (lecteur YouTube sur la page)
cp public/prv-concept-deux-articles-video.mp4 deploy/public/   # video des deux articles PRV Concept (publication Facebook, 11/09/2026)
cp public/ansley.mp4                    deploy/public/   # avatar chatbot (Ansley visage, boomerang)
cp public/ansley.png                    deploy/public/   # poster Ansley visage (avatars messages)
cp public/ansley-fab.mp4                deploy/public/   # mascotte FAB (Ansley buste + logo, boomerang)
cp public/ansley-fab.png                deploy/public/   # poster Ansley buste (FAB)
# Note: public/animation.mp4 n'est plus déployée — l'animation 3D de la
# section Loisirs est désormais une intégration YouTube (chaîne NSY).

# Modèles 3D
cp public/renault-wireframe.glb         deploy/public/

# ───── Nettoyage ─────
find deploy -name ".DS_Store" -delete 2>/dev/null || true

# ───── Vérification des fichiers requis ─────
echo ""
echo "✅ Vérification des fichiers requis..."

required=(
  "deploy/index.html"
  "deploy/mentions-legales.html"
  "deploy/confidentialite.html"
  "deploy/index-en.html"
  "deploy/legal-notice.html"
  "deploy/privacy.html"
  "deploy/faisabilite.html"
  "deploy/feasibility.html"
  "deploy/realisations.html"
  "deploy/portfolio.html"
  "deploy/services.html"
  "deploy/services-en.html"
  "deploy/a-propos.html"
  "deploy/about.html"
  "deploy/contact.html"
  "deploy/contact-en.html"
  "deploy/conception-3d.html"
  "deploy/3d-design.html"
  "deploy/faq.html"
  "deploy/faq-en.html"
  "deploy/expertise-migration-java-ee.html"
  "deploy/expertise-wildfly-jboss.html"
  "deploy/expertise-openshift-kubernetes.html"
  "deploy/expertise-kafka-messagerie.html"
  "deploy/conformite-dora.html"
  "deploy/integration-claude-entreprise.html"
  "deploy/creation-site-ia.html"
  "deploy/motion-design-youtube.html"
  "deploy/youtube-motion-design.html"
  "deploy/glossaire-ia-web.html"
  "deploy/java-ee-migration.html"
  "deploy/wildfly-jboss-expert.html"
  "deploy/openshift-kubernetes-expert.html"
  "deploy/kafka-messaging-expert.html"
  "deploy/dora-compliance.html"
  "deploy/claude-integration.html"
  "deploy/ai-website-creation.html"
  "deploy/ai-web-glossary.html"
  "deploy/contact.php"
  "deploy/faisabilite.php"
  "deploy/chat.php"
  "deploy/antispam.php"
  "deploy/formulaires.php"
  "deploy/newsletter.php"
  "deploy/sitemap.xml"
  "deploy/robots.txt"
  "deploy/llms.txt"
  "deploy/llms-full.txt"
  "deploy/.htaccess"
  "deploy/css/style.css"
  "deploy/js/app.js"
  "deploy/js/faisabilite.js"
  "deploy/vendor/PHPMailer/src/PHPMailer.php"
  "deploy/vendor/PHPMailer/src/SMTP.php"
  "deploy/vendor/PHPMailer/src/Exception.php"
  "deploy/stats/.htaccess"
  "deploy/stats/index.html"
  "deploy/stats/data.php"
  "deploy/stats/chat.php"
  "deploy/stats/carte-monde.js"
  "deploy/stats/html2canvas.min.js"
  "deploy/_secret/.htaccess"
  "deploy/_secret/config.php"
  "deploy/public/nsy-logo.png"
  "deploy/public/nsy-og.jpg"
  "deploy/public/photo-profil.jpg"
  "deploy/public/ansley.mp4"
  "deploy/public/ansley.png"
  "deploy/public/ansley-fab.mp4"
  "deploy/public/ansley-fab.png"
  "deploy/public/finance-assurance.png"
  "deploy/public/web-ia.png"
  "deploy/public/prv-concept.jpg"
  "deploy/public/cropped-NSY-logo-32x32.png"
  "deploy/public/cropped-NSY-logo-180x180.png"
  "deploy/public/cropped-NSY-logo-192x192.png"
  "deploy/public/cropped-NSY-logo-270x270.png"
  "deploy/public/nsy-hero-forge.mp4"
  "deploy/public/finance-assurance.mp4"
  "deploy/public/web-ia.mp4"
  "deploy/public/renault-wireframe.glb"
)

missing=0
for f in "${required[@]}"; do
  if [ -f "$f" ]; then
    echo "  ✓ $f"
  else
    echo "  ❌ $f  — MANQUANT"
    missing=$((missing + 1))
  fi
done

# ───── Vérification des références dans index.html ─────
echo ""
echo "🔍 Recherche de références broken dans index.html..."
broken=0
while IFS= read -r ref; do
  if [ ! -e "deploy/$ref" ]; then
    echo "  ⚠️  index.html référence \"$ref\" qui n'existe pas dans deploy/"
    broken=$((broken + 1))
  fi
done < <(grep -oE '(src|href)="(css|js|public)/[^"]+"' deploy/index.html | sed -E 's/.*"([^"]+)".*/\1/' | sort -u)

# ───── Vérification des références dans stats/index.html ─────
# Vécu (02/09/2026) : stats/carte-monde.js et stats/chat.php étaient appelés par
# le dashboard mais absents de la copie plus haut. Ils n'ont survécu en ligne que
# parce que l'upload FTP n'efface jamais rien côté serveur — une restauration
# complète, ou un déploiement vers un serveur neuf, les aurait perdus en silence.
# Le contrôle ci-dessous relit la page livrée et exige chacun de ses appels
# locaux : balises src=/href=, affectations .src = et appels fetch().
echo ""
echo "🔍 Recherche de références broken dans stats/index.html..."
while IFS= read -r ref; do
  [ -z "$ref" ] && continue
  if [ ! -e "deploy/stats/$ref" ]; then
    echo "  ⚠️  stats/index.html référence \"$ref\" qui n'existe pas dans deploy/stats/"
    broken=$((broken + 1))
  fi
done < <(grep -oE "(src|href) *= *[\"'][^\"']+[\"']|fetch\([\"'][^\"']+[\"']" deploy/stats/index.html \
         | grep -oE "[\"'][^\"']+[\"']" | tr -d "\"'" \
         | grep -vE '^(https?:)?//|^#|^mailto:|^data:|\$\{' | sort -u)

# ───── Rapport ─────
echo ""
echo "📊 Tailles des assets clés :"
du -h deploy/public/*.mp4 2>/dev/null | awk '{printf "  %-50s %s\n", $2, $1}'
du -h deploy/public/*.png 2>/dev/null | awk '{printf "  %-50s %s\n", $2, $1}'
du -h deploy/css/style.css deploy/js/app.js deploy/index.html 2>/dev/null | awk '{printf "  %-50s %s\n", $2, $1}'

total_size=$(du -sh deploy/ | awk '{print $1}')
file_count=$(find deploy -type f | wc -l | tr -d ' ')

echo ""
echo "📦 Bundle de déploiement :"
echo "  Fichiers : $file_count"
echo "  Taille totale : $total_size"
if [ "$missing" -eq 0 ] && [ "$broken" -eq 0 ]; then
  echo "  Statut : ✅ Prêt pour l'upload"
else
  echo "  Statut : ⚠️  $missing fichier(s) manquant(s), $broken référence(s) cassée(s)"
fi

echo ""
echo "📋 Étapes suivantes :"
echo "  1. Uploader le CONTENU de deploy/ (pas le dossier lui-même) dans public_html/ sur Infomaniak"
echo "  2. Vérifier que .htaccess est bien transféré (souvent caché dans les clients FTP — activez l'affichage des fichiers cachés)"
echo "  3. Tester https://www.nsy.fr"
echo "  4. Soumettre le sitemap dans Google Search Console : https://search.google.com/search-console"
echo "  5. Vérifier robots.txt : https://www.nsy.fr/robots.txt"
echo ""

if [ "$missing" -gt 0 ] || [ "$broken" -gt 0 ]; then
  exit 1
fi
