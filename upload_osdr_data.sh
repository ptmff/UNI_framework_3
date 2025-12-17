#!/bin/bash

# Скрипт для загрузки OSDR данных в базу данных
# Использование: ./upload_osdr_data.sh <путь_к_json_файлу>

if [ $# -eq 0 ]; then
    echo "Использование: $0 <путь_к_json_файлу>"
    echo "Пример: $0 data.json"
    exit 1
fi

JSON_FILE="$1"

if [ ! -f "$JSON_FILE" ]; then
    echo "Ошибка: файл $JSON_FILE не найден"
    exit 1
fi

echo "Загрузка данных из $JSON_FILE в http://localhost:8081/osdr/upload"

curl -X POST http://localhost:8081/osdr/upload \
    -H "Content-Type: application/json" \
    -d @"$JSON_FILE"

echo ""
echo "Готово! Проверьте результат на http://localhost:8081/osdr/list"


