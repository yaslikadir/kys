#!/usr/bin/env bash
set -Eeuo pipefail

TARGET="${1:-/var/www/kyslab}"
STAMP="$(date +%Y%m%d_%H%M%S)"
BACKUP="$TARGET/.backup_sayfa_builder_sutun_$STAMP"
FILES=(
  resources/views/backend/pages/create.blade.php
  resources/views/backend/pages/edit.blade.php
)

for file in "${FILES[@]}"; do
  [[ -f "$TARGET/$file" ]] || { echo "Eksik dosya: $TARGET/$file" >&2; exit 1; }
done

mkdir -p "$BACKUP/resources/views/backend/pages"
for file in "${FILES[@]}"; do cp -a "$TARGET/$file" "$BACKUP/$file"; done

echo "Proje: $TARGET"
echo "Yedek: $BACKUP"
read -r -p "Sütun kısa yol düzeni düzeltmesi uygulansın mı? [y/N] " OK
[[ "$OK" =~ ^[YyEe]$ ]] || { echo "İptal edildi."; exit 0; }

TARGET="$TARGET" python3 - <<'PY'
from pathlib import Path
import os

root = Path(os.environ['TARGET'])
marker = "    .nested-container:empty::before { content: 'Bu sütuna modül ekleyin'; display: block; color: #adb5bd; font-size: .78rem; text-align: center; padding: .8rem .2rem; }"
css = marker + """
    .nested-column { min-width: 0; overflow: hidden; }
    .nested-toolbar { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .35rem; }
    .nested-toolbar .btn { width: 100%; min-width: 0; white-space: normal; overflow-wrap: anywhere; line-height: 1.15; padding: .32rem .25rem; font-size: .74rem; }
    @media (max-width: 575.98px) { .nested-toolbar { grid-template-columns: 1fr; } }
"""

for rel in ['resources/views/backend/pages/create.blade.php', 'resources/views/backend/pages/edit.blade.php']:
    path = root / rel
    text = path.read_text()
    if '.nested-toolbar { display: grid;' in text:
        print(f'Zaten güncel: {rel}')
        continue
    if marker not in text:
        raise RuntimeError(f'CSS hedefi bulunamadı: {rel}')
    path.write_text(text.replace(marker, css, 1))
    print(f'Güncellendi: {rel}')
PY

if command -v php >/dev/null 2>&1; then
  cd "$TARGET"
  php artisan optimize:clear
fi

echo "Tamamlandı. Yedek: $BACKUP"
