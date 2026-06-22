#!/usr/bin/env bash
# ======================================================================
# setup-trello-board.sh
# Membaca struktur dari trello-board-template.json lalu membuat
# board, list, dan card di Trello secara otomatis lewat Trello REST API.
#
# PERSYARATAN:
#   - curl dan jq sudah terinstall (cek: jq --version)
#   - API Key   : buka https://trello.com/app-key (login dulu)
#   - API Token : di halaman yang sama, klik link "Token" lalu Allow
#
# CARA PAKAI:
#   chmod +x setup-trello-board.sh
#   ./setup-trello-board.sh <API_KEY> <TOKEN>
#
# File trello-board-template.json HARUS berada di folder yang sama
# dengan script ini.
# ======================================================================

set -e

API_KEY="$1"
TOKEN="$2"
CONFIG_FILE="$(dirname "$0")/trello-board-template.json"

if [ -z "$API_KEY" ] || [ -z "$TOKEN" ]; then
  echo "Penggunaan : ./setup-trello-board.sh <API_KEY> <TOKEN>"
  echo "API Key & Token bisa didapat di: https://trello.com/app-key"
  exit 1
fi

if ! command -v jq &> /dev/null; then
  echo "Tool 'jq' belum terinstall."
  echo "Install dengan: sudo apt install jq   (Ubuntu/Debian)"
  exit 1
fi

if [ ! -f "$CONFIG_FILE" ]; then
  echo "File konfigurasi tidak ditemukan: $CONFIG_FILE"
  exit 1
fi

BOARD_NAME=$(jq -r '.board_name' "$CONFIG_FILE")

echo "Membuat board: $BOARD_NAME ..."
BOARD_ID=$(curl -s -X POST "https://api.trello.com/1/boards/" \
  --data-urlencode "name=$BOARD_NAME" \
  --data-urlencode "key=$API_KEY" \
  --data-urlencode "token=$TOKEN" \
  | jq -r '.id')

if [ "$BOARD_ID" == "null" ] || [ -z "$BOARD_ID" ]; then
  echo "Gagal membuat board. Periksa kembali API_KEY dan TOKEN."
  exit 1
fi

echo "Board berhasil dibuat. ID: $BOARD_ID"

LIST_COUNT=$(jq '.lists | length' "$CONFIG_FILE")

for i in $(seq 0 $((LIST_COUNT - 1))); do
  LIST_NAME=$(jq -r ".lists[$i].name" "$CONFIG_FILE")
  echo ""
  echo "Membuat list: $LIST_NAME ..."

  LIST_ID=$(curl -s -X POST "https://api.trello.com/1/lists" \
    --data-urlencode "name=$LIST_NAME" \
    --data-urlencode "idBoard=$BOARD_ID" \
    --data-urlencode "key=$API_KEY" \
    --data-urlencode "token=$TOKEN" \
    | jq -r '.id')

  CARD_COUNT=$(jq ".lists[$i].cards | length" "$CONFIG_FILE")

  for j in $(seq 0 $((CARD_COUNT - 1))); do
    CARD_NAME=$(jq -r ".lists[$i].cards[$j].name" "$CONFIG_FILE")
    CARD_DESC=$(jq -r ".lists[$i].cards[$j].desc" "$CONFIG_FILE")

    echo "   + Card: $CARD_NAME"
    curl -s -X POST "https://api.trello.com/1/cards" \
      --data-urlencode "name=$CARD_NAME" \
      --data-urlencode "desc=$CARD_DESC" \
      --data-urlencode "idList=$LIST_ID" \
      --data-urlencode "key=$API_KEY" \
      --data-urlencode "token=$TOKEN" \
      > /dev/null
  done
done

echo ""
echo "======================================================================"
echo "Selesai! Board SQA sudah siap di Trello."
echo "Buka: https://trello.com/b/$BOARD_ID"
echo "======================================================================"
