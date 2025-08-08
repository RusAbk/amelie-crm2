# Leads API Documentation

## Добавление лида

**URL:** `https://leads.swisscoding.edu.vn/api/leads/add`

**Method:** `POST`

**Content-Type:** `application/json`

### Доступные поля для создания лида

| Поле                   | Тип         | Описание                       |
|------------------------|-------------|--------------------------------|
| name                   | string      | Имя лида (**обязательное**)    |
| phone                  | string      | Телефон                        |
| email                  | string      | Email                          |
| last_communication     | string      | Дата последнего контакта (Y-m-d H:i:s) |
| next_step              | string      | Следующий шаг                  |
| date_of_next_activity  | string      | Дата следующей активности (Y-m-d H:i:s) |
| cc_visited             | int (0/1)   | Был ли визит в CC              |
| cc_datetime            | string      | Дата визита в CC (Y-m-d H:i:s) |
| status                 | string      | Статус                         |
| facebook_chat          | string      | Ссылка на Facebook чат         |
| created_at             | string      | Дата создания (Y-m-d H:i:s, выставляется автоматически) |
| time_till_first_touch  | string      | Время до первого контакта (H:i:s) |
| utm_source             | string      | UTM Source                     |
| utm_medium             | string      | UTM Medium                     |
| utm_campaign           | string      | UTM Campaign                   |
| utm_content            | string      | UTM Content                    |
| utm_term               | string      | UTM Term                       |
| last_status_update     | string      | Дата последнего изменения статуса (Y-m-d H:i:s) |
| first_touch            | string      | Дата первого контакта (Y-m-d H:i:s) |
| monday_id              | string      | ID в Monday                    |
| last_monday_update     | string      | Дата последнего обновления из Monday |
| product                | string      | Продукт                        |
| ip                     | string      | IP адрес                       |
| tg_status              | string      | Статус Telegram                |
| tg_details             | string      | Детали Telegram                |
| zalo_status            | string      | Статус Zalo                    |
| zalo_details           | string      | Детали Zalo                    |
| monday_status          | string      | Статус в Monday                |
| monday_details         | string      | Детали из Monday               |

### Request Body
Передавайте JSON-объект с нужными полями. Обязательное поле: `name`.

Пример:
```json
{
  "name": "Иван Иванов",
  "phone": "+79991234567",
  "email": "ivan@example.com",
  "status": "new",
  "utm_source": "google",
  "utm_campaign": "summer2025"
}
```

### Response
- **201 Created**
  ```json
  { "success": true, "id": 123 }
  ```
- **400 Bad Request**
  ```json
  { "error": "Field 'name' is required" }
  ```
  или
  ```json
  { "error": "Invalid JSON body" }
  ```
- **500 Internal Server Error**
  ```json
  { "error": "Failed to insert lead" }
  ```

### Примечания
- Все неразрешённые поля будут проигнорированы.
- Поле `created_at` выставляется автоматически.
- Для успешного запроса требуется корректный JSON и наличие обязательных полей.

---

## Пример запроса с curl

```bash
curl -X POST https://leads.swisscoding.edu.vn/api/leads/add \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Иван Иванов",
    "phone": "+79991234567",
    "email": "ivan@example.com"
  }'
```
