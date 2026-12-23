set -eu
cd "$(dirname "$0")"
umask 077
if [ ! -e .env ]; then
  printf 'DB_PASSWORD=%s\nROOT_PASSWORD=%s\n' "$(openssl rand -hex 32)" "$(openssl rand -hex 32)" > .env
fi
docker compose up -d --build --wait
docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -uforms fullskills' < schema.sql
