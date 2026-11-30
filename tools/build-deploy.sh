#!/bin/sh
set -eu

project_root=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
output_directory="$project_root/deploy"
archive="$output_directory/ymca-sl-portal-$(date +%Y%m%d).zip"

if ! command -v zip >/dev/null 2>&1; then
    printf '%s\n' 'The zip command is required to build the upload package.' >&2
    exit 1
fi

staging_directory=$(mktemp -d "${TMPDIR:-/tmp}/ymca-sl-deploy.XXXXXX")
trap 'rm -rf "$staging_directory"' EXIT HUP INT TERM

mkdir -p "$output_directory" "$staging_directory/config" "$staging_directory/uploads/profiles" "$staging_directory/uploads/resources"

for source_file in "$project_root"/*.php; do
    cp "$source_file" "$staging_directory/"
done

cp "$project_root/style.css" "$project_root/app.js" "$project_root/site.webmanifest" "$project_root/.htaccess" "$staging_directory/"
cp -R "$project_root/admin" "$project_root/assets" "$project_root/includes" "$staging_directory/"
cp "$project_root/config/db.php" "$project_root/config/config.production.example.php" "$project_root/config/.htaccess" "$staging_directory/config/"
cp "$project_root/uploads/.htaccess" "$project_root/uploads/index.html" "$project_root/uploads/.gitkeep" "$staging_directory/uploads/"
cp "$project_root/uploads/profiles/.gitkeep" "$staging_directory/uploads/profiles/"
cp "$project_root/uploads/resources/.gitkeep" "$staging_directory/uploads/resources/"

find "$staging_directory" -type d \( -name .git -o -name node_modules \) -prune -exec rm -rf {} +
find "$staging_directory" -type f \( -name .DS_Store -o -name '*.log' -o -name '.env' -o -name '.env.*' -o -name '*.sql' -o -name 'config.local.php' -o -name 'config.production.php' \) -delete
rm -f "$archive"
(cd "$staging_directory" && zip -q -X -r "$archive" .)

printf 'Created %s\n' "$archive"
