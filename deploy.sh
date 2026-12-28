#!/bin/bash
# Deploy one website folder to its Hostinger temporary domain (Mac / Linux).
# Usage:  ./deploy.sh civil
#         ./deploy.sh website-1
#         ./deploy.sh tamilnadunrilegalservices-landing
# Uploads/overwrites files only. It NEVER deletes anything on Hostinger.
# Uses the SSH password from .env (via the built-in `expect` tool).
set -euo pipefail

SITE="${1:-}"
SRC=""
case "$SITE" in
  website-1) DOMAIN="aerial-darkgreen-llama-59.hostingersite.com"
             REMOTE_DIR="domains/$DOMAIN/public_html" ;;
  # New abilawfirm.in main website, same files as website-1. public_html also holds civil/
  # (LIVE, Google Ads), crm/ and cases/: website-1 has no folders with those names
  abilawfirm) SRC="website-1"
             DOMAIN="www.abilawfirm.in"
             REMOTE_DIR="domains/abilawfirm.in/public_html" ;;
  # NRI landing page (LIVE, used by Google Ads): subdomain folder inside the
  # tamilnadunrilegalservices.com site (main domain + www stay on Wix; only the
  # "landing" A record points here)
  tamilnadunrilegalservices-landing)
             DOMAIN="landing.tamilnadunrilegalservices.com"
             REMOTE_DIR="domains/tamilnadunrilegalservices.com/public_html/landing" ;;
  # Copy of the NRI landing page with optional free-text Country/Service fields
  tamilnadunrilegalservices-landing1)
             DOMAIN="landing1.tamilnadunrilegalservices.com"
             REMOTE_DIR="domains/tamilnadunrilegalservices.com/public_html/landing1" ;;
  # New NRI main website. public_html also holds landing/ and landing1/ (separate
  # LIVE sites): this site has no folders with those names, so they are not touched
  tamilnadunrilegalservices-website)
             DOMAIN="www.tamilnadunrilegalservices.com"
             REMOTE_DIR="domains/tamilnadunrilegalservices.com/public_html" ;;
  # Civil landing page (LIVE, Google Ads): files at the repo root
  civil)     DOMAIN="civil.abilawfirm.in"
             REMOTE_DIR="domains/abilawfirm.in/public_html/civil" ;;
  *) echo "Usage: ./deploy.sh civil|website-1|abilawfirm|tamilnadunrilegalservices-landing|tamilnadunrilegalservices-landing1|tamilnadunrilegalservices-website"; exit 1 ;;
esac
SRC="${SRC:-$SITE}"   # folder in this repo

ROOT="$(cd "$(dirname "$0")" && pwd)"
set -a; source "$ROOT/.env"; set +a

TAR="$(mktemp -t "$SITE-deploy").tar"
# Files saved as owner-only (0600) are uploaded with that mode, and the web server then
# answers 403 for .js/.css/images. Make the site files readable first.
if [ "$SITE" = civil ]; then
  chmod -R u=rwX,go=rX "$ROOT/index.php" "$ROOT/thank-you.php" "$ROOT/.htaccess" "$ROOT/inc" "$ROOT/assets" "$ROOT/ajax/contact-enquiry.php"
else
  chmod -R u=rwX,go=rX "$ROOT/$SRC"
fi
if [ "$SITE" = civil ]; then   # only the civil page's own files, never the other site folders
  COPYFILE_DISABLE=1 tar -cf "$TAR" --no-xattrs --no-mac-metadata --exclude='.DS_Store' -C "$ROOT" index.php thank-you.php .htaccess inc assets ajax/contact-enquiry.php
else
  COPYFILE_DISABLE=1 tar -cf "$TAR" --no-xattrs --no-mac-metadata --exclude='.DS_Store' --exclude='*.md' -C "$ROOT/$SRC" .
fi

EXP="$(mktemp -t deploy-expect)"
trap 'rm -f "$EXP" "$TAR"' EXIT
cat > "$EXP" <<'EOF'
set timeout 120
spawn {*}$argv
expect {
  -re {(?i)password:} { send "$env(SSH_PASSWORD)\r"; exp_continue }
  eof
}
catch wait result
exit [lindex $result 3]
EOF

run_expect() {  # run a command that may prompt for the SSH password
  expect -f "$EXP" "$@"
}

echo "Uploading $SITE -> https://$DOMAIN"
run_expect scp -q -P "$SSH_PORT" -o StrictHostKeyChecking=accept-new "$TAR" "$SSH_USERNAME@$SSH_HOST:$SITE-deploy.tar"
run_expect ssh -p "$SSH_PORT" "$SSH_USERNAME@$SSH_HOST" \
  "tar -xf ~/$SITE-deploy.tar -C ~/$REMOTE_DIR && rm -f ~/$SITE-deploy.tar && echo DEPLOYED"

echo "Done: https://$DOMAIN"
