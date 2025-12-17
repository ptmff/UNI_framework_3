# Инструкция по загрузке OSDR данных

## Новый эндпоинт для загрузки данных

Добавлен новый POST эндпоинт `/osdr/upload` для загрузки OSDR данных в базу данных.

## Формат данных

Эндпоинт принимает JSON в одном из двух форматов:

### Вариант 1: С ключом "items"
```json
{
  "items": [
    {
      "dataset_id": null,
      "id": 2,
      "inserted_at": "2025-12-07T13:22:43.203897Z",
      "raw": {
        "OSD-1": {
          "REST_URL": "https://visualization.osdr.nasa.gov/biodata/api/v2/dataset/OSD-1/"
        }
      }
    }
  ]
}
```

### Вариант 2: Напрямую массив
```json
[
  {
    "dataset_id": null,
    "inserted_at": "2025-12-07T13:22:43.203897Z",
    "raw": { ... }
  }
]
```

## Способы загрузки данных

### 1. Использование curl

```bash
curl -X POST http://localhost:8081/osdr/upload \
  -H "Content-Type: application/json" \
  -d @your_data.json
```

### 2. Использование готового скрипта

```bash
./upload_osdr_data.sh your_data.json
```

### 3. Использование Python

```python
import requests
import json

with open('your_data.json', 'r') as f:
    data = json.load(f)

response = requests.post(
    'http://localhost:8081/osdr/upload',
    json=data,
    headers={'Content-Type': 'application/json'}
)

print(response.json())
```

## Как это работает

1. Данные загружаются через POST запрос на `/osdr/upload`
2. Система автоматически извлекает следующие поля из каждого элемента:
   - `dataset_id` (или `uuid`, `studyId`, `accession`, `osdr_id`) - используется как уникальный ключ
   - `title` (или `name`, `label`)
   - `status` (или `state`, `lifecycle`)
   - `updated_at` (или `updated`, `modified`, `lastUpdated`, `timestamp`)
   - `inserted_at` (или `created_at`, `inserted`) - если указано, будет использовано; иначе текущее время
   - `raw` - весь JSON объект сохраняется как есть

3. Данные сохраняются с помощью UPSERT: если запись с таким `dataset_id` уже существует, она будет обновлена; иначе создается новая запись.

## Проверка результата

После загрузки данных вы можете проверить результат:

```bash
curl http://localhost:8081/osdr/list
```

Или откройте в браузере: http://localhost:8081/osdr/list

## Важные замечания

- Поле `id` в JSON **не используется** как `dataset_id` (это внутренний идентификатор БД)
- Если `dataset_id` равен `null`, запись все равно будет создана, но без возможности обновления через конфликт по ключу
- Поле `raw` содержит полный JSON объект элемента и сохраняется как есть в поле JSONB в базе данных


