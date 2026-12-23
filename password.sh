#!/bin/bash
set -eu
cd "$(dirname "$0")"
read -rsp 'Nueva contraseña de administración: ' password
echo
read -rsp 'Repetir contraseña: ' confirm
echo
[[ "$password" == "$confirm" ]] || { echo 'No coinciden.'; exit 1; }
printf '%s\n' "$password" | docker compose exec -T web php password.php
