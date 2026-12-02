#!/usr/bin/env bash
# Rebuilds the starter from Build/Demo/starter.json and writes it into the starter package, which the core imports on
# setup, then restores the demo.
set -euo pipefail
cd "$(dirname "$0")/../.."

typo3=vendor/bin/typo3
target=packages/theme_kumano_kodo_starter/Initialisation
$typo3 kumano:demo:build --replace --starter
root=$($typo3 site:show kumano-kodo | sed -n 's/.*rootPageId: *\([0-9]*\).*/\1/p')

$typo3 impexp:export data --type=xml --pid="$root" --levels=999 \
    --table=tt_content --table=tx_themekumanokodo_entry --table=sys_file_reference \
    --title="Kumano Kodo starter" --dependency=theme_kumano_kodo_starter

rm -rf "$target/data.xml" "$target/Site"
mv public/fileadmin/user_upload/_temp_/importexport/data.xml "$target/"
mkdir -p "$target/Site" && cp -R config/sites/kumano-kodo "$target/Site/kumano-kodo-starter"
# In DDEV the demo holds the project URL, so the starter answers below it.
sed -i "s#'%env(DDEV_PRIMARY_URL)%/'#'%env(DDEV_PRIMARY_URL)%/starter/'#" "$target/Site/kumano-kodo-starter/config.yaml"

echo "Exported starter root page $root to $target"
# This instance develops the demo; put it back, exported again so its walk form and data.xml keep the same uid.
Build/Scripts/demo-export.sh
