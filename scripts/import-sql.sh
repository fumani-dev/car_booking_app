#!/bin/sh
set -eu

project_dir=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
sql_file=${1:-"$project_dir/database/setup.sql"}

case "$sql_file" in
    /*) ;;
    *) sql_file="$project_dir/$sql_file" ;;
esac

if [ ! -f "$sql_file" ]; then
    printf 'SQL file not found: %s\n' "$sql_file" >&2
    printf 'Usage: %s [path/to/file.sql]\n' "$0" >&2
    exit 1
fi

cd "$project_dir"
docker compose exec -T mysql sh -c \
    'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" exec mysql --protocol=socket -uroot "$MYSQL_DATABASE"' \
    < "$sql_file"

printf 'Imported %s into the Compose database.\n' "$sql_file"
