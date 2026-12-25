#!/usr/bin/env bash
# Uploads every file in site/ to the web hosting over encrypted FTP.
# It only adds and overwrites the files listed in site/. It never deletes anything.
# Needs FTP_HOST, FTP_USER and FTP_PASSWORD. The FTP account must open in public_html.
set -euo pipefail
cd "$(dirname "$0")/../site"

quote() { local s=${1//\\/\\\\}; printf '"%s"' "${s//\"/\\\"}"; }

config=$(mktemp)
trap 'rm -f "$config"' EXIT
{
  printf 'user = %s\n' "$(quote "$FTP_USER:$FTP_PASSWORD")"
  # Shared files first, then the pages that use them.
  while IFS= read -r file; do
    printf 'upload-file = %s\nurl = %s\n' "$(quote "$file")" "$(quote "ftp://$FTP_HOST/$file")"
  done < <(find inc assets -type f | sort; find . -type f -not -path './inc/*' -not -path './assets/*' | sed 's|^\./||' | sort)
} > "$config"

curl --config "$config" --ssl-reqd --ftp-create-dirs --fail-early \
  --retry 3 --connect-timeout 30 --silent --show-error
echo "Uploaded $(find . -type f | wc -l) files."
