#!/usr/bin/env bash
# Pack wordpress-theme/furniq-fusion into the zip that WordPress installs.
set -euo pipefail
cd "$(dirname "$0")/../wordpress-theme"
rm -f furniq-fusion.zip
python3 -c "import shutil; shutil.make_archive('furniq-fusion', 'zip', '.', 'furniq-fusion')"
ls -lh furniq-fusion.zip
